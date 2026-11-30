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

        /* ✅ Toast auto-dismiss progress bar */
        @keyframes toast-progress {
            from { width: 100%; }
            to   { width: 0%; }
        }
        .toast-progress {
            animation: toast-progress 4.5s linear forwards;
        }
    </style>
</head>

<body>
    <x-layout>
        <main>

            {{-- ✅ SUCCESS TOAST (shows after contact form submission) --}}
            @if (session('success'))
                <div id="toast-success"
                    class="fixed top-24 right-4 sm:right-6 z-[100] translate-x-[120%] opacity-0
                           transition-all duration-500 ease-out pointer-events-none">

                    <div class="relative overflow-hidden flex items-start gap-3 bg-white border border-gray-100
                                border-l-4 border-emerald-500 shadow-xl rounded-md px-4 py-3.5
                                min-w-[280px] max-w-sm pointer-events-auto">

                        <span class="w-9 h-9 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-check text-sm"></i>
                        </span>

                        <div class="flex-1 pr-2">
                            <p class="text-sm font-extrabold text-gray-900">Message Sent!</p>
                            <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ session('success') }}</p>
                        </div>

                        <button type="button" onclick="dismissToast('toast-success')"
                            class="text-gray-400 hover:text-gray-700 p-1 -mr-1 -mt-1 cursor-pointer">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>

                        <div class="absolute bottom-0 left-0 h-0.5 bg-emerald-500 toast-progress"></div>
                    </div>
                </div>
            @endif

            {{-- ✅ ERROR TOAST (validation / session errors) --}}
            @if (session('error'))
                <div id="toast-error"
                    class="fixed top-24 right-4 sm:right-6 z-[100] translate-x-[120%] opacity-0
                           transition-all duration-500 ease-out pointer-events-none">

                    <div class="relative overflow-hidden flex items-start gap-3 bg-white border border-gray-100
                                border-l-4 border-[#EF3D32] shadow-xl rounded-md px-4 py-3.5
                                min-w-[280px] max-w-sm pointer-events-auto">

                        <span class="w-9 h-9 rounded-full bg-red-50 text-[#EF3D32] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                        </span>

                        <div class="flex-1 pr-2">
                            <p class="text-sm font-extrabold text-gray-900">Something went wrong</p>
                            <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ session('error') }}</p>
                        </div>

                        <button type="button" onclick="dismissToast('toast-error')"
                            class="text-gray-400 hover:text-gray-700 p-1 -mr-1 -mt-1 cursor-pointer">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>

                        <div class="absolute bottom-0 left-0 h-0.5 bg-[#EF3D32] toast-progress"></div>
                    </div>
                </div>
            @endif

            <section class="hero relative w-full min-h-[calc(100vh-5rem)] flex items-center overflow-hidden bg-slate-900">

                {{-- Full-Bleed Background Image --}}
                <img src="{{ asset('imgs/her0-bg.jpeg') }}"
                    alt="Blood Donation in Nepal" class="absolute inset-0 w-full h-full object-cover object-center">

                {{-- Dark Vignette Overlay --}}
                <div class="absolute inset-0 bg-gradient-to-b lg:bg-gradient-to-r from-black/85 via-black/65 to-black/45"></div>

                {{-- Main Container --}}
                <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-12 sm:py-16 lg:py-20">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                        {{-- Left Column (7 cols) --}}
                        <div class="lg:col-span-7 text-white max-w-xl">
                            <p class="text-xs font-bold tracking-[0.15em] uppercase text-[#EF3D32] mb-3">
                                LIVE LINK &bull; ITAHARI
                            </p>

                            <h1 class="text-3xl sm:text-5xl lg:text-[54px] font-extrabold leading-[1.12] tracking-tight mb-4 sm:mb-5">
                                Every Drop Tells a Story of Hope.
                            </h1>

                            <p class="text-sm sm:text-base text-gray-200 leading-relaxed mb-7 sm:mb-8">
                                Every drop you donate becomes a lifeline—a reminder that humanity thrives when we share and care for one another in Itahari and beyond.
                            </p>

                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4">
                                <a href="#donation-process"
                                    class="inline-flex items-center justify-center bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider px-7 py-4 transition shadow-sm">
                                    START SAVING LIVES
                                </a>

                                <a href="{{ url('/request-blood') }}"
                                    class="inline-flex items-center justify-center border-2 border-white/85 hover:bg-white hover:text-slate-900 text-white text-xs font-bold uppercase tracking-wider px-7 py-3.5 transition">
                                    REQUEST BLOOD
                                </a>
                            </div>
                        </div>

                        {{-- Right Column (5 cols) --}}
                        <div class="lg:col-span-5 flex lg:justify-end">
                            <div class="w-full lg:max-w-sm bg-white p-5 sm:p-6 shadow-2xl text-gray-900">

                                <div class="flex items-center justify-between text-xs font-bold mb-3 sm:mb-4">
                                    <span class="inline-flex items-center gap-1.5 text-gray-800">
                                        <span class="w-2 h-2 bg-[#EF3D32]"></span>
                                        Featured
                                    </span>
                                    <span class="text-[#EF3D32]">Itahari Drive</span>
                                </div>

                                <h2 class="text-lg sm:text-xl font-extrabold text-gray-900 leading-snug mb-2">
                                    Lifeline Heroes Initiative For A Better Life!
                                </h2>
                                <p class="text-xs text-gray-500 leading-relaxed mb-4 sm:mb-5">
                                    Your single pint of blood can save up to three lives at local hospitals across Koshi Province.
                                </p>



                                <div class="w-full h-40 sm:h-44 overflow-hidden bg-gray-100">
                                    <img src="{{ asset('imgs/her0-bg.jpeg') }}"
                                        alt="Blood Donation Camp in Nepal"
                                        class="w-full h-full object-cover object-center">
                                </div>

                                <a href="#"
                                    class="inline-block mt-4 bg-gray-900 hover:bg-[#EF3D32] text-white text-xs font-bold uppercase tracking-wider px-6 py-3 transition mb-4 sm:mb-5">
                                    EXPLORE
                                </a>

                            </div>
                        </div>

                    </div>
                </div>

            </section>


            <section class="about w-full bg-white py-16 lg:py-24">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

                        <div class="w-full overflow-hidden bg-gray-100 shadow-sm">
                            <img
                                src="{{ asset('imgs/about-hero.jpeg') }}"
                                alt="Medical professional at Live Link"
                                class="w-full h-[380px] sm:h-[460px] object-cover object-top"
                            >
                        </div>

                        <div class="space-y-5">
                            <p class="text-xs font-bold tracking-[0.15em] uppercase text-[#EF3D32]">
                                MAKE AN IMPACT
                            </p>

                            <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-gray-900 tracking-tight leading-tight">
                                Who We Are
                            </h2>

                            <div class="w-10 h-1 bg-[#EF3D32]"></div>

                            <p class="text-base sm:text-lg font-semibold text-gray-800 leading-snug">
                                We are a dedicated nonprofit blood donation center committed to saving lives and strengthening communities
                            </p>

                            <p class="text-sm sm:text-[15px] text-gray-500 leading-relaxed">
                                We believe in the power of community and the life-saving impact of blood donation. Our mission is to ensure a steady supply of safe and accessible blood for patients in need across Itahari and surrounding areas. We are dedicated to raising awareness about the importance of blood donation and providing support to donors throughout their journey.
                            </p>

                            <div class="pt-2">
                                <a
                                    href="#"
                                    class="inline-block bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider px-8 py-4 transition shadow-sm"
                                >
                                    DONATE NOW
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <section class="get-involved w-full bg-[#F8FAFC] py-16 lg:py-24 border-t border-gray-100">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                    <div class="text-center max-w-2xl mx-auto mb-14">
                        <p class="text-xs font-bold tracking-[0.15em] uppercase text-[#EF3D32] mb-3">
                            GET INVOLVED
                        </p>
                        <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-gray-900 tracking-tight mb-4">
                            Your Support is Invaluable
                        </h2>
                        <div class="w-10 h-1 bg-[#EF3D32] mx-auto mb-5"></div>
                        <p class="text-sm sm:text-[15px] text-gray-500 leading-relaxed">
                            There are many ways you can contribute to our mission of saving lives through blood donation.
                        </p>
                    </div>

                    @php
                        $waysToHelp = [
                            [
                                'title' => 'Donate Blood',
                                'description' => 'Schedule a quick appointment or visit a Live Link donation drive in Itahari to give the gift of life.',
                                'image' => asset('imgs/blood vails.jpeg'),
                                'alt' => 'Blood donation vials',
                                'fit' => 'object-contain p-3 bg-white',
                                'linkText' => 'BOOK APPOINTMENT',
                                'url' => '#',
                            ],
                            [
                                'title' => 'Become a Volunteer',
                                'description' => 'Join our local team in Koshi Province to help organize blood camps, assist donors, and manage logistics.',
                                'image' => asset('imgs/tshirt.jpeg'),
                                'alt' => 'Blood donor volunteer t-shirt',
                                'fit' => 'object-contain p-2 bg-white',
                                'linkText' => 'JOIN AS VOLUNTEER',
                                'url' => '#',
                            ],
                            [
                                'title' => 'Spread Awareness',
                                'description' => 'Share urgent blood requests and educational campaigns with friends, family, and social networks.',
                                'image' => asset('imgs/social-media.jpeg'),
                                'alt' => 'People sharing awareness on smartphones',
                                'fit' => 'object-cover',
                                'linkText' => 'SHARE CAMPAIGN',
                                'url' => '#',
                            ],
                        ];
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        @foreach ($waysToHelp as $card)
                            <div class="bg-white rounded-md border border-gray-100 shadow-xs hover:shadow-md transition p-6 flex flex-col">

                                <div class="w-full h-52 overflow-hidden rounded-sm mb-6 bg-white border border-gray-100">
                                    <img
                                        src="{{ $card['image'] }}"
                                        alt="{{ $card['alt'] }}"
                                        class="w-full h-full {{ $card['fit'] }} hover:scale-105 transition duration-300"
                                    >
                                </div>

                                <h3 class="text-xl font-bold text-gray-900 mb-3">
                                    {{ $card['title'] }}
                                </h3>
                                <p class="text-sm text-gray-500 leading-relaxed mb-6 flex-grow">
                                    {{ $card['description'] }}
                                </p>

                                <div>
                                    <a
                                        href="{{ $card['url'] }}"
                                        class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#EF3D32] hover:text-[#d63228] transition"
                                    >
                                        <span>{{ $card['linkText'] }}</span>
                                        <i class="fa-solid fa-arrow-right text-[11px]"></i>
                                    </a>
                                </div>

                            </div>
                        @endforeach
                    </div>

                </div>
            </section>

            <section id="donation-process" class="process w-full bg-white py-16 lg:py-24 border-t border-gray-100">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                    <div class="text-center max-w-2xl mx-auto mb-14">
                        <p class="text-xs font-bold tracking-[0.15em] uppercase text-[#EF3D32] mb-3">
                            HOW IT WORKS
                        </p>
                        <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-gray-900 tracking-tight mb-4">
                            Simple 4-Step Donation Process
                        </h2>
                        <div class="w-10 h-1 bg-[#EF3D32] mx-auto mb-5"></div>
                        <p class="text-sm sm:text-[15px] text-gray-500 leading-relaxed">
                            Donating blood is safe, simple, and takes less than 45 minutes from registration to refreshment.
                        </p>
                    </div>

                    @php
                        $steps = [
                            [
                                'num' => '01',
                                'icon' => 'fa-solid fa-clipboard-check',
                                'title' => 'Registration',
                                'desc' => 'Sign up online or at our Itahari center with basic identification and donor details.',
                            ],
                            [
                                'num' => '02',
                                'icon' => 'fa-solid fa-stethoscope',
                                'title' => 'Health Screening',
                                'desc' => 'A quick check of your hemoglobin, blood pressure, and pulse to ensure safe donation.',
                            ],
                            [
                                'num' => '03',
                                'icon' => 'fa-solid fa-hand-holding-droplet',
                                'title' => 'Blood Donation',
                                'desc' => 'Relax in a sterile, comfortable chair while a trained nurse collects one unit in 8–10 minutes.',
                            ],
                            [
                                'num' => '04',
                                'icon' => 'fa-solid fa-mug-hot',
                                'title' => 'Rest & Refresh',
                                'desc' => 'Enjoy complimentary juice and snacks for 10–15 minutes before resuming your day.',
                            ],
                        ];
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                        @foreach ($steps as $step)
                            <div class="relative bg-[#F8FAFC] border border-gray-100 rounded-md p-6 hover:shadow-md transition">
                                <div class="flex items-center justify-between mb-5">
                                    <span class="w-12 h-12 rounded-full bg-[#EF3D32]/10 text-[#EF3D32] flex items-center justify-center text-lg">
                                        <i class="{{ $step['icon'] }}"></i>
                                    </span>
                                    <span class="text-2xl font-extrabold text-gray-200 select-none">
                                        {{ $step['num'] }}
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">
                                    {{ $step['title'] }}
                                </h3>
                                <p class="text-sm text-gray-500 leading-relaxed">
                                    {{ $step['desc'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                </div>
            </section>

            <section id="urgent-needs" class="blood-needs w-full bg-[#F8FAFC] py-16 lg:py-24 border-t border-gray-100">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                    <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                        <div>
                            <p class="text-xs font-bold tracking-[0.15em] uppercase text-[#EF3D32] mb-3">
                                LIVE INVENTORY & REQUESTS
                            </p>
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight mb-3">
                                Urgent Blood Requirements
                            </h2>
                            <div class="w-10 h-1 bg-[#EF3D32]"></div>
                        </div>

                        <a href="request-blood"
                            class="inline-flex items-center gap-2 bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider px-6 py-3.5 transition self-start md:self-auto">
                            <i class="fa-solid fa-plus"></i>
                            <span>Post Blood Request</span>
                        </a>
                    </div>

                    @php
                        $bloodGroups = [
                            ['group' => 'O-', 'status' => 'Critical Need', 'urgent' => true, 'units' => '2 Units Needed'],
                            ['group' => 'O+', 'status' => 'High Demand', 'urgent' => true, 'units' => '5 Units Needed'],
                            ['group' => 'A-', 'status' => 'Critical Need', 'urgent' => true, 'units' => '1 Unit Needed'],
                            ['group' => 'A+', 'status' => 'Available', 'urgent' => false, 'units' => 'Adequate Stock'],
                            ['group' => 'B-', 'status' => 'Low Stock', 'urgent' => true, 'units' => '3 Units Needed'],
                            ['group' => 'B+', 'status' => 'Available', 'urgent' => false, 'units' => 'Adequate Stock'],
                            ['group' => 'AB-', 'status' => 'Low Stock', 'urgent' => true, 'units' => '2 Units Needed'],
                            ['group' => 'AB+', 'status' => 'Available', 'urgent' => false, 'units' => 'Adequate Stock'],
                        ];
                    @endphp

                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-4">
                        @foreach ($bloodGroups as $item)
                            <div class="bg-white border {{ $item['urgent'] ? 'border-[#EF3D32]/40' : 'border-gray-100' }} rounded-md p-4 text-center shadow-xs hover:shadow-md transition">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-full {{ $item['urgent'] ? 'bg-[#EF3D32] text-white' : 'bg-gray-100 text-gray-800' }} flex items-center justify-center text-lg font-extrabold">
                                    {{ $item['group'] }}
                                </div>
                                <p class="text-xs font-bold {{ $item['urgent'] ? 'text-[#EF3D32]' : 'text-emerald-600' }} mb-1">
                                    {{ $item['status'] }}
                                </p>
                                <p class="text-[11px] text-gray-500">
                                    {{ $item['units'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                </div>
            </section>

            <section id="contact" class="contact w-full bg-white py-16 lg:py-24 border-t border-gray-100">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

                        <div class="lg:col-span-5 space-y-6">
                            <div>
                                <p class="text-xs font-bold tracking-[0.15em] uppercase text-[#EF3D32] mb-3">
                                    GET IN TOUCH
                                </p>
                                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight mb-4">
                                    Contact Life Link
                                </h2>
                                <div class="w-10 h-1 bg-[#EF3D32] mb-5"></div>
                                <p class="text-sm sm:text-[15px] text-gray-500 leading-relaxed">
                                    Have an urgent blood requirement, want to organize a blood donation drive in Itahari, or need help registering as a donor? Reach out to our team 24/7.
                                </p>
                            </div>

                            <div class="space-y-4 pt-2">
                                <div class="flex items-start gap-4">
                                    <span class="w-10 h-10 rounded-full bg-[#EF3D32]/10 text-[#EF3D32] flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </span>
                                    <div>
                                        <h3 class="text-sm font-bold text-gray-900">Our Location</h3>
                                        <p class="text-sm text-gray-500">Itahari, Koshi Province, Nepal</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4">
                                    <span class="w-10 h-10 rounded-full bg-[#EF3D32]/10 text-[#EF3D32] flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-phone"></i>
                                    </span>
                                    <div>
                                        <h3 class="text-sm font-bold text-gray-900">Emergency Helpline</h3>
                                        <p class="text-sm text-gray-500">
                                            <a href="tel:9700319394" class="hover:text-[#EF3D32] transition">9700319394</a>,
                                            <a href="tel:9810419394" class="hover:text-[#EF3D32] transition">9810419394</a>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4">
                                    <span class="w-10 h-10 rounded-full bg-[#EF3D32]/10 text-[#EF3D32] flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-envelope"></i>
                                    </span>
                                    <div>
                                        <h3 class="text-sm font-bold text-gray-900">Email Support</h3>
                                        <p class="text-sm text-gray-500">
                                            <a href="mailto:info@likelink.com" class="hover:text-[#EF3D32] transition">info@likelink.com</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-7 bg-[#F8FAFC] border border-gray-100 rounded-md p-6 sm:p-10 shadow-xs">
                            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                                @csrf

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div>
                                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                                            Full Name
                                        </label>
                                        <input type="text" id="name" name="name" required placeholder="Your full name"
                                            class="w-full bg-white border border-gray-200 rounded-sm px-4 py-3 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32] transition">
                                    </div>

                                    <div>
                                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                                            Phone Number
                                        </label>
                                        <input type="tel" id="phone" name="phone" required placeholder="98XXXXXXXX"
                                            class="w-full bg-white border border-gray-200 rounded-sm px-4 py-3 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32] transition">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div>
                                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                                            Email Address
                                        </label>
                                        <input type="email" id="email" name="email" placeholder="you@example.com"
                                            class="w-full bg-white border border-gray-200 rounded-sm px-4 py-3 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32] transition">
                                    </div>

                                    <div>
                                        <label for="subject" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                                            Inquiry Type
                                        </label>
                                        <select id="subject" name="subject"
                                            class="w-full bg-white border border-gray-200 rounded-sm px-4 py-3 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32] transition">
                                            <option value="request">Urgent Blood Request</option>
                                            <option value="donate">Become a Blood Donor</option>
                                            <option value="campaign">Organize a Donation Camp</option>
                                            <option value="other">General Inquiry</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label for="message" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                                        Message
                                    </label>
                                    <textarea id="message" name="message" rows="4" required
                                        placeholder="Include blood group, hospital name in Itahari, or your question..."
                                        class="w-full bg-white border border-gray-200 rounded-sm px-4 py-3 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32] transition"></textarea>
                                </div>

                                <div>
                                    <button type="submit"
                                        class="bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider px-8 py-4 transition shadow-sm cursor-pointer">
                                        SEND MESSAGE
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </section>

        </main>
    </x-layout>

    {{-- ✅ Toast JS (slide-in, auto-dismiss, manual close) --}}
    <script>
        function dismissToast(id) {
            const el = document.getElementById(id);
            if (!el) return;

            el.setAttribute('aria-hidden', 'true');
            el.classList.remove('translate-x-0', 'opacity-100');
            el.classList.add('translate-x-[120%]', 'opacity-0');

            setTimeout(() => el.remove(), 500);
        }

        document.addEventListener('DOMContentLoaded', () => {
            ['toast-success', 'toast-error'].forEach(id => {
                const toast = document.getElementById(id);
                if (!toast) return;

                const card = toast.firstElementChild;
                const icon = toast.querySelector('span');
                const progress = toast.querySelector('.toast-progress');

                toast.setAttribute('role', 'status');
                toast.setAttribute('aria-live', 'polite');

                // Match the website's red brand accent on both states.
                if (card) {
                    card.classList.remove('border-emerald-500');
                    card.classList.add('border-[#EF3D32]');
                }

                if (icon) {
                    icon.classList.remove('bg-emerald-50', 'text-emerald-600', 'bg-red-50', 'text-[#EF3D32]');
                    icon.classList.add('bg-[#FFF1F0]', 'text-[#EF3D32]');
                }

                if (progress) {
                    progress.classList.remove('bg-emerald-500', 'bg-[#EF3D32]');
                    progress.classList.add('bg-[#EF3D32]');
                }

                // Slide in on the next frame so the transition triggers.
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        toast.classList.remove('translate-x-[120%]', 'opacity-0');
                        toast.classList.add('translate-x-0', 'opacity-100');
                    });
                });

                setTimeout(() => dismissToast(id), 4500);
            });
        });
    </script>
</body>

</html>
