
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Life Link - Receiver Dashboard</title>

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

    <!-- Leaflet Map -->
    <link rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        * {
            font-family: "Google Sans", sans-serif;
            font-style: normal;
        }

        body {
            background: #f8fafc;
        }

        /* MAP */

        #bloodBankMap {
            width: 100%;
            height: 570px;
            background: #e9eef4;
            z-index: 1;
        }

        .leaflet-container {
            font-family: "Google Sans", sans-serif;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .13);
        }

        .leaflet-popup-content {
            margin: 15px;
        }

        /* USER LOCATION */

        .user-location-marker {
            width: 20px;
            height: 20px;
            background: #38a9ed;
            border: 4px solid white;
            border-radius: 50%;
            box-shadow: 0 0 0 10px rgba(56, 169, 237, .16);
            position: relative;
        }

        .user-location-marker::after {
            content: "";
            position: absolute;
            inset: -13px;
            border: 2px solid rgba(56, 169, 237, .5);
            border-radius: 50%;
            animation: locationPulse 2s infinite;
        }

        @keyframes locationPulse {
            0% {
                transform: scale(.7);
                opacity: 1;
            }

            100% {
                transform: scale(1.9);
                opacity: 0;
            }
        }

        /* BLOOD BANK MARKERS */

        .bank-marker {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 3px solid white;
            color: white;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .2);
        }

        .bank-available {
            background: #10b981;
        }

        .bank-limited {
            background: #f59e0b;
        }

        .bank-unavailable {
            background: #64748b;
        }

        .bank-unknown {
            background: #64748b;
        }

        /* FLOATING CARDS */

        .map-floating-card {
            background: white;
            border: 1px solid #eef0f4;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, .12);
        }

        .map-filter {
            border: 1px solid #e5e7eb;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            background: white;
            color: #64748b;
            cursor: pointer;
            transition: .2s;
        }

        .map-filter.active {
            background: #ef3d32;
            border-color: #ef3d32;
            color: white;
        }

        .bank-list-item {
            transition: .2s ease;
            cursor: pointer;
        }

        .bank-list-item:hover {
            background: #fff7f6;
        }

        #bankList::-webkit-scrollbar {
            width: 5px;
        }

        #bankList::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            display: inline-block;
        }

        .live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            animation: livePulse 1.5s infinite;
        }

        @keyframes livePulse {
            50% {
                opacity: .35;
            }
        }

        @media(max-width: 768px) {
            #bloodBankMap {
                height: 430px;
            }
        }
    </style>
</head>

