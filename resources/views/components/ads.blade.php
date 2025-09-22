@props(['placement' => 'default', 'size' => 'medium'])

@auth
    @if(Auth::user()->isFree())
        <div class="ad-container bg-gray-100 border border-gray-200 rounded-lg p-4 my-4 {{ $size === 'large' ? 'min-h-[250px]' : 'min-h-[200px]' }}">
            <!-- Ad Header -->
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs text-gray-500 font-medium">Advertisement</span>
                <a href="{{ route('subscriptions.index') }}" class="text-xs text-blue-600 hover:text-blue-800">
                    Remove ads with Pro
                </a>
            </div>
            
            <!-- Ad Content -->
            <div class="flex items-center justify-center h-full">
                @if($placement === 'banner')
                    <!-- Banner Ad (728x90) -->
                    <div class="bg-gradient-to-r from-blue-100 to-purple-100 border-2 border-dashed border-blue-300 rounded-lg p-6 text-center w-full">
                        <div class="text-blue-600 mb-2">
                            <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m0 0V1a1 1 0 011-1h2a1 1 0 011 1v18a1 1 0 01-1 1H4a1 1 0 01-1-1V1a1 1 0 011-1h2a1 1 0 011 1v3m0 0h8m-8 0v16a1 1 0 001 1h6a1 1 0 001-1V4H7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Premium Property Listings</h3>
                        <p class="text-sm text-gray-600 mb-3">Find your dream home with our premium partners</p>
                        <div class="bg-white rounded-lg p-3 mb-3">
                            <p class="text-xs text-gray-500">Sponsored Content</p>
                        </div>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition duration-200">
                            View Properties
                        </button>
                    </div>
                @elseif($placement === 'sidebar')
                    <!-- Sidebar Ad (300x250) -->
                    <div class="bg-gradient-to-b from-green-100 to-blue-100 border-2 border-dashed border-green-300 rounded-lg p-4 text-center w-full">
                        <div class="text-green-600 mb-2">
                            <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <h4 class="text-sm font-semibold text-gray-800 mb-1">Property Insurance</h4>
                        <p class="text-xs text-gray-600 mb-2">Protect your investment</p>
                        <div class="bg-white rounded p-2 mb-2">
                            <p class="text-xs text-gray-500">Sponsored</p>
                        </div>
                        <button class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700 transition duration-200">
                            Get Quote
                        </button>
                    </div>
                @elseif($placement === 'in-content')
                    <!-- In-Content Ad -->
                    <div class="bg-gradient-to-r from-purple-100 to-pink-100 border-2 border-dashed border-purple-300 rounded-lg p-4 text-center w-full">
                        <div class="text-purple-600 mb-2">
                            <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                        <h4 class="text-sm font-semibold text-gray-800 mb-1">Home Loans</h4>
                        <p class="text-xs text-gray-600 mb-2">Best rates available</p>
                        <div class="bg-white rounded p-2 mb-2">
                            <p class="text-xs text-gray-500">Sponsored</p>
                        </div>
                        <button class="bg-purple-600 text-white px-3 py-1 rounded text-xs hover:bg-purple-700 transition duration-200">
                            Apply Now
                        </button>
                    </div>
                @else
                    <!-- Default Ad -->
                    <div class="bg-gradient-to-r from-yellow-100 to-orange-100 border-2 border-dashed border-yellow-300 rounded-lg p-4 text-center w-full">
                        <div class="text-yellow-600 mb-2">
                            <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                            </svg>
                        </div>
                        <h4 class="text-sm font-semibold text-gray-800 mb-1">Moving Services</h4>
                        <p class="text-xs text-gray-600 mb-2">Professional movers</p>
                        <div class="bg-white rounded p-2 mb-2">
                            <p class="text-xs text-gray-500">Sponsored</p>
                        </div>
                        <button class="bg-yellow-600 text-white px-3 py-1 rounded text-xs hover:bg-yellow-700 transition duration-200">
                            Book Now
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @endif
@else
    <!-- Guest users see ads too -->
    <div class="ad-container bg-gray-100 border border-gray-200 rounded-lg p-4 my-4 {{ $size === 'large' ? 'min-h-[250px]' : 'min-h-[200px]' }}">
        <!-- Ad Header -->
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs text-gray-500 font-medium">Advertisement</span>
            <a href="{{ route('register') }}" class="text-xs text-blue-600 hover:text-blue-800">
                Sign up to remove ads
            </a>
        </div>
        
        <!-- Ad Content -->
        <div class="flex items-center justify-center h-full">
            @if($placement === 'banner')
                <!-- Banner Ad for guests -->
                <div class="bg-gradient-to-r from-blue-100 to-purple-100 border-2 border-dashed border-blue-300 rounded-lg p-6 text-center w-full">
                    <div class="text-blue-600 mb-2">
                        <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m0 0V1a1 1 0 011-1h2a1 1 0 011 1v18a1 1 0 01-1 1H4a1 1 0 01-1-1V1a1 1 0 011-1h2a1 1 0 011 1v3m0 0h8m-8 0v16a1 1 0 001 1h6a1 1 0 001-1V4H7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Premium Property Listings</h3>
                    <p class="text-sm text-gray-600 mb-3">Find your dream home with our premium partners</p>
                    <div class="bg-white rounded-lg p-3 mb-3">
                        <p class="text-xs text-gray-500">Sponsored Content</p>
                    </div>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition duration-200">
                        View Properties
                    </button>
                </div>
            @else
                <!-- Default ad for guests -->
                <div class="bg-gradient-to-r from-yellow-100 to-orange-100 border-2 border-dashed border-yellow-300 rounded-lg p-4 text-center w-full">
                    <div class="text-yellow-600 mb-2">
                        <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                        </svg>
                    </div>
                    <h4 class="text-sm font-semibold text-gray-800 mb-1">Moving Services</h4>
                    <p class="text-xs text-gray-600 mb-2">Professional movers</p>
                    <div class="bg-white rounded p-2 mb-2">
                        <p class="text-xs text-gray-500">Sponsored</p>
                    </div>
                    <button class="bg-yellow-600 text-white px-3 py-1 rounded text-xs hover:bg-yellow-700 transition duration-200">
                        Book Now
                    </button>
                </div>
            @endif
        </div>
    </div>
@endauth
