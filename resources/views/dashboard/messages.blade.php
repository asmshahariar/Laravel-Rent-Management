<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Messages') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Banner Ad -->
            <x-ad-display placement="header" />

            @if(count($messages) > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-900">
                                Your Conversations
                            </h3>
                            <div class="text-sm text-gray-500">
                                {{ count($messages) }} conversation{{ count($messages) > 1 ? 's' : '' }}
                            </div>
                        </div>

                        <div class="space-y-4">
                            @foreach($messages as $propertyId => $conversation)
                                <div class="border border-gray-200 rounded-lg p-4 sm:p-6 hover:shadow-md transition-shadow duration-200 {{ $conversation['unread_count'] > 0 ? 'bg-blue-50 border-blue-200' : 'bg-white' }}">
                                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between space-y-4 lg:space-y-0">
                                        <div class="flex-1">
                                            <!-- Property Info -->
                                            @if($conversation['property'])
                                                <div class="flex items-center space-x-3 mb-3">
                                                    <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                                        @if($conversation['property']->images && count($conversation['property']->images) > 0)
                                                            <img src="{{ Storage::url($conversation['property']->images[0]) }}" 
                                                                 alt="{{ $conversation['property']->title }}" 
                                                                 class="w-12 h-12 object-cover rounded-lg">
                                                        @else
                                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                                            </svg>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <h4 class="text-lg font-semibold text-gray-900">
                                                            {{ $conversation['property']->title }}
                                                        </h4>
                                                        <p class="text-sm text-gray-600">
                                                            {{ $conversation['property']->location }}
                                                        </p>
                                                        <p class="text-sm font-medium text-green-600">
                                                            {{ $conversation['property']->formatted_rent }}
                                                        </p>
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- User Info -->
                                            <div class="flex items-center space-x-2 mb-3">
                                                <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">
                                                        @if(Auth::user()->isOwner())
                                                            {{ $conversation['tenant'] ? $conversation['tenant']->name : 'Unknown Tenant' }}
                                                        @else
                                                            {{ $conversation['owner'] ? $conversation['owner']->name : 'Unknown Owner' }}
                                                        @endif
                                                    </p>
                                                    <p class="text-xs text-gray-500">
                                                        @if(Auth::user()->isOwner())
                                                            Tenant
                                                        @else
                                                            Property Owner
                                                        @endif
                                                    </p>
                                                </div>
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

                                            <!-- Message Stats -->
                                            <div class="flex items-center justify-between text-sm text-gray-500">
                                                <div class="flex items-center space-x-4">
                                                    <span class="flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                        </svg>
                                                        {{ $conversation['total_messages'] }} message{{ $conversation['total_messages'] > 1 ? 's' : '' }}
                                                    </span>
                                                    @if($conversation['unread_count'] > 0)
                                                        <span class="flex items-center text-blue-600 font-medium">
                                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                            </svg>
                                                            {{ $conversation['unread_count'] }} unread
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex flex-col sm:flex-row lg:flex-col space-y-2 sm:space-y-0 sm:space-x-2 lg:space-x-0 lg:space-y-2 lg:ml-4">
                                            @if(isset($conversation['property']))
                                                <a href="{{ route('chat.show', $conversation['property']->id) }}" 
                                                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                    </svg>
                                                    Open Chat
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
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- In-content Ad -->
                <x-ad-display placement="in-content" />

            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-12 text-center">
                        <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Messages Yet</h3>
                        <p class="text-gray-600 mb-6">
                            @if(Auth::user()->isOwner())
                                You haven't received any messages from tenants yet. When tenants contact you about your properties, their messages will appear here.
                            @else
                                You haven't sent any messages to property owners yet. Browse properties and contact owners to start conversations.
                            @endif
                        </p>
                        <a href="{{ route('properties.index') }}" 
                           class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Browse Properties
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</x-app-layout>