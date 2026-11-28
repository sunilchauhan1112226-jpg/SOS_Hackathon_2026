<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Link || Request Hospital Affiliation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
    <x-header />

    <main class="max-w-xl mx-auto px-4 py-12">
        <div class="bg-white border border-gray-200 p-8">
            <h1 class="text-2xl font-extrabold text-gray-900 mb-1">Request Hospital Affiliation</h1>
            <p class="text-sm text-gray-500 mb-6">
                Select a hospital to request approval as a connected donor.
            </p>

            @if (session('success'))
                <div class="mb-5 bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-xs font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-[#EF3D32] px-4 py-3 text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('donor.hospital-request.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="hospital_profile_id" class="block text-xs font-bold text-gray-700 mb-1.5">
                        Select Hospital
                    </label>
                    <select id="hospital_profile_id" name="hospital_profile_id" required
                        class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32]">
                        <option value="">-- Choose a Hospital --</option>
                        @foreach ($hospitals as $hospital)
                            <option value="{{ $hospital->id }}" {{ old('hospital_profile_id') == $hospital->id ? 'selected' : '' }}>
                                {{ $hospital->hospital_name }} @if($hospital->address) — {{ $hospital->address }} @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="notes" class="block text-xs font-bold text-gray-700 mb-1.5">
                        Notes (Optional)
                    </label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Any availability details or message for the hospital..."
                        class="w-full bg-white border border-gray-200 px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#EF3D32]">{{ old('notes') }}</textarea>
                </div>

                <button type="submit"
                    class="w-full bg-[#EF3D32] hover:bg-[#d63228] text-white text-xs font-bold uppercase tracking-wider py-3.5 transition cursor-pointer">
                    Send Request to Hospital
                </button>
            </form>
        </div>
    </main>

    <x-footer />
</body>
</html>
