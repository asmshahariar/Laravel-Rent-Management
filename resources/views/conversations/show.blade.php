<x-app-layout>
    <x-slot name="title">Conversation - {{ $property->title }}</x-slot>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Conversation</h1>
                    <p class="text-gray-600 mt-2">{{ $property->title }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('conversations.index') }}" class="bg-gray-600 text-white px-6 py-3 rounded-md hover:bg-gray-700 transition duration-200">
                        Back to Conversations
                    </a>
                    <a href="{{ route('properties.show', $property) }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition duration-200">
                        View Property
                    </a>
                </div>
            </div>
        </div>

        <!-- Property Info -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex items-start space-x-4">
                <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                    @if($property->main_image)
                        <img src="{{ Storage::url($property->main_image) }}" 
                             alt="Property" class="w-full h-full object-cover rounded-lg">
                    @else
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    @endif
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-semibold text-gray-900">{{ $property->title }}</h3>
                    <p class="text-gray-600">{{ $property->location }}</p>
                    <p class="text-lg font-medium text-blue-600">৳{{ number_format($property->rent_amount) }}/month</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Conversation with</p>
                    <p class="font-medium text-gray-900">{{ $otherUser->name }}</p>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <div class="bg-white rounded-lg shadow-sm mb-6">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Messages</h3>
                
                @if($messages->count() > 0)
                    <div class="space-y-4 max-h-96 overflow-y-auto">
                        @foreach($messages as $message)
                            <div class="flex {{ $message->sender_id === Auth::id() ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-xs lg:max-w-md px-4 py-2 rounded-lg {{ $message->sender_id === Auth::id() ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-900' }}">
                                    <p class="text-sm">{{ $message->message }}</p>
                                    <p class="text-xs mt-1 {{ $message->sender_id === Auth::id() ? 'text-blue-100' : 'text-gray-500' }}">
                                        {{ $message->created_at->format('M d, Y h:i A') }}
                                        @if($message->sender_id === Auth::id())
                                            <span class="ml-1">
                                                @if($message->is_read)
                                                    <svg class="w-3 h-3 inline" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                    </svg>
                                                @else
                                                    <svg class="w-3 h-3 inline" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                    </svg>
                                                @endif
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        <p class="text-gray-500">No messages in this conversation yet.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Reply Form -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Send Reply</h3>
            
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

            <form action="{{ route('conversations.reply', $conversationId) }}" method="POST" id="replyForm">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Your Message</label>
                        <textarea name="message" id="replyMessage" rows="4" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Type your reply..."></textarea>
                        <div id="replyError" class="text-red-600 text-sm mt-1 hidden"></div>
                        <div class="text-sm text-gray-500 mt-1">
                            <strong>Note:</strong> Phone numbers, email addresses, social media handles, and external links are not allowed in messages.
                        </div>
                    </div>
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200 flex items-center justify-center"
                            @if(!Auth::user()->canSendMessage()) disabled @endif>
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Send Reply
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript for Message Validation -->
    <script>
        // Message content validation (same as in property show page)
        function validateMessage(message) {
            const errors = [];
            
            // Phone number patterns
            const phonePatterns = [
                /01[3-9]\d{8}/, // Bangladeshi phone numbers
                /\+8801[3-9]\d{8}/, // International format with +880
                /8801[3-9]\d{8}/, // International format with 880
                /\b\d{10,15}\b/, // Generic phone patterns
                /\b\d{3}[\s\-\.]?\d{3}[\s\-\.]?\d{4}\b/, // Phone with separators
                /\b\d{4}[\s\-\.]?\d{3}[\s\-\.]?\d{3}\b/, // Phone with separators
                /\+\d{1,3}[\s\-\.]?\d{3,4}[\s\-\.]?\d{3,4}[\s\-\.]?\d{3,4}/, // International
            ];
            
            // Email pattern
            const emailPattern = /\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Z|a-z]{2,}\b/;
            
            // Social media patterns
            const socialPatterns = [
                /@\w+/, // Twitter/Instagram handles
                /facebook\.com\/\w+/,
                /instagram\.com\/\w+/,
                /twitter\.com\/\w+/,
                /linkedin\.com\/in\/\w+/,
                /t\.me\/\w+/, // Telegram
                /wa\.me\/\d+/, // WhatsApp
            ];
            
            // External link patterns
            const linkPatterns = [
                /https?:\/\/[^\s]+/,
                /www\.[^\s]+/,
                /[a-zA-Z0-9-]+\.[a-zA-Z]{2,}\/[^\s]*/,
            ];
            
            // Check for phone numbers
            for (let pattern of phonePatterns) {
                if (pattern.test(message)) {
                    errors.push('Phone numbers are not allowed in messages.');
                    break;
                }
            }
            
            // Check for email addresses
            if (emailPattern.test(message)) {
                errors.push('Email addresses are not allowed in messages.');
            }
            
            // Check for social media handles
            for (let pattern of socialPatterns) {
                if (pattern.test(message)) {
                    errors.push('Social media handles are not allowed in messages.');
                    break;
                }
            }
            
            // Check for external links
            for (let pattern of linkPatterns) {
                if (pattern.test(message)) {
                    errors.push('External links are not allowed in messages.');
                    break;
                }
            }
            
            return errors;
        }

        // Add event listeners
        document.addEventListener('DOMContentLoaded', function() {
            const replyMessage = document.getElementById('replyMessage');
            const replyError = document.getElementById('replyError');
            const replyForm = document.getElementById('replyForm');
            
            if (replyMessage && replyError && replyForm) {
                // Real-time validation
                replyMessage.addEventListener('input', function() {
                    const errors = validateMessage(this.value);
                    if (errors.length > 0) {
                        replyError.textContent = errors[0];
                        replyError.classList.remove('hidden');
                        replyMessage.classList.add('border-red-500');
                    } else {
                        replyError.classList.add('hidden');
                        replyMessage.classList.remove('border-red-500');
                    }
                });
                
                // Form submission validation
                replyForm.addEventListener('submit', function(e) {
                    const errors = validateMessage(replyMessage.value);
                    if (errors.length > 0) {
                        e.preventDefault();
                        replyError.textContent = errors[0];
                        replyError.classList.remove('hidden');
                        replyMessage.classList.add('border-red-500');
                        replyMessage.focus();
                        return false;
                    }
                });
            }
        });
    </script>
</x-app-layout>