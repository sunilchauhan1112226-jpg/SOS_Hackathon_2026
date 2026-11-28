<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blood Donation || Home</title>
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
<body>
    <x-layout>
        <main>

            <section
    class="relative w-full py-16 lg:py-24 overflow-hidden"
    style="background-color: #0f172a; padding: 4rem 1rem;"
>
    {{-- Background Image --}}
    <img
        src="https://gstatic.com"
        alt="Emergency Blood Request in Itahari"
        class="absolute inset-0 w-full h-full object-cover object-right opacity-40"
    >

    {{-- Dark Gradient Overlay --}}
    <div
        class="absolute inset-0"
        style="background: linear-gradient(to right, #0f172a 35%, rgba(15, 23, 42, 0.88) 70%, rgba(15, 23, 42, 0.45) 100%);"
    ></div>

    {{-- Hero Content Container --}}
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl text-white">

            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-300 mb-4">
                <a href="{{ url('/') }}" class="hover:text-[#EF3D32] transition">Home</a>
                <span>/</span>
                <span class="text-[#EF3D32]">Request Blood</span>
            </nav>

            {{-- Main Heading --}}
            <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight tracking-tight text-white mb-4">
                Request Blood in <span class="text-[#EF3D32]">Itahari</span> &amp; Koshi Province
            </h1>

            {{-- Subtitle --}}
            <p class="text-base sm:text-lg text-gray-200 font-normal leading-relaxed mb-8">
                Every second counts in a medical emergency. Fill out the patient blood request form below to immediately alert verified voluntary donors near your hospital.
            </p>

            {{-- Quick Action Buttons --}}
            <div class="flex flex-wrap items-center gap-4">
                <a
                    href="#request-form"
                    class="bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider px-7 py-4 transition shadow-sm"
                >
                    FILL REQUEST FORM
                </a>

                <a
                    href="tel:9700319394"
                    class="border-2 border-white/85 hover:bg-white hover:text-slate-900 text-white text-xs font-bold uppercase tracking-wider px-7 py-3.5 transition"
                >
                    <i class="fa-solid fa-phone mr-2"></i> CALL 9700319394
                </a>
            </div>

        </div>
    </div>
