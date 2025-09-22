<x-app-layout>
    <x-slot name="title">My Favorites</x-slot>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">My Favorites</h1>
                    <p class="text-gray-600 mt-2">Properties you've saved for later</p>
                </div>
                <a href="{{ route('properties.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition duration-200">
                    Browse Properties
                </a>
            </div>
        </div>

        @if($favorites->count() > 0)
        <div class="space-y-6">
            @foreach($favorites as $favorite)
            <div class="bg-white rounded-lg shadow-md p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $favorite->property->title }}</h2>
                        <p class="text-gray-600">{{ $favorite->property->location }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold text-gray-900">৳{{ number_format($favorite->property->rent_amount, 2) }}</div>
                        <div class="text-gray-600">per month</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Property Type</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ ucfirst($favorite->property->property_type) }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Bedrooms</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $favorite->property->bedrooms }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Bathrooms</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $favorite->property->bathrooms }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Furnished</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $favorite->property->is_furnished ? 'Yes' : 'No' }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Parking</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $favorite->property->has_parking ? 'Available' : 'Not Available' }}</p>
                    </div>
                </div>

                @if($favorite->property->is_featured)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-yellow-800">Featured Property</h4>
                            <p class="text-sm text-yellow-700">
                                This property is featured and highlighted in search results.
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('properties.show', $favorite->property) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                        View Property
                    </a>
                    <form action="{{ route('properties.favorite', $favorite->property) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition duration-200">
                            Remove from Favorites
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $favorites->links() }}
        </div>
        @else
        <!-- No Favorites -->
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No favorites found</h3>
            <p class="mt-1 text-sm text-gray-500">You haven't saved any properties to your favorites yet.</p>
            <div class="mt-6">
                <a href="{{ route('properties.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                    Browse Properties
                </a>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>