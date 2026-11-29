
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Life Link - Donor Dashboard</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Montserrat:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * {
            font-family: "Google Sans", sans-serif;
            font-style: normal;
        }

        body {
            background: #f8fafc;
        }

        .dashboard-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }

        .hospital-item {
            transition: .2s ease;
        }

        .hospital-item:hover {
            background: #fff7f6;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-active {
            color: #059669;
            background: #ecfdf5;
        }

        .status-pending {
            color: #b7791f;
            background: #fffbeb;
        }

        .status-declined {
            color: #dc2626;
            background: #fef2f2;
        }

        .status-default {
            color: #64748b;
            background: #f1f5f9;
        }

        .profile-cover {
            background: linear-gradient(110deg, #dc2626, #ef4444, #f87171);
        }

        .blood-group {
            background: linear-gradient(135deg, #dc2626, #ef4444);
            box-shadow: 0 8px 25px rgba(239, 61, 50, .2);
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #fff1f2;
            color: #ef3d32;
            font-size: 21px;
        }

        @media(max-width: 640px) {
            .mobile-full {
                width: 100%;
            }
        }
    </style>
</head>

<body class="text-slate-800 antialiased">

    <x-header />

    @php
        /*
        |--------------------------------------------------------------------------
        | Logged-in donor
        |--------------------------------------------------------------------------
        */

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Donor profile
        |--------------------------------------------------------------------------
        */

        $profile = \App\Models\DonorProfile::where('user_id', $user->id)->first();

        /*
        |--------------------------------------------------------------------------
        | Hospital connections
        |--------------------------------------------------------------------------
        */

        $hospitalDonors = $profile
            ? \App\Models\HospitalDonar::with('hospitalProfile')
                ->where('donor_profile_id', $profile->id)
                ->latest()
                ->get()
            : collect();

        /*
        |--------------------------------------------------------------------------
        | Blood group
        |--------------------------------------------------------------------------
        */

        $bloodGroup = $profile?->blood_group;

        if ($bloodGroup instanceof \BackedEnum) {
            $bloodGroup = $bloodGroup->value;
        } elseif ($bloodGroup instanceof \UnitEnum) {
            $bloodGroup = $bloodGroup->name;
        }

        $bloodGroup = $bloodGroup ?: 'N/A';

        /*
        |--------------------------------------------------------------------------
        | Dashboard statistics
        |--------------------------------------------------------------------------
        */

        $totalHospitals = $hospitalDonors->count();

        $activeHospitals = $hospitalDonors
            ->where('status', 'active')
            ->count();

        $pendingHospitals = $hospitalDonors
            ->where('status', 'pending')
            ->count();

        $declinedHospitals = $hospitalDonors
            ->whereIn('status', ['declined', 'rejected'])
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Donor account status
        |--------------------------------------------------------------------------
        */

        $accountStatus = $user->status ?? 'unknown';

        $accountStatusClass = match ($accountStatus) {
            'active' => 'status-active',
            'pending' => 'status-pending',
            'declined', 'rejected' => 'status-declined',
            default => 'status-default',
        };
    @endphp


    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- ================================================= -->
        <!-- PAGE HEADER -->
        <!-- ================================================= -->

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-7 gap-4">

            <div>

                <div class="flex items-center gap-3 flex-wrap">

                    <h1 class="text-2xl font-bold text-slate-900">
                        Donor Dashboard
                    </h1>

                    <span class="text-sm text-slate-400 font-medium">
                        Control panel
                    </span>

                </div>

                <p class="text-sm text-slate-500 mt-1">
                    Manage your donor profile and hospital connections.
                </p>

            </div>

            <div class="flex items-center gap-2 text-xs text-slate-500">

                <a href="{{ route('home') }}" class="hover:text-red-600">
                    <i class="fa-solid fa-house mr-1"></i>
                    Home
                </a>

                <span>/</span>

                <span class="text-slate-800 font-medium">
                    My Dashboard
                </span>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- DONOR WELCOME HERO -->
        <!-- ================================================= -->

        <section class="bg-gradient-to-br from-red-600 to-red-700 rounded-2xl shadow-sm p-6 sm:p-8 text-white mb-7">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">

                <div>

                    <div class="flex items-center gap-2 mb-3">

                        <span class="w-2 h-2 rounded-full bg-green-300"></span>

                        <span class="text-[10px] uppercase tracking-widest font-bold text-red-100">
                            Life Link Donor Community
                        </span>

                    </div>

                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">
                        Welcome, {{ $user->name }}!
                    </h2>

                    <p class="text-sm text-red-100 mt-2 max-w-xl leading-relaxed">
                        Every donation has the power to save a life.
                        Thank you for being part of our community and making a difference.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 mt-6">

                        <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 px-3 py-2 rounded-lg text-xs font-semibold">

                            <i class="fa-solid fa-droplet"></i>

                            {{ $bloodGroup }}

                        </span>

                        <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 px-3 py-2 rounded-lg text-xs font-semibold">

                            <i class="fa-solid fa-user-check"></i>

                            {{ ucfirst($accountStatus) }} Account

                        </span>

                    </div>

                </div>


                <!-- BLOOD GROUP CARD -->

                <div class="flex items-center justify-center sm:justify-end">

                    <div class="blood-group w-28 h-28 rounded-2xl border border-white/20 flex flex-col items-center justify-center">

                        <i class="fa-solid fa-droplet text-white/80 text-lg mb-1"></i>

                        <span class="text-3xl font-extrabold">
                            {{ $bloodGroup }}
                        </span>

                        <span class="text-[9px] uppercase tracking-widest text-red-100 mt-1">
                            Blood Group
                        </span>

                    </div>

                </div>

            </div>

        </section>


        <!-- ================================================= -->
        <!-- DASHBOARD STATISTICS -->
        <!-- ================================================= -->

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-7">


            <!-- TOTAL HOSPITALS -->

            <div class="dashboard-card p-6">

                <div class="flex items-center justify-between mb-5">

                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Hospital Connections
                    </span>

                    <div class="stat-icon bg-red-50 text-red-600">
                        <i class="fa-solid fa-hospital text-lg"></i>
                    </div>

                </div>

                <p class="text-3xl font-extrabold text-slate-900">
                    {{ $totalHospitals }}
                </p>

                <p class="text-xs text-slate-400 mt-2">
                    Total registered connections
                </p>

            </div>


            <!-- ACTIVE CONNECTIONS -->

            <div class="dashboard-card p-6">

                <div class="flex items-center justify-between mb-5">

                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Active Connections
                    </span>

                    <div class="stat-icon bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-circle-check text-lg"></i>
                    </div>

                </div>

                <p class="text-3xl font-extrabold text-emerald-600">
                    {{ $activeHospitals }}
                </p>

                <p class="text-xs text-slate-400 mt-2">
                    Approved hospital connections
                </p>

            </div>


            <!-- PENDING CONNECTIONS -->

            <div class="dashboard-card p-6">

                <div class="flex items-center justify-between mb-5">

                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Pending Requests
                    </span>

                    <div class="stat-icon bg-amber-50 text-amber-600">
                        <i class="fa-solid fa-clock text-lg"></i>
                    </div>

                </div>

                <p class="text-3xl font-extrabold text-amber-500">
                    {{ $pendingHospitals }}
                </p>

                <p class="text-xs text-slate-400 mt-2">
                    Waiting for hospital approval
                </p>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- MAIN DASHBOARD CONTENT -->
        <!-- ================================================= -->

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-7">


            <!-- HOSPITAL CONNECTIONS -->

            <section class="dashboard-card lg:col-span-2 overflow-hidden">

                <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                    <div>

                        <h2 class="text-base font-bold text-slate-900">
                            My Hospital Connections
                        </h2>

                        <p class="text-xs text-slate-400 mt-1">
                            Hospitals connected to your donor account.
                        </p>

                    </div>

                    <span class="text-xs text-slate-500 bg-slate-100 px-3 py-2 rounded-lg">
                        <i class="fa-solid fa-hospital mr-1 text-red-500"></i>
                        {{ $totalHospitals }} Connections
                    </span>

                </div>


                <div class="divide-y divide-slate-100">

                    @forelse ($hospitalDonors as $hospitalDonor)

                        @php
                            $hospital = $hospitalDonor->hospitalProfile;

                            $status = strtolower($hospitalDonor->status ?? 'unknown');

                            $statusClass = match ($status) {
                                'active' => 'status-active',
                                'pending' => 'status-pending',
                                'declined', 'rejected' => 'status-declined',
                                default => 'status-default',
                            };

                            $statusIcon = match ($status) {
                                'active' => 'fa-circle-check',
                                'pending' => 'fa-clock',
                                'declined', 'rejected' => 'fa-circle-xmark',
                                default => 'fa-circle-info',
                            };
                        @endphp

                        <div class="hospital-item p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                            <div class="flex items-start gap-3 min-w-0">

                                <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">

                                    <i class="fa-solid fa-hospital text-lg"></i>

                                </div>

                                <div class="min-w-0">

                                    <h3 class="text-sm font-bold text-slate-800">
                                        {{ $hospital?->hospital_name ?? 'Hospital information unavailable' }}
                                    </h3>

                                    <p class="text-xs text-slate-400 mt-1">
                                        <i class="fa-solid fa-location-dot mr-1 text-red-500"></i>
                                        {{ $hospital?->address ?? 'Address not provided' }}
                                    </p>

                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-3">

                                        <span class="text-[11px] text-slate-500">
                                            <i class="fa-solid fa-link mr-1"></i>
                                            {{ ucfirst($hospitalDonor->relationship_type ?? 'N/A') }}
                                        </span>

                                        <span class="text-[11px] text-slate-500">
                                            <i class="fa-regular fa-calendar mr-1"></i>
                                            {{ $hospitalDonor->created_at?->format('d M Y') ?? 'N/A' }}
                                        </span>

                                    </div>

                                    @if ($hospitalDonor->notes)

                                        <p class="text-xs text-slate-500 mt-2">
                                            <i class="fa-regular fa-note-sticky mr-1"></i>
                                            {{ $hospitalDonor->notes }}
                                        </p>

                                    @endif

                                    @if ($hospitalDonor->last_contacted_at)

                                        <p class="text-[11px] text-slate-400 mt-2">
                                            Last contacted:
                                            {{ $hospitalDonor->last_contacted_at->format('d M Y') }}
                                        </p>

                                    @endif

                                </div>

                            </div>


                            <div class="sm:text-right shrink-0">

                                <span class="status-badge {{ $statusClass }}">

                                    <i class="fa-solid {{ $statusIcon }}"></i>

                                    {{ ucfirst($status) }}

                                </span>

                                <p class="text-[10px] text-slate-400 mt-2">
                                    {{ ucfirst($hospitalDonor->initiated_by ?? 'N/A') }} initiated
                                </p>

                            </div>

                        </div>

                    @empty

                        <div class="empty-state">

                            <div class="empty-icon">
                                <i class="fa-solid fa-hospital"></i>
                            </div>

                            <h3 class="text-sm font-bold text-slate-700">
                                No hospital connections yet
                            </h3>

                            <p class="text-xs text-slate-400 mt-2 max-w-sm mx-auto leading-relaxed">
                                Your hospital connections will appear here once you submit a hospital affiliation request.
                            </p>

                        </div>

                    @endforelse

                </div>

            </section>


            <!-- CONNECTION SUMMARY -->

            <section class="dashboard-card p-6">

                <div class="flex items-center justify-between mb-6">

                    <h2 class="text-base font-bold text-slate-900">
                        Connection Summary
                    </h2>

                    <i class="fa-solid fa-chart-pie text-red-500"></i>

                </div>


                <!-- ACTIVE -->

                <div class="mb-5">

                    <div class="flex items-center justify-between mb-2">

                        <span class="text-xs font-semibold text-slate-600">
                            Active
                        </span>

                        <span class="text-xs font-bold text-emerald-600">
                            {{ $activeHospitals }}
                        </span>

                    </div>

                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">

                        <div class="h-full bg-emerald-500 rounded-full"
                            style="width: {{ $totalHospitals > 0 ? ($activeHospitals / $totalHospitals) * 100 : 0 }}%">
                        </div>

                    </div>

                </div>


                <!-- PENDING -->

                <div class="mb-5">

                    <div class="flex items-center justify-between mb-2">

                        <span class="text-xs font-semibold text-slate-600">
                            Pending
                        </span>

                        <span class="text-xs font-bold text-amber-500">
                            {{ $pendingHospitals }}
                        </span>

                    </div>

                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">

                        <div class="h-full bg-amber-400 rounded-full"
                            style="width: {{ $totalHospitals > 0 ? ($pendingHospitals / $totalHospitals) * 100 : 0 }}%">
                        </div>

                    </div>

                </div>


                <!-- DECLINED -->

                <div class="mb-6">

                    <div class="flex items-center justify-between mb-2">

                        <span class="text-xs font-semibold text-slate-600">
                            Declined
                        </span>

                        <span class="text-xs font-bold text-red-600">
                            {{ $declinedHospitals }}
                        </span>

                    </div>

                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">

                        <div class="h-full bg-red-500 rounded-full"
                            style="width: {{ $totalHospitals > 0 ? ($declinedHospitals / $totalHospitals) * 100 : 0 }}%">
                        </div>

                    </div>

                </div>


                <div class="border-t border-slate-100 pt-5">

                    <div class="flex items-center justify-between">

                        <span class="text-xs text-slate-500">
                            Total Connections
                        </span>

                        <span class="text-xl font-extrabold text-slate-900">
                            {{ $totalHospitals }}
                        </span>

                    </div>

                </div>

            </section>

        </div>


        <!-- ================================================= -->
        <!-- DONOR PROFILE -->
        <!-- ================================================= -->

        <section class="dashboard-card overflow-hidden">

            <!-- PROFILE COVER -->

            <div class="profile-cover h-28 relative">

                <div class="absolute top-5 right-6 text-white/20 text-5xl">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>

            </div>


            <div class="px-6 pb-7">

                <!-- PROFILE AVATAR -->

                <div class="relative -mt-12 mb-4 flex justify-between items-end">

                    <div class="w-20 h-20 rounded-full border-4 border-white bg-red-50 text-red-600 flex items-center justify-center shadow-md text-2xl">

                        <i class="fa-solid fa-user"></i>

                    </div>

                    <span class="text-xs font-medium bg-slate-100 text-slate-600 px-3 py-1.5 rounded-full">

                        <i class="fa-solid fa-id-card mr-1"></i>

                        Donor ID #{{ $profile->id ?? 'N/A' }}

                    </span>

                </div>


                <!-- PROFILE NAME -->

                <h2 class="text-lg font-bold text-slate-900">
                    {{ $user->name }}
                </h2>

                <p class="text-xs text-slate-500 flex items-center gap-2 mt-1">

                    <i class="fa-solid fa-location-dot text-red-500"></i>

                    {{ $user->city ?? 'Location not provided' }}

                </p>


                <!-- PROFILE INFORMATION -->

                <div class="mt-6 pt-5 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">


                    <!-- EMAIL -->

                    <div>

                        <p class="text-xs text-slate-400 mb-2">
                            Email Address
                        </p>

                        <p class="text-sm font-semibold text-slate-800 break-all">
                            {{ $user->email ?? 'N/A' }}
                        </p>

                    </div>


                    <!-- PHONE -->

                    <div>

                        <p class="text-xs text-slate-400 mb-2">
                            Phone Number
                        </p>

                        <p class="text-sm font-semibold text-slate-800">
                            {{ $user->phone ?? 'N/A' }}
                        </p>

                    </div>


                    <!-- BLOOD GROUP -->

                    <div>

                        <p class="text-xs text-slate-400 mb-2">
                            Blood Group
                        </p>

                        <p class="text-sm font-semibold text-red-600">
                            <i class="fa-solid fa-droplet mr-1"></i>
                            {{ $bloodGroup }}
                        </p>

                    </div>


                    <!-- ACCOUNT STATUS -->

                    <div>

                        <p class="text-xs text-slate-400 mb-2">
                            Account Status
                        </p>

                        <span class="status-badge {{ $accountStatusClass }}">
                            <i class="fa-solid fa-circle-check"></i>
                            {{ ucfirst($accountStatus) }}
                        </span>

                    </div>

                </div>

            </div>

        </section>


        <!-- ================================================= -->
        <!-- DONOR NOTICE -->
        <!-- ================================================= -->

        @if ($pendingHospitals > 0)

            <section class="mt-7 bg-amber-50 border border-amber-200 rounded-xl p-5 flex items-start gap-4">

                <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">

                    <i class="fa-solid fa-clock text-lg"></i>

                </div>

                <div>

                    <h3 class="text-sm font-bold text-amber-800">
                        Hospital approval pending
                    </h3>

                    <p class="text-xs text-amber-700 mt-1 leading-relaxed">
                        You have {{ $pendingHospitals }} hospital connection request(s) awaiting approval.
                        Your connection status will update after the hospital reviews your request.
                    </p>

                </div>

            </section>

        @elseif ($activeHospitals > 0)

            <section class="mt-7 bg-emerald-50 border border-emerald-200 rounded-xl p-5 flex items-start gap-4">

                <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">

                    <i class="fa-solid fa-heart text-lg"></i>

                </div>

                <div>

                    <h3 class="text-sm font-bold text-emerald-800">
                        Thank you for being a donor!
                    </h3>

                    <p class="text-xs text-emerald-700 mt-1 leading-relaxed">
                        You have {{ $activeHospitals }} active hospital connection(s).
                        Thank you for being part of the Life Link donor community.
                    </p>

                </div>

            </section>

        @endif

    </main>


    <x-footer />


</body>
</html>
