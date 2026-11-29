@php
    $activeProfile = $profile ?? ($receiverProfile ?? ($receiver_profile ?? auth()->user()?->receiverProfile));
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Life Link - Receiver Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Montserrat:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>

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

        .leaflet-control-attribution {
            font-size: 10px !important;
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

        /* FACILITY MARKERS */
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

        .bank-unavailable,
        .bank-unknown {
            background: #64748b;
        }

        .hospital-marker {
            background: #2563eb;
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

        .map-filter:focus-visible,
        .map-action:focus-visible {
            outline: 3px solid rgba(239, 61, 50, .25);
            outline-offset: 2px;
        }

        .map-action {
            border: 0;
            border-radius: 9px;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            white-space: nowrap;
        }

        .map-action:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .map-action-primary {
            background: #ef3d32;
            color: white;
        }

        .map-action-primary:hover:not(:disabled) {
            background: #c92e25;
        }

        .map-action-muted {
            background: #f1f5f9;
            color: #475569;
        }

        .map-action-muted:hover:not(:disabled) {
            background: #e2e8f0;
        }

        .map-select {
            border: 1px solid #e2e8f0;
            padding: 9px 11px;
            border-radius: 9px;
            background: white;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            outline: none;
        }

        .map-select:focus {
            border-color: #ef3d32;
            box-shadow: 0 0 0 3px rgba(239, 61, 50, .08);
        }

        .bank-list-item {
            transition: .2s ease;
            cursor: pointer;
        }

        .bank-list-item:hover,
        .bank-list-item.selected {
            background: #fff7f6;
        }

        .bank-list-item.selected {
            box-shadow: inset 3px 0 #ef3d32;
        }

        #bankList {
            max-height: 520px;
            overflow-y: auto;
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

        .map-loading {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-size: 11px;
        }

        .map-spinner {
            width: 13px;
            height: 13px;
            border: 2px solid #fecaca;
            border-top-color: #ef3d32;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media(max-width: 768px) {
            #bloodBankMap {
                height: 430px;
            }

            .map-floating-card {
                border-radius: 12px;
            }

            .map-floating-card.legend-card {
                bottom: 12px;
                left: 10px;
                padding: 9px;
            }

            .map-floating-card.radius-card {
                top: 10px;
                left: 10px;
                padding: 9px;
            }

            .map-floating-card.count-card {
                top: 10px;
                right: 10px;
                padding: 9px 11px;
            }
        }

        @media(max-width: 420px) {
            #bloodBankMap {
                height: 390px;
            }

            .map-filter {
                padding: 7px 9px;
                font-size: 10px;
            }
        }
    </style>
</head>

