@props([
    'logoUrl' =>
        'https://png.pngtree.com/png-vector/20221030/ourmid/pngtree-blood-logo-vector-icon-isolated-medicine-medical-vector-png-image_39814492.png',
    'description' =>
        'Live Link connects voluntary blood donors with patients and hospitals in need across Itahari and surrounding communities. Dedicated to saving lives through timely blood donation drives, emergency donor matching, and community health awareness.',
    'donateUrl' => '#',
    'phones' => ['9700319394', '9810419394'],
    'emails' => ['info@likelink.com'],
    'address' => 'Itahari, Nepal',
    'copyright' => 'Copyright 2026. Live Link. All rights reserved.',
])

<footer class="relative bg-white text-gray-600 border-t border-gray-200 pt-14 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Main Grid Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 pb-12">

            {{-- Left Column (5 cols): Logo, Description, Socials, Donate CTA --}}
            <div class="lg:col-span-5 space-y-5">

                {{-- Brand Logo --}}
                <a href="{{ url('/') }}"
                    class="inline-flex items-center gap-3 text-2xl font-extrabold tracking-tight uppercase">
                    <img src="{{ $logoUrl }}" alt="Live Link Logo" class="h-12 w-auto object-contain">
                    <div>
                        <span class="text-[#EF3D32]">LIFE</span>
                        <span class="text-gray-800">LINK</span>
                    </div>
                </a>

                {{-- Organization Description --}}
                <p class="text-sm leading-relaxed text-gray-600">
                    {{ $description }}
                </p>

                {{-- Social Media Icons --}}
                <div class="flex items-center gap-4 text-gray-800 text-base pt-1">
                    <a href="#" aria-label="Facebook" class="hover:text-[#EF3D32] transition">
                        <i class="fa-brands fa-facebook"></i>
                    </a>
                    <a href="#" aria-label="YouTube" class="hover:text-[#EF3D32] transition">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                    <a href="#" aria-label="X" class="hover:text-[#EF3D32] transition">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>
                    <a href="#" aria-label="TikTok" class="hover:text-[#EF3D32] transition">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                </div>

                {{-- Donate Button --}}
                <div class="pt-1">
                    <a href="{{ $donateUrl }}"
                        class="inline-block bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider px-6 py-3 transition">
                        DONATE
                    </a>
                </div>
            </div>

            {{-- Middle Column (2 cols): Pages Links --}}
            <div class="lg:col-span-2">
                <h3 class="text-sm font-bold text-gray-800 mb-4">Pages</h3>
                <ul class="space-y-3 text-sm text-gray-600">
                    <li><a href="#" class="hover:text-[#EF3D32] transition">News and Events</a></li>
                    <li><a href="#" class="hover:text-[#EF3D32] transition">About Us</a></li>
                    <li><a href="#" class="hover:text-[#EF3D32] transition">Campaign</a></li>
                    <li><a href="#" class="hover:text-[#EF3D32] transition">Contact</a></li>
                </ul>
            </div>

            {{-- Right Column (5 cols): Contact Us & Embedded Google Map --}}
            <div class="lg:col-span-5 space-y-5">
                <div>
                    <h3 class="text-sm font-bold text-gray-800 mb-4">Contact Us</h3>
                    <ul class="space-y-2.5 text-sm text-gray-600">

                        {{-- Phone Numbers --}}
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-phone text-[#EF3D32] mt-1 text-xs"></i>
                            <div>
                                @foreach ($phones as $phone)
                                    <a href="tel:{{ $phone }}"
                                        class="hover:text-[#EF3D32] transition">{{ $phone }}</a>
                                    @if (!$loop->last)
                                        ,
                                    @endif
                                @endforeach
                            </div>
                        </li>

                        {{-- Email Addresses --}}
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-envelope text-[#EF3D32] mt-1 text-xs"></i>
                            <div class="flex flex-wrap gap-1">
                                @foreach ($emails as $email)
                                    <a href="mailto:{{ $email }}"
                                        class="hover:text-[#EF3D32] transition">{{ $email }}</a>
                                    @if (!$loop->last)
                                        ,
                                    @endif
                                @endforeach
                            </div>
                        </li>

                        {{-- Location --}}
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot text-[#EF3D32] mt-1 text-xs"></i>
                            <span>{{ $address }}</span>
                        </li>

                    </ul>
                </div>

                {{-- Responsive Google Map Embed --}}
                <div class="w-full h-40 rounded-lg overflow-hidden border border-gray-200 shadow-xs">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3565.5590154106926!2d87.26907760429194!3d26.66259835116694!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39ef6c66e80fbfa9%3A0x38094d1a7c974283!2sItahari%2C%20Koshi%20Province!5e0!3m2!1sen!2snp!4v1795770760374!5m2!1sen!2snp"
                        width="600" height="450" style="border:0;" class="grayscale" allowfullscreen="" loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
            </div>

        </div>

        {{-- Centered Bottom Copyright --}}
        <div class="pt-6 border-t border-gray-100 text-center">
            <p class="text-xs sm:text-sm font-semibold text-gray-800">
                &copy;{{ $copyright }}
            </p>
        </div>

    </div>

    {{-- Floating Circular Scroll-to-Top Button --}}
    <button type="button" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" aria-label="Scroll to top"
        class="fixed bottom-6 right-6 w-11 h-11 rounded-full bg-[#EF3D32] hover:bg-[#d63228] text-white shadow-lg flex items-center justify-center transition cursor-pointer z-50">
        <i class="fa-solid fa-arrow-up text-sm"></i>
    </button>
</footer>
