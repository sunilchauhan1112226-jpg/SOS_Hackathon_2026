<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>School Mngnt Syst || Blog: {{ $blog->title }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        * {
            font-family: "Google Sans", sans-serif;
        }
    </style>
</head>

<body>
    <x-layout>
        <main>
            <section class="max-w-7xl mt-4 mx-auto px-4 sm:px-6 lg:px-8 py-12 bg-gray-50/50 min-h-screen">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <article class="lg:col-span-8 order-2 lg:order-1 bg-white border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.05)] overflow-hidden">
                        @if ($blog->image)
                            <div class="aspect-[16/9] bg-gray-100 overflow-hidden">
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}"
                                    class="w-full h-full object-cover">
                            </div>
                        @endif
                        <div class="p-6 sm:p-8 lg:p-10">
                            <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500 mb-4">
                                <span class="text-[#dc2626] font-semibold uppercase tracking-wide">{{ $blog->category->name ?? 'Blog' }}</span>
                                <span aria-hidden="true">•</span>
                                <time datetime="{{ optional($blog->created_at)->format('Y-m-d') }}">
                                    {{ optional($blog->created_at)->format('M d, Y') }}
                                </time>
                            </div>
                            <h1 class="text-3xl sm:text-4xl font-extrabold leading-tight text-[#0f172a] mb-6">{{ $blog->title }}</h1>
                            <div class="prose max-w-none text-gray-700 leading-7">{!! $blog->content !!}</div>
                            <div class="mt-8 pt-6 border-t border-gray-100 flex items-center gap-3 text-sm font-semibold text-[#0f172a]">
                                <img src="{{ asset('build/assets/user.png') }}" alt="Admin"
                                    class="h-11 w-11 rounded-full object-cover bg-gray-100">
                                <span class="min-w-0 break-all">admin@ewpes.edu.np</span>
                            </div>
                        </div>
                    </article>

                    <aside class="lg:col-span-4 space-y-6 order-1 lg:order-2 lg:sticky lg:top-24">
                        <section class="bg-white p-6 border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.05)]">
                            <h2 class="text-base font-bold text-[#0f172a] pb-3 mb-5 border-b border-gray-100">Recent Posts</h2>
                            <div class="space-y-4">
                                @forelse ($latestblogs as $latest)
                                    <a href="{{ url('/blogs/' . $latest->id) }}" class="flex items-start gap-3.5 group">
                                        @if ($latest->image)
                                            <img src="{{ asset('storage/' . $latest->image) }}" alt="{{ $latest->title }}"
                                                class="w-16 h-16 object-cover shrink-0 bg-gray-100">
                                        @else
                                            <div class="w-16 h-16 shrink-0 bg-gray-100 flex items-center justify-center text-gray-400" aria-hidden="true">
                                                <i class="fa-regular fa-file-lines text-xl"></i>
                                            </div>
                                        @endif
                                        <div class="min-w-0 flex-1 pt-0.5">
                                            <h3 class="text-sm font-bold text-[#0f172a] line-clamp-2 group-hover:text-[#dc2626] transition-colors">
                                                {{ $latest->title }}
                                            </h3>
                                            <time datetime="{{ optional($latest->created_at)->format('Y-m-d') }}" class="text-xs text-gray-500 mt-1.5 block">
                                                <i class="fa-regular fa-calendar mr-1" aria-hidden="true"></i>
                                                {{ optional($latest->created_at)->format('M d, Y') }}
                                            </time>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-sm text-gray-500">No other recent blogs found.</p>
                                @endforelse
                            </div>
                        </section>

                        <section class="bg-white p-6 border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.05)]">
                            <h2 class="text-base font-bold text-[#0f172a] pb-3 mb-4 border-b border-gray-100">Categories</h2>
                            <ul class="divide-y divide-gray-100">
                                @forelse ($categories as $category)
                                    <li class="py-3 first:pt-0 last:pb-0">
                                        <a href="{{ url('/category/' . $category->slug) }}" class="text-sm text-gray-700 hover:text-[#dc2626] transition-colors">{{ $category->name }}</a>
                                    </li>
                                @empty
                                    <li class="text-sm text-gray-500">No categories found.</li>
                                @endforelse
                            </ul>
                        </section>
                    </aside>
                </div>
                <div class="flex justify-center mt-8">
                    <a href="{{ route('home') }}" class="px-4 py-2 bg-[#0f172a] text-white hover:bg-[#dc2626] transition-colors text-center">
                        Back to Home <i class="fa-regular fa-house ml-1" aria-hidden="true"></i>
                    </a>
                </div>
            </section>
        </main>
    </x-layout>
</body>

</html>
