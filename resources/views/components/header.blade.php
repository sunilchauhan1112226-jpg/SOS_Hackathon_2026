@props([
    'address' => 'Itahari, Nepal',
    'phone' => '9700319394 / 9810419394',
    'logoUrl' => 'https://png.pngtree.com/png-vector/20221030/ourmid/pngtree-blood-logo-vector-icon-isolated-medicine-medical-vector-png-image_39814492.png',
])

<header class="w-full shadow-sm sticky top-0 z-40">
    {{-- Top Red Info Bar (Hidden on mobile/tablet so there is no empty red bar, visible on lg+) --}}
    <div class="hidden lg:block bg-[#EF3D32] text-white text-sm py-2.5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center gap-2">

            {{-- Contact Details --}}
            <div class="flex flex-wrap items-center gap-5">
                <span class="flex items-center gap-1.5">
                    <i class="fa-solid fa-location-dot"></i>
                    <span><strong>Location:</strong> {{ $address }}</span>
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
                    'fa-brands fa-youtube' => '#',
                    'fa-brands fa-x-twitter' => '#',
                    'fa-brands fa-instagram' => '#',
                    'fa-brands fa-tiktok' => '#',
                ] as $icon => $url)
                    <a href="{{ $url }}"
                        class="w-6 h-6 rounded-full bg-white text-[#EF3D32] flex items-center justify-center text-xs hover:bg-gray-100 transition">
                        <i class="{{ $icon }}"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Main White Navigation Bar --}}
    <nav class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">

            {{-- Brand Logo --}}
            <a href="{{ url('/') }}"
                class="flex items-center gap-2.5 text-2xl font-extrabold tracking-tight uppercase">
                <img src="{{ $logoUrl }}" alt="Live Link Logo" class="h-11 w-auto object-contain">
                <div>
                    <span class="text-[#EF3D32]">LIFE</span>
                    <span class="text-gray-800">LINK</span>
                </div>
            </a>

            {{-- Desktop Navigation Links --}}
            <ul class="hidden md:flex items-center gap-6 lg:gap-7 text-xs font-bold tracking-wider uppercase text-gray-700">
                <li><a href="{{ url('/') }}" class="hover:text-[#EF3D32] transition">Home</a></li>
                <li><a href="{{ route('request-blood') }}" class="hover:text-[#EF3D32] transition">Request Blood</a></li>
                <li><a href="#" class="hover:text-[#EF3D32] transition">Find Donors</a></li>
                <li><a href="#" class="hover:text-[#EF3D32] transition">Campaigns</a></li>
                <li class="h-4 w-px bg-gray-200" aria-hidden="true"></li>
                <li><a href="#" class="hover:text-[#EF3D32] transition">Sign In</a></li>
                <li>
                    <a href="#"
                        class="inline-block bg-[#EF3D32] hover:bg-[#d63228] text-white px-4 py-2.5 rounded-sm transition shadow-xs">
                        Become a Donor
                    </a>
                </li>
            </ul>

            {{-- Mobile Menu Button --}}
            <button type="button" id="mobile-menu-btn" aria-expanded="false" aria-controls="mobile-menu"
                aria-label="Toggle menu"
                class="md:hidden p-2 text-gray-700 hover:text-[#EF3D32] transition cursor-pointer">
                <i id="mobile-menu-icon" class="fa-solid fa-bars text-xl"></i>
            </button>
        </div>

        {{-- Mobile Dropdown Menu (Synced with Desktop Links) --}}
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 px-4 pt-3 pb-5 shadow-md">
            <ul class="flex flex-col space-y-2 text-xs font-bold tracking-wider uppercase text-gray-700">
                <li><a href="{{ url('/') }}" class="block py-2 hover:text-[#EF3D32] transition">Home</a></li>
                <li><a href="#" class="block py-2 hover:text-[#EF3D32] transition">Request Blood</a></li>
                <li><a href="#" class="block py-2 hover:text-[#EF3D32] transition">Find Donors</a></li>
                <li><a href="#" class="block py-2 hover:text-[#EF3D32] transition">Campaigns</a></li>
                <li class="pt-2 border-t border-gray-100">
                    <a href="#" class="block py-2 hover:text-[#EF3D32] transition">Sign In</a>
                </li>
                <li>
                    <a href="#"
                        class="block text-center bg-[#EF3D32] hover:bg-[#d63228] text-white py-3 rounded-sm transition">
                        Become a Donor
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('mobile-menu-icon');

        if (menuBtn && mobileMenu && menuIcon) {
            menuBtn.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                menuBtn.setAttribute('aria-expanded', String(!isHidden));
                menuIcon.classList.toggle('fa-bars', isHidden);
                menuIcon.classList.toggle('fa-xmark', !isHidden);
            });
        }
    });
</script>