<body class="text-slate-800 antialiased">

    <x-header />

    @php
        $total = $profile->total_requests ?? 0;
        $fulfilled = $profile->total_fulfilled ?? 0;
        $pending = max(0, $total - $fulfilled);
        $rate = $total > 0 ? round(($fulfilled / $total) * 100, 1) : 0;

        /*
         * Expected blood bank fields:
         * id, hospital_name, latitude, longitude,
         * address, availability, phone, blood_groups
         */
        $mapBanks = collect($bloodBanks ?? [])->map(function ($bank) {
            return [
                'id' => $bank->id,
                'name' => $bank->hospital_name ?? $bank->name ?? 'Blood Bank',
                'lat' => $bank->latitude,
                'lng' => $bank->longitude,
                'address' => $bank->address ?? '',
                'availability' => $bank->availability ?? 'unknown',
                'phone' => $bank->phone ?? '',
                'blood_groups' => $bank->blood_groups ?? [],
            ];
        })->filter(function ($bank) {
            return is_numeric($bank['lat'])
                && is_numeric($bank['lng'])
                && abs((float) $bank['lat']) <= 90
                && abs((float) $bank['lng']) <= 180;
        })->values();

        $nearbyApiUrl = \Illuminate\Support\Facades\Route::has('receiver.blood-banks.nearby')
            ? route('receiver.blood-banks.nearby')
            : null;
    @endphp

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- PAGE HEADER -->

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-7 gap-4">

            <div>
                <div class="flex items-center gap-3 flex-wrap">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Receiver Dashboard
                    </h1>

                    <span class="text-sm text-slate-400 font-medium">
                        Control panel
                    </span>
                </div>

                <p class="text-sm text-slate-500 mt-1">
                    Manage blood requests and find nearby blood banks.
                </p>
            </div>

            <div class="flex items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-red-600">
                    <i class="fa-solid fa-house mr-1"></i> Home
                </a>

                <span>/</span>

                <span class="text-slate-800 font-medium">
                    My Dashboard
                </span>
            </div>

        </div>


        <!-- ================================================= -->
        <!-- LIVE BLOOD BANK TRACKING MAP -->
        <!-- ================================================= -->

        <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-7">

            <!-- MAP HEADER -->

            <div class="p-5 sm:p-6 border-b border-slate-100">

                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                    <div>
                        <div class="flex items-center gap-2 mb-1">

                            <h2 class="text-lg font-bold text-slate-900">
                                Nearby Blood Banks
                            </h2>

                            <span class="flex items-center gap-1.5 text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">
                                <span class="live-dot"></span>
                                LIVE MAP
                            </span>

                        </div>

                        <p class="text-xs text-slate-500">
                            Discover blood banks around your current location.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">

                        <button onclick="locateUser()"
                            class="bg-[#EF3D32] hover:bg-red-700 text-white text-xs font-semibold px-4 py-2.5 rounded-lg transition">

                            <i class="fa-solid fa-location-crosshairs mr-2"></i>
                            My Location

                        </button>

                        <button onclick="refreshBloodBanks()"
                            class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold px-4 py-2.5 rounded-lg transition">

                            <i class="fa-solid fa-rotate mr-2"></i>
                            Refresh

                        </button>

                    </div>

                </div>

                <!-- LOCATION STATUS -->

                <div class="flex flex-wrap items-center gap-2 mt-4">

                    <span class="text-xs text-slate-400">
                        <i class="fa-solid fa-location-dot text-red-500 mr-1"></i>
                        Your location:
                    </span>

                    <span id="currentCity" class="text-xs font-bold text-slate-700">
                        Detecting location...
                    </span>

                    <span id="locationStatus"
                        class="text-[10px] font-semibold bg-blue-50 text-blue-600 px-2 py-1 rounded-full">
                        Waiting for GPS
                    </span>

                </div>

            </div>


            <!-- MAP CONTENT -->

            <div class="relative">

                <div id="bloodBankMap"></div>

                <!-- MAP FLOATING TOP LEFT -->

                <div class="absolute top-4 left-4 z-[500] map-floating-card p-3 max-w-[220px]">

                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">
                        Search radius
                    </p>

                    <div class="flex items-center gap-2 flex-wrap">

                        <button class="map-filter" data-radius="5" onclick="setRadius(5)">
                            5 KM
                        </button>

                        <button class="map-filter active" data-radius="10" onclick="setRadius(10)">
                            10 KM
                        </button>

                        <button class="map-filter" data-radius="20" onclick="setRadius(20)">
                            20 KM
                        </button>

                    </div>

                </div>


                <!-- MAP LEGEND -->

                <div class="absolute bottom-5 left-4 z-[500] map-floating-card p-3">

                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">
                        Map Legend
                    </p>

                    <div class="space-y-2">

                        <div class="flex items-center gap-2 text-[11px] text-slate-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                            Your location
                        </div>

                        <div class="flex items-center gap-2 text-[11px] text-slate-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            Available
                        </div>

                        <div class="flex items-center gap-2 text-[11px] text-slate-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                            Limited stock
                        </div>

                        <div class="flex items-center gap-2 text-[11px] text-slate-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-slate-500"></span>
                            Unavailable / unknown
                        </div>

                    </div>

                </div>


                <!-- MAP COUNT CARD -->

                <div class="absolute top-4 right-4 z-[500] map-floating-card px-4 py-3">

                    <p class="text-[10px] font-bold text-slate-400 uppercase">
                        Nearby Banks
                    </p>

                    <div class="flex items-center gap-2 mt-1">

                        <span id="nearbyCount" class="text-2xl font-extrabold text-slate-900">
                            0
                        </span>

                        <span class="text-[10px] text-slate-500">
                            within radius
                        </span>

                    </div>

                </div>

            </div>


            <!-- MAP FOOTER -->

            <div class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                <p class="text-[11px] text-slate-400">
                    <i class="fa-solid fa-circle-info mr-1"></i>
                    Distances are calculated from your GPS location.
                </p>

                <p id="lastUpdated" class="text-[11px] text-slate-400">
                    Waiting for location...
                </p>

            </div>

        </section>


        <!-- ================================================= -->
        <!-- DASHBOARD STATISTICS -->
        <!-- ================================================= -->

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-7">

            <!-- REQUEST SUMMARY -->

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">

                <div class="flex items-center justify-between mb-5">

                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Request Summary
                    </span>

                    <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">
                        Active
                    </span>

                </div>

                <div class="grid grid-cols-3 gap-2 text-center">

                    <div>
                        <p class="text-2xl font-bold text-slate-800">
                            {{ $total }}
                        </p>

                        <p class="text-xs text-slate-500 mt-1">
                            Total
                        </p>
                    </div>

                    <div class="border-x border-slate-100">
                        <p class="text-2xl font-bold text-emerald-600">
                            {{ $fulfilled }}
                        </p>

                        <p class="text-xs text-slate-500 mt-1">
                            Fulfilled
                        </p>
                    </div>

                    <div>
                        <p class="text-2xl font-bold text-amber-500">
                            {{ $pending }}
                        </p>

                        <p class="text-xs text-slate-500 mt-1">
                            Pending
                        </p>
                    </div>

                </div>

            </div>


            <!-- HERO CARD -->

            <div class="bg-gradient-to-br from-red-600 to-red-700 rounded-xl shadow-sm p-6 text-white flex flex-col justify-between">

                <div class="flex items-start justify-between">

                    <div>

                        <p class="text-4xl font-bold tracking-tight">
                            {{ $fulfilled }}

                            <span class="text-lg font-normal text-red-100">
                                Units
                            </span>
                        </p>

                        <p class="text-sm text-red-100 mt-1">
                            Total Blood Requests Fulfilled
                        </p>

                    </div>

                    <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center">
                        <i class="fa-solid fa-droplet text-xl"></i>
                    </div>

                </div>

                <div class="mt-6 flex items-center justify-between">

                    <a href="{{ route('request-blood') }}"
                        class="bg-white text-red-600 hover:bg-red-50 text-xs font-semibold px-4 py-2.5 rounded-lg transition">

                        <i class="fa-solid fa-plus mr-1"></i>
                        New Blood Request

                    </a>

                    <span class="text-xs text-red-100">
                        Life Link
                    </span>

                </div>

            </div>


            <!-- FULFILLMENT -->

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">

                <div class="flex items-center justify-between mb-4">

                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Fulfillment Analysis
                    </span>

                    <span class="text-xs font-bold text-red-600">
                        {{ $rate }}%
                    </span>

                </div>

                <div class="flex items-center justify-center">

                    <div class="relative w-28 h-28 rounded-full flex items-center justify-center"
                        style="background: conic-gradient(#ef3d32 {{ $rate }}%, #f1f5f9 0)">

                        <div class="absolute inset-2 bg-white rounded-full flex items-center justify-center">

                            <div class="text-center">

                                <p class="text-xl font-extrabold text-slate-800">
                                    {{ $rate }}%
                                </p>

                                <p class="text-[9px] text-slate-400">
                                    Completed
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="text-center text-[11px] text-slate-400 mt-3">
                    Request fulfillment rate
                </div>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- NEARBY BLOOD BANK LIST -->
        <!-- ================================================= -->

        <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden mb-7">

            <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <div>

                    <h2 class="text-base font-bold text-slate-900">
                        Nearby Blood Banks
                    </h2>

                    <p class="text-xs text-slate-400 mt-1">
                        Select a blood bank to view its map location.
                    </p>

                </div>

                <span class="text-xs text-slate-500 bg-slate-100 px-3 py-2 rounded-lg">
                    <i class="fa-solid fa-map-location-dot mr-1 text-red-500"></i>
                    Location based results
                </span>

            </div>

            <div id="bankList" class="divide-y divide-slate-100">

                <div class="p-8 text-center text-slate-400 text-xs">
                    <i class="fa-solid fa-location-crosshairs text-2xl mb-3 block"></i>
                    Allow location access to find nearby blood banks.
                </div>

            </div>

        </section>


        <!-- ================================================= -->
        <!-- RECEIVER PROFILE -->
        <!-- ================================================= -->

        <section class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="h-24 bg-gradient-to-r from-red-600 to-rose-500"></div>

            <div class="px-6 pb-6">

                <div class="relative -mt-12 mb-4 flex justify-between items-end">

                    <div class="w-20 h-20 rounded-full border-4 border-white bg-red-50 text-red-600 flex items-center justify-center shadow-md text-2xl">

                        <i class="fa-solid fa-hospital-user"></i>

                    </div>

                    <span class="text-xs font-medium bg-slate-100 text-slate-600 px-3 py-1 rounded-full">
                        ID #{{ $profile->user_id ?? 'N/A' }}
                    </span>

                </div>

                <h2 class="text-lg font-bold text-slate-900">
                    {{ $profile->organization_name ?? $user->name ?? 'Receiver Account' }}
                </h2>

                <p class="text-xs text-slate-500 flex items-center gap-2 mt-1">
                    <i class="fa-solid fa-location-dot text-red-500"></i>
                    {{ $profile->address ?? 'Address not provided' }}
                </p>

                <div class="mt-5 pt-5 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-4">

                    <div>
                        <p class="text-xs text-slate-400 mb-1">
                            Contact Person
                        </p>

                        <p class="text-sm font-semibold text-slate-800">
                            {{ $user->name ?? 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-1">
                            Contact Method
                        </p>

                        <p class="text-sm font-semibold text-slate-800">
                            {{ $profile->preferred_contact_method ?? 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 mb-1">
                            Email Address
                        </p>

                        <p class="text-sm font-semibold text-slate-800 break-all">
                            {{ $user->email ?? 'N/A' }}
                        </p>
                    </div>

                </div>

            </div>

        </section>

    </main>

    <x-footer />


    <!-- ===================================================== -->
    <!-- LIVE MAP JAVASCRIPT -->
    <!-- ===================================================== -->

    <script>
        // Laravel data: only registered banks with valid coordinates.
        let bloodBanks = @json($mapBanks);

        // Optional API endpoint. Only active if the named Laravel route exists.
        const BANKS_API_URL = @json($nearbyApiUrl);

        let map;
        let userMarker;
        let radiusCircle;
        let bankMarkers = [];
        let userLocation = null;
        let searchRadius = 10;
        let userAccuracyCircle = null;

        const bankList = document.getElementById('bankList');


        // INITIALIZE MAP

        function initializeMap() {

            map = L.map('bloodBankMap', {
                zoomControl: false
            }).setView([27.7172, 85.3240], 12);

            L.control.zoom({
                position: 'bottomright'
            }).addTo(map);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Add existing blood bank markers.
            renderBloodBanks();

            // Automatically request location.
            locateUser();

        }


        // USER LOCATION ICON

        const userIcon = L.divIcon({
            className: '',
            html: '<div class="user-location-marker"></div>',
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        });


        // DISTANCE CALCULATION

        function calculateDistance(lat1, lon1, lat2, lon2) {

            const R = 6371;

            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;

            const a =
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) *
                Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);

            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }


        // LOCATE USER

        function locateUser() {

            if (!navigator.geolocation) {

                updateLocationStatus('GPS not supported', 'error');
                return;

            }

            updateLocationStatus('Requesting GPS...', 'loading');

            navigator.geolocation.getCurrentPosition(

                async function(position) {

                    userLocation = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude,
                        accuracy: position.coords.accuracy
                    };

                    const coordinates = [
                        userLocation.lat,
                        userLocation.lng
                    ];

                    // User marker.
                    if (userMarker) {
                        map.removeLayer(userMarker);
                    }

                    userMarker = L.marker(coordinates, {
                        icon: userIcon,
                        zIndexOffset: 1000
                    }).addTo(map);

                    userMarker.bindPopup(
                        '<strong>Your current location</strong><br>GPS accuracy: ' +
                        Math.round(userLocation.accuracy) + ' meters'
                    );

                    // Visible search radius.
                    if (radiusCircle) {
                        map.removeLayer(radiusCircle);
                    }

                    radiusCircle = L.circle(coordinates, {
                        radius: searchRadius * 1000,
                        color: '#38a9ed',
                        fillColor: '#38a9ed',
                        fillOpacity: 0.08,
                        weight: 2
                    }).addTo(map);

                    // GPS accuracy area.
                    if (userAccuracyCircle) {
                        map.removeLayer(userAccuracyCircle);
                    }

                    userAccuracyCircle = L.circle(coordinates, {
                        radius: userLocation.accuracy,
                        color: '#38a9ed',
                        fillOpacity: 0.04,
                        weight: 1,
                        dashArray: '4 6'
                    }).addTo(map);

                    map.setView(coordinates, 13);

                    updateLocationStatus('Location active', 'success');

                    document.getElementById('currentCity').textContent =
                        'Your current GPS position';

                    document.getElementById('lastUpdated').textContent =
                        'Location updated: ' + new Date().toLocaleTimeString();

                    // Get approximate city name using reverse geocoding.
                    try {

                        const response = await fetch(
                            'https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' +
                            userLocation.lat + '&lon=' + userLocation.lng
                        );

                        if (response.ok) {

                            const data = await response.json();

                            const address = data.address || {};

                            const city =
                                address.city ||
                                address.town ||
                                address.municipality ||
                                address.village ||
                                address.county ||
                                'Current location';

                            document.getElementById('currentCity').textContent =
                                city + ', ' + (address.state || 'Nepal');

                        }

                    } catch (error) {
                        console.log('City lookup unavailable.');
                    }

                    renderBloodBanks();

                    // If an API route exists, retrieve nearby database results.
                    if (BANKS_API_URL) {
                        await refreshBloodBanks();
                    }

                },

                function(error) {

                    let message = 'Unable to get location';

                    if (error.code === 1) {
                        message = 'Location permission denied';
                    }

                    if (error.code === 2) {
                        message = 'Location unavailable';
                    }

                    if (error.code === 3) {
                        message = 'Location request timed out';
                    }

                    updateLocationStatus(message, 'error');

                    document.getElementById('currentCity').textContent =
                        'Location permission required';

                },

                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 10000
                }

            );

        }


        // LOCATION STATUS

        function updateLocationStatus(message, type) {

            const element = document.getElementById('locationStatus');

            element.textContent = message;

            element.className = 'text-[10px] font-semibold px-2 py-1 rounded-full ';

            if (type === 'success') {
                element.className += 'bg-emerald-50 text-emerald-600';
            } else if (type === 'error') {
                element.className += 'bg-red-50 text-red-600';
            } else {
                element.className += 'bg-blue-50 text-blue-600';
            }

        }


        // MARKER ICON

        function getBankIcon(status) {

            status = String(status || 'unknown').toLowerCase();

            let markerClass = 'bank-unknown';
            let icon = 'fa-hospital';

            if (['available', 'active', 'in_stock'].includes(status)) {
                markerClass = 'bank-available';
                icon = 'fa-droplet';
            }

            if (['limited', 'low', 'limited_stock'].includes(status)) {
                markerClass = 'bank-limited';
                icon = 'fa-exclamation';
            }

            if (['unavailable', 'out_of_stock', 'inactive'].includes(status)) {
                markerClass = 'bank-unavailable';
                icon = 'fa-hospital';
            }

            return L.divIcon({

                className: '',

                html:
                    '<div class="bank-marker ' + markerClass + '">' +
                    '<i class="fa-solid ' + icon + '"></i>' +
                    '</div>',

                iconSize: [38, 38],
                iconAnchor: [19, 19]

            });

        }


        // STATUS LABEL

        function getStatusLabel(status) {

            status = String(status || 'unknown').toLowerCase();

            if (['available', 'active', 'in_stock'].includes(status)) {
                return 'Available';
            }

            if (['limited', 'low', 'limited_stock'].includes(status)) {
                return 'Limited Stock';
            }

            if (['unavailable', 'out_of_stock', 'inactive'].includes(status)) {
                return 'Unavailable';
            }

            return 'Not reported';

        }


        // RENDER BLOOD BANKS

        function renderBloodBanks() {

            bankMarkers.forEach(marker => map.removeLayer(marker));
            bankMarkers = [];

            const nearbyBanks = [];

            bloodBanks.forEach(bank => {

                const lat = Number(bank.lat);
                const lng = Number(bank.lng);

                if (!Number.isFinite(lat) || !Number.isFinite(lng) ||
                    Math.abs(lat) > 90 || Math.abs(lng) > 180) {
                    return;
                }

                let distance = null;

                if (userLocation) {

                    distance = calculateDistance(
                        userLocation.lat,
                        userLocation.lng,
                        lat,
                        lng
                    );

                    if (distance > searchRadius) {
                        return;
                    }

                }

                nearbyBanks.push({
                    ...bank,
                    lat,
                    lng,
                    distance
                });

                const marker = L.marker([lat, lng], {
                    icon: getBankIcon(bank.availability)
                }).addTo(map);

                const distanceText = distance !== null
                    ? distance.toFixed(1) + ' km away'
                    : 'Distance unavailable';

                const popup = `
                    <div style="min-width:190px">
                        <h3 style="font-weight:700;font-size:14px;color:#1e293b;margin-bottom:6px">
                            ${escapeHtml(bank.name)}
                        </h3>

                        <p style="font-size:11px;color:#64748b;margin-bottom:8px">
                            ${escapeHtml(bank.address || 'Address not provided')}
                        </p>

                        <p style="font-size:11px;font-weight:600;color:#334155;margin-bottom:8px">
                            <i class="fa-solid fa-location-dot" style="color:#ef3d32"></i>
                            ${distanceText}
                        </p>

                        <span style="font-size:11px;font-weight:700;color:#059669">
                            ${escapeHtml(getStatusLabel(bank.availability))}
                        </span>
                    </div>
                `;

                marker.bindPopup(popup);

                marker.on('click', function() {
                    highlightBank(bank.id);
                });

                bankMarkers.push(marker);

            });

            nearbyBanks.sort((a, b) => {
                return (a.distance ?? Infinity) - (b.distance ?? Infinity);
            });

            document.getElementById('nearbyCount').textContent =
                nearbyBanks.length;

            renderBankList(nearbyBanks);

        }


        // ESCAPE HTML

        function escapeHtml(value) {

            return String(value ?? '').replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });

        }


        // BANK LIST

        function renderBankList(banks) {

            if (!banks.length) {

                bankList.innerHTML = `
                    <div class="p-10 text-center">
                        <div class="w-14 h-14 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fa-solid fa-hospital text-slate-300 text-xl"></i>
                        </div>

                        <h3 class="text-sm font-bold text-slate-700">
                            No blood banks found nearby
                        </h3>

                        <p class="text-xs text-slate-400 mt-1">
                            Try increasing your search radius or check back later.
                        </p>
                    </div>
                `;

                return;

            }

            bankList.innerHTML = banks.map(bank => {

                const status = String(bank.availability || 'unknown').toLowerCase();

                let statusColor = 'bg-slate-100 text-slate-600';
                let dotColor = 'bg-slate-500';

                if (['available', 'active', 'in_stock'].includes(status)) {
                    statusColor = 'bg-emerald-50 text-emerald-700';
                    dotColor = 'bg-emerald-500';
                }

                if (['limited', 'low', 'limited_stock'].includes(status)) {
                    statusColor = 'bg-amber-50 text-amber-700';
                    dotColor = 'bg-amber-500';
                }

                if (['unavailable', 'out_of_stock', 'inactive'].includes(status)) {
                    statusColor = 'bg-red-50 text-red-600';
                    dotColor = 'bg-red-500';
                }

                const distance = bank.distance !== null
                    ? bank.distance.toFixed(1) + ' km'
                    : 'Distance unavailable';

                return `
                    <div class="bank-list-item p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
                         onclick="focusBank(${Number(bank.lat)}, ${Number(bank.lng)})">

                        <div class="flex items-start gap-3">

                            <div class="w-11 h-11 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-hospital"></i>
                            </div>

                            <div>

                                <h3 class="text-sm font-bold text-slate-800">
                                    ${escapeHtml(bank.name)}
                                </h3>

                                <p class="text-xs text-slate-400 mt-1">
                                    <i class="fa-solid fa-location-dot mr-1"></i>
                                    ${escapeHtml(bank.address || 'Address not provided')}
                                </p>

                                <p class="text-xs text-slate-500 mt-2">
                                    <i class="fa-solid fa-route mr-1 text-blue-500"></i>
                                    ${distance} from your location
                                </p>

                            </div>

                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-3">

                            <span class="text-[10px] font-bold px-3 py-1.5 rounded-full ${statusColor}">
                                <span class="status-dot ${dotColor} mr-1"></span>
                                ${escapeHtml(getStatusLabel(bank.availability))}
                            </span>

                            <button type="button"
                                onclick="event.stopPropagation();focusBank(${Number(bank.lat)},${Number(bank.lng)})"
                                class="text-xs font-bold text-red-600 hover:text-red-700">

                                View Map
                                <i class="fa-solid fa-arrow-right ml-1"></i>

                            </button>

                        </div>

                    </div>
                `;

            }).join('');

        }


        // FOCUS ON BANK

        function focusBank(lat, lng) {

            map.setView([lat, lng], 16);

            const marker = bankMarkers.find(m => {
                return m.getLatLng().lat === lat &&
                    m.getLatLng().lng === lng;
            });

            if (marker) {
                marker.openPopup();
            }

        }


        // HIGHLIGHT BANK

        function highlightBank(id) {
            console.log('Selected blood bank:', id);
        }


        // CHANGE RADIUS

        function setRadius(radius) {

            searchRadius = radius;

            document.querySelectorAll('.map-filter').forEach(button => {

                button.classList.toggle(
                    'active',
                    Number(button.dataset.radius) === radius
                );

            });

            if (radiusCircle) {
                radiusCircle.setRadius(radius * 1000);
            }

            renderBloodBanks();

        }


        // REFRESH DATABASE RESULTS

        async function refreshBloodBanks() {

            if (!BANKS_API_URL) {

                document.getElementById('lastUpdated').textContent =
                    'Showing currently loaded database records.';

                renderBloodBanks();

                return;

            }

            if (!userLocation) {
                return;
            }

            try {

                const url = new URL(BANKS_API_URL, window.location.origin);

                url.searchParams.set('lat', userLocation.lat);
                url.searchParams.set('lng', userLocation.lng);
                url.searchParams.set('radius', searchRadius);

                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Unable to retrieve blood banks.');
                }

                const data = await response.json();

                bloodBanks = Array.isArray(data)
                    ? data
                    : (data.bloodBanks || data.blood_banks || data.data || []);

                // Normalize the API result into the map's expected format.
                bloodBanks = bloodBanks.map(bank => ({
                    ...bank,
                    lat: bank.lat ?? bank.latitude,
                    lng: bank.lng ?? bank.longitude,
                    name: bank.name ?? bank.hospital_name ?? 'Blood Bank',
                    availability: bank.availability ?? bank.status ?? 'unknown'
                }));

                renderBloodBanks();

                document.getElementById('lastUpdated').textContent =
                    'Last refreshed: ' + new Date().toLocaleTimeString();

            } catch (error) {

                console.error(error);

                document.getElementById('lastUpdated').textContent =
                    'Refresh failed. Showing previously loaded results.';

            }

        }


        // INITIALIZE

        document.addEventListener('DOMContentLoaded', function() {

            initializeMap();

            // Refresh real database data every 30 seconds when API is configured.
            setInterval(function() {

                if (BANKS_API_URL && userLocation) {
                    refreshBloodBanks();
                }

            }, 30000);

            // Update user position when the device moves.
            if (navigator.geolocation) {

                navigator.geolocation.watchPosition(

                    function(position) {

                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;

                        if (!userLocation) {
                            return;
                        }

                        const moved = calculateDistance(
                            userLocation.lat,
                            userLocation.lng,
                            lat,
                            lng
                        );

                        if (moved > 0.05) {

                            userLocation.lat = lat;
                            userLocation.lng = lng;
                            userLocation.accuracy = position.coords.accuracy;

                            const coordinates = [lat, lng];

                            if (userMarker) {
                                userMarker.setLatLng(coordinates);
                            }

                            if (radiusCircle) {
                                radiusCircle.setLatLng(coordinates);
                            }

                            if (userAccuracyCircle) {
                                userAccuracyCircle.setLatLng(coordinates);
                                userAccuracyCircle.setRadius(position.coords.accuracy);
                            }

                            renderBloodBanks();

                            if (BANKS_API_URL) {
                                refreshBloodBanks();
                            }

                        }

                    },

                    function(error) {
                        console.log('Location watch:', error.message);
                    },

                    {
                        enableHighAccuracy: true,
                        maximumAge: 10000,
                        timeout: 20000
                    }

                );

            }

        });

    </script>

</body>
</html>
