<x-app-layout>
    <x-slot name="title">Chat</x-slot>
    
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-4xl mx-auto px-4">
            <div class="mb-6">
                <a href="{{ route('chat.index') }}" class="text-blue-600 hover:text-blue-800">← Back to Messages</a>
                <h1 class="text-2xl font-bold mt-2">{{ $property->title }}</h1>
                <p class="text-gray-600">Chat with {{ $otherUser->name ?? 'Unknown User' }}</p>
            </div>

            <div class="bg-white rounded-lg shadow">
                <div class="h-96 overflow-y-auto p-6 space-y-4">
                    @if($messages->count() > 0)
                        @foreach($messages as $message)
                            <div class="flex {{ $message->sender_id === Auth::id() ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-xs">
                                    <div class="px-4 py-3 rounded-lg {{ $message->sender_id === Auth::id() ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-900' }}">
                                        <p class="text-sm">{{ $message->message }}</p>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $message->created_at->format('M d, h:i A') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-600">No messages yet. Start the conversation!</p>
                        </div>
                    @endif
                </div>

                <div class="border-t p-4">
                    <form action="{{ route('chat.send', $propertyId) }}" method="POST" class="flex space-x-4" id="messageForm">
                        @csrf
                        <div class="flex-1">
                            <input type="text" name="message" id="messageInput"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   placeholder="Type your message..." required>
                            <div id="messageError" class="text-red-500 text-sm mt-1 hidden"></div>
                        </div>
                        <button type="submit" 
                                class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Send
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Auto-scroll to bottom
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.querySelector('.overflow-y-auto');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
        
        // Content filtering validation
        const messageInput = document.getElementById('messageInput');
        const messageError = document.getElementById('messageError');
        const messageForm = document.getElementById('messageForm');
        
        function validateMessage(message) {
            // Phone number patterns
            const phonePatterns = [
                /01[3-9]\d{8}/, // Bangladeshi numbers
                /\+8801[3-9]\d{8}/, // International format
                /8801[3-9]\d{8}/, // International format without +
                /\b\d{10,15}\b/, // Generic phone numbers
                /\b\d{3}[\s\-\.]?\d{3}[\s\-\.]?\d{4}\b/, // US format
                /\b\d{4}[\s\-\.]?\d{3}[\s\-\.]?\d{3}\b/, // Other format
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
            
            // Link patterns
            const linkPatterns = [
                /https?:\/\/[^\s]+/,
                /www\.[^\s]+/,
                /[a-zA-Z0-9-]+\.[a-zA-Z]{2,}\/[^\s]*/,
            ];
            
            // Check for phone numbers
            for (let pattern of phonePatterns) {
                if (pattern.test(message)) {
                    return 'Phone numbers are not allowed in messages. Please remove any phone numbers and try again.';
                }
            }
            
            // Check for email
            if (emailPattern.test(message)) {
                return 'Email addresses are not allowed in messages. Please remove any email addresses and try again.';
            }
            
            // Check for social media
            for (let pattern of socialPatterns) {
                if (pattern.test(message)) {
                    return 'Social media handles are not allowed in messages. Please remove any social media references and try again.';
                }
            }
            
            // Check for links
            for (let pattern of linkPatterns) {
                if (pattern.test(message)) {
                    return 'External links are not allowed in messages. Please remove any links and try again.';
                }
            }
            
            return null; // No issues found
        }
        
        // Real-time validation
        messageInput.addEventListener('input', function() {
            const message = this.value;
            const error = validateMessage(message);
            
            if (error) {
                messageError.textContent = error;
                messageError.classList.remove('hidden');
                messageInput.classList.add('border-red-500');
            } else {
                messageError.classList.add('hidden');
                messageInput.classList.remove('border-red-500');
            }
        });
        
        // Form submission validation
        messageForm.addEventListener('submit', function(e) {
            const message = messageInput.value;
            const error = validateMessage(message);
            
            if (error) {
                e.preventDefault();
                messageError.textContent = error;
                messageError.classList.remove('hidden');
                messageInput.classList.add('border-red-500');
                messageInput.focus();
            }
        });
    });
    </script>
</x-app-layout>