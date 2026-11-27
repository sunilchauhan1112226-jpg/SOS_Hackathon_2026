@props([
    'address' => 'East Shibgonj, Sylhet, 3100',
    'phone' => '+880-1891-82709',
])

<header class="w-full shadow-sm sticky top-0 z-50">
    {{-- Top Red Info Bar --}}
    <div class="bg-[#EF3D32] text-white text-xs sm:text-sm py-2.5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 lg:flex flex-col sm:flex-row justify-between items-center gap-2 hidden">

            {{-- Contact Details --}}
            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-4">
                <span class="flex items-center gap-1.5">
                    <i class="fa-regular fa-building"></i>
                    <span><strong>Contact:</strong> {{ $address }}</span>
                </span>

                <span class="flex items-center gap-1.5">
                    <i class="fa-solid fa-phone"></i>
                    <span><strong>Call Us:</strong> {{ $phone }}</span>
                </span>
            </div>

            {{-- Circular Social Icons --}}
            <div class="flex items-center gap-2">
                @foreach ([
                    'fa-brands fa-facebook-f' => '#',
                    'fa-brands fa-twitter' => '#',
                    'fa-brands fa-google-plus-g' => '#',
                    'fa-brands fa-instagram' => '#',
                    'fa-brands fa-youtube' => '#',
                ] as $icon => $url)
                    <a href="{{ $url }}" class="w-6 h-6 rounded-full bg-white text-[#EF3D32] flex items-center justify-center text-xs hover:bg-gray-100 transition">
                        <i class="{{ $icon }}"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Main White Navigation Bar --}}
    <nav class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">

            {{-- Brand Logo with Font Awesome Icon --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 text-2xl font-extrabold tracking-tight uppercase">
                <span class="w-9 h-9 rounded-full bg-[#EF3D32]/10 text-[#EF3D32] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-droplet"></i>
                </span>
                <div>
                    <span class="text-[#EF3D32]">LIFE</span>
                    <span class="text-gray-800">LINK</span>
                </div>
            </a>

            {{-- Desktop Navigation Links --}}
            <ul class="hidden md:flex items-center gap-8 text-xs font-bold tracking-wider uppercase text-gray-700">
                <li><a href="{{ url('/') }}" class="hover:text-[#EF3D32] transition">Home</a></li>
                <li><a href="#" class="hover:text-[#EF3D32] transition">About Us</a></li>
                <li><a href="#" class="hover:text-[#EF3D32] transition">Campaign</a></li>
                <li><a href="#" class="hover:text-[#EF3D32] transition">Pages</a></li>
                <li><a href="#" class="hover:text-[#EF3D32] transition">Blog</a></li>
                <li><a href="#" class="hover:text-[#EF3D32] transition">Contact</a></li>
            </ul>

            {{-- Mobile Menu Button --}}
            <button type="button" class="md:hidden p-2 text-gray-700 hover:text-[#EF3D32]" aria-label="Open menu">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>
        </div>
    </nav>
</header>
