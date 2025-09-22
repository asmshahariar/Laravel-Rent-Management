<x-app-layout>
    <x-slot name="title">Conversations</x-slot>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Conversations</h1>
                    <p class="text-gray-600 mt-2">Manage your property conversations</p>
                </div>
                <a href="{{ route('dashboard.messages') }}" class="bg-gray-600 text-white px-6 py-3 rounded-md hover:bg-gray-700 transition duration-200">
                    Back to Messages
                </a>
            </div>
        </div>

        @if(count($conversations) > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Your Conversations
                        </h3>
                        <div class="text-sm text-gray-500">
                            {{ count($conversations) }} conversation{{ count($conversations) > 1 ? 's' : '' }}
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach($conversations as $conversation)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors duration-200">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        @if($conversation['property'])
                                            <!-- Property Info -->
                                            <div class="flex items-center mb-2">
                                                <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center mr-3">
                                                    @if($conversation['property']->main_image)
                                                        <img src="{{ Storage::url($conversation['property']->main_image) }}" 
                                                             alt="Property" class="w-full h-full object-cover rounded-lg">
                                                    @else
                                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                                        </svg>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h4 class="font-medium text-gray-900">{{ $conversation['property']->title }}</h4>
                                                    <p class="text-sm text-gray-500">{{ $conversation['property']->location }}</p>
                                                </div>
                                            </div>
                                        @endif

                                        <!-- User Info -->
                                        <div class="mb-2">
                                            <p class="text-sm font-medium text-gray-900">
                                                @if(Auth::user()->isOwner())
                                                    {{ $conversation['tenant'] ? $conversation['tenant']->name : 'Unknown Tenant' }}
                                                @else
                                                    {{ $conversation['owner'] ? $conversation['owner']->name : 'Unknown Owner' }}
                                                @endif
                                            </p>
                                        </div>

                                        <!-- Latest Message -->
                                        @if($conversation['latest_message'])
                                            <div class="bg-gray-50 rounded-lg p-3 mb-3">
                                                <p class="text-sm text-gray-700 line-clamp-2">
                                                    {{ $conversation['latest_message']->message }}
                                                </p>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    {{ $conversation['latest_message']->created_at->format('M d, Y h:i A') }}
                                                </p>
                                            </div>
                                        @else
                                            <div class="bg-gray-50 rounded-lg p-3 mb-3">
                                                <p class="text-sm text-gray-500 italic">
                                                    No messages yet
                                                </p>
                                            </div>
                                        @endif

                                        <!-- Stats -->
                                        <div class="flex items-center text-sm text-gray-500 mb-3">
                                            <span class="mr-4">{{ $conversation['total_messages'] }} message{{ $conversation['total_messages'] > 1 ? 's' : '' }}</span>
                                            @if($conversation['unread_count'] > 0)
                                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">
                                                    {{ $conversation['unread_count'] }} unread
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex space-x-2">
                                            @if(isset($conversation['conversation_id']))
                                                <a href="{{ route('conversations.show', $conversation['conversation_id']) }}"
                                                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                    </svg>
                                                    View Conversation
                                                </a>
                                            @endif
                                            @if($conversation['property'])
                                                <a href="{{ route('properties.show', $conversation['property']) }}"
                                                   class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors duration-200">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                    View Property
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No conversations yet</h3>
                <p class="text-gray-500 mb-6">
                    @if(Auth::user()->isOwner())
                        You haven't received any messages from tenants yet.
                    @else
                        You haven't started any conversations with property owners yet.
                    @endif
                </p>
                <a href="{{ route('search') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Browse Properties
                </a>
            </div>
        @endif
    </div>
</x-app-layout>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>