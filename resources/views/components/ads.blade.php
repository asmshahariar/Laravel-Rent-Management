@props(['placement' => 'default', 'size' => 'medium'])

@php
    use App\Models\Ad;
    
    // Get a random active ad for this placement and size
    $ad = Ad::active()
        ->byPlacement($placement)
        ->bySize($size)
        ->ordered()
        ->inRandomOrder()
        ->first();
@endphp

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
                @if($ad)
                    <!-- Database Ad -->
                    <div class="bg-white border border-gray-200 rounded-lg p-4 text-center w-full hover:shadow-md transition-shadow duration-200">
                        @if($ad->image_url)
                            <img src="{{ $ad->image_url }}" alt="{{ $ad->title }}" class="w-full h-32 object-cover rounded-lg mb-3">
                        @endif
                        
                        <h4 class="text-sm font-semibold text-gray-800 mb-2">{{ $ad->title }}</h4>
                        
                        @if($ad->content)
                            <p class="text-xs text-gray-600 mb-3">{{ Str::limit($ad->content, 100) }}</p>
                        @endif
                        
                        <div class="bg-gray-50 rounded p-2 mb-3">
                            <p class="text-xs text-gray-500">Sponsored Content</p>
                        </div>
                        
                        @if($ad->link_url)
                            <a href="{{ $ad->link_url }}" target="_blank" rel="noopener noreferrer" 
                               class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition duration-200 inline-block"
                               onclick="trackAdClick({{ $ad->id }})">
                                Learn More
                            </a>
                        @endif
                    </div>
                @else
                    <!-- Fallback Ad -->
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
            @if($ad)
                <!-- Database Ad -->
                <div class="bg-white border border-gray-200 rounded-lg p-4 text-center w-full hover:shadow-md transition-shadow duration-200">
                    @if($ad->image_url)
                        <img src="{{ $ad->image_url }}" alt="{{ $ad->title }}" class="w-full h-32 object-cover rounded-lg mb-3">
                    @endif
                    
                    <h4 class="text-sm font-semibold text-gray-800 mb-2">{{ $ad->title }}</h4>
                    
                    @if($ad->content)
                        <p class="text-xs text-gray-600 mb-3">{{ Str::limit($ad->content, 100) }}</p>
                    @endif
                    
                    <div class="bg-gray-50 rounded p-2 mb-3">
                        <p class="text-xs text-gray-500">Sponsored Content</p>
                    </div>
                    
                    @if($ad->link_url)
                        <a href="{{ $ad->link_url }}" target="_blank" rel="noopener noreferrer" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition duration-200 inline-block"
                           onclick="trackAdClick({{ $ad->id }})">
                            Learn More
                        </a>
                    @endif
                </div>
            @else
                <!-- Fallback Ad -->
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
            @endif
        </div>
    </div>
@endauth

<script>
function trackAdClick(adId) {
    // Track ad click
    fetch('/api/ads/' + adId + '/click', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    }).catch(error => console.log('Ad click tracking failed:', error));
}

// Track ad view when component loads
@if($ad)
    document.addEventListener('DOMContentLoaded', function() {
        fetch('/api/ads/{{ $ad->id }}/view', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        }).catch(error => console.log('Ad view tracking failed:', error));
    });
@endif
</script>