<body class="text-slate-800 antialiased">

    <x-header />

    @php
        $total = max(0, (int) data_get($profile ?? null, 'total_requests', 0));
        $fulfilled = max(0, (int) data_get($profile ?? null, 'total_fulfilled', 0));
        $pending = max(0, $total - $fulfilled);
        $rate = $total > 0 ? min(100, round(($fulfilled / $total) * 100, 1)) : 0;
        $user = $user ?? auth()->user();

        /*
         * Database locations are shown immediately. The map also searches
         * OpenStreetMap for mapped blood banks and hospitals when requested.
         */
        $mapBanks = collect($bloodBanks ?? [])
            ->map(function ($bank) {
                $groups = data_get($bank, 'blood_groups', []);
                if (is_string($groups)) {
                    $decoded = json_decode($groups, true);
                    $groups = is_array($decoded) ? $decoded : [];
                } elseif ($groups instanceof \Illuminate\Support\Collection) {
                    $groups = $groups->values()->all();
                } elseif (!is_array($groups)) {
                    $groups = [];
                }

                return [
                    'id' => (string) data_get($bank, 'id', uniqid('bank_', false)),
                    'name' => data_get($bank, 'hospital_name') ?: data_get($bank, 'name', 'Blood Bank'),
                    'lat' => data_get($bank, 'latitude'),
                    'lng' => data_get($bank, 'longitude'),
                    'address' => data_get($bank, 'address', ''),
                    'availability' => data_get($bank, 'availability', 'unknown'),
                    'phone' => data_get($bank, 'phone', ''),
                    'blood_groups' => $groups,
                    'type' => 'blood',
                    'source' => 'Life Link',
                ];
            })
            ->filter(function ($bank) {
                return is_numeric($bank['lat']) &&
                    is_numeric($bank['lng']) &&
                    abs((float) $bank['lat']) <= 90 &&
                    abs((float) $bank['lng']) <= 180;
            })
            ->values();

        $nearbyApiUrl = \Illuminate\Support\Facades\Route::has('receiver.blood-banks.nearby')
            ? route('receiver.blood-banks.nearby')
            : null;
    @endphp

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-7 gap-4">
            <div>
                <div class="flex items-center gap-3 flex-wrap">
                    <h1 class="text-2xl font-bold text-slate-900">Receiver Dashboard</h1>
                    <span class="text-sm text-slate-400 font-medium">Control panel</span>
                </div>
                <p class="text-sm text-slate-500 mt-1">Manage blood requests and find nearby blood banks.</p>
            </div>

            <div class="flex items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-red-600">
                    <i class="fa-solid fa-house mr-1"></i> Home
                </a>
                <span>/</span>
                <span class="text-slate-800 font-medium">My Dashboard</span>
            </div>
        </div>

        <!-- LIVE BLOOD BANK TRACKING MAP -->
        <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-7">

            <!-- MAP HEADER -->
            <div class="p-5 sm:p-6 border-b border-slate-100">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1 flex-wrap">
                            <h2 class="text-lg font-bold text-slate-900">Nearby Blood Banks &amp; Hospitals</h2>
                            <span
                                class="flex items-center gap-1.5 text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">
                                <span class="live-dot"></span> MAP SEARCH
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Explore mapped blood banks and hospitals near your location.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="locateUserButton" class="map-action map-action-primary">
                            <i class="fa-solid fa-location-crosshairs mr-2"></i> My Location
                        </button>
                        <button type="button" id="searchAreaButton" class="map-action map-action-muted">
                            <i class="fa-solid fa-magnifying-glass-location mr-2"></i> Search This Area
                        </button>
                        <button type="button" id="refreshBanksButton" class="map-action map-action-muted">
                            <i class="fa-solid fa-rotate mr-2"></i> Refresh
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 mt-4">
                    <span class="text-xs text-slate-400">
                        <i class="fa-solid fa-location-dot text-red-500 mr-1"></i> Map center:
                    </span>
                    <span id="currentCity" class="text-xs font-bold text-slate-700">Kathmandu view (GPS not set)</span>
                    <span id="locationStatus"
                        class="text-[10px] font-semibold bg-blue-50 text-blue-600 px-2 py-1 rounded-full">Waiting for
                        GPS</span>
                    <span id="mapLoadingStatus" class="map-loading" style="display:none">
                        <span class="map-spinner"></span> Searching facilities...
                    </span>
                </div>
            </div>

            <!-- MAP CONTENT -->
            <div class="relative">
                <div id="bloodBankMap" aria-label="Map showing nearby blood banks and hospitals"></div>

                <!-- SEARCH RADIUS -->
                <div class="absolute top-4 left-4 z-[500] map-floating-card radius-card p-3 max-w-[220px]">
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-2">Search radius</p>
                    <div class="flex items-center gap-2 flex-wrap">
                        <button type="button" class="map-filter" data-radius="5">5 KM</button>
                        <button type="button" class="map-filter active" data-radius="10">10 KM</button>
                        <button type="button" class="map-filter" data-radius="20">20 KM</button>
                    </div>
                    <div class="mt-2">
                        <select id="facilityFilter" class="map-select w-full" aria-label="Filter facility type">
                            <option value="all">All facilities</option>
                            <option value="blood">Blood banks</option>
                            <option value="hospital">Hospitals</option>
                        </select>
                    </div>
                </div>

                <!-- MAP LEGEND -->
                <div class="absolute bottom-5 left-4 z-[500] map-floating-card legend-card p-3">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Map Legend</p>
                    <div class="space-y-2">
                        <div class="flex items-center gap-2 text-[11px] text-slate-600"><span
                                class="w-2.5 h-2.5 rounded-full bg-blue-500"></span> Your location</div>
                        <div class="flex items-center gap-2 text-[11px] text-slate-600"><span
                                class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Reported available</div>
                        <div class="flex items-center gap-2 text-[11px] text-slate-600"><span
                                class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Limited stock</div>
                        <div class="flex items-center gap-2 text-[11px] text-slate-600"><span
                                class="w-2.5 h-2.5 rounded-full bg-slate-500"></span> Unknown / unavailable</div>
                        <div class="flex items-center gap-2 text-[11px] text-slate-600"><span
                                class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span> Hospital</div>
                    </div>
                </div>

                <!-- MAP COUNT -->
                <div class="absolute top-4 right-4 z-[500] map-floating-card count-card px-4 py-3">
                    <p class="text-[10px] font-bold text-slate-400 uppercase">Nearby Facilities</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span id="nearbyCount"
                            class="text-2xl font-extrabold text-slate-900">{{ $mapBanks->count() }}</span>
                        <span class="text-[10px] text-slate-500">in this radius</span>
                    </div>
                </div>
            </div>

            <!-- MAP FOOTER -->
            <div
                class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <p class="text-[11px] text-slate-400">
                    <i class="fa-solid fa-circle-info mr-1"></i>
                    Distances are measured from the GPS location or searched map center.
                </p>
                <p id="lastUpdated" class="text-[11px] text-slate-400">Showing saved locations. Search an area for
                    more results.</p>
            </div>
        </section>

        <!-- DASHBOARD STATISTICS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-7">

            <!-- REQUEST SUMMARY -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Request Summary</span>
                    <span
                        class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">Active</span>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div>
                        <p class="text-2xl font-bold text-slate-800">{{ data_get($activeProfile, 'total_requests', $total ?? 0) }}</p>
                        <p class="text-xs text-slate-500 mt-1">Total</p>
                    </div>
                    <div class="border-x border-slate-100">
                        <p class="text-2xl font-bold text-emerald-600">{{ data_get($activeProfile, 'total_fulfilled', $total ?? 0) }}</p>
                        <p class="text-xs text-slate-500 mt-1">Fulfilled</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-amber-500">{{ $pending }}</p>
                        <p class="text-xs text-slate-500 mt-1">Pending</p>
                    </div>
                </div>
            </div>

            <!-- HERO CARD -->
            <div
                class="bg-gradient-to-br from-red-600 to-red-700 rounded-xl shadow-sm p-6 text-white flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-4xl font-bold tracking-tight">
                            {{ data_get($activeProfile, 'total_fulfilled', $fulfilled ?? 0) }}
                            <span class="text-lg font-normal text-red-100">Units</span>
                        </p>
                        <p class="text-sm text-red-100 mt-1">Total Blood Requests Fulfilled</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center"><i
                            class="fa-solid fa-droplet text-xl"></i></div>
                </div>
                <div class="mt-6 flex items-center justify-between gap-2">
                    <a href="{{ route('request-blood') }}"
                        class="bg-white text-red-600 hover:bg-red-50 text-xs font-semibold px-4 py-2.5 rounded-lg transition">
                        <i class="fa-solid fa-plus mr-1"></i> New Blood Request
                    </a>
                    <span class="text-xs text-red-100">Life Link</span>
                </div>
            </div>

            <!-- FULFILLMENT -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Fulfillment Analysis</span>
                    <span class="text-xs font-bold text-red-600">{{ $rate }}%</span>
                </div>
                <div class="flex items-center justify-center">
                    <div class="relative w-28 h-28 rounded-full flex items-center justify-center"
                        style="background: conic-gradient(#ef3d32 {{ $rate }}%, #f1f5f9 0)">
                        <div class="absolute inset-2 bg-white rounded-full flex items-center justify-center">
                            <div class="text-center">
                                <p class="text-xl font-extrabold text-slate-800">{{ $rate }}%</p>
                                <p class="text-[9px] text-slate-400">Completed</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center text-[11px] text-slate-400 mt-3">Request fulfillment rate</div>
            </div>
        </div>

        <!-- NEARBY FACILITY LIST -->
        <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden mb-7">
            <div
                class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Nearby Blood Banks &amp; Hospitals</h2>
                    <p class="text-xs text-slate-400 mt-1">Select a facility to focus it on the map and view its
                        details.</p>
                </div>
                <span class="text-xs text-slate-500 bg-slate-100 px-3 py-2 rounded-lg">
                    <i class="fa-solid fa-map-location-dot mr-1 text-red-500"></i> Location-based results
                </span>
            </div>

            <div id="bankList" class="divide-y divide-slate-100">
                @if ($mapBanks->isEmpty())
                    <div class="p-8 text-center text-slate-400 text-xs">
                        <i class="fa-solid fa-location-crosshairs text-2xl mb-3 block"></i>
                        Use My Location or Search This Area to find nearby facilities.
                    </div>
                @else
                    @foreach ($mapBanks as $bank)
                        <div class="p-5 text-xs text-slate-500">{{ $bank['name'] }} — saved location loaded. Search an
                            area to calculate distances.</div>
                    @endforeach
                @endif
            </div>
        </section>

        <!-- RECEIVER PROFILE -->
        <section class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="h-24 bg-gradient-to-r from-red-600 to-rose-500"></div>
            <div class="px-6 pb-6">
                <div class="relative -mt-12 mb-4 flex justify-between items-end">
                    <div
                        class="w-20 h-20 rounded-full border-4 border-white bg-red-50 text-red-600 flex items-center justify-center shadow-md text-2xl">
                        <i class="fa-solid fa-hospital-user"></i>
                    </div>
                    <span class="text-xs font-medium bg-slate-100 text-slate-600 px-3 py-1 rounded-full">
                        ID #{{ data_get($profile ?? null, 'user_id') ??
                            (data_get($receiverProfile ?? null, 'user_id') ??
                                (data_get($receiver_profile ?? null, 'user_id') ??
                                    (auth()->user()?->receiverProfile?->user_id ?? (auth()->id() ?? 'N/A')))) }}
                    </span>
                </div>

                <h2 class="text-lg font-bold text-slate-900">
                    {{ data_get($profile ?? null, 'organization_name') ?: data_get($user ?? null, 'name', 'Receiver Account') }}
                </h2>
                <p class="text-xs text-slate-500 flex items-center gap-2 mt-1">
                    <i class="fa-solid fa-location-dot text-red-500"></i>
                    {{ auth()->user()?->receiverProfile?->address ?? 'Address not provided' }}

                </p>

                <div class="mt-5 pt-5 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Contact Person</p>
                        <p class="text-sm font-semibold text-slate-800">{{ data_get($user ?? null, 'name', 'N/A') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Contact Method</p>
                        <p class="text-sm font-semibold text-slate-800">
                            {{ ucfirst(data_get($activeProfile, 'preferred_contact_method', 'N/A')) }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 mb-1">Email Address</p>
                        <p class="text-sm font-semibold text-slate-800 break-all">
                            {{ data_get($user ?? null, 'email', 'N/A') }}</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <x-footer />

    <script>
        (function() {
            'use strict';

            const INITIAL_BANKS = @json($mapBanks);
            const BANKS_API_URL = @json($nearbyApiUrl);

            const DEFAULT_CENTER = [27.7172,
                85.3240
            ]; // Kathmandu fallback; this is not treated as the user's GPS location.
            const OVERPASS_ENDPOINTS = [
                'https://overpass-api.de/api/interpreter',
                'https://overpass.kumi.systems/api/interpreter'
            ];

            let map = null;
            let userMarker = null;
            let userAccuracyCircle = null;
            let searchCircle = null;
            let userLocation = null;
            let searchCenter = null;
            let searchRadius = 10;
            let selectedPlaceId = null;
            let currentSearchController = null;
            let searchSequence = 0;
            let isSearching = false;

            const places = new Map();
            const markerById = new Map();
            let markerLayer = null;

            const elements = {
                map: document.getElementById('bloodBankMap'),
                bankList: document.getElementById('bankList'),
                nearbyCount: document.getElementById('nearbyCount'),
                currentCity: document.getElementById('currentCity'),
                locationStatus: document.getElementById('locationStatus'),
                mapLoadingStatus: document.getElementById('mapLoadingStatus'),
                lastUpdated: document.getElementById('lastUpdated'),
                locateButton: document.getElementById('locateUserButton'),
                searchAreaButton: document.getElementById('searchAreaButton'),
                refreshButton: document.getElementById('refreshBanksButton'),
                facilityFilter: document.getElementById('facilityFilter')
            };

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, function(character) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    } [character];
                });
            }

            function validCoordinates(lat, lng) {
                return Number.isFinite(lat) && Number.isFinite(lng) &&
                    Math.abs(lat) <= 90 && Math.abs(lng) <= 180;
            }

            function normalizePlace(raw, source = 'OpenStreetMap') {
                const lat = Number(raw.lat ?? raw.latitude);
                const lng = Number(raw.lng ?? raw.lon ?? raw.longitude);
                if (!validCoordinates(lat, lng)) return null;

                const rawId = raw.id ?? `${lat.toFixed(6)}:${lng.toFixed(6)}`;
                const isHospital = String(raw.type || '').toLowerCase() === 'hospital';

                return {
                    id: String(raw.idPrefix ? `${raw.idPrefix}:${rawId}` : rawId),
                    name: raw.name || raw.hospital_name || (isHospital ? 'Hospital' : 'Blood bank'),
                    lat,
                    lng,
                    address: raw.address || '',
                    phone: raw.phone || '',
                    availability: raw.availability || raw.status || 'unknown',
                    blood_groups: Array.isArray(raw.blood_groups) ? raw.blood_groups : [],
                    type: isHospital ? 'hospital' : 'blood',
                    source: raw.source || source
                };
            }

            function addPlace(raw, source, idPrefix) {
                const place = normalizePlace({
                    ...raw,
                    idPrefix,
                    source
                }, source);
                if (!place) return;
                places.set(place.id, place);
            }

            function loadInitialPlaces() {
                INITIAL_BANKS.forEach(bank => {
                    addPlace(bank, 'Life Link database', 'db');
                });
            }

            function distanceKm(a, b) {
                const toRadians = degree => degree * Math.PI / 180;
                const earthRadiusKm = 6371;
                const dLat = toRadians(b.lat - a.lat);
                const dLng = toRadians(b.lng - a.lng);
                const lat1 = toRadians(a.lat);
                const lat2 = toRadians(b.lat);
                const value = Math.sin(dLat / 2) ** 2 +
                    Math.cos(lat1) * Math.cos(lat2) * Math.sin(dLng / 2) ** 2;
                return earthRadiusKm * 2 * Math.atan2(Math.sqrt(value), Math.sqrt(1 - value));
            }

            function formatDistance(km) {
                if (!Number.isFinite(km)) return 'Distance unavailable';
                return km < 1 ? `${Math.round(km * 1000)} m away` : `${km.toFixed(1)} km away`;
            }

            function getReferencePoint() {
                if (searchCenter) return searchCenter;
                if (userLocation) return userLocation;
                return null;
            }

            function getStatus(status) {
                const value = String(status || 'unknown').toLowerCase();
                if (['available', 'active', 'in_stock', 'yes'].includes(value)) {
                    return {
                        label: 'Reported available',
                        className: 'bank-available',
                        badge: 'bg-emerald-50 text-emerald-700',
                        dot: 'bg-emerald-500'
                    };
                }
                if (['limited', 'low', 'limited_stock'].includes(value)) {
                    return {
                        label: 'Limited stock',
                        className: 'bank-limited',
                        badge: 'bg-amber-50 text-amber-700',
                        dot: 'bg-amber-500'
                    };
                }
                if (['unavailable', 'out_of_stock', 'inactive', 'closed', 'no'].includes(value)) {
                    return {
                        label: 'Reported unavailable',
                        className: 'bank-unavailable',
                        badge: 'bg-slate-100 text-slate-600',
                        dot: 'bg-slate-500'
                    };
                }
                return {
                    label: 'Availability not reported',
                    className: 'bank-unknown',
                    badge: 'bg-slate-100 text-slate-600',
                    dot: 'bg-slate-500'
                };
            }

            function makeFacilityIcon(place) {
                const status = getStatus(place.availability);
                const isHospital = place.type === 'hospital';
                const extraClass = isHospital ? 'hospital-marker' : status.className;
                const iconClass = isHospital ? 'fa-hospital' : 'fa-droplet';

                return L.divIcon({
                    className: '',
                    html: `<div class="bank-marker ${extraClass}"><i class="fa-solid ${iconClass}"></i></div>`,
                    iconSize: [38, 38],
                    iconAnchor: [19, 19],
                    popupAnchor: [0, -18]
                });
            }

            function popupHtml(place) {
                const status = getStatus(place.availability);
                const destination = `${place.lat},${place.lng}`;
                const origin = userLocation ? `&origin=${userLocation.lat},${userLocation.lng}` : '';
                const directionsUrl =
                    `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(destination)}${origin}&travelmode=driving`;
                const phoneLink = place.phone ?
                    `<a href="tel:${escapeHtml(place.phone)}" style="color:#dc2626;font-weight:700;display:inline-block;margin-top:7px">Call facility</a><br>` :
                    '';

                return `<div style="min-width:190px;max-width:250px">
                <div style="font-size:10px;font-weight:800;color:${place.type === 'hospital' ? '#2563eb' : '#dc2626'};text-transform:uppercase;margin-bottom:4px">${place.type === 'hospital' ? 'Hospital' : 'Blood bank'}</div>
                <strong style="font-size:14px;color:#1e293b">${escapeHtml(place.name)}</strong>
                <p style="font-size:11px;color:#64748b;margin:6px 0">${escapeHtml(place.address || 'Address not listed')}</p>
                <p style="font-size:11px;font-weight:700;color:#475569;margin:5px 0">${status.label}</p>
                ${phoneLink}
                <a href="${directionsUrl}" target="_blank" rel="noopener noreferrer" style="color:#dc2626;font-size:11px;font-weight:800">Get directions <span aria-hidden="true">→</span></a>
                <p style="font-size:9px;color:#94a3b8;margin-top:7px">Source: ${escapeHtml(place.source)}</p>
            </div>`;
            }

            function getVisiblePlaces() {
                const reference = getReferencePoint();
                const selectedType = elements.facilityFilter.value;
                const radius = searchRadius;
                const visible = [];

                places.forEach(place => {
                    if (selectedType !== 'all' && place.type !== selectedType) return;

                    const distance = reference ? distanceKm(reference, place) : null;
                    if (reference && distance > radius) return;

                    visible.push({
                        ...place,
                        distance
                    });
                });

                visible.sort((a, b) => {
                    if (a.distance === null) return 1;
                    if (b.distance === null) return -1;
                    return a.distance - b.distance;
                });

                return visible;
            }

            function renderMapAndList() {
                if (!map) return;

                markerLayer.clearLayers();
                markerById.clear();

                const visible = getVisiblePlaces();

                visible.forEach(place => {
                    const marker = L.marker([place.lat, place.lng], {
                        icon: makeFacilityIcon(place)
                    }).bindPopup(popupHtml(place));

                    marker.on('click', () => selectPlace(place.id, false));
                    marker.addTo(markerLayer);
                    markerById.set(place.id, marker);
                });

                elements.nearbyCount.textContent = String(visible.length);
                renderBankList(visible);
            }

            function renderBankList(visible) {
                if (!visible.length) {
                    elements.bankList.innerHTML = `
                    <div class="p-10 text-center">
                        <div class="w-14 h-14 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fa-solid fa-hospital text-slate-300 text-xl"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-700">No facilities found in this area</h3>
                        <p class="text-xs text-slate-400 mt-1">Try a larger radius, another map area, or use My Location.</p>
                    </div>`;
                    return;
                }

                elements.bankList.innerHTML = visible.map(place => {
                    const status = getStatus(place.availability);
                    const typeLabel = place.type === 'hospital' ? 'Hospital' : 'Blood bank';
                    const distanceLabel = place.distance === null ? 'Set GPS to calculate distance' :
                        formatDistance(place.distance);
                    const selected = selectedPlaceId === place.id ? 'selected' : '';

                    return `<article class="bank-list-item ${selected} p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
                    data-place-id="${escapeHtml(place.id)}" tabindex="0" role="button" aria-label="Show ${escapeHtml(place.name)} on map">
                    <div class="flex items-start gap-3 min-w-0">
                        <div class="w-11 h-11 rounded-xl ${place.type === 'hospital' ? 'bg-blue-50 text-blue-600' : 'bg-red-50 text-red-600'} flex items-center justify-center shrink-0">
                            <i class="fa-solid ${place.type === 'hospital' ? 'fa-hospital' : 'fa-droplet'}"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="text-sm font-bold text-slate-800">${escapeHtml(place.name)}</h3>
                                <span class="text-[9px] uppercase tracking-wide font-bold text-slate-400">${typeLabel}</span>
                            </div>
                            <p class="text-xs text-slate-400 mt-1 break-words"><i class="fa-solid fa-location-dot mr-1"></i>${escapeHtml(place.address || 'Address not provided')}</p>
                            <p class="text-xs text-slate-500 mt-2"><i class="fa-solid fa-route mr-1 text-blue-500"></i>${distanceLabel}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0">
                        <span class="text-[10px] font-bold px-3 py-1.5 rounded-full ${status.badge}"><span class="status-dot ${status.dot} mr-1"></span>${status.label}</span>
                        <span class="text-xs font-bold text-red-600">View map <i class="fa-solid fa-arrow-right ml-1"></i></span>
                    </div>
                </article>`;
                }).join('');

                elements.bankList.querySelectorAll('[data-place-id]').forEach(card => {
                    const activate = () => selectPlace(card.dataset.placeId, true);
                    card.addEventListener('click', activate);
                    card.addEventListener('keydown', event => {
                        if (event.key === 'Enter' || event.key === ' ') {
                            event.preventDefault();
                            activate();
                        }
                    });
                });
            }

            function selectPlace(id, moveMap) {
                const place = places.get(String(id));
                if (!place) return;

                selectedPlaceId = place.id;
                renderBankList(getVisiblePlaces());

                if (moveMap) {
                    map.flyTo([place.lat, place.lng], Math.max(map.getZoom(), 15), {
                        duration: 0.6
                    });
                }

                const marker = markerById.get(place.id);
                if (marker) marker.openPopup();
            }

            function updateStatus(message, type = 'info') {
                elements.locationStatus.textContent = message;
                const styles = {
                    success: 'bg-emerald-50 text-emerald-600',
                    error: 'bg-red-50 text-red-600',
                    info: 'bg-blue-50 text-blue-600'
                };
                elements.locationStatus.className =
                    `text-[10px] font-semibold px-2 py-1 rounded-full ${styles[type] || styles.info}`;
            }

            function setSearching(active) {
                isSearching = active;
                elements.mapLoadingStatus.style.display = active ? 'inline-flex' : 'none';
                elements.searchAreaButton.disabled = active;
                elements.refreshButton.disabled = active;
                elements.searchAreaButton.innerHTML = active ?
                    '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Searching...' :
                    '<i class="fa-solid fa-magnifying-glass-location mr-2"></i> Search This Area';
            }

            function updateSearchCircle(center) {
                if (!center) return;
                if (!searchCircle) {
                    searchCircle = L.circle([center.lat, center.lng], {
                        radius: searchRadius * 1000,
                        color: '#38a9ed',
                        fillColor: '#38a9ed',
                        fillOpacity: 0.06,
                        weight: 2,
                        dashArray: '5 6'
                    }).addTo(map);
                } else {
                    searchCircle.setLatLng([center.lat, center.lng]);
                    searchCircle.setRadius(searchRadius * 1000);
                }
            }

            function buildOverpassQuery(center) {
                const radiusMeters = Math.round(searchRadius * 1000);
                const lat = Number(center.lat).toFixed(6);
                const lng = Number(center.lng).toFixed(6);

                return `[out:json][timeout:25];
                (
                    nwr(around:${radiusMeters},${lat},${lng})["amenity"="blood_bank"];
                    nwr(around:${radiusMeters},${lat},${lng})["healthcare"="blood_bank"];
                    nwr(around:${radiusMeters},${lat},${lng})["healthcare"="blood_donation"];
                    nwr(around:${radiusMeters},${lat},${lng})["blood_bank"="yes"];
                    nwr(around:${radiusMeters},${lat},${lng})["amenity"="hospital"];
                    nwr(around:${radiusMeters},${lat},${lng})["healthcare"="hospital"];
                );
                out center tags;`;
            }

            async function queryOverpass(endpoint, query, signal) {
                const response = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                        'Accept': 'application/json'
                    },
                    body: 'data=' + encodeURIComponent(query),
                    signal
                });

                if (!response.ok) {
                    throw new Error(`Map data service returned HTTP ${response.status}`);
                }

                return response.json();
            }

            async function fetchOverpass(query, signal) {
                let lastError = null;

                for (const endpoint of OVERPASS_ENDPOINTS) {
                    if (signal.aborted) throw new DOMException('Search cancelled', 'AbortError');

                    try {
                        return await queryOverpass(endpoint, query, signal);
                    } catch (error) {
                        if (signal.aborted) throw error;
                        lastError = error;
                    }
                }

                throw lastError || new Error('No map data service responded.');
            }

            function addOverpassResults(data) {
                // Replace only the previous OpenStreetMap search results; keep Laravel locations.
                for (const [id, place] of places.entries()) {
                    if (place.source === 'OpenStreetMap') places.delete(id);
                }

                (data.elements || []).forEach(element => {
                    const tags = element.tags || {};
                    const isBloodBank = tags.amenity === 'blood_bank' ||
                        tags.healthcare === 'blood_bank' ||
                        tags.healthcare === 'blood_donation' ||
                        tags.blood_bank === 'yes';
                    const isHospital = tags.amenity === 'hospital' || tags.healthcare === 'hospital';

                    if (!isBloodBank && !isHospital) return;

                    const lat = element.lat ?? (element.center ? element.center.lat : null);
                    const lng = element.lon ?? (element.center ? element.center.lon : null);
                    const street = [tags['addr:housenumber'], tags['addr:street']].filter(Boolean).join(' ');
                    const locality = [tags['addr:suburb'], tags['addr:city'], tags['addr:state']].filter(
                        Boolean).join(', ');
                    const address = [street, locality].filter(Boolean).join(', ');

                    addPlace({
                        id: `osm-${element.type}-${element.id}`,
                        name: tags.name || tags['name:en'] || (isBloodBank ? 'Mapped blood bank' :
                            'Mapped hospital'),
                        lat,
                        lng,
                        address,
                        phone: tags.phone || tags['contact:phone'] || '',
                        availability: 'unknown',
                        blood_groups: [],
                        type: isBloodBank ? 'blood' : 'hospital'
                    }, 'OpenStreetMap');
                });
            }

            async function fetchOptionalLaravelResults(center, signal) {
                if (!BANKS_API_URL) return;

                const url = new URL(BANKS_API_URL, window.location.origin);
                url.searchParams.set('lat', center.lat);
                url.searchParams.set('lng', center.lng);
                url.searchParams.set('radius', searchRadius);

                const response = await fetch(url.toString(), {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal
                });

                if (!response.ok) throw new Error(`Your nearby data route returned HTTP ${response.status}`);

                const payload = await response.json();
                const rows = Array.isArray(payload) ?
                    payload :
                    (payload.bloodBanks || payload.blood_banks || payload.data || []);

                if (!Array.isArray(rows)) return;

                for (const [id, place] of places.entries()) {
                    if (place.source === 'Laravel nearby API') places.delete(id);
                }

                rows.forEach((bank, index) => {
                    addPlace({
                        ...bank,
                        id: bank.id ?? `nearby-${index}`,
                        name: bank.name || bank.hospital_name || 'Blood bank',
                        lat: bank.lat ?? bank.latitude,
                        lng: bank.lng ?? bank.longitude,
                        availability: bank.availability ?? bank.status ?? 'unknown',
                        type: bank.type === 'hospital' ? 'hospital' : 'blood'
                    }, 'Laravel nearby API', 'api');
                });
            }

            async function searchFacilities(center, moveCircle = true) {
                if (!center || !validCoordinates(Number(center.lat), Number(center.lng))) return;

                // Cancel an older request so a slower response cannot overwrite a newer search.
                if (currentSearchController) currentSearchController.abort();
                currentSearchController = new AbortController();
                const controller = currentSearchController;
                const thisSearch = ++searchSequence;

                searchCenter = {
                    lat: Number(center.lat),
                    lng: Number(center.lng)
                };
                if (moveCircle) updateSearchCircle(searchCenter);
                setSearching(true);
                elements.lastUpdated.textContent = 'Searching OpenStreetMap for mapped facilities...';

                const query = buildOverpassQuery(searchCenter);

                try {
                    const osmData = await fetchOverpass(query, controller.signal);
                    if (thisSearch !== searchSequence) return;
                    addOverpassResults(osmData);

                    // If the project already has this optional route, merge its results too.
                    try {
                        await fetchOptionalLaravelResults(searchCenter, controller.signal);
                    } catch (apiError) {
                        if (apiError.name === 'AbortError') throw apiError;
                        console.warn('Optional Laravel nearby route could not be loaded:', apiError);
                    }

                    if (thisSearch !== searchSequence) return;
                    renderMapAndList();

                    const count = getVisiblePlaces().length;
                    elements.lastUpdated.textContent =
                        `Search completed at ${new Date().toLocaleTimeString()} · ${count} matching facilities`;
                    elements.currentCity.textContent = userLocation ?
                        'Around your GPS location' :
                        `Map area: ${searchCenter.lat.toFixed(4)}, ${searchCenter.lng.toFixed(4)}`;

                    updateStatus('Map search complete', 'success');
                } catch (error) {
                    if (error.name === 'AbortError') return;

                    console.error('Nearby facility search failed:', error);
                    renderMapAndList();
                    elements.lastUpdated.textContent =
                        'Live search could not connect. Showing saved locations instead.';
                    updateStatus('Live search unavailable', 'error');
                } finally {
                    if (thisSearch === searchSequence) setSearching(false);
                }
            }

            function searchMapArea() {
                const center = map.getCenter();
                searchFacilities({
                    lat: center.lat,
                    lng: center.lng
                });
            }

            function refreshBloodBanks() {
                // Refresh around the current visible map center, not a stale GPS coordinate.
                searchMapArea();
            }

            function locateUser() {
                if (!navigator.geolocation) {
                    updateStatus('GPS not supported by browser', 'error');
                    elements.currentCity.textContent = 'GPS is not available in this browser';
                    return;
                }

                updateStatus('Requesting GPS permission...', 'info');
                elements.locateButton.disabled = true;

                navigator.geolocation.getCurrentPosition(position => {
                    userLocation = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude,
                        accuracy: Number(position.coords.accuracy) || 0
                    };

                    const latLng = [userLocation.lat, userLocation.lng];
                    const userIcon = L.divIcon({
                        className: '',
                        html: '<div class="user-location-marker"></div>',
                        iconSize: [20, 20],
                        iconAnchor: [10, 10]
                    });

                    if (!userMarker) {
                        userMarker = L.marker(latLng, {
                            icon: userIcon,
                            zIndexOffset: 1000
                        }).addTo(map);
                    } else {
                        userMarker.setLatLng(latLng);
                    }

                    userMarker.bindPopup(
                        `<strong>Your current location</strong><br><span style="font-size:11px;color:#64748b">GPS accuracy: approximately ${Math.round(userLocation.accuracy)} m</span>`
                    );

                    if (userAccuracyCircle) map.removeLayer(userAccuracyCircle);
                    userAccuracyCircle = L.circle(latLng, {
                        radius: Math.max(userLocation.accuracy, 20),
                        color: '#38a9ed',
                        fillColor: '#38a9ed',
                        fillOpacity: 0.05,
                        weight: 1,
                        dashArray: '4 5'
                    }).addTo(map);

                    map.flyTo(latLng, 14, {
                        duration: 0.6
                    });
                    searchCenter = {
                        lat: userLocation.lat,
                        lng: userLocation.lng
                    };
                    elements.currentCity.textContent =
                        `GPS position · ±${Math.round(userLocation.accuracy)} m accuracy`;
                    updateStatus('Location active', 'success');
                    searchFacilities(searchCenter);
                    elements.locateButton.disabled = false;
                }, error => {
                    let message = 'Unable to get your location';
                    if (error.code === 1) message = 'Location permission denied';
                    if (error.code === 2) message = 'Location unavailable';
                    if (error.code === 3) message = 'Location request timed out';

                    updateStatus(message, 'error');
                    elements.currentCity.textContent =
                        'Using map area instead — move the map and press Search This Area';
                    elements.lastUpdated.textContent =
                        'GPS was not available. You can still search by moving the map.';
                    elements.locateButton.disabled = false;
                }, {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 30000
                });
            }

            function setRadius(radius) {
                searchRadius = Number(radius);
                document.querySelectorAll('.map-filter[data-radius]').forEach(button => {
                    button.classList.toggle('active', Number(button.dataset.radius) === searchRadius);
                });

                if (searchCircle) searchCircle.setRadius(searchRadius * 1000);
                searchFacilities(searchCenter || {
                    lat: map.getCenter().lat,
                    lng: map.getCenter().lng
                });
            }

            function initializeMap() {
                if (!window.L) {
                    elements.lastUpdated.textContent =
                        'The map library failed to load. Check your internet connection and refresh.';
                    updateStatus('Map library unavailable', 'error');
                    return;
                }

                map = L.map('bloodBankMap', {
                    zoomControl: false,
                    scrollWheelZoom: true
                }).setView(DEFAULT_CENTER, 12);

                L.control.zoom({
                    position: 'bottomright'
                }).addTo(map);

                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap contributors</a>'
                }).addTo(map);

                markerLayer = L.layerGroup().addTo(map);
                loadInitialPlaces();
                renderMapAndList();

                elements.locateButton.addEventListener('click', locateUser);
                elements.searchAreaButton.addEventListener('click', searchMapArea);
                elements.refreshButton.addEventListener('click', refreshBloodBanks);
                elements.facilityFilter.addEventListener('change', renderMapAndList);

                document.querySelectorAll('.map-filter[data-radius]').forEach(button => {
                    button.addEventListener('click', () => setRadius(button.dataset.radius));
                });

                // Initial GPS request; if denied, the user can still pan the map and search its center.
                locateUser();
                setTimeout(() => map.invalidateSize(), 250);
            }

            // Defer map creation until Leaflet and the page are ready.
            function boot() {
                if (window.L) {
                    initializeMap();
                } else {
                    window.addEventListener('load', initializeMap, {
                        once: true
                    });
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', boot, {
                    once: true
                });
            } else {
                boot();
            }
        })();
    </script>

</body>

</html>
