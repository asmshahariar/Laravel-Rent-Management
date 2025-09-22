<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Property;
use App\Models\User;
use App\Services\ContentFilterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get all messages for this user
        $messages = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->with(['property', 'sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Group by property
        $conversations = $messages->groupBy('property_id');
        
        $conversationList = [];
        foreach ($conversations as $propertyId => $propertyMessages) {
            $property = Property::find($propertyId);
            if (!$property) continue;
            
            $latestMessage = $propertyMessages->first();
            $otherUser = $latestMessage->sender_id === $user->id 
                ? $latestMessage->receiver 
                : $latestMessage->sender;
            
            if (!$otherUser) continue;
            
            $conversationList[] = [
                'property' => $property,
                'other_user' => $otherUser,
                'latest_message' => $latestMessage,
                'property_id' => $propertyId,
            ];
        }
        
        return view('chat.index', compact('conversationList'));
    }

    public function show($propertyId)
    {
        $user = Auth::user();
        $property = Property::findOrFail($propertyId);
        
        // Get ALL messages for this property - NO FILTERING AT ALL
        $messages = Message::where('property_id', $propertyId)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Get the other user
        $otherUser = null;
        if ($messages->count() > 0) {
            $firstMessage = $messages->first();
            $otherUser = $firstMessage->sender_id === $user->id 
                ? $firstMessage->receiver 
                : $firstMessage->sender;
        }

        // Mark messages as read
        Message::where('property_id', $propertyId)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('chat.show', compact('messages', 'property', 'otherUser', 'propertyId'));
    }

    public function sendMessage(Request $request, $propertyId)
    {
        $user = Auth::user();
        $property = Property::findOrFail($propertyId);
        
        // Validate the request with content filtering
        $validationRules = array_merge([
            'message' => 'required|string|max:1000',
        ], ContentFilterService::getValidationRules());
        
        $request->validate($validationRules);
        
        // Find the other user
        $existingMessage = Message::where('property_id', $propertyId)
            ->where(function($query) use ($user) {
                $query->where('sender_id', $user->id)
                      ->orWhere('receiver_id', $user->id);
            })
            ->first();
        
        $receiverId = null;
        if ($existingMessage) {
            $receiverId = $existingMessage->sender_id === $user->id 
                ? $existingMessage->receiver_id 
                : $existingMessage->sender_id;
        } else {
            // New conversation - determine receiver
            if ($user->isOwner()) {
                $receiverId = $property->owner_id;
            } else {
                $receiverId = $property->owner_id;
            }
        }

        // Create message
        Message::create([
            'tenant_id' => $user->isTenant() ? $user->id : null,
            'owner_id' => $user->isOwner() ? $user->id : null,
            'property_id' => $propertyId,
            'message' => $request->message,
            'sender_id' => $user->id,
            'receiver_id' => $receiverId,
            'sender_type' => $user->isOwner() ? 'owner' : 'tenant',
            'is_read' => false,
        ]);

        return redirect()->route('chat.show', $propertyId)
            ->with('success', 'Message sent!');
    }
}