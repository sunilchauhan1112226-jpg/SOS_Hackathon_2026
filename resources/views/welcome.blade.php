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
                class="hero relative w-full min-h-[calc(100vh-5rem)] flex items-center overflow-hidden bg-slate-900">

                {{-- Background Image --}}
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTTnD8tvsJV9VnIYjmB-heHuVWDx0zbKOXLm7u0h-LZQmI0THb7EvLoWKKD&s=10"
                    alt="Blood Donation in Nepal" class="absolute inset-0 w-full h-full object-cover object-right">

                {{-- Slate-Navy Gradient Overlay (Harmonizes with the blue chair & keeps #EF3D32 button sharp) --}}
                <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/85 to-slate-900/20"></div>

                {{-- Hero Content Container --}}
                <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-16">
                    <div class="max-w-xl text-white">

                        {{-- Small Uppercase Eyebrow --}}
                        <p class="text-xs sm:text-sm font-bold tracking-[0.15em] uppercase mb-4 text-[#EF3D32]">
                            LET'S DONATE
                        </p>

                        {{-- Main Heading --}}
                        <h1
                            class="text-3xl sm:text-5xl lg:text-[52px] font-extrabold leading-[1.15] tracking-tight mb-5">
                            Your Blood Donation Matters. Give Today!
                        </h1>

                        {{-- Subtitle --}}
                        <p class="text-base sm:text-lg text-gray-200 font-normal mb-8">
                            All types of blood are needed to help patients.
                        </p>

                        {{-- Action Buttons --}}
                        <div class="flex flex-wrap items-center gap-4">
                            {{-- Brand Red Primary Button --}}
                            <a href="#"
                                class="bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider px-7 py-4 transition shadow-sm">
                                DONATION PROCESS
                            </a>

                            {{-- Outlined White Button --}}
                            <a href="#"
                                class="border-2 border-white/85 hover:bg-white hover:text-slate-900 text-white text-xs font-bold uppercase tracking-wider px-7 py-3.5 transition">
                                ELIGIBILITY CRITERIA
                            </a>
                        </div>

                    </div>
                </div>

            </section>
<section class="about w-full bg-white py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            {{-- Left Column: Framed Image --}}
            <div class="w-full overflow-hidden   bg-gray-100 shadow-sm">
                <img
                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSJwR4hpCloOOEolAiilD5AAD842XLFuVqp2GstB3MIZT3kSSlO0cBGCazq&s=10"
                    alt="Medical professional at Live Link"
                    class="w-full h-[380px] sm:h-[460px] object-cover object-top"
                >
            </div>

            {{-- Right Column: Text Content --}}
            <div class="space-y-5">

                {{-- Small Uppercase Eyebrow --}}
                <p class="text-xs font-bold tracking-[0.15em] uppercase text-[#EF3D32]">
                    MAKE AN IMPACT
                </p>

                {{-- Section Title --}}
                <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-gray-900 tracking-tight leading-tight">
                    Who We Are
                </h2>

                {{-- Short Brand Red Accent Line --}}
                <div class="w-10 h-1 bg-[#EF3D32]"></div>

                {{-- Lead Subheading --}}
                <p class="text-base sm:text-lg font-semibold text-gray-800 leading-snug">
                    We are a dedicated nonprofit blood donation center committed to saving lives and strengthening communities
                </p>

                {{-- Body Copy --}}
                <p class="text-sm sm:text-[15px] text-gray-500 leading-relaxed">
                    We believe in the power of community and the life-saving impact of blood donation. Our mission is to ensure a steady supply of safe and accessible blood for patients in need across Itahari and surrounding areas. We are dedicated to raising awareness about the importance of blood donation and providing support to donors throughout their journey.
                </p>

                {{-- Solid Brand Red CTA Button --}}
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

        {{-- Centered Section Header --}}
        <div class="text-center max-w-2xl mx-auto mb-14">
            <p class="text-xs font-bold tracking-[0.15em] uppercase text-[#EF3D32] mb-3">
                GET INVOLVED
            </p>
            <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-gray-900 tracking-tight mb-4">
                Your Support is Invaluable
            </h2>
            {{-- Short Brand Red Accent Line --}}
            <div class="w-10 h-1 bg-[#EF3D32] mx-auto mb-5"></div>
            <p class="text-sm sm:text-[15px] text-gray-500 leading-relaxed">
                There are many ways you can contribute to our mission of saving lives through blood donation.
            </p>
        </div>

        {{-- 3-Column Card Grid --}}
        @php
            $waysToHelp = [
                [
                    'title' => 'Donate Blood',
                    'description' => 'Schedule a quick appointment or visit a Live Link donation drive in Itahari to give the gift of life.',
                    'image' => 'https://dam.northwell.edu/asset/9f7a093d-ee81-4b10-bb6d-564604902f83/Drupal/THEWELL_BLOOD_VIALS_DONATION_TRU1698261.jpg',
                    'alt' => 'Blood donation vials',
                    'fit' => 'object-contain p-3 bg-white',
                    'linkText' => 'BOOK APPOINTMENT',
                    'url' => '#',
                ],
                [
                    'title' => 'Become a Volunteer',
                    'description' => 'Join our local team in Koshi Province to help organize blood camps, assist donors, and manage logistics.',
                    'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUYzJNDY-rCTwU-GB_8CrVFbb86z8a9wQUcgcXDLqFrQ&s=10',
                    'alt' => 'Blood donor volunteer t-shirt',
                    'fit' => 'object-contain p-2 bg-white',
                    'linkText' => 'JOIN AS VOLUNTEER',
                    'url' => '#',
                ],
                [
                    'title' => 'Spread Awareness',
                    'description' => 'Share urgent blood requests and educational campaigns with friends, family, and social networks.',
                    'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTuczwAQncjVHIlieIByuuJrMjUbC-8O45wNykTHjJOIA&s',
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

                    {{-- Card Top Image --}}
                    <div class="w-full h-52 overflow-hidden rounded-sm mb-6 bg-white border border-gray-100">
                        <img
                            src="{{ $card['image'] }}"
                            alt="{{ $card['alt'] }}"
                            class="w-full h-full {{ $card['fit'] }} hover:scale-105 transition duration-300"
                        >
                    </div>

                    {{-- Card Title & Text --}}
                    <h3 class="text-xl font-bold text-gray-900 mb-3">
                        {{ $card['title'] }}
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed mb-6 flex-grow">
                        {{ $card['description'] }}
                    </p>

                    {{-- Card Action Link --}}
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

                    {{-- Section Header --}}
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

                    {{-- 4 Steps Grid --}}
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

            {{-- 5. URGENT BLOOD NEEDS / BLOOD GROUPS SECTION --}}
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

                        <a href="#"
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

            {{-- Left Column (5 cols): Direct Contact Info --}}
            <div class="lg:col-span-5 space-y-6">
                <div>
                    <p class="text-xs font-bold tracking-[0.15em] uppercase text-[#EF3D32] mb-3">
                        GET IN TOUCH
                    </p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight mb-4">
                        Contact Live Link
                    </h2>
                    <div class="w-10 h-1 bg-[#EF3D32] mb-5"></div>
                    <p class="text-sm sm:text-[15px] text-gray-500 leading-relaxed">
                        Have an urgent blood requirement, want to organize a blood donation drive in Itahari, or need help registering as a donor? Reach out to our team 24/7.
                    </p>
                </div>

                <div class="space-y-4 pt-2">
                    {{-- Location --}}
                    <div class="flex items-start gap-4">
                        <span class="w-10 h-10 rounded-full bg-[#EF3D32]/10 text-[#EF3D32] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-gray-900">Our Location</h3>
                            <p class="text-sm text-gray-500">Itahari, Koshi Province, Nepal</p>
                        </div>
                    </div>

                    {{-- Phone Numbers --}}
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

                    {{-- Email --}}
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

            {{-- Right Column (7 cols): Contact Form --}}
            <div class="lg:col-span-7 bg-[#F8FAFC] border border-gray-100 rounded-md p-6 sm:p-10 shadow-xs">
                <form action="#" method="POST" class="space-y-5">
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
</body>

</html>
