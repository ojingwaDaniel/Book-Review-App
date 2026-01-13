@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">

            <!-- Back Button -->
            <div class="mb-8">
                <a href="{{ route('books.index') }}"
                    class="group inline-flex items-center gap-2 text-sm font-medium text-slate-600 transition-all hover:text-slate-900">
                    <svg class="h-4 w-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Books
                </a>
            </div>
            @if (session('success'))
                <div class="mb-6 rounded-r-lg border-l-4 border-green-500 bg-green-50 p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">
                                {{ session('success') }}
                            </p>
                        </div>
                        <div class="ml-auto pl-3">
                            <button type="button" onclick="this.closest('div[role=\'alert\']').remove()"
                                class="text-green-500 hover:text-green-700 focus:outline-none">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Book Header Card -->
            <div class="mb-12 overflow-hidden rounded-3xl bg-white shadow-xl shadow-slate-200/50 ring-1 ring-slate-900/5">
                <div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 px-8 py-6 sm:px-12">
                    <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
                        <div class="flex-1">
                            <h1 class="mb-3 text-4xl font-bold text-white drop-shadow-lg sm:text-5xl">
                                {{ $book->title }}
                            </h1>
                            <p class="mb-4 text-xl text-white/90 sm:text-2xl">
                                by <span class="font-semibold">{{ $book->author }}</span>
                            </p>

                            <!-- Rating Display -->
                            <div class="inline-flex items-center gap-4 rounded-2xl bg-white/20 px-6 py-3 backdrop-blur-sm">
                                <x-star-rating :rating="$book->reviews_avg_rating" />
                                <div class="h-8 w-px bg-white/30"></div>
                                <span class="text-sm font-medium text-white/90">
                                    {{ number_format($book->reviews_count) }}
                                    {{ Str::plural('review', $book->reviews_count) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            <div>
                <div class="mb-8 flex items-center justify-between">
                    <h2 class="text-3xl font-bold text-slate-900">Reader Reviews</h2>
                    <a href="{{ route('books.reviews.create', $book) }}"
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 px-6 py-3 font-semibold text-white shadow-lg shadow-indigo-500/30 transition-all hover:scale-105 hover:shadow-xl hover:shadow-indigo-500/40">
                        Write a Review
                    </a>
                </div>

                <div class="space-y-6">
                    @forelse ($book->reviews as $review)
                        <article
                            class="group overflow-hidden rounded-2xl bg-white p-8 shadow-lg shadow-slate-200/50 ring-1 ring-slate-900/5 transition-all hover:shadow-xl hover:shadow-slate-200/60">
                            <div class="mb-6 flex items-start justify-between">
                                <div class="flex items-center gap-4">
                                    <!-- User Avatar Placeholder -->
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-indigo-400 to-purple-400 text-lg font-bold text-white shadow-lg">
                                        {{ $review->rating }}
                                    </div>
                                    <div>
                                        <div class="mb-1 flex items-center gap-2">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg class="{{ $i <= $review->rating ? 'fill-yellow-400 text-yellow-400' : 'fill-slate-200 text-slate-200' }} h-5 w-5"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endfor
                                        </div>
                                        <p class="text-sm font-medium text-slate-500">Reviewed by Anonymous Reader</p>
                                    </div>
                                </div>
                                <time class="rounded-full bg-slate-100 px-4 py-2 text-sm font-medium text-slate-600">
                                    {{ $review->created_at->format('M j, Y') }}
                                </time>
                            </div>

                            <p class="leading-relaxed text-slate-700">{{ $review->review }}</p>

                            <!-- Helpful Actions -->
                            <div class="mt-6 flex items-center gap-4 border-t border-slate-100 pt-4">
                                <button
                                    class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                                    </svg>
                                    Helpful
                                </button>
                                <button
                                    class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    Reply
                                </button>
                            </div>
                        </article>
                    @empty
                        <div
                            class="flex flex-col items-center justify-center rounded-3xl bg-gradient-to-br from-slate-50 to-slate-100 py-20">
                            <div class="mb-6 rounded-full bg-white p-6 shadow-lg">
                                <svg class="h-16 w-16 text-slate-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                </svg>
                            </div>
                            <h3 class="mb-2 text-2xl font-bold text-slate-900">No reviews yet</h3>
                            <p class="mb-6 text-slate-600">Be the first to share your thoughts about this book!</p>
                            <button
                                class="rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 px-8 py-3 font-semibold text-white shadow-lg shadow-indigo-500/30 transition-all hover:scale-105 hover:shadow-xl hover:shadow-indigo-500/40">
                                Write the First Review
                            </button>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
@endsection
