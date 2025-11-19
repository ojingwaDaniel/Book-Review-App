@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-blue-50/30">
  <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

    {{-- Hero Section --}}
    <div class="mb-12 text-center">
      <div class="mb-4 inline-flex items-center gap-3 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 px-6 py-2 shadow-lg shadow-blue-500/30">
        <span class="text-3xl">📚</span>
        <span class="text-sm font-semibold uppercase tracking-wider text-white">Book Library</span>
      </div>
      <h1 class="mb-4 bg-gradient-to-r from-slate-900 via-blue-900 to-indigo-900 bg-clip-text text-5xl font-bold tracking-tight text-transparent sm:text-6xl">
        Explore Books
      </h1>
      <p class="text-lg text-slate-600">Search. Filter. Discover top-rated books from our curated collection.</p>
    </div>

    {{-- Search Bar --}}
    <form method="GET" action="{{ route('books.index') }}"
          class="mb-10 overflow-hidden rounded-3xl bg-white shadow-xl shadow-slate-200/60 ring-1 ring-slate-900/5">
      <div class="flex flex-col gap-4 p-6 md:flex-row md:items-center md:gap-4">

        <div class="relative flex-1">
          <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </div>
          <input type="text"
                 name="title"
                 placeholder="Search books by title..."
                 value="{{ request('title') }}"
                 class="h-14 w-full rounded-xl border-2 border-slate-200 bg-slate-50 pl-12 pr-4 text-slate-900 placeholder-slate-400 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10" />
        </div>

        <input type="hidden" name="filter" value="{{ request('filter') }}">

        <button type="submit" class="group relative h-14 overflow-hidden rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-8 font-semibold text-white shadow-lg shadow-blue-500/30 transition-all hover:scale-105 hover:shadow-xl hover:shadow-blue-500/40">
          <span class="relative z-10">Search</span>
          <div class="absolute inset-0 -z-0 bg-gradient-to-r from-blue-700 to-indigo-700 opacity-0 transition-opacity group-hover:opacity-100"></div>
        </button>

        <a href="{{ route('books.index') }}"
           class="h-14 rounded-xl bg-slate-100 px-8 font-semibold text-slate-700 shadow-sm transition-all hover:bg-slate-200 hover:shadow-md flex items-center justify-center">
          Reset
        </a>
      </div>
    </form>

    {{-- Filters --}}
    @php
        $filters = [
            '' => 'Latest',
            'popular_last_month' => 'Popular Last Month',
            'popular_last_6months' => 'Popular Last 6 Months',
            'highest_rated_last_month' => 'Highest Rated Last Month',
            'highest_rated_last_6months' => 'Highest Rated Last 6 Months',
        ];
    @endphp

    <div class="mb-10">
      <div class="mb-4 flex items-center gap-3">
        <svg class="h-5 w-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
        </svg>
        <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-600">Filter Books</h2>
      </div>

      <div class="flex flex-wrap gap-3">
        @foreach ($filters as $key => $label)
          <a href="{{ route('books.index', [...request()->query(), 'filter' => $key]) }}"
             class="group relative overflow-hidden rounded-full px-6 py-3 text-sm font-semibold transition-all hover:scale-105
             {{ request('filter') === $key || ($key === '' && request('filter') === null)
                  ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-500/30'
                  : 'bg-white text-slate-700 shadow-md shadow-slate-200/50 ring-1 ring-slate-900/5 hover:shadow-lg' }}">
            <span class="relative z-10">{{ $label }}</span>
            @if(request('filter') !== $key && !($key === '' && request('filter') === null))
              <div class="absolute inset-0 -z-0 bg-gradient-to-r from-slate-50 to-slate-100 opacity-0 transition-opacity group-hover:opacity-100"></div>
            @endif
          </a>
        @endforeach
      </div>
    </div>

    {{-- Books Grid --}}
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      @forelse ($books as $book)
        <article class="group relative overflow-hidden rounded-2xl bg-white shadow-lg shadow-slate-200/50 ring-1 ring-slate-900/5 transition-all hover:scale-[1.02] hover:shadow-xl hover:shadow-slate-200/60">
          <a href="{{ route('books.show', $book) }}" class="block p-6">

            {{-- Gradient Accent Bar --}}
            <div class="mb-4 h-1.5 w-16 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 transition-all group-hover:w-24"></div>

            {{-- Title --}}
            <h2 class="mb-2 text-xl font-bold leading-tight text-slate-900 transition-colors group-hover:text-blue-600">
              {{ $book->title }}
            </h2>

            {{-- Author --}}
            <p class="mb-4 flex items-center gap-2 text-slate-600">
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
              <span class="text-sm">{{ $book->author }}</span>
            </p>

            {{-- Divider --}}
            <div class="my-4 border-t border-slate-100"></div>

            {{-- Rating Section --}}
            <div class="space-y-2">
              <div class="flex items-center justify-between">

                {{-- Stars --}}
                <div class="flex items-center gap-0.5">
                  @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= floor($book->reviews_avg_rating))
                      <svg class="h-5 w-5 fill-yellow-400 text-yellow-400 transition-transform group-hover:scale-110" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                      </svg>
                    @elseif ($i - 0.5 <= $book->reviews_avg_rating)
                      <svg class="h-5 w-5 text-yellow-400 transition-transform group-hover:scale-110" viewBox="0 0 20 20">
                        <defs>
                          <linearGradient id="half-star-{{ $book->id }}-{{ $i }}">
                            <stop offset="50%" stop-color="currentColor"/>
                            <stop offset="50%" stop-color="#e5e7eb"/>
                          </linearGradient>
                        </defs>
                        <path fill="url(#half-star-{{ $book->id }}-{{ $i }})" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                      </svg>
                    @else
                      <svg class="h-5 w-5 fill-slate-200 text-slate-200" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                      </svg>
                    @endif
                  @endfor
                </div>

                {{-- Average Rating Badge --}}
                <span class="rounded-full bg-gradient-to-r from-blue-50 to-indigo-50 px-3 py-1 text-sm font-bold text-blue-700">
                  {{ number_format($book->reviews_avg_rating, 1) }}
                </span>
              </div>

              {{-- Review Count --}}
              <p class="flex items-center gap-1.5 text-sm text-slate-500">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                </svg>
                {{ number_format($book->reviews_count) }} {{ Str::plural('review', $book->reviews_count) }}
              </p>
            </div>

            {{-- Hover Arrow --}}
            <div class="absolute bottom-6 right-6 translate-x-2 opacity-0 transition-all group-hover:translate-x-0 group-hover:opacity-100">
              <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
              </svg>
            </div>
          </a>
        </article>

      @empty
        <div class="col-span-full flex flex-col items-center justify-center rounded-3xl bg-gradient-to-br from-slate-50 to-slate-100 py-20 px-6">
          <div class="mb-6 rounded-full bg-white p-8 shadow-xl shadow-slate-200/60">
            <svg class="h-20 w-20 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
          </div>
          <h3 class="mb-2 text-2xl font-bold text-slate-900">No books found</h3>
          <p class="mb-6 text-slate-600">Try adjusting your search or filters</p>
          <a href="{{ route('books.index') }}"
             class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-3 font-semibold text-white shadow-lg shadow-blue-500/30 transition-all hover:scale-105 hover:shadow-xl hover:shadow-blue-500/40">
            Reset Search
          </a>
        </div>
      @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-12 flex justify-center">
  <nav role="navigation" aria-label="Pagination Navigation" class="inline-flex items-center gap-2">
    {{ $books->links() }}
  </nav>
</div>

  </div>
</div>
@endsection
