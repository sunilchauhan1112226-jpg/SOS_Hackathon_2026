<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blog - LIFE LINK Itahari</title>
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

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body>
    <x-layout>
        <div class="bg-[#0F172A] text-white py-14 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-bold tracking-wider uppercase mb-4">
            <a href="{{ url('/') }}" class="text-gray-300 hover:text-white transition-colors">HOME</a>
            <span class="text-gray-500">/</span>
            <span class="text-[#e13b2d]">BLOG</span>
        </nav>

        <!-- Main Heading -->
        <h1 class="text-4xl sm:text-5xl font-bold tracking-tight leading-tight max-w-2xl mb-5">
            Blood Donation <span class="text-[#e13b2d]">Updates</span> &amp; Stories
        </h1>

        <!-- Subtitle -->
        <p class="text-gray-300 text-base sm:text-lg max-w-2xl leading-relaxed mb-9">
            Stay informed with the latest blood donation camps, donor stories, and life-saving health tips across Itahari and Koshi Province.
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center gap-4">
            <a href="#blogs-section"
                class="bg-[#e13b2d] hover:bg-[#c93023] text-white text-xs font-bold uppercase tracking-wider px-7 py-4 transition-colors">
                EXPLORE ARTICLES
            </a>

            <a href="{{ url('/request-blood') }}"
                class="border border-gray-600 hover:border-white text-white text-xs font-bold uppercase tracking-wider px-7 py-4 inline-flex items-center gap-2.5 transition-colors">
                REQUEST BLOOD
            </a>
        </div>
    </div>
</div>

     <main class="max-w-7xl mt-4 mx-auto px-4 sm:px-6 lg:px-8 py-12 bg-gray-50/50">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

    <!-- Left Content: Blog Posts Grid (8 columns on desktop) -->
    <div id="blogs-section" class="lg:col-span-8 order-2 lg:order-1">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Single Static Blog Card (Loop this block dynamically) -->
       @forelse($latestblogs as $latest)
    <article class="bg-white border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.05)] hover:shadow-[0_4px_20px_rgba(0,0,0,0.09)] transition-shadow flex flex-col">
        <a href="{{ url('/blogs/' . $latest->id) }}" class="block overflow-hidden bg-gray-100 aspect-[16/10]">
            @if ($latest->image)
                <img
                    src="{{ asset('storage/' . $latest->image) }}"
                    alt="{{ $latest->title }}"
                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                />
            @else
                <img
                    src="https://placehold.co{{ urlencode(Str::limit($latest->title, 20)) }}"
                    alt="{{ $latest->title }}"
                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                />
            @endif
        </a>

        <div class="p-6 flex flex-col flex-1">
            <div class="flex items-center gap-3 text-xs text-gray-500 mb-3">
                <span class="text-[#dc2626] font-semibold uppercase tracking-wide">
                    {{ $latest->category->name ?? 'Blog' }}
                </span>
                <span>•</span>
                <time datetime="{{ optional($latest->created_at)->format('Y-m-d') }}">
                    {{ optional($latest->created_at)->format('M d, Y') }}
                </time>
            </div>

            <h2 class="text-lg font-bold text-[#0f172a] leading-snug mb-3 hover:text-[#dc2626] transition-colors">
                <a href="{{ url('/blogs/' . $latest->id) }}">
                    {{ $latest->title }}
                </a>
            </h2>

            <p class="text-sm text-gray-600 line-clamp-2 mb-5">
                {{ Str::limit(strip_tags($latest->description ?? $latest->content ?? ''), 120) }}
            </p>

            <div class="mt-auto pt-4 border-t border-gray-100">
                <a href="{{ url('/blogs/' . $latest->id) }}" class="text-xs font-bold uppercase tracking-wider text-[#0f172a] hover:text-[#dc2626] transition-colors inline-flex items-center gap-1.5">
                    Read More
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </article>
@empty
    <p class="text-sm text-gray-500 py-2">No other recent blogs found.</p>
@endforelse

        <!-- End Single Static Blog Card -->

      </div>
    </div>

    <!-- Right Sidebar (4 columns on desktop) -->
    <aside class="lg:col-span-4 space-y-6 order-1 lg:order-2">

      <!-- Search Widget -->
      <div class="bg-white p-6 border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.05)]">
        <form action="#" method="GET" class="relative">
          <input
            type="text"
            name="search"
            placeholder="Searching..."
            class="w-full bg-[#f8fafc] border border-gray-200 pl-4 pr-10 py-3 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-[#0f172a] transition"
          />
          <button type="submit" aria-label="Search" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-500 hover:text-[#0f172a]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>
          </button>
        </form>
      </div>

      <!-- Recent Posts Widget -->
      <div class="bg-white p-6 border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.05)]">
        <h3 class="text-base font-bold text-[#0f172a] pb-3 mb-5 border-b border-gray-100 relative after:content-[''] after:absolute after:left-0 after:bottom-[-1px] after:w-8 after:h-[2px] after:bg-[#dc2626]">
          Recent Posts
        </h3>

        <div class="space-y-4 sticky top-[calc(0-7rem)]">
          @foreach ($latestblogs as $latest)
              <!-- Single Static Recent Post -->
          <a href="#" class="flex items-start gap-3.5 group">
            <img
              src="{{ asset('storage/' . $latest->image) }}"
              alt="{{ $latest->title }}"
              class="w-16 h-16 object-cover flex-shrink-0 bg-gray-100"
            />
            <div class="min-w-0 flex-1 pt-0.5">
              <h4 class="text-sm font-bold text-[#0f172a] truncate group-hover:text-[#dc2626] transition-colors">
                {{ $latest->title }}
              </h4>
              <div class="flex items-center gap-1.5 text-xs text-gray-500 mt-1.5">
                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <time datetime="2024-06-16">$latest->created_at)->format('M d, Y') }}</time>
              </div>
            </div>
          </a>
          @endforeach
        </div>
      </div>

      <!-- Categories Widget -->
      <div class="bg-white p-6 border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.05)]">
        <h3 class="text-base font-bold text-[#0f172a] pb-3 mb-4 border-b border-gray-100 relative after:content-[''] after:absolute after:left-0 after:bottom-[-1px] after:w-8 after:h-[2px] after:bg-[#dc2626]">
          Categories
        </h3>

        @foreach ($categories as $category)
            <ul class="space-y-2.5">
          <li>
            <a href="#" class="text-sm text-gray-700 hover:text-[#dc2626] transition-colors flex items-center justify-between">
              <span>{{$category->name}}</span>
            </a>
          </li>
        </ul>
        @endforeach
      </div>

    </aside>

  </div>
</main>


    </x-layout>

    <!-- Live Search Filter Script -->
    <script>
        const searchInput = document.getElementById('search-input');
        const articles = document.querySelectorAll('#blog-posts-container article');

        searchInput.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase();
            articles.forEach(article => {
                const text = article.innerText.toLowerCase();
                article.style.display = text.includes(term) ? 'flex' : 'none';
            });
        });
    </script>
</body>

</html>
