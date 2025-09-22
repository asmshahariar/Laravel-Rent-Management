<x-app-layout>
    <x-slot name="title">Messages</x-slot>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Messages</h1>
                    <p class="text-gray-600 mt-2">View and manage your messages</p>
                </div>
                <a href="{{ route('properties.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition duration-200">
                    Browse Properties
                </a>
            </div>
        </div>

        <!-- Banner Ad -->
        <x-ads placement="banner" size="large" />

        @if($messages->count() > 0)
        <div class="space-y-6">
            @foreach($messages as $index => $message)
                @if($index == 2)
                    <!-- In-Content Ad after 2nd message -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <x-ads placement="in-content" size="large" />
                    </div>
                @endif
            <div class="bg-white rounded-lg shadow-md p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $message->property->title }}</h2>
                        <p class="text-gray-600">{{ $message->property->location }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-gray-500">{{ $message->created_at->format('M d, Y') }}</div>
                        <div class="text-sm text-gray-500">{{ $message->created_at->format('h:i A') }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">From</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $message->tenant->name }}</p>
                        <p class="text-sm text-gray-600">{{ $message->tenant->email }}</p>
                        @if($message->tenant_phone)
                            <p class="text-sm text-gray-600">{{ $message->tenant_phone }}</p>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">To</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $message->owner->name }}</p>
                        <p class="text-sm text-gray-600">{{ $message->owner->email }}</p>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Message</h3>
                    <p class="text-gray-900">{{ $message->message }}</p>
                </div>

                @if(!$message->is_read)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 19h6v-6H4v6zM4 5h6V1H4v4zM15 7h5l-5-5v5z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-blue-800">New Message</h4>
                            <p class="text-sm text-blue-700">
                                This is a new message that hasn't been read yet.
                            </p>
                        </div>
                    </div>
                </div>
                @else
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-green-800">Message Read</h4>
                            <p class="text-sm text-green-700">
                                This message was read on {{ $message->read_at->format('M d, Y') }} at {{ $message->read_at->format('h:i A') }}.
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('properties.show', $message->property) }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                        View Property
                    </a>
                    @if(!$message->is_read)
                        <button onclick="markAsRead({{ $message->id }})" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                            Mark as Read
                        </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $messages->links() }}
        </div>
        @else
        <!-- No Messages -->
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No messages found</h3>
            <p class="mt-1 text-sm text-gray-500">You haven't received any messages yet.</p>
            <div class="mt-6">
                <a href="{{ route('properties.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                    Browse Properties
                </a>
            </div>
        </div>
        @endif
    </div>

    <script>
        function markAsRead(messageId) {
            fetch(`/messages/${messageId}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    toastr.success(data.message || 'Message marked as read successfully!');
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