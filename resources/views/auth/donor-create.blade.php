<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Link || Donor Registration</title>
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
<body class="min-h-screen bg-white text-gray-900 antialiased">
    <x-header />

    <main class="max-w-xl mx-auto px-6 py-10">
        <div class="text-center mb-7">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">
                Request Donor Account
            </h1>
            <p class="text-sm text-gray-500">
                Select a hospital to verify and approve your donor profile.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-[#EF3D32] px-4 py-3 text-xs font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('donor.register.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-bold text-gray-700 mb-1.5">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-gray-700 mb-1.5">Phone Number</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                        class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 mb-1.5">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">
                </div>

                <div>
                    <label for="city" class="block text-xs font-bold text-gray-700 mb-1.5">City</label>
                    <input type="text" id="city" name="city" value="{{ old('city', 'Itahari') }}" required
                        class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="blood_group" class="block text-xs font-bold text-gray-700 mb-1.5">Blood Group</label>
                    <select id="blood_group" name="blood_group" required
                        class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">
                        <option value="">-- Select Blood Group --</option>
                        @foreach ($bloodGroups as $group)
                            <option value="{{ $group->value }}" {{ old('blood_group') === $group->value ? 'selected' : '' }}>
                                {{ $group->value }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="hospital_profile_id" class="block text-xs font-bold text-gray-700 mb-1.5">Select Hospital</label>
                    <select id="hospital_profile_id" name="hospital_profile_id" required
                        class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">
                        <option value="">-- Choose Hospital --</option>
                        @foreach ($hospitals as $hospital)
                            <option value="{{ $hospital->id }}" {{ old('hospital_profile_id') == $hospital->id ? 'selected' : '' }}>
                                {{ $hospital->hospital_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="notes" class="block text-xs font-bold text-gray-700 mb-1.5">Message to Hospital (Optional)</label>
                <textarea id="notes" name="notes" rows="2" placeholder="Previous donation details or availability..."
                    class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">{{ old('notes') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold text-gray-700 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-gray-700 mb-1.5">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:border-[#EF3D32]">
                </div>
            </div>

            <label class="inline-flex items-start gap-2 text-xs text-gray-500 cursor-pointer">
                <input type="checkbox" name="terms" required class="accent-[#EF3D32] w-3.5 h-3.5 mt-0.5">
                <span>I confirm my health and blood group details are accurate.</span>
            </label>

            <button type="submit"
                class="w-full bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider py-3.5 transition cursor-pointer">
                Submit Donor Request
            </button>
        </form>

        <p class="text-center text-xs text-gray-500 mt-6">
            Already approved?
            <a href="{{ route('donor.login') }}" class="font-bold text-[#EF3D32] hover:underline ml-1">Log In Here.</a>
        </p>
    </main>

    <x-footer />
</body>
</html>
