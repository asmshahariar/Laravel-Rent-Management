<x-app-layout>
    <x-slot name="title">About Us</x-slot>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">About RentHub</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Your trusted partner in finding the perfect home in Sylhet, Bangladesh
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-16">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Mission</h2>
                <p class="text-gray-600 mb-6">
                    At RentHub, we believe that finding the perfect home should be simple, transparent, and stress-free. 
                    We connect tenants with verified property owners and agents in Sylhet, making the rental process 
                    efficient and trustworthy.
                </p>
                <p class="text-gray-600">
                    Our platform is designed specifically for the Sylhet market, understanding local preferences, 
                    pricing, and neighborhood characteristics to help you make informed decisions.
                </p>
            </div>
            <div class="bg-blue-50 rounded-lg p-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Why Choose RentHub?</h3>
                <ul class="space-y-3">
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Verified property listings</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Local market expertise</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">Secure payment options</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">24/7 customer support</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="bg-gray-50 rounded-lg p-8 mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center">Our Services</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-blue-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Property Search</h3>
                    <p class="text-gray-600">Advanced search filters to find properties that match your exact requirements</p>
                </div>
                <div class="text-center">
                    <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Verified Listings</h3>
                    <p class="text-gray-600">All properties are verified by our team to ensure authenticity and quality</p>
                </div>
                <div class="text-center">
                    <div class="bg-purple-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Secure Payments</h3>
                    <p class="text-gray-600">Multiple payment options including bKash, Nagad, and SSLCommerz</p>
                </div>
            </div>
        </div>

        <div class="text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Get Started Today</h2>
            <p class="text-gray-600 mb-8 max-w-2xl mx-auto">
                Join thousands of satisfied tenants and property owners who trust RentHub for their rental needs in Sylhet.
            </p>
            <div class="space-x-4">
                @auth
                    <a href="{{ route('dashboard.index') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-md hover:bg-blue-700 transition duration-200 font-medium">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-md hover:bg-blue-700 transition duration-200 font-medium">
                        Sign Up Now
                    </a>
                @endauth
                <a href="{{ route('properties.index') }}" class="inline-block border-2 border-blue-600 text-blue-600 px-8 py-3 rounded-md hover:bg-blue-600 hover:text-white transition duration-200 font-medium">
                    Browse Properties
                </a>
            </div>
        </div>
    </div>
</x-app-layout>