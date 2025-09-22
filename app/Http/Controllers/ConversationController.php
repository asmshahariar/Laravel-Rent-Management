<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Property;
use App\Models\User;
use App\Services\ContentFilterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConversationController extends Controller
{
    /**
     * Show all conversations for the authenticated user
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isOwner()) {
            // Get messages grouped by property for owners
            $messages = Message::where('owner_id', $user->id)
                ->with(['tenant', 'property'])
                ->orderBy('created_at', 'desc')
                ->get()
                ->groupBy('property_id');
        } else {
            // Get messages grouped by property for tenants
            $messages = $user->sentMessages()
                ->with(['owner', 'property'])
                ->orderBy('created_at', 'desc')
                ->get()
                ->groupBy('property_id');
        }

        // Transform the grouped messages into conversation format
        $conversations = [];
        foreach ($messages as $propertyId => $propertyMessages) {
            $latestMessage = $propertyMessages->first();
            $property = $latestMessage->property;
            
            if ($user->isOwner()) {
                $otherUser = $latestMessage->tenant;
            } else {
                $otherUser = $latestMessage->owner;
            }
            
            $unreadCount = $propertyMessages->where('is_read', false)->count();
            
            $conversations[$propertyId] = [
                'property' => $property,
                'tenant' => $user->isOwner() ? $otherUser : null,
                'owner' => $user->isOwner() ? null : $otherUser,
                'latest_message' => $latestMessage,
                'total_messages' => $propertyMessages->count(),
                'unread_count' => $unreadCount,
                'conversation_id' => $propertyId,
            ];
        }

        return view('conversations.index', ['conversations' => $conversations]);
    }

    /**
     * Show a specific conversation
     */
    public function show($conversationId)
    {
        $user = Auth::user();
        
        // Parse conversation ID to get property ID
        // Conversation ID format: "user1_user2_property" or just property ID
        $parts = explode('_', $conversationId);
        $propertyId = end($parts); // Get the last part (property ID)
        
        // Get the property
        $property = Property::findOrFail($propertyId);
        
        // Check if user has access to this conversation
        if ($user->isOwner()) {
            // Owner can only see conversations about their properties
            if ($property->owner_id !== $user->id) {
                abort(403, 'You can only view conversations about your own properties.');
            }
            
            // Get all messages for this property
            $messages = Message::where('property_id', $propertyId)
                ->where('owner_id', $user->id)
                ->with(['tenant', 'property'])
                ->orderBy('created_at', 'asc')
                ->get();
                
            $otherUser = $messages->first()?->tenant;
        } else {
            // Tenant can only see conversations they started
            $messages = Message::where('property_id', $propertyId)
                ->where('tenant_id', $user->id)
                ->with(['owner', 'property'])
                ->orderBy('created_at', 'asc')
                ->get();
                
            $otherUser = $messages->first()?->owner;
        }
        
        if ($messages->isEmpty()) {
            abort(404, 'Conversation not found.');
        }
        
        // Mark messages as read
        $messages->where('receiver_id', $user->id)->each(function ($message) {
            if (!$message->is_read) {
                $message->update([
                    'is_read' => true,
                    'read_at' => now()
                ]);
            }
        });

        return view('conversations.show', compact('messages', 'property', 'otherUser', 'conversationId'));
    }

    /**
     * Reply to a conversation
     */
    public function reply(Request $request, $conversationId)
    {
        $user = Auth::user();
        
        // Parse conversation ID to get property ID
        $parts = explode('_', $conversationId);
        $propertyId = end($parts);
        
        // Get the property
        $property = Property::findOrFail($propertyId);
        
        // Validate the request
        $validationRules = array_merge([
            'message' => 'required|string|max:1000',
        ], ContentFilterService::getValidationRules());
        
        $request->validate($validationRules);
        
        // Check if user has access to this conversation
        if ($user->isOwner()) {
            // Owner can only reply to conversations about their properties
            if ($property->owner_id !== $user->id) {
                abort(403, 'You can only reply to conversations about your own properties.');
            }
            
            $receiverId = Message::where('property_id', $propertyId)
                ->where('owner_id', $user->id)
                ->first()?->tenant_id;
                
            if (!$receiverId) {
                abort(404, 'Conversation not found.');
            }
        } else {
            // Tenant can only reply to conversations they started
            $existingMessage = Message::where('property_id', $propertyId)
                ->where('tenant_id', $user->id)
                ->first();
                
            if (!$existingMessage) {
                abort(404, 'Conversation not found.');
            }
            
            $receiverId = $existingMessage->owner_id;
        }
        
        // Check message limit for free users
        if (!$user->isPro()) {
            $messageCount = $user->sentMessages()
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();
            
            if ($messageCount >= 3) {
                return back()->withErrors(['error' => 'You have reached the maximum limit of 3 messages per month for free users. Upgrade to Pro for unlimited messages.']);
            }
        }

        // Generate conversation ID
        $newConversationId = Message::generateConversationId($user->id, $receiverId, $property->id);

        // Create the reply message
        $message = Message::create([
            'conversation_id' => $newConversationId,
            'sender_id' => $user->id,
            'receiver_id' => $receiverId,
            'sender_type' => $user->isOwner() ? 'owner' : 'tenant',
            'is_reply' => true,
            'tenant_id' => $user->isTenant() ? $user->id : null,
            'owner_id' => $user->isOwner() ? $user->id : null,
            'property_id' => $property->id,
            'message' => $request->message,
        ]);

        // Send notification to the receiver
        $receiver = User::find($receiverId);
        if ($receiver) {
            $receiver->notify(new \App\Notifications\NewMessageNotification($message));
        }

        return redirect()->route('conversations.show', $newConversationId)
            ->with('success', 'Message sent successfully!');
    }
}