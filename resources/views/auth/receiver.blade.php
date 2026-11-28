<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Live Link || Receiver Sign In</title>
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
    <x-header/>
    <main class="min-h-[calc(100vh-7rem)] grid grid-cols-1 lg:grid-cols-12">

        {{-- Left Half (6 cols): Top Logo, Centered Login Form, Bottom Copyright --}}
        <div class="lg:col-span-6 flex flex-col justify-between px-6 sm:px-12 lg:px-16 py-8 bg-white">



            {{-- Centered Login Form Container --}}
            <div class="w-full max-w-md mx-auto my-10">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">
                        Welcome Back
                    </h1>
                    <p class="text-sm text-gray-500">
                        Enter your email and password to access your receiver account.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 bg-red-50 border border-red-200 text-[#EF3D32] px-4 py-3 text-xs font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('receiver.login.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    {{-- Email Input --}}
                    <div>
                        <label for="email" class="block text-xs font-bold text-gray-700 mb-1.5">
                            Email
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                            placeholder="receiver@likelink.com"
                            class="w-full bg-white border border-gray-200 px-4 py-3 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32] transition">
                    </div>

                    {{-- Password Input with Eye Toggle --}}
                    <div>
                        <label for="password" class="block text-xs font-bold text-gray-700 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                placeholder="••••••••"
                                class="w-full bg-white border border-gray-200 px-4 py-3 pr-11 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32] transition">
                            <button type="button" id="toggle-password" aria-label="Show password"
                                class="absolute inset-y-0 right-0 px-3.5 text-gray-400 hover:text-gray-700 cursor-pointer">
                                <i id="eye-icon" class="fa-regular fa-eye-slash text-sm"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Remember Me & Forgot Password --}}
                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="inline-flex items-center gap-2 text-gray-500 cursor-pointer">
                            <input type="checkbox" name="remember" class="accent-[#EF3D32] w-3.5 h-3.5">
                            <span>Remember Me</span>
                        </label>

                        <a href="#" class="font-bold text-[#EF3D32] hover:underline">
                            Forgot Your Password?
                        </a>
                    </div>

                    {{-- Sharp Rectangular Primary Log In Button --}}
                    <button type="submit"
                        class="w-full bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider py-3.5 transition shadow-xs cursor-pointer">
                        Log In
                    </button>

                    {{-- Divider --}}
                    <div class="relative flex items-center justify-center my-4">
                        <div class="border-t border-gray-200 w-full"></div>
                        <span class="bg-white px-3 text-[11px] text-gray-400 whitespace-nowrap">Or Login With</span>
                        <div class="border-t border-gray-200 w-full"></div>
                    </div>

                    {{-- Social Login Buttons (Font Awesome Icons, Sharp Edges) --}}
                    <div class="grid grid-cols-1 gap-3">
                        <a href="{{ route('receiver.google.redirect') }}"
                            class="border border-gray-200 hover:border-gray-800 py-2.5 px-4 flex items-center justify-center gap-2 text-xs font-bold text-gray-700 transition">
                            <img src="{{ asset('imgs/gooogle.png') }}" alt="Google"
                                class="h-4 w-4 object-contain">
                            <span>Google</span>
                        </a>

                    </div>
                </form>

                {{-- Register Link --}}
                <p class="text-center text-xs text-gray-500 mt-7">
                    Don't Have An Account?
                    <a href="{{ route('receiver.signin') }}" class="font-bold text-[#EF3D32] hover:underline ml-1">
                        Register Now.
                    </a>
                </p>
            </div>

            {{-- Bottom Footer Attribution --}}
            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-gray-400">
                <span>Copyright &copy; {{ date('Y') }} Live Link Itahari.</span>
                <a href="#" class="hover:text-gray-700 transition">Privacy Policy</a>
            </div>

        </div>

        {{-- Right Half (6 cols): Brand Red Showcase Panel with Dashboard Preview --}}
        <div class="hidden lg:flex lg:col-span-6 p-4 bg-white">
            <div class="w-full bg-[#EF3D32] text-white p-12 xl:p-14 flex flex-col justify-between overflow-hidden relative">

                {{-- Top Headline --}}
                <div class="max-w-md z-10">
                    <h2 class="text-3xl xl:text-4xl font-extrabold leading-tight tracking-tight mb-3">
                        Effortlessly coordinate urgent blood requests.
                    </h2>
                    <p class="text-sm text-white/85 leading-relaxed">
                        Log in to track hospital requisitions, match with verified donors in Itahari, and manage live blood availability.
                    </p>
                </div>

                {{-- Mockup Dashboard Preview Card (Matches Reference Layout) --}}
                <div class="mt-8 bg-white text-gray-900 p-6 shadow-2xl border border-white/20 z-10">

                    {{-- Top 3 Metric Cards --}}
                    <div class="grid grid-cols-3 gap-3 mb-5">
                        <div class="bg-[#EF3D32] text-white p-3.5">
                            <p class="text-[10px] uppercase tracking-wider opacity-85">Active Donors</p>
                            <p class="text-xl font-extrabold mt-1">1,420+</p>
                            <span class="text-[10px] bg-white/20 px-1.5 py-0.5 mt-1 inline-block">Itahari &amp; Koshi</span>
                        </div>
                        <div class="bg-gray-50 border border-gray-100 p-3.5">
                            <p class="text-[10px] uppercase tracking-wider text-gray-400">Avg. Response</p>
                            <p class="text-xl font-extrabold text-gray-900 mt-1">14 mins</p>
                            <span class="text-[10px] text-emerald-600 font-bold">24/7 Active</span>
                        </div>
                        <div class="bg-gray-50 border border-gray-100 p-3.5">
                            <p class="text-[10px] uppercase tracking-wider text-gray-400">Units Fulfilled</p>
                            <p class="text-xl font-extrabold text-gray-900 mt-1">6,248</p>
                            <span class="text-[10px] text-[#EF3D32] font-bold">Lives Saved</span>
                        </div>
                    </div>

                    {{-- Recent Live Requests Table Preview --}}
                    <div class="border border-gray-100 p-4">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-xs font-extrabold text-gray-800">Recent Hospital Requests</p>
                            <span class="text-[10px] font-bold uppercase text-[#EF3D32]">Live Feed</span>
                        </div>
                        <div class="space-y-2.5 text-xs">
                            @foreach ([
                                ['O-', 'Itahari Hospital', '2 Pints', 'Matched'],
                                ['B+', 'BPKIHS Dharan', '1 Pint', 'In Progress'],
                                ['A+', 'Nobel Medical', '3 Pints', 'Matched'],
                            ] as [$grp, $hosp, $qty, $status])
                                <div class="flex items-center justify-between py-2 border-t border-gray-100">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-7 h-7 bg-[#EF3D32]/10 text-[#EF3D32] font-extrabold text-[11px] flex items-center justify-center">{{ $grp }}</span>
                                        <span class="font-bold text-gray-800">{{ $hosp }}</span>
                                    </div>
                                    <span class="text-gray-500">{{ $qty }}</span>
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 {{ $status === 'Matched' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $status }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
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
