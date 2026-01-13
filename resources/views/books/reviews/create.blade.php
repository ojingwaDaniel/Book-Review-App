@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-10">
                <a href="{{ route('books.show', $book) }}"
                    class="mb-6 inline-flex items-center text-blue-600 transition-colors hover:text-blue-800">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Book
                </a>
                <h1 class="mb-2 text-3xl font-bold text-gray-900">Add Your Review</h1>
                <p class="text-gray-600">Share your thoughts on <span
                        class="font-semibold text-gray-800">{{ $book->title }}</span></p>
            </div>
            @if ($errors->any())
                <div class="error-message mb-8 rounded-lg border-l-4 border-red-500 bg-red-50 p-6 shadow-sm">
                    <div class="flex items-start">
                        <!-- Error Icon -->
                        <div class="flex-shrink-0">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100">
                                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="ml-4 flex-1">
                            <h3 class="mb-2 text-lg font-semibold text-red-800">
                                Please fix the following errors:
                            </h3>

                            <ul class="space-y-2">
                                @foreach ($errors->all() as $error)
                                    <li class="flex items-start text-sm text-red-700">
                                        <svg class="mr-2 mt-0.5 h-4 w-4 flex-shrink-0" fill="currentColor"
                                            viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        {{ $error }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Close Button -->
                        <button type="button" onclick="this.closest('.error-message').remove()"
                            class="ml-4 flex-shrink-0 text-red-400 transition-colors hover:text-red-600 focus:outline-none">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Form Card -->
            <div class="rounded-xl bg-white p-8 shadow-md">
                <form action="{{ route('books.reviews.store', $book) }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Rating Dropdown -->
                    <div>
                        <label for="rating" class="mb-2 block text-sm font-medium text-gray-700">
                            Your Rating
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="rating" id="rating"
                                class="w-full cursor-pointer appearance-none rounded-lg border border-gray-300 bg-white px-4 py-3 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                required>
                                <option value="">Select a rating (1-5)</option>
                                @for ($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>
                                        {{ $i }} {{ $i == 1 ? 'star' : 'stars' }}
                                    </option>
                                @endfor
                            </select>
                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">1 = Poor, 5 = Excellent</p>
                        @error('rating')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Review Text -->
                    <div>
                        <label for="review" class="mb-2 block text-sm font-medium text-gray-700">
                            Your Review
                            <span class="text-red-500">*</span>
                        </label>
                        <textarea name="review" id="review" rows="6"
                            class="w-full resize-none rounded-lg border border-gray-300 px-4 py-3 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                            placeholder="What did you think of this book? Share your honest opinion..." required>{{ old('review') }}</textarea>
                        <p class="mt-1 text-sm text-gray-500">Be specific about what you liked or didn't like</p>
                        @error('review')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-6">
                        <button type="submit"
                            class="w-full rounded-lg bg-blue-600 px-4 py-3 font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Submit Review
                        </button>
                    </div>
                </form>
            </div>

            <!-- Simple Tips -->
            <div class="mt-8 rounded-lg bg-blue-50 p-6">
                <h3 class="mb-3 text-sm font-semibold uppercase tracking-wider text-blue-900">Review Tips</h3>
                <ul class="space-y-2 text-sm text-blue-800">
                    <li class="flex items-start">
                        <svg class="mr-2 mt-0.5 h-4 w-4 flex-shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        Be honest about your experience
                    </li>
                    <li class="flex items-start">
                        <svg class="mr-2 mt-0.5 h-4 w-4 flex-shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        Focus on the book, not the author
                    </li>
                    <li class="flex items-start">
                        <svg class="mr-2 mt-0.5 h-4 w-4 flex-shrink-0 text-blue-600" fill="currentColor"
                            viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        Avoid spoilers or use warnings
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <style>
        select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }
    </style>
@endsection
