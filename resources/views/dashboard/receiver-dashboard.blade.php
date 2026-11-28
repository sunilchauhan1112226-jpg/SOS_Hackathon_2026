<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Life Link - Receiver Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=PT+Sans:ital,wght@0,400;0,700;1,400;1,700&family=Roboto:ital,wght@0,100..900;1,100..900&family=Yuyu+Short&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            font-family: "Google Sans", sans-serif;
            font-style: normal;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <x-header/>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Top Page Title & Breadcrumb (Inspired by Screenshot 2) -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-slate-900">Receiver Dashboard</h1>
                    <span class="text-sm text-slate-400 font-medium">Control panel</span>
                </div>
                <p class="text-sm text-slate-500 mt-1">Manage your blood requests, fulfillment metrics, and receiver profile.</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <a href="#" class="hover:text-red-600 transition"><i class="fa-solid fa-house mr-1"></i> Home</a>
                <span>/</span>
                <span class="text-slate-800 font-medium">My Dashboard</span>
            </div>
        </div>

        <!-- Top 3 Metric Cards Row (Inspired by Screenshot 2) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

            <!-- Card 1: Request Overview (Mapped to total_requests & total_fulfilled) -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-6 flex flex-col justify-between relative overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Request Summary</span>
                    <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                        <i class="fa-solid fa-arrow-up text-[10px]"></i> Active
                    </span>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center my-2">
                    <div>
                        <p class="text-2xl font-bold text-slate-800">{{ $profile->total_requests ?? 24 }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">Total Requests</p>
                    </div>
                    <div class="border-x border-slate-100">
                        <p class="text-2xl font-bold text-emerald-600">{{ $profile->total_fulfilled ?? 19 }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">Fulfilled</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-amber-500">{{ ($profile->total_requests ?? 24) - ($profile->total_fulfilled ?? 19) }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">Pending</p>
                    </div>
                </div>
                <!-- Subtle SVG Area Wave -->
                <svg class="w-full h-10 mt-3 text-red-500/15" viewBox="0 0 300 40" preserveAspectRatio="none">
                    <path fill="currentColor" d="M0,40 L0,25 Q50,10 100,22 T200,15 T300,8 L300,40 Z"></path>
                </svg>
            </div>

            <!-- Card 2: Highlight Hero Card (Life Link Brand Red) -->
            <div class="bg-gradient-to-br from-red-600 to-red-700 rounded-xl shadow-sm p-6 text-white flex flex-col justify-between relative overflow-hidden">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-4xl font-bold tracking-tight">{{ $profile->total_fulfilled ?? 19 }} <span class="text-lg font-normal text-red-100">Units</span></p>
                        <p class="text-sm text-red-100 mt-1">Total Blood Requests Fulfilled</p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center">
                        <i class="fa-solid fa-droplet text-white text-lg"></i>
                    </div>
                </div>
                <div class="mt-6 flex items-center justify-between">
                    <a href="#request" class="inline-flex items-center gap-2 bg-white text-red-600 hover:bg-red-50 text-xs font-semibold px-4 py-2 rounded-lg shadow-sm transition">
                        <i class="fa-solid fa-plus"></i> New Blood Request
                    </a>
                    <span class="text-xs text-red-100">Itahari, Nepal</span>
                </div>
            </div>

            <!-- Card 3: Fulfillment Rate Analysis -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-6 flex flex-col justify-between">
                @php
                    $total = $profile->total_requests ?? 24;
                    $fulfilled = $profile->total_fulfilled ?? 19;
                    $rate = $total > 0 ? round(($fulfilled / $total) * 100, 1) : 0;
                @endphp
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Fulfillment Analysis</span>
                    <span class="text-xs font-semibold text-red-600">{{ $rate }}% Rate</span>
                </div>
                <div class="flex items-end justify-between gap-2 h-20 pt-2">
                    <!-- Mini Bar Chart Representation -->
                    <div class="w-full bg-red-100 rounded-t h-[45%]"></div>
                    <div class="w-full bg-red-200 rounded-t h-[65%]"></div>
                    <div class="w-full bg-red-300 rounded-t h-[50%]"></div>
                    <div class="w-full bg-red-400 rounded-t h-[80%]"></div>
                    <div class="w-full bg-red-500 rounded-t h-[70%]"></div>
                    <div class="w-full bg-red-600 rounded-t h-[95%]"></div>
                    <div class="w-full bg-red-500 rounded-t h-[85%]"></div>
                </div>
                <div class="flex justify-between text-[11px] text-slate-400 mt-2 pt-2 border-t border-slate-100">
                    <span>Success Rate: <strong class="text-slate-700">{{ $rate }}%</strong></span>
                    <span>Status: <strong class="text-emerald-600">Verified Receiver</strong></span>
                </div>
            </div>
        </div>

        <!-- Middle & Bottom Grid: Receiver Profile + Request Breakdown + Notes -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left Column: Receiver Profile Card (Mapped to ReceiverProfile & User) -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
                <div class="h-24 bg-gradient-to-r from-red-600 to-rose-500 relative"></div>
                <div class="px-6 pb-6 flex-1 flex flex-col">
                    <div class="relative -mt-12 mb-4 flex justify-between items-end">
                        <div class="w-20 h-20 rounded-full border-4 border-white bg-red-50 text-red-600 flex items-center justify-center shadow-md text-2xl font-bold">
                            <i class="fa-solid fa-hospital-user"></i>
                        </div>
                        <span class="text-xs font-medium bg-slate-100 text-slate-600 px-3 py-1 rounded-full">
                            ID #{{ $profile->user_id ?? '1042' }}
                        </span>
                    </div>

                    <h2 class="text-lg font-bold text-slate-900">
                        {{ $profile->organization_name ?? $user->name ?? 'Itahari Community Hospital' }}
                    </h2>
                    <p class="text-xs text-slate-500 flex items-center gap-1.5 mt-1">
                        <i class="fa-solid fa-location-dot text-red-500"></i>
                        {{ $profile->address ?? 'Itahari-6, Sunsari, Koshi Province, Nepal' }}
                    </p>

                    <div class="mt-5 pt-5 border-t border-slate-100 space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 text-xs">Contact Person</span>
                            <span class="font-medium text-slate-800 text-xs">{{ $user->name ?? 'Aarav Sharma' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 text-xs">Preferred Contact</span>
                            <span class="inline-flex items-center gap-1.5 font-medium text-xs px-2.5 py-0.5 rounded-md bg-red-50 text-red-700 capitalize">
                                <i class="fa-solid fa-phone-volume text-[10px]"></i>
                                {{ $profile->preferred_contact_method ?? 'Phone / SMS' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 text-xs">Email Address</span>
                            <span class="font-medium text-slate-800 text-xs">{{ $user->email ?? 'receiver@lifelink.org.np' }}</span>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <span class="text-xs font-semibold text-slate-700 block mb-1.5">Receiver Notes</span>
                        <p class="text-xs text-slate-500 bg-slate-50 p-3 rounded-lg border border-slate-100 leading-relaxed">
                            {{ $profile->notes ?? 'Priority emergency blood bank receiver. Please call the emergency desk directly before dispatching units.' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right 2 Columns: Fulfillment Progress & Recent Requests Table -->
            <div class="lg:col-span-2 flex flex-col gap-6">

                <!-- Fulfillment Breakdown Card -->
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Blood Request Fulfillment Breakdown</h3>
                            <p class="text-xs text-slate-500">Overview of requested vs. fulfilled units by blood group</p>
                        </div>
                        <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-3 py-1 rounded-lg">
                            {{ $fulfilled }} / {{ $total }} Fulfilled
                        </span>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-xs font-medium mb-1.5">
                                <span class="text-slate-700">O+ Positive Requests</span>
                                <span class="text-slate-500">8 / 10 Units</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-red-600 h-2 rounded-full" style="width: 80%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-xs font-medium mb-1.5">
                                <span class="text-slate-700">A+ Positive Requests</span>
                                <span class="text-slate-500">6 / 6 Units</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-emerald-500 h-2 rounded-full" style="width: 100%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-xs font-medium mb-1.5">
                                <span class="text-slate-700">B- Negative Requests (Urgent)</span>
                                <span class="text-slate-500">3 / 5 Units</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-amber-500 h-2 rounded-full" style="width: 60%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-xs font-medium mb-1.5">
                                <span class="text-slate-700">AB+ Positive Requests</span>
                                <span class="text-slate-500">2 / 3 Units</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-sky-500 h-2 rounded-full" style="width: 66%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Requests Table Card -->
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden flex-1">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-900">Recent Blood Requests</h3>
                        <a href="#" class="text-xs font-semibold text-red-600 hover:text-red-700">View All <i class="fa-solid fa-arrow-right ml-1"></i></a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/70 text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-100">
                                    <th class="py-3 px-6 font-semibold">Blood Group</th>
                                    <th class="py-3 px-4 font-semibold">Units</th>
                                    <th class="py-3 px-4 font-semibold">Contact Method</th>
                                    <th class="py-3 px-4 font-semibold">Status</th>
                                    <th class="py-3 px-6 font-semibold text-right">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3.5 px-6 font-bold text-red-600">O+</td>
                                    <td class="py-3.5 px-4 text-slate-700 font-medium">2 Units</td>
                                    <td class="py-3.5 px-4 text-slate-500 capitalize">{{ $profile->preferred_contact_method ?? 'Phone' }}</td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-medium bg-emerald-50 text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Fulfilled
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-6 text-right text-slate-400">Nov 26, 2026</td>
                                </tr>
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3.5 px-6 font-bold text-red-600">B-</td>
                                    <td class="py-3.5 px-4 text-slate-700 font-medium">1 Unit</td>
                                    <td class="py-3.5 px-4 text-slate-500 capitalize">{{ $profile->preferred_contact_method ?? 'Phone' }}</td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-medium bg-amber-50 text-amber-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Pending
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-6 text-right text-slate-400">Nov 28, 2026</td>
                                </tr>
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3.5 px-6 font-bold text-red-600">A+</td>
                                    <td class="py-3.5 px-4 text-slate-700 font-medium">3 Units</td>
                                    <td class="py-3.5 px-4 text-slate-500 capitalize">{{ $profile->preferred_contact_method ?? 'Phone' }}</td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-medium bg-emerald-50 text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Fulfilled
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-6 text-right text-slate-400">Nov 21, 2026</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>

</body>
</html>
