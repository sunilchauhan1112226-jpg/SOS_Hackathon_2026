<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Live Link || Receiver Registration</title>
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

<body class="min-h-screen bg-white text-gray-900 antialiased">
    <x-header />
    <main class="min-h-[calc(100vh-7rem)] grid grid-cols-1 lg:grid-cols-12">
        {{-- Left Half (6 cols): Top Logo, Centered Registration Form, Bottom Copyright --}}
        <div class="lg:col-span-6 flex flex-col justify-between px-6 sm:px-12 lg:px-16 py-8 bg-white">


            {{-- Centered Registration Form Container --}}
            <div class="w-full max-w-md mx-auto my-8">
                <div class="text-center mb-7">
                    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">
                        Create Receiver Account
                    </h1>
                    <p class="text-sm text-gray-500">
                        Register to post urgent blood requests and connect with verified donors.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 bg-red-50 border border-red-200 text-[#EF3D32] px-4 py-3 text-xs font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('receiver.register.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    {{-- Full Name & Phone Number --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-bold text-gray-700 mb-1.5">
                                Full Name
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                autofocus placeholder="Aarav Shrestha"
                                class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32] transition">
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold text-gray-700 mb-1.5">
                                Phone Number
                            </label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                                placeholder="98XXXXXXXX"
                                class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32] transition">
                        </div>
                    </div>

                    {{-- Email & City --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-xs font-bold text-gray-700 mb-1.5">
                                Email Address
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                placeholder="you@likelink.com"
                                class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32] transition">
                        </div>

                        <div>
                            <label for="city" class="block text-xs font-bold text-gray-700 mb-1.5">
                                City / Location
                            </label>
                            <select id="city" name="city" required
                                class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32] transition">

                                <optgroup label="Koshi Province">
                                    <option value="Itahari"
                                        {{ old('city', 'Itahari') === 'Itahari' ? 'selected' : '' }}>Itahari</option>
                                    <option value="Biratnagar" {{ old('city') === 'Biratnagar' ? 'selected' : '' }}>
                                        Biratnagar</option>
                                    <option value="Dharan" {{ old('city') === 'Dharan' ? 'selected' : '' }}>Dharan
                                    </option>
                                    <option value="Inaruwa" {{ old('city') === 'Inaruwa' ? 'selected' : '' }}>Inaruwa
                                    </option>
                                    <option value="Damak" {{ old('city') === 'Damak' ? 'selected' : '' }}>Damak
                                    </option>
                                    <option value="Birtamode" {{ old('city') === 'Birtamode' ? 'selected' : '' }}>
                                        Birtamode</option>
                                    <option value="Bhadrapur" {{ old('city') === 'Bhadrapur' ? 'selected' : '' }}>
                                        Bhadrapur</option>
                                    <option value="Mechinagar" {{ old('city') === 'Mechinagar' ? 'selected' : '' }}>
                                        Mechinagar</option>
                                    <option value="Urlabari" {{ old('city') === 'Urlabari' ? 'selected' : '' }}>
                                        Urlabari</option>
                                    <option value="Sundarharaicha"
                                        {{ old('city') === 'Sundarharaicha' ? 'selected' : '' }}>Sundarharaicha
                                    </option>
                                    <option value="Triyuga (Gaighat)"
                                        {{ old('city') === 'Triyuga (Gaighat)' ? 'selected' : '' }}>Triyuga (Gaighat)
                                    </option>
                                    <option value="Dhankuta" {{ old('city') === 'Dhankuta' ? 'selected' : '' }}>
                                        Dhankuta</option>
                                    <option value="Ilam" {{ old('city') === 'Ilam' ? 'selected' : '' }}>Ilam</option>
                                </optgroup>

                                <optgroup label="Madhesh Province">
                                    <option value="Janakpur" {{ old('city') === 'Janakpur' ? 'selected' : '' }}>
                                        Janakpur</option>
                                    <option value="Birgunj" {{ old('city') === 'Birgunj' ? 'selected' : '' }}>Birgunj
                                    </option>
                                    <option value="Rajbiraj" {{ old('city') === 'Rajbiraj' ? 'selected' : '' }}>
                                        Rajbiraj</option>
                                    <option value="Lahan" {{ old('city') === 'Lahan' ? 'selected' : '' }}>Lahan
                                    </option>
                                    <option value="Kalaiya" {{ old('city') === 'Kalaiya' ? 'selected' : '' }}>Kalaiya
                                    </option>
                                    <option value="Jaleshwar" {{ old('city') === 'Jaleshwar' ? 'selected' : '' }}>
                                        Jaleshwar</option>
                                    <option value="Malangwa" {{ old('city') === 'Malangwa' ? 'selected' : '' }}>
                                        Malangwa</option>
                                    <option value="Gaur" {{ old('city') === 'Gaur' ? 'selected' : '' }}>Gaur</option>
                                </optgroup>

                                <optgroup label="Bagmati Province">
                                    <option value="Kathmandu" {{ old('city') === 'Kathmandu' ? 'selected' : '' }}>
                                        Kathmandu</option>
                                    <option value="Lalitpur" {{ old('city') === 'Lalitpur' ? 'selected' : '' }}>
                                        Lalitpur</option>
                                    <option value="Bhaktapur" {{ old('city') === 'Bhaktapur' ? 'selected' : '' }}>
                                        Bhaktapur</option>
                                    <option value="Bharatpur (Chitwan)"
                                        {{ old('city') === 'Bharatpur (Chitwan)' ? 'selected' : '' }}>Bharatpur
                                        (Chitwan)</option>
                                    <option value="Hetauda" {{ old('city') === 'Hetauda' ? 'selected' : '' }}>Hetauda
                                    </option>
                                    <option value="Banepa" {{ old('city') === 'Banepa' ? 'selected' : '' }}>Banepa
                                    </option>
                                    <option value="Dhulikhel" {{ old('city') === 'Dhulikhel' ? 'selected' : '' }}>
                                        Dhulikhel</option>
                                    <option value="Bidur" {{ old('city') === 'Bidur' ? 'selected' : '' }}>Bidur
                                    </option>
                                </optgroup>

                                <optgroup label="Gandaki Province">
                                    <option value="Pokhara" {{ old('city') === 'Pokhara' ? 'selected' : '' }}>Pokhara
                                    </option>
                                    <option value="Baglung" {{ old('city') === 'Baglung' ? 'selected' : '' }}>Baglung
                                    </option>
                                    <option value="Gorkha" {{ old('city') === 'Gorkha' ? 'selected' : '' }}>Gorkha
                                    </option>
                                    <option value="Waling" {{ old('city') === 'Waling' ? 'selected' : '' }}>Waling
                                    </option>
                                    <option value="Vyas (Damauli)"
                                        {{ old('city') === 'Vyas (Damauli)' ? 'selected' : '' }}>Vyas (Damauli)
                                    </option>
                                    <option value="Kawasoti" {{ old('city') === 'Kawasoti' ? 'selected' : '' }}>
                                        Kawasoti</option>
                                </optgroup>

                                <optgroup label="Lumbini Province">
                                    <option value="Butwal" {{ old('city') === 'Butwal' ? 'selected' : '' }}>Butwal
                                    </option>
                                    <option value="Siddharthanagar (Bhairahawa)"
                                        {{ old('city') === 'Siddharthanagar (Bhairahawa)' ? 'selected' : '' }}>
                                        Siddharthanagar (Bhairahawa)</option>
                                    <option value="Nepalgunj" {{ old('city') === 'Nepalgunj' ? 'selected' : '' }}>
                                        Nepalgunj</option>
                                    <option value="Ghorahi" {{ old('city') === 'Ghorahi' ? 'selected' : '' }}>Ghorahi
                                    </option>
                                    <option value="Tulsipur" {{ old('city') === 'Tulsipur' ? 'selected' : '' }}>
                                        Tulsipur</option>
                                    <option value="Tilottama" {{ old('city') === 'Tilottama' ? 'selected' : '' }}>
                                        Tilottama</option>
                                    <option value="Tansen" {{ old('city') === 'Tansen' ? 'selected' : '' }}>Tansen
                                    </option>
                                </optgroup>

                                <optgroup label="Karnali Province">
                                    <option value="Birendranagar (Surkhet)"
                                        {{ old('city') === 'Birendranagar (Surkhet)' ? 'selected' : '' }}>Birendranagar
                                        (Surkhet)</option>
                                    <option value="Jumla" {{ old('city') === 'Jumla' ? 'selected' : '' }}>Jumla
                                    </option>
                                    <option value="Dailekh" {{ old('city') === 'Dailekh' ? 'selected' : '' }}>Dailekh
                                    </option>
                                </optgroup>

                                <optgroup label="Sudurpashchim Province">
                                    <option value="Dhangadhi" {{ old('city') === 'Dhangadhi' ? 'selected' : '' }}>
                                        Dhangadhi</option>
                                    <option value="Bhimdatta (Mahendranagar)"
                                        {{ old('city') === 'Bhimdatta (Mahendranagar)' ? 'selected' : '' }}>Bhimdatta
                                        (Mahendranagar)</option>
                                    <option value="Tikapur" {{ old('city') === 'Tikapur' ? 'selected' : '' }}>Tikapur
                                    </option>
                                    <option value="Dipayal Silgadhi"
                                        {{ old('city') === 'Dipayal Silgadhi' ? 'selected' : '' }}>Dipayal Silgadhi
                                    </option>
                                </optgroup>

                            </select>
                        </div>

                    </div>

                    {{-- Password & Confirm Password --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-bold text-gray-700 mb-1.5">
                                Password
                            </label>
                            <div class="relative">
                                <input type="password" id="password" name="password" required
                                    placeholder="••••••••"
                                    class="w-full bg-white border border-gray-200 px-4 py-2.5 pr-10 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32] transition">
                                <button type="button" id="toggle-password" aria-label="Show password"
                                    class="absolute inset-y-0 right-0 px-3 text-gray-400 hover:text-gray-700 cursor-pointer">
                                    <i id="eye-icon" class="fa-regular fa-eye-slash text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-gray-700 mb-1.5">
                                Confirm Password
                            </label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                placeholder="••••••••"
                                class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32] transition">
                        </div>
                    </div>

                    {{-- Terms Agreement --}}
                    <div class="pt-1">
                        <label class="inline-flex items-start gap-2 text-xs text-gray-500 cursor-pointer">
                            <input type="checkbox" name="terms" required
                                class="accent-[#EF3D32] w-3.5 h-3.5 mt-0.5">
                            <span>
                                I confirm that all patient and hospital requests I submit will be genuine and agree to
                                Live Link's
                                <a href="#" class="text-[#EF3D32] font-bold hover:underline">Terms &amp; Privacy
                                    Policy</a>.
                            </span>
                        </label>
                    </div>

                    {{-- Sharp Rectangular Primary Register Button --}}
                    <button type="submit"
                        class="w-full bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider py-3.5 transition shadow-xs cursor-pointer">
                        Create Account
                    </button>

                    {{-- Divider --}}
                    <div class="relative flex items-center justify-center my-3">
                        <div class="border-t border-gray-200 w-full"></div>
                        <span class="bg-white px-3 text-[11px] text-gray-400 whitespace-nowrap">Or Register With</span>
                        <div class="border-t border-gray-200 w-full"></div>
                    </div>


                    <div class="grid grid-cols-1 gap-3">
                        <a href="{{ route('receiver.google.redirect') }}"
                            class="border border-gray-200 hover:border-gray-800 py-2.5 px-4 flex items-center justify-center gap-2 text-xs font-bold text-gray-700 transition">
                            <img src="{{ asset('imgs/gooogle.png') }}" alt="Google"
                                class="h-4 w-4 object-contain">
                            <span>Google</span>
                        </a>

                    </div>
                </form>

                {{-- Sign In Link --}}
                <p class="text-center text-xs text-gray-500 mt-6">
                    Already Have An Account?
                    <a href="{{ route('receiver.login') }}" class="font-bold text-[#EF3D32] hover:underline ml-1">
                        Log In Here.
                    </a>
                </p>
            </div>

            {{-- Bottom Footer Attribution --}}
            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-gray-400">
                <span>Copyright &copy; {{ date('Y') }} Live Link Itahari.</span>
                <a href="#" class="hover:text-gray-700 transition">Privacy Policy</a>
            </div>
        </div>

        {{-- Right Half (6 cols): Brand Red Showcase Panel --}}
        <div class="hidden lg:flex lg:col-span-6 p-4 bg-white">
            <div
                class="w-full bg-[#EF3D32] text-white p-12 xl:p-14 flex flex-col justify-between overflow-hidden relative">

                {{-- Top Headline --}}
                <div class="max-w-md z-10">
                    <h2 class="text-3xl xl:text-4xl font-extrabold leading-tight tracking-tight mb-3">
                        Instant access to voluntary donors across Koshi Province.
                    </h2>
                    <p class="text-sm text-white/85 leading-relaxed">
                        Create an account once to broadcast emergency blood needs, verify donor availability, and
                        coordinate hospital delivery faster.
                    </p>
                </div>

                {{-- Step-by-Step Receiver Workflow Preview Card --}}
                <div class="mt-8 bg-white text-gray-900 p-6 shadow-2xl border border-white/20 z-10 space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-gray-800">How Live Link Helps
                            Receivers</p>
                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-[#EF3D32]/10 text-[#EF3D32]">Free
                            Service</span>
                    </div>

                    <div class="space-y-3 text-xs">
                        @foreach ([['1', 'Post Requisition', 'Enter patient blood group, hospital in Itahari/Dharan/Biratnagar, and pints needed.'], ['2', 'Instant Donor Alert', 'Nearby eligible donors with matching blood groups receive immediate notifications.'], ['3', 'Direct Coordination', 'Connect directly with responding donors and track fulfillment in real time.']] as [$num, $title, $desc])
                            <div class="flex items-start gap-3.5 p-3 bg-gray-50 border border-gray-100">
                                <span
                                    class="w-7 h-7 bg-[#EF3D32] text-white font-extrabold flex items-center justify-center shrink-0">
                                    {{ $num }}
                                </span>
                                <div>
                                    <h3 class="font-bold text-gray-900">{{ $title }}</h3>
                                    <p class="text-gray-500 mt-0.5 leading-relaxed">{{ $desc }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

    </main>

    <script>
        const toggleBtn = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');

        if (toggleBtn && passwordInput && eyeIcon) {
            toggleBtn.addEventListener('click', () => {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                eyeIcon.classList.toggle('fa-eye-slash', !isPassword);
                eyeIcon.classList.toggle('fa-eye', isPassword);
            });
        }
    </script>
</body>

</html>