</section>
<section id="request-form" class="w-full bg-[#F8FAFC] py-16 px-4 sm:px-6 lg:px-8 border-b border-gray-100">
    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- Left: Blood Request Form (7 cols) --}}
        <div class="lg:col-span-7 bg-white border border-gray-200 rounded-md p-6 sm:p-8 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-widest text-[#EF3D32] mb-1">PATIENT DETAILS</p>
            <h2 class="text-2xl font-extrabold text-gray-900 mb-3">Submit Blood Requisition</h2>
            <div class="w-10 h-1 bg-[#EF3D32] mb-6"></div>

            @if (session('success'))
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-xs font-semibold rounded-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-[#EF3D32] px-4 py-3 text-xs font-semibold rounded-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('request-blood.store') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Blood Group --}}
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-700 mb-2">Blood Group *</label>
                    <div class="grid grid-cols-4 sm:grid-cols-8 gap-2">
                        @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $group)
                            <label class="cursor-pointer">
                                <input type="radio" name="blood_group" value="{{ $group }}" class="peer sr-only" required>
                                <div class="py-2 text-center text-xs font-extrabold border border-gray-200 rounded-sm peer-checked:bg-[#EF3D32] peer-checked:text-white peer-checked:border-[#EF3D32] hover:border-[#EF3D32]">
                                    {{ $group }}
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Patient & Units --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="patient_name" class="block text-xs font-bold uppercase text-gray-700 mb-1">Patient Name *</label>
                        <input type="text" id="patient_name" name="patient_name" required placeholder="Full Name"
                            class="w-full border border-gray-200 rounded-sm px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">
                    </div>
                    <div>
                        <label for="units" class="block text-xs font-bold uppercase text-gray-700 mb-1">Units (Pints) *</label>
                        <select id="units" name="units" class="w-full border border-gray-200 rounded-sm px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">
                            <option value="1">1 Pint</option>
                            <option value="2">2 Pints</option>
                            <option value="3">3+ Pints</option>
                        </select>
                    </div>
                </div>

                {{-- Hospital & Phone --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="hospital" class="block text-xs font-bold uppercase text-gray-700 mb-1">Hospital &amp; City *</label>
                        <input type="text" id="hospital" name="hospital" required placeholder="e.g. Itahari Hospital"
                            class="w-full border border-gray-200 rounded-sm px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">
                    </div>
                    <div>
                        <label for="contact_phone" class="block text-xs font-bold uppercase text-gray-700 mb-1">Attendant Phone *</label>
                        <input type="tel" id="contact_phone" name="contact_phone" required placeholder="98XXXXXXXX"
                            class="w-full border border-gray-200 rounded-sm px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">
                    </div>
                </div>

                {{-- Urgency & Notes --}}
                <div>
                    <label for="urgency" class="block text-xs font-bold uppercase text-gray-700 mb-1">Urgency *</label>
                    <select id="urgency" name="urgency" class="w-full border border-gray-200 rounded-sm px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">
                        <option value="critical">Critical (Within 2 Hours)</option>
                        <option value="urgent">Urgent (Today)</option>
                        <option value="scheduled">Scheduled Surgery</option>
                    </select>
                </div>

                <div>
                    <label for="notes" class="block text-xs font-bold uppercase text-gray-700 mb-1">Ward / Notes</label>
                    <textarea id="notes" name="notes" rows="2" placeholder="Ward, bed no., or blood component..."
                        class="w-full border border-gray-200 rounded-sm px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]"></textarea>
                </div>

                @if (auth()->check() && auth()->user()->isSeeker())
                    <button type="submit" class="bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider px-7 py-3.5 transition cursor-pointer">
                        SUBMIT REQUEST
                    </button>
                @else
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-sm flex flex-wrap items-center justify-between gap-3">
                        <p class="text-xs font-semibold text-amber-900">
                            Sign in with a Receiver account to submit a blood request.
                        </p>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('receiver.login') }}" class="bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider px-4 py-2 rounded-sm">
                                Sign In
                            </a>
                            <a href="{{ route('receiver.register') }}" class="border border-gray-300 bg-white hover:border-gray-800 text-gray-800 text-xs font-bold uppercase tracking-wider px-4 py-2 rounded-sm">
                                Register
                            </a>
                        </div>
                    </div>
                @endif
            </form>
        </div>

        {{-- Right: Emergency Hotline & Active Requests (5 cols) --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-[#EF3D32] text-white rounded-md p-6">
                <p class="text-[11px] font-bold uppercase tracking-widest opacity-85 mb-1">24/7 EMERGENCY DESK</p>
                <h3 class="text-lg font-extrabold mb-2">Need Immediate Help?</h3>
                <p class="text-sm opacity-90 mb-4">Call our Itahari rapid-response team directly:</p>
                <div class="flex flex-wrap gap-2 text-xs font-bold">
                    <a href="tel:9700319394" class="bg-white text-[#EF3D32] px-3.5 py-2 rounded-sm">9700319394</a>
                    <a href="tel:9810419394" class="bg-white text-[#EF3D32] px-3.5 py-2 rounded-sm">9810419394</a>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-md p-6 space-y-3">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-gray-900">Active Requests</h3>
                @foreach ([
                    ['O-', 'Sita Rai', 'Itahari Hospital • 2 Pints', '9812345678'],
                    ['B+', 'Ramesh Thapa', 'BPKIHS Dharan • 1 Pint', '9801234567'],
                ] as [$grp, $name, $info, $tel])
                    <div class="border border-gray-100 rounded-sm p-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full bg-[#EF3D32]/10 text-[#EF3D32] font-extrabold text-xs flex items-center justify-center shrink-0">{{ $grp }}</span>
                            <div>
                                <p class="text-sm font-bold text-gray-900">{{ $name }}</p>
                                <p class="text-xs text-gray-500">{{ $info }}</p>
                            </div>
                        </div>
                        <a href="tel:{{ $tel }}" class="w-8 h-8 rounded-full bg-[#EF3D32] text-white flex items-center justify-center text-xs shrink-0">
                            <i class="fa-solid fa-phone"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>
<section class="w-full bg-white py-16 px-4 sm:px-6 lg:px-8 border-b border-gray-100">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

        {{-- Left Column (7 cols): Blood Type Compatibility Table --}}
        <div class="lg:col-span-7">
            <p class="text-xs font-bold tracking-[0.15em] uppercase text-[#EF3D32] mb-2">
                DONOR MATCHING GUIDE
            </p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-3">
                Blood Type Compatibility
            </h2>
            <div class="w-10 h-1 bg-[#EF3D32] mb-4"></div>
            <p class="text-sm text-gray-500 mb-6">
                If your exact blood type is unavailable, check which compatible donor groups can safely transfuse after hospital cross-matching.
            </p>

            <div class="overflow-x-auto border border-gray-200">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-900 text-white text-xs uppercase tracking-wider">
                            <th class="py-3.5 px-4 font-bold">Patient Type</th>
                            <th class="py-3.5 px-4 font-bold">Can Receive From</th>
                            <th class="py-3.5 px-4 font-bold">Can Donate To</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-gray-700">
                        @foreach ([
                            ['A+', 'A+, A-, O+, O-', 'A+, AB+'],
                            ['A-', 'A-, O-', 'A+, A-, AB+, AB-'],
                            ['B+', 'B+, B-, O+, O-', 'B+, AB+'],
                            ['B-', 'B-, O-', 'B+, B-, AB+, AB-'],
                            ['AB+', 'All Blood Types (Universal Recipient)', 'AB+'],
                            ['AB-', 'AB-, A-, B-, O-', 'AB+, AB-'],
                            ['O+', 'O+, O-', 'O+, A+, B+, AB+'],
                            ['O-', 'O- Only', 'All Blood Types (Universal Donor)'],
                        ] as [$type, $receive, $donate])
                            <tr class="hover:bg-red-50/40 transition">
                                <td class="py-3 px-4 font-extrabold text-[#EF3D32]">{{ $type }}</td>
                                <td class="py-3 px-4 font-medium">{{ $receive }}</td>
                                <td class="py-3 px-4 text-gray-500">{{ $donate }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Right Column (5 cols): Nearby Blood Banks in Koshi Province --}}
        <div class="lg:col-span-5">
            <p class="text-xs font-bold tracking-[0.15em] uppercase text-[#EF3D32] mb-2">
                REGIONAL CENTERS
            </p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-3">
                Nearby Blood Banks
            </h2>
            <div class="w-10 h-1 bg-[#EF3D32] mb-4"></div>
            <p class="text-sm text-gray-500 mb-6">
                Major blood transfusion centers serving Itahari and neighboring cities:
            </p>

            <div class="space-y-4">
                @foreach ([
                    [
                        'name' => 'Nepal Red Cross Blood Transfusion Service',
                        'city' => 'Itahari / Sunsari Sub-Branch',
                        'hours' => '24/7 Emergency Service',
                    ],
                    [
                        'name' => 'BPKIHS Blood Bank',
                        'city' => 'Ghopa, Dharan (17 km from Itahari)',
                        'hours' => '24/7 Hospital Blood Bank',
                    ],
                    [
                        'name' => 'Regional Blood Transfusion Center (NRCS)',
                        'city' => 'Rangeli Road, Biratnagar (23 km from Itahari)',
                        'hours' => '24/7 Component & Whole Blood',
                    ],
                ] as $bank)
                    <div class="bg-[#F8FAFC] border border-gray-200 p-5">
                        <h3 class="text-base font-bold text-gray-900 mb-1">{{ $bank['name'] }}</h3>
                        <p class="text-xs text-gray-600 flex items-center gap-2 mb-1">
                            <i class="fa-solid fa-location-dot text-[#EF3D32]"></i>
                            <span>{{ $bank['city'] }}</span>
                        </p>
                        <p class="text-xs text-emerald-700 font-semibold flex items-center gap-2">
                            <i class="fa-regular fa-clock"></i>
                            <span>{{ $bank['hours'] }}</span>
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>


        </main>
    </x-layout>
</body>
</html>
