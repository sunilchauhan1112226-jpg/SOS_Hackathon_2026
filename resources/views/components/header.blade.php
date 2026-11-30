@props([
    'address' => 'Itahari, Nepal',
    'phone' => '9700319394 / 9810419394',
    'logoUrl' => 'imgs/logo.png',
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
                <img src="{{ asset($logoUrl) }}" alt="Live Link Logo" class="h-11 w-auto object-contain">
                <div>
                    <span class="text-[#EF3D32]">LIFE</span>
                    <span class="text-gray-800">LINK</span>
                </div>
            </a>

            {{-- Desktop Navigation Links --}}
            <ul class="hidden md:flex items-center gap-6 lg:gap-7 text-xs font-bold tracking-wider uppercase text-gray-700">
                <li><a href="{{ route('home') }}" class="transition {{ request()->routeIs('home') ? 'text-[#EF3D32]' : 'hover:text-[#EF3D32]' }}">Home</a></li>
                <li><a href="{{ route('request-blood') }}" class="transition {{ request()->routeIs('request-blood') ? 'text-[#EF3D32]' : 'hover:text-[#EF3D32]' }}">Request Blood</a></li>
                <li><a href="{{ route('blog') }}" class="hover:text-[#EF3D32] transition {{ request()->routeIs('blog') ? 'text-[#EF3D32]' : 'hover:text-[#EF3D32]' }}">Blog</a></li>
                <li class="h-4 w-px bg-gray-200" aria-hidden="true"></li>
                @guest
                    <li><a href="{{ route('receiver.login') }}" class="hover:text-[#EF3D32] transition {{ request()->routeIs('receiver.login') ? 'text-[#EF3D32]' : 'hover:text-[#EF3D32]' }}">Sign In</a></li>
                    <li>
                        <a href="{{ route('donor.register') }}"
                            class="inline-block bg-[#EF3D32] hover:bg-[#d63228] text-white px-4 py-2.5 rounded-sm transition shadow-xs {{ request()->routeIs('donor.register') ? 'ring-2 ring-[#EF3D32]/40' : '' }}">
                            Become a Donor
                        </a>
                    </li>
                @endguest
                @auth
                    <li>
                        @if (auth()->user()->isSeeker())
                            <a href="{{ route('receiver.dashboard') }}" class="hover:text-[#EF3D32] transition {{ request()->routeIs('receiver.dashboard') ? 'text-[#EF3D32]' : 'hover:text-[#EF3D32]' }}">My Dashboard</a>
                        @elseif (auth()->user()->isDonor())
                            <a href="{{ route('donor.dashboard') }}" class="hover:text-[#EF3D32] transition {{ request()->routeIs('donor.dashboard') ? 'text-[#EF3D32]' : 'hover:text-[#EF3D32]' }}">Donor Dashboard</a>
                        @else
                            <li><a href="{{ route('receiver.login') }}" class="hover:text-[#EF3D32] transition {{ request()->routeIs('receiver.login') ? 'text-[#EF3D32]' : 'hover:text-[#EF3D32]' }}">Sign In</a></li>
                    <li>
                        <a href="{{ route('donor.register') }}"
                            class="inline-block bg-[#EF3D32] hover:bg-[#d63228] text-white px-4 py-2.5 rounded-sm transition shadow-xs {{ request()->routeIs('donor.register') ? 'ring-2 ring-[#EF3D32]/40' : '' }}">
                            Become a Donor
                        </a>
                    </li>
                        @endif
                    </li>
                    <li>
                        <form method="POST" action="{{ auth()->user()->isDonor() ? route('donor.logout') : route('receiver.logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-[#EF3D32] transition cursor-pointer">Logout</button>
                        </form>
                    </li>
                @endauth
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
                <li><a href="{{ route('home') }}" class="block py-2 transition {{ request()->routeIs('home') ? 'text-[#EF3D32]' : 'hover:text-[#EF3D32]' }}">Home</a></li>
                <li><a href="{{ route('request-blood') }}" class="block py-2 transition {{ request()->routeIs('request-blood') ? 'text-[#EF3D32]' : 'hover:text-[#EF3D32]' }}">Request Blood</a></li>
                <li><a href="{{ route('blog') }}" class="block py-2 hover:text-[#EF3D32] transition {{ request()->routeIs('blog') ? 'text-[#EF3D32]' : 'hover:text-[#EF3D32]' }}">Blog</a></li>
                @guest
                    <li class="pt-2 border-t border-gray-100">
                        <a href="{{ route('receiver.login') }}" class="block py-2 transition {{ request()->routeIs('receiver.login') ? 'text-[#EF3D32]' : 'hover:text-[#EF3D32]' }}">Sign In</a>
                    </li>
                    <li>
                        <a href="{{ route('donor.register') }}"
                            class="block text-center bg-[#EF3D32] hover:bg-[#d63228] text-white py-3 rounded-sm transition">
                            Become a Donor
                        </a>
                    </li>
                @endguest
                @auth
                    <li class="pt-2 border-t border-gray-100">
                        @if (auth()->user()->isSeeker())
                            <a href="{{ route('receiver.dashboard') }}" class="block py-2 hover:text-[#EF3D32] transition {{ request()->routeIs('receiver.dashboard') ? 'text-[#EF3D32]' : 'hover:text-[#EF3D32]' }}">My Dashboard</a>
                        @elseif (auth()->user()->isDonor())
                            <a href="{{ route('donor.dashboard') }}" class="block py-2 hover:text-[#EF3D32] transition {{ request()->routeIs('donor.dashboard') ? 'text-[#EF3D32]' : 'hover:text-[#EF3D32]' }}">Donor Dashboard</a>
                        @else
                            <a href="#" class="block py-2 hover:text-[#EF3D32] transition">Profile</a>
                        @endif
                    </li>
                    <li>
                        <form method="POST" action="{{ auth()->user()->isDonor() ? route('donor.logout') : route('receiver.logout') }}">
                            @csrf
                            <button type="submit" class="block py-2 hover:text-[#EF3D32] transition cursor-pointer">Logout</button>
                        </form>
                    </li>
                @endauth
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
