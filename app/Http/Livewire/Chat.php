<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads; // For file uploads
use App\Events\NewChatMessage; // Create this event
use App\Services\OneSignalService; // Create this service

class Chat extends Component
{
    use WithFileUploads;

    public ?User $selectedUser = null;
    public $messages = [];
    public $newMessageText = '';
    public $newMessageImage;
    public $chatListUsers;

    
    

    public function mount($userId = null)
    {
        $user = null;
        if ($userId) {
            $user = User::find($userId);
            // If a user ID is provided but not found, it's a 404.
            if (!$user) {
                abort(404);
            }
        }
        $this->chatListUsers = $this->getChatListUsers();

        if ($user && $user->id !== Auth::id()) {
            $this->selectedUser = $user;
        }

        // If a user is selected (either from URL or from latest chat), load their messages.
        if ($this->selectedUser) {
            $this->loadMessages();
            $this->markMessagesAsRead();
        }
    }

    private function loadMessages()
    {
        if (!$this->selectedUser) {
            $this->messages = [];
            return;
        }

        $this->messages = Message::where(function ($query) {
                $query->where('sender_id', Auth::id())
                      ->where('receiver_id', $this->selectedUser->id);
            })->orWhere(function ($query) {
                $query->where('sender_id', $this->selectedUser->id)
                      ->where('receiver_id', Auth::id());
            })
            ->orderBy('created_at', 'asc')
            ->get();
    }

    private function markMessagesAsRead()
    {
        if ($this->selectedUser) {
            Message::where('sender_id', $this->selectedUser->id)
                   ->where('receiver_id', Auth::id())
                   ->whereNull('read_at')
                   ->update(['read_at' => now()]);
        }
    }

    public function sendMessage()
    {
        if (!$this->selectedUser) {
            session()->flash('error', 'Please select a contact to send a message.');
            return;
        }

        if (empty($this->newMessageText) && !$this->newMessageImage) {
            session()->flash('error', 'Message cannot be empty.');
            return;
        }

        try {
            $message = new Message();
            $message->sender_id = Auth::id();
            $message->receiver_id = $this->selectedUser->id;

            if (!empty($this->newMessageText)) {
                $message->content = $this->newMessageText;
            }

            if ($this->newMessageImage) {
                $this->validate([
                    'newMessageImage' => 'image|max:2048', // 2MB Max
                ]);
                $imagePath = $this->newMessageImage->store('chat_images', 'public');
                $message->image_path = $imagePath;
            }

            $message->save();

             // Dispatch Pusher event
            broadcast(new NewChatMessage($message));

            // Send OneSignal Push Notification
            if ($this->selectedUser->onesignal_player_id) {
                $oneSignal = new OneSignalService();
                $notificationContent = Auth::user()->name . ': ';
                $notificationContent .= $message->content ? $message->content : 'Sent an image.';

                $oneSignal->sendNotification(
                    [$this->selectedUser->onesignal_player_id],
                    $notificationContent,
                    ['sender_id' => Auth::id(), 'receiver_id' => $this->selectedUser->id]
                );
            }

            // Reset input fields and reload messages
            $this->newMessageText = '';
            $this->newMessageImage = null;
            $this->loadMessages();
            $this->dispatchBrowserEvent('chat-sent'); // Scroll to bottom

        } catch (\Exception $e) {
            // Log the exception for debugging
            logger()->error('Message sending failed: ' . $e->getMessage());

            // Flash a user-friendly error message
            session()->flash('error', 'An unexpected error occurred while sending your message. Please try again later.');
        }
    }

    public function listenForNewMessage(array $data)
    {
        $messageData = $data['message'] ?? null;

        // First, ensure the message is for the currently authenticated user.
        if (!$messageData || $messageData['receiver_id'] != Auth::id()) {
            return;
        }

        // If the chat with the sender is currently open, add the message to the view.
        if ($this->selectedUser && $messageData['sender_id'] == $this->selectedUser->id) {
            $this->loadMessages();
            $this->markMessagesAsRead();
            $this->dispatchBrowserEvent('chat-received'); // Scroll to bottom
        } else {
            // If the chat window is not open, notify the user. This confirms broadcasting is working.
            $sender = User::find($messageData['sender_id']);
            if ($sender) {
                session()->flash('info', "You have a new message from {$sender->name}.");
            }
        }

        // Refresh the chat list to show new message indicators or reorder chats.
        $this->chatListUsers = $this->getChatListUsers();
    }

    private function getChatListUsers()
    {
        $userId = Auth::id();
        if (!$userId) {
            return collect();
        }

        // Get all unique user IDs the current user has had a conversation with.
        $sentToIds = Message::where('sender_id', $userId)->pluck('receiver_id');
        $receivedFromIds = Message::where('receiver_id', $userId)->pluck('sender_id');
        $allChatUserIds = $sentToIds->merge($receivedFromIds)->unique();

        if ($allChatUserIds->isEmpty()) {
            return collect();
        }

        // Use subqueries to get the latest message and unread count for each user.
        // This avoids the N+1 problem and is much more performant.
        return User::whereIn('id', $allChatUserIds)
            ->withCount(['messages as unread_count' => function ($query) use ($userId) {
                $query->where('receiver_id', $userId)->whereNull('read_at');
            }])
            ->addSelect(['latest_message_content' => Message::select('content')
                ->where(function ($query) use ($userId) {
                    $query->where('sender_id', $userId)->whereColumn('receiver_id', 'users.id');
                })->orWhere(function ($query) use ($userId) {
                    $query->whereColumn('sender_id', 'users.id')->where('receiver_id', $userId);
                })->latest()->take(1)
            ])
            ->addSelect(['latest_message_at' => Message::select('created_at')
                ->where(function ($query) use ($userId) {
                    $query->where('sender_id', $userId)->whereColumn('receiver_id', 'users.id');
                })->orWhere(function ($query) use ($userId) {
                    $query->whereColumn('sender_id', 'users.id')->where('receiver_id', $userId);
                })->latest()->take(1)
            ])
            ->orderByDesc('latest_message_at')
            ->get();
    }

    public function render()
    {
        return view('livewire.chat', [
            'chatListUsers' => $this->chatListUsers,
        ])->layout('layouts.app');
    }
}
