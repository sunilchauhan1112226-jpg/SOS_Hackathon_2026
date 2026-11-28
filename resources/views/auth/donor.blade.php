<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Link || Donor Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * {
            font-family: "Google Sans", sans-serif;
            font-style: normal;
        }

        @keyframes toast-progress {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }

        .toast-progress {
            animation: toast-progress 4.5s linear forwards;
        }
    </style>
</head>

<body class="min-h-screen bg-white text-gray-900 antialiased">

    <x-header />

    <main class="max-w-md mx-auto px-6 py-16">

        <!-- Heading -->
        <div class="text-center mb-9">

            <div class="w-14 h-14 mx-auto mb-5 bg-red-50 flex items-center justify-center rounded-full">
                <i class="fa-solid fa-droplet text-[#EF3D32] text-2xl"></i>
            </div>

            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">
                Donor Login
            </h1>

            <p class="text-sm text-gray-500">
                Welcome back! Log in to manage your donor account.
            </p>

        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="mb-5 bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-xs font-medium">
                <i class="fa-solid fa-circle-check mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Message -->
        @if ($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-[#EF3D32] px-4 py-3 text-xs font-medium">
                <i class="fa-solid fa-circle-exclamation mr-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Login Form -->
        <form action="{{ route('donor.login.submit') }}" method="POST" class="space-y-5">

            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-bold text-gray-700 mb-2">
                    Email Address
                </label>

                <div class="relative">

                    <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        required
                        autofocus
                        autocomplete="email"
                        class="w-full bg-white border border-gray-200 pl-11 pr-4 py-3 text-sm focus:outline-none focus:border-[#EF3D32] transition">

                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-bold text-gray-700 mb-2">
                    Password
                </label>

                <div class="relative">

                    <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                        class="w-full bg-white border border-gray-200 pl-11 pr-12 py-3 text-sm focus:outline-none focus:border-[#EF3D32] transition">

                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#EF3D32] transition"
                        aria-label="Toggle password visibility">

                        <i id="password-icon" class="fa-regular fa-eye"></i>

                    </button>

                </div>
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">

                <label class="inline-flex items-center gap-2 text-xs text-gray-500 cursor-pointer">

                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                        class="accent-[#EF3D32] w-3.5 h-3.5">

                    Remember me

                </label>

            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                class="w-full bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider py-4 transition cursor-pointer">

                <i class="fa-solid fa-right-to-bracket mr-2"></i>
                Login to Donor Account

            </button>

        </form>

        <!-- Registration Link -->
        <div class="text-center mt-8 pt-6 border-t border-gray-100">

            <p class="text-xs text-gray-500 mb-3">
                Don't have a donor account yet?
            </p>

            <a
                href="{{ route('donor.register') }}"
                class="inline-flex items-center gap-2 text-xs font-bold text-[#EF3D32] hover:underline">

                Create Donor Account
                <i class="fa-solid fa-arrow-right text-[10px]"></i>

            </a>

        </div>

        <!-- Hospital Approval Notice -->
        <div class="mt-7 bg-gray-50 border border-gray-100 p-4">

            <div class="flex items-start gap-3">

                <i class="fa-solid fa-shield-halved text-[#EF3D32] mt-0.5"></i>

                <div>

                    <h3 class="text-xs font-bold text-gray-800 mb-1">
                        Hospital Approval Required
                    </h3>

                    <p class="text-[11px] text-gray-500 leading-relaxed">
                        New donor accounts must be approved by their selected hospital before login access is granted.
                    </p>

                </div>

            </div>

        </div>

    </main>

    <x-footer />

    <!-- Password Visibility -->
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('password-icon');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

</body>

</html>
```
