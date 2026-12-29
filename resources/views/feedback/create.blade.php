@extends('layouts.app')

@section('title', 'Submit Feedback')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Submit Feedback</h1>
        <p class="text-gray-600">We'd love to hear your thoughts and suggestions</p>
    </div>

    <div class="bg-white rounded-lg shadow p-8">
        <form action="{{ route('feedback.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Your Name</label>
                <input type="text" value="{{ auth()->user()->name }}" disabled
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-600">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Rating (Optional)</label>
                <div class="flex gap-2">
                    @for($i = 1; $i <= 5; $i++)
                    <label class="cursor-pointer">
                        <input type="radio" name="rating" value="{{ $i }}" class="sr-only peer" {{ old('rating') == $i ? 'checked' : '' }}>
                        <div class="w-12 h-12 flex items-center justify-center border-2 border-gray-300 rounded-lg peer-checked:border-accent-500 peer-checked:bg-accent-50 hover:border-accent-300 transition-colors">
                            <span class="text-lg font-semibold text-gray-700 peer-checked:text-accent-600">{{ $i }}</span>
                        </div>
                    </label>
                    @endfor
                </div>
                <p class="text-sm text-gray-500 mt-2">1 = Poor, 5 = Excellent</p>
                @error('rating')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Your Feedback *</label>
                <textarea name="message" rows="6" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 @error('message') border-red-500 @enderror" 
                          placeholder="Tell us what you think about our service..."
                          required>{{ old('message') }}</textarea>
                @error('message')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-4">
                <a href="{{ url()->previous() }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-accent-600 hover:bg-accent-700 text-white rounded-lg font-medium transition-colors">
                    Submit Feedback
                </button>
            </div>
        </form>
    </div>

    <!-- Why Feedback Matters -->
    <div class="mt-8 bg-primary-50 border border-primary-200 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-primary-900 mb-2">Why Your Feedback Matters</h3>
        <p class="text-primary-800">Your feedback helps us improve our products and services. We carefully review every submission to make your shopping experience better.</p>
    </div>
</div>
@endsection