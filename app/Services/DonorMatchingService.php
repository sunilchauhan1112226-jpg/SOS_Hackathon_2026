<?php

namespace App\Services;

use App\Enums\RequestStatus;
use App\Models\BloodRequest;
use App\Models\DonorProfile;
use App\Models\DonorRequestMatch;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DonorMatchingService
{
    /** Minimum gap between whole-blood donations. */
    private const MIN_DAYS_BETWEEN_DONATIONS = 90;

    /** How far (km) we search, by request urgency. */
    private const RADIUS_KM = [
        'low'      => 20,
        'medium'   => 40,
        'high'     => 75,
        'critical' => 150,
    ];

    /**
     * Find and rank compatible donors for a request (does not save anything).
     *
     * @return Collection<int, array{donor: DonorProfile, score: float, distance_km: ?float, breakdown: array}>
     */
    public function findMatches(BloodRequest $request, int $limit = 20): Collection
    {
        $compatibleGroups = $request->blood_group->canReceiveFrom();
        $radius = self::RADIUS_KM[$request->urgency] ?? self::RADIUS_KM['medium'];
        $cutoff = now()->subDays(self::MIN_DAYS_BETWEEN_DONATIONS)->toDateString();

        $candidates = DonorProfile::query()
            ->with('user')
            ->available()
            ->eligible()
            ->approved()
            ->withBloodGroups($compatibleGroups)
            ->where('user_id', '!=', $request->requester_id)
            ->where(function ($q) use ($cutoff) {
                $q->whereNull('last_donation_date')
                  ->orWhere('last_donation_date', '<=', $cutoff);
            })
            ->get();

        return $candidates
            ->map(fn (DonorProfile $donor) => $this->score($donor, $request, $radius))
            ->filter()                    // drop donors outside the search area
            ->sortByDesc('score')
            ->take($limit)
            ->values();
    }

    /**
     * Find donors, save them to donor_request_matches, and mark the request as matched.
     */
    public function matchAndStore(BloodRequest $request, int $limit = 20): Collection
    {
        return DB::transaction(function () use ($request, $limit) {
            $results = $this->findMatches($request, $limit);

            foreach ($results as $result) {
                DonorRequestMatch::updateOrCreate(
                    [
                        'blood_request_id' => $request->id,
                        'donor_profile_id' => $result['donor']->id,
                    ],
                    [
                        'match_score' => $result['score'],
                        'distance_km' => $result['distance_km'],
                    ]
                );
            }

            if ($results->isNotEmpty() && $request->status === RequestStatus::Pending) {
                $request->update(['matched_at' => now()]);
                $request->changeStatus(
                    RequestStatus::Matched,
                    null,
                    "{$results->count()} compatible donors found"
                );
            }

            return $results;
        });
    }

    /* ------------------------------------------------------------------ */
    /*  Scoring (max 100): blood 40 + location 35 + readiness 15 + exp 10  */
    /* ------------------------------------------------------------------ */

    private function score(DonorProfile $donor, BloodRequest $request, int $radius): ?array
    {
        $location = $this->locationPoints($donor, $request, $radius);

        if ($location === null) {
            return null; // too far / different city
        }

        [$locationPoints, $distanceKm] = $location;

        // Exact group beats a merely compatible one, which saves universal donors (O-) for when needed.
        $bloodPoints      = $donor->blood_group === $request->blood_group ? 40 : 25;
        $readinessPoints  = $this->readinessPoints($donor);
        $experiencePoints = min(10, ($donor->total_donations ?? 0) * 2);

        return [
            'donor'       => $donor,
            'score'       => (float) ($bloodPoints + $locationPoints + $readinessPoints + $experiencePoints),
            'distance_km' => $distanceKm,
            'breakdown'   => [
                'blood'      => $bloodPoints,
                'location'   => $locationPoints,
                'readiness'  => $readinessPoints,
                'experience' => $experiencePoints,
            ],
        ];
    }

    /** @return array{0:int,1:?float}|null  [points, distance_km] or null if out of range */
    private function locationPoints(DonorProfile $donor, BloodRequest $request, int $radius): ?array
    {
        $user = $donor->user;

        $hasCoords = $user->latitude !== null && $user->longitude !== null
            && $request->latitude !== null && $request->longitude !== null;

        if ($hasCoords) {
            $km = $this->haversineKm($user->latitude, $user->longitude, $request->latitude, $request->longitude);

            if ($km > $radius) {
                return null;
            }

            $points = match (true) {
                $km <= 5  => 35,
                $km <= 10 => 30,
                $km <= 25 => 22,
                $km <= 50 => 12,
                default   => 5,
            };

            return [$points, round($km, 1)];
        }

        // No coordinates: fall back to an exact city match.
        if ($this->sameCity($user->city, $request->city)) {
            return [25, null];
        }

        return null;
    }

    /** Longer rest since the last donation = healthier, more ready donor. */
    private function readinessPoints(DonorProfile $donor): int
    {
        if ($donor->last_donation_date === null) {
            return 15;
        }

        return $donor->last_donation_date->diffInDays(now()) >= 180 ? 15 : 10;
    }

    private function sameCity(?string $a, ?string $b): bool
    {
        if (blank($a) || blank($b)) {
            return false;
        }

        return mb_strtolower(trim($a)) === mb_strtolower(trim($b));
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2
           + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
