<?php

namespace Database\Seeders;

use App\Models\BloodRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $alpha = ['city' => 'Alpha City', 'latitude' => 27.0,  'longitude' => 84.0];
        $beta  = ['city' => 'Beta City',  'latitude' => 27.09, 'longitude' => 84.05]; // ~11 km away
        $far   = ['city' => 'Far City',   'latitude' => 28.5,  'longitude' => 86.5];

        // [name, blood group, location, days since last donation, total donations, available]
        $donors = [
            ['Ava Match',      'A+', $alpha, null, 0, true],   // should rank first
            ['Omar Universal', 'O-', $alpha, 200,  3, true],   // compatible, second
            ['Nia Nearby',     'A-', $beta,  200,  1, true],   // compatible, ~11 km
            ['Bob Wrongtype',  'B+', $alpha, null, 0, true],   // excluded: incompatible
            ['Rita Resting',   'A+', $alpha, 30,   2, true],   // excluded: donated 30 days ago
            ['Faye Faraway',   'A+', $far,   null, 0, true],   // excluded: too far
            ['Una Unavailable','O+', $alpha, null, 0, false],  // excluded: not available
        ];

        foreach ($donors as $i => [$name, $group, $loc, $days, $count, $available]) {
            $user = User::firstOrCreate(
                ['email' => "donor{$i}@example.com"],
                array_merge([
                    'name'     => $name,
                    'password' => 'password',
                    'role'     => 'donor',
                    'status'   => 'approved',
                    'phone'    => '9800000000',
                ], $loc)
            );

            $user->donorProfile()->firstOrCreate([], [
                'blood_group'        => $group,
                'weight_kg'          => 65,
                'last_donation_date' => $days === null ? null : now()->subDays($days)->toDateString(),
                'total_donations'    => $count,
                'is_available'       => $available,
                'is_eligible'        => true,
            ]);
        }

        $seeker = User::firstOrCreate(
            ['email' => 'seeker@example.com'],
            array_merge([
                'name'     => 'Sam Seeker',
                'password' => 'password',
                'role'     => 'seeker',
                'status'   => 'approved',
            ], $alpha)
        );

        BloodRequest::firstOrCreate(
            ['requester_id' => $seeker->id, 'patient_name' => 'Demo Patient'],
            [
                'blood_group'    => 'A+',
                'units_needed'   => 2,
                'urgency'        => 'high',
                'needed_by_date' => now()->addDays(2)->toDateString(),
                'city'           => 'Alpha City',
                'latitude'       => 27.0,
                'longitude'      => 84.0,
                'contact_phone'  => '9800000000',
                'status'         => 'pending',
            ]
        );
    }
}
