<x-app-layout>
    <x-slot name="title">Messages</x-slot>
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <h1 class="text-3xl font-bold mb-8">Messages</h1>

        @if(count($conversationList) > 0)
            <div class="space-y-4">
                @foreach($conversationList as $conversation)
                    <div class="bg-white rounded-lg shadow p-6">
                        <a href="{{ route('chat.show', $conversation['property_id']) }}" class="block">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold">{{ $conversation['property']->title }}</h3>
                                        <p class="text-gray-600">With: {{ $conversation['other_user']->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $conversation['latest_message']->message }}</p>
                                    </div>
                                </div>
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <h3 class="text-lg font-medium text-gray-900 mb-2">No conversations yet</h3>
                <p class="text-gray-600">Start a conversation by messaging a property owner.</p>
            </div>
        @endif
    </div>
</div>
</x-app-layout>