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
            <section class="about w-full min-h-[100vh] grid grid-cols-1 lg:grid-cols-2 bg-white">

                {{-- Left Half: Full-Height Image --}}
                <div class="relative w-full min-h-[400px] lg:min-h-[100vh] overflow-hidden">
                    <img src="https://unsplash.com" alt="Healthcare worker holding a baby"
                        class="w-full h-full object-cover object-center">
                </div>

                {{-- Right Half: Content Area --}}
                <div class="flex items-center px-6 sm:px-12 lg:px-20 xl:px-24 py-16 lg:py-24">
                    <div class="max-w-lg">

                        {{-- Small Uppercase Eyebrow --}}
                        <p class="text-xs font-bold tracking-[0.15em] uppercase text-[#1e73be] mb-3">
                            MAKE AN IMPACT
                        </p>

                        {{-- Section Title --}}
                        <h2
                            class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-gray-900 tracking-tight mb-4">
                            Who We Are
                        </h2>

                        {{-- Short Brand Red Accent Line --}}
                        <div class="w-10 h-1 bg-[#EF3D32] mb-6"></div>

                        {{-- Lead Subheading --}}
                        <p class="text-base sm:text-lg font-semibold text-gray-800 leading-snug mb-5">
                            We are a dedicated nonprofit blood donation center committed to saving lives and
                            strengthening communities
                        </p>

                        {{-- Body Copy --}}
                        <p class="text-sm sm:text-[15px] text-gray-500 leading-relaxed mb-8">
                            We believe in the power of community and the life-saving impact of blood donation. Our
                            mission is to ensure a steady supply of safe and accessible blood for patients in need
                            across Itahari and surrounding areas. We are dedicated to raising awareness about the
                            importance of blood donation and providing support to donors throughout their journey.
                        </p>

                        {{-- Solid Brand Red CTA Button --}}
                        <a href="#"
                            class="inline-block bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider px-8 py-4 transition shadow-sm">
                            DONATE NOW
                        </a>

                    </div>
                </div>

            </section>

        </main>
    </x-layout>
</body>

</html>
