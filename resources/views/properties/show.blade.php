<x-app-layout>
    <x-slot name="title">{{ $property->title }}</x-slot>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Property Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $property->title }}</h1>
                    <p class="text-gray-600 mt-2">{{ $property->location }}, {{ $property->area }}</p>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-bold text-blue-600">{{ $property->formatted_rent }}</div>
                    <div class="text-gray-600">per month</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Property Images -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Property Images</h2>
                    @if($property->images && count($property->images) > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($property->images as $image)
                                <img src="{{ Storage::url($image) }}" alt="{{ $property->title }}" class="w-full h-64 object-cover rounded-lg">
                            @endforeach
                        </div>
                    @else
                        <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                            <span class="text-gray-400">No images available</span>
                        </div>
                    @endif
                </div>

                <!-- Property Description -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Description</h2>
                    <p class="text-gray-700 leading-relaxed">{{ $property->description }}</p>
                </div>

                <!-- Property Details -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Property Details</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Basic Information</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Property Type:</span>
                                    <span class="font-medium">{{ ucfirst($property->property_type) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Bedrooms:</span>
                                    <span class="font-medium">{{ $property->bedrooms }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Bathrooms:</span>
                                    <span class="font-medium">{{ $property->bathrooms }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Balconies:</span>
                                    <span class="font-medium">{{ $property->balconies }}</span>
                                </div>
                                @if($property->size_sqft)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Size:</span>
                                    <span class="font-medium">{{ number_format($property->size_sqft) }} sq ft</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Features</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Furnished:</span>
                                    <span class="font-medium">{{ $property->is_furnished ? 'Yes' : 'No' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Parking:</span>
                                    <span class="font-medium">{{ $property->has_parking ? 'Available' : 'Not Available' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Elevator:</span>
                                    <span class="font-medium">{{ $property->has_elevator ? 'Available' : 'Not Available' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Generator:</span>
                                    <span class="font-medium">{{ $property->has_generator ? 'Available' : 'Not Available' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Security:</span>
                                    <span class="font-medium">{{ $property->has_security ? 'Available' : 'Not Available' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Amenities -->
                @if($property->amenities && count($property->amenities) > 0)
                <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Amenities</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($property->amenities as $amenity)
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-gray-700">{{ $amenity }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Owner Information -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Property Owner</h2>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gray-200 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $property->owner->name }}</h3>
                        <p class="text-gray-600">{{ $property->owner->email }}</p>
                        @if($property->owner->phone)
                            <p class="text-gray-600">{{ $property->owner->phone }}</p>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                @auth
                    @if(Auth::user()->isTenant())
                        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">Actions</h2>
                            
                            <!-- Favorite Button -->
                            <div class="mb-4">
                                @php
                                    $isFavorited = Auth::user()->favorites()->where('property_id', $property->id)->exists();
                                @endphp
                                
                                @if($isFavorited)
                                    <button onclick="toggleFavorite({{ $property->id }})" class="w-full bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 transition duration-200 flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                                        </svg>
                                        Remove from Favorites
                                    </button>
                                @else
                                    @if(Auth::user()->canAddFavorite())
                                        <button onclick="toggleFavorite({{ $property->id }})" class="w-full bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-700 transition duration-200 flex items-center justify-center">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                            Add to Favorites
                                        </button>
                                    @else
                                        <div class="w-full bg-gray-300 text-gray-500 py-2 px-4 rounded-md flex items-center justify-center">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                            </svg>
                                            Favorite Limit Reached ({{ Auth::user()->favorites()->count() }}/5)
                                        </div>
                                        @if(Auth::user()->isFree())
                                            <p class="text-xs text-gray-500 mt-1 text-center">
                                                <a href="{{ route('subscriptions.index') }}" class="text-blue-600 hover:text-blue-800">Upgrade to Pro</a> for unlimited favorites
                                            </p>
                                        @endif
                                    @endif
                                @endif
                            </div>
                        </div>

                        <!-- In-Content Ad -->
                        <x-ads placement="in-content" size="medium" />

                        <!-- Contact Form -->
                        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">Contact Owner</h2>
                            
                            @if(!Auth::user()->canSendMessage())
                                <div class="mb-4 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                        </svg>
                                        <div>
                                            <h4 class="text-sm font-medium text-yellow-800">Message Limit Reached</h4>
                                            <p class="text-sm text-yellow-700">
                                                You've reached your monthly limit of 3 messages. 
                                                @if(Auth::user()->isFree())
                                                    <a href="{{ route('subscriptions.index') }}" class="text-blue-600 hover:text-blue-800">Upgrade to Pro</a> for unlimited messages.
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <form action="{{ route('properties.message', $property) }}" method="POST">
                                @csrf
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Your Message</label>
                                        <textarea name="message" rows="4" required
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                  placeholder="Tell the owner about your interest..."></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Your Phone (Optional)</label>
                                        <input type="tel" name="tenant_phone" value="{{ Auth::user()->phone }}"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Your Email (Optional)</label>
                                        <input type="email" name="tenant_email" value="{{ Auth::user()->email }}"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                    <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200">
                                        Send Message
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                @else
                    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Contact Owner</h2>
                        <p class="text-gray-600 mb-4">Please login to contact the property owner.</p>
                        <a href="{{ route('login') }}" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200 text-center block">
                            Login to Contact
                        </a>
                    </div>
                @endauth

                <!-- Property Stats -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Property Stats</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Views:</span>
                            <span class="font-medium">{{ number_format($property->views_count) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Inquiries:</span>
                            <span class="font-medium">{{ number_format($property->inquiries_count) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Listed:</span>
                            <span class="font-medium">{{ $property->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for Favorite Toggle -->
    <script>
        function toggleFavorite(propertyId) {
            fetch(`/properties/${propertyId}/favorite`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.isFavorited !== undefined) {
                    // Show success message
                    if (data.message) {
                        toastr.success(data.message);
                    }
                    // Reload to update the UI
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    toastr.error(data.error || 'Something went wrong');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                toastr.error('Something went wrong');
            });
        }
    </script>
</x-app-layout>