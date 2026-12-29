@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Section -->
    <div class="text-center mb-16">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">About School Supplies Ngani</h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Your trusted partner for quality school supplies, providing students and educators with everything they need to succeed.
        </p>
    </div>

    <!-- Mission & Vision -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="bg-primary-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-3">Our Mission</h2>
            <p class="text-gray-600">
                To provide high-quality, affordable school supplies that empower students to reach their full potential. We are committed to making education accessible through reliable products and excellent service.
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="bg-accent-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-3">Our Vision</h2>
            <p class="text-gray-600">
                To become the leading school supplies provider, recognized for innovation, quality, and customer satisfaction. We envision a future where every student has access to the tools they need to succeed.
            </p>
        </div>
    </div>

    <!-- Features -->
    <div class="mb-16">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Why Choose Us?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Quality Products</h3>
                <p class="text-gray-600">We source only the best quality school supplies from trusted manufacturers.</p>
            </div>

            <div class="text-center">
                <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Affordable Prices</h3>
                <p class="text-gray-600">Competitive pricing ensures education remains accessible to everyone.</p>
            </div>

            <div class="text-center">
                <div class="bg-purple-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Fast Delivery</h3>
                <p class="text-gray-600">Quick and reliable delivery to ensure you get your supplies on time.</p>
            </div>
        </div>
    </div>

    <!-- Developer Information -->
    <!-- <div class="bg-gradient-to-r from-primary-600 to-accent-600 rounded-lg shadow-xl p-8 text-white mb-16">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold mb-6 text-center">Developer Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xl font-semibold mb-3">About the System</h3>
                    <p class="text-primary-100 mb-4">
                        This School Supplies Management System was developed using Laravel 12, implementing modern web development practices including role-based access control, inventory management, and order processing.
                    </p>
                    <ul class="space-y-2 text-primary-100">
                        <li>✓ Built with Laravel 12</li>
                        <li>✓ Role-based authentication (Admin, Staff, Customer)</li>
                        <li>✓ Real-time inventory tracking</li>
                        <li>✓ Automated order processing</li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-semibold mb-3">Technical Stack</h3>
                    <div class="space-y-2 text-primary-100">
                        <p><strong>Backend:</strong> Laravel 12, PHP 8.2+</p>
                        <p><strong>Frontend:</strong> Blade Templates, Tailwind CSS</p>
                        <p><strong>Database:</strong> MySQL</p>
                        <p><strong>Features:</strong> Gates & Policies, Image Upload, Session Cart</p>
                    </div>
                    <div class="mt-6">
                        <p class="text-sm text-primary-100">Developed with ❤️ for educational purposes</p>
                        <p class="text-sm text-primary-100">Version 1.0.0 | {{ date('Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Contact Section -->
    <div class="text-center mb-16">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Get In Touch</h2>
        <p class="text-gray-600 mb-6">Have questions or suggestions? We'd love to hear from you!</p>
        <a href="{{ route('feedback.create') }}" class="inline-block bg-accent-600 hover:bg-accent-700 text-white py-3 px-8 rounded-lg font-semibold transition-colors">
            Send Us Feedback
        </a>
    </div>
</div>
@endsection
