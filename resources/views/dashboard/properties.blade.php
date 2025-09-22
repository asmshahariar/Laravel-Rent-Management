<x-app-layout>
    <x-slot name="title">My Properties</x-slot>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">My Properties</h1>
                    <p class="text-gray-600 mt-2">Manage your property listings</p>
                </div>
                <a href="{{ route('properties.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition duration-200">
                    Add New Property
                </a>
            </div>
        </div>

        @if($properties->count() > 0)
        <div class="space-y-6">
            @foreach($properties as $property)
            <div class="bg-white rounded-lg shadow-md p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $property->title }}</h2>
                        <p class="text-gray-600">{{ $property->location }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold text-gray-900">৳{{ number_format($property->rent_amount, 2) }}</div>
                        <div class="text-gray-600">per month</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Status</h3>
                        <p class="mt-1 text-lg font-semibold">
                            <span class="px-2 py-1 rounded text-sm font-semibold 
                                {{ $property->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                   ($property->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                   ($property->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                                {{ ucfirst($property->status) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Views</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($property->views_count) }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Inquiries</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($property->inquiries_count) }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Property Type</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ ucfirst($property->property_type) }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Bedrooms</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $property->bedrooms }}</p>
                    </div>
                </div>

                @if($property->is_featured)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-yellow-800">Featured Property</h4>
                            <p class="text-sm text-yellow-700">
                                This property is featured and will be highlighted in search results.
                                @if($property->featured_until)
                                    Featured until {{ $property->featured_until->format('M d, Y') }}.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                @if($property->status === 'approved')
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-green-800">Property Approved</h4>
                            <p class="text-sm text-green-700">
                                Your property has been approved and is now visible to tenants.
                            </p>
                        </div>
                    </div>
                </div>
                @elseif($property->status === 'pending')
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-yellow-800">Awaiting Approval</h4>
                            <p class="text-sm text-yellow-700">
                                Your property is under review and will be visible once approved.
                            </p>
                        </div>
                    </div>
                </div>
                @elseif($property->status === 'rejected')
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-red-800">Property Rejected</h4>
                            <p class="text-sm text-red-700">
                                Your property listing was rejected. Please review and resubmit.
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('properties.show', $property) }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                        View Property
                    </a>
                    <a href="{{ route('properties.edit', $property) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                        Edit Property
                    </a>
                    @if($property->status === 'approved' && !$property->is_featured)
                        <a href="{{ route('properties.feature', $property) }}" class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700 transition duration-200">
                            Feature Property
                        </a>
                    @endif
                    <form action="{{ route('properties.destroy', $property) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this property?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition duration-200">
                            Delete Property
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $properties->links() }}
        </div>
        @else
        <!-- No Properties -->
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No properties found</h3>
            <p class="mt-1 text-sm text-gray-500">You haven't listed any properties yet.</p>
            <div class="mt-6">
                <a href="{{ route('properties.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                    Add Your First Property
                </a>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>