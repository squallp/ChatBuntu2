<div class="flex h-[calc(100vh-4rem)] antialiased text-gray-800 dark:text-gray-200">
    <div class="flex flex-row h-full w-full overflow-x-hidden">
        <!-- Sidebar with chat list -->
        <div class="flex flex-col py-8 pl-6 pr-2 w-full sm:w-64 bg-white dark:bg-gray-800 flex-shrink-0 {{ $selectedUser ? 'hidden sm:flex' : 'flex' }}">
            <div class="flex flex-row items-center justify-center h-12 w-full">
                <div class="flex items-center justify-center rounded-2xl text-indigo-700 bg-indigo-100 h-10 w-10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                    </svg>
                </div>
                <div class="ml-2 font-bold text-2xl">Chats</div>
            </div>
            
            <div class="flex flex-col mt-8">
                <div class="flex flex-row items-center justify-between text-xs">
                    <span class="font-bold text-gray-600 dark:text-gray-300">Conversations</span>
                    <span class="flex items-center justify-center bg-gray-300 dark:bg-gray-600 h-4 w-4 rounded-full text-gray-700 dark:text-gray-200">{{ count($chatListUsers) }}</span>
                </div>
                <div class="flex flex-col space-y-1 mt-4 -mx-2 h-full overflow-y-auto">
                    @forelse ($chatListUsers as $chatUser)
                        <a href="{{ route('chats', ['userId' => $chatUser->id]) }}" wire:navigate wire:key="chat-user-{{ $chatUser->id }}"
                                class="flex flex-row items-center hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl p-2 w-full text-left {{ optional($selectedUser)->id == $chatUser->id ? 'bg-gray-200 dark:bg-gray-700' : '' }}">
                            <div class="flex items-center justify-center h-8 w-8 bg-indigo-200 rounded-full">
                                {{ substr($chatUser->name, 0, 1) }}
                            </div>
                            <div class="ml-2 text-sm font-semibold">{{ $chatUser->name }}</div>
                            @if($chatUser->unread_count > 0)
                                <span class="ml-auto text-xs text-white bg-red-500 rounded-full px-2 py-1">{{ $chatUser->unread_count }}</span>
                            @endif
                        </a>
                    @empty
                        <p class="text-center text-gray-500 mt-4">No active conversations. Go to <a href="{{ route('contacts') }}" class="text-indigo-500 hover:underline">Contacts</a> to start one.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Main chat area -->
        <div class="flex-col flex-auto h-full p-6 {{ $selectedUser ? 'flex' : 'hidden sm:flex' }}">
            <div class="flex flex-col flex-auto flex-shrink-0 rounded-2xl bg-gray-100 dark:bg-gray-700 h-full p-4">
                @if ($selectedUser)
                    <!-- Chat Header -->
                    <div class="flex items-center justify-between border-b-2 border-gray-200 dark:border-gray-600 pb-2">
                        <div class="flex items-center">
                            <div class="flex items-center justify-center h-10 w-10 rounded-full bg-indigo-500 text-white font-bold">
                                {{ substr($selectedUser->name, 0, 1) }}
                            </div>
                            <div class="ml-3">
                                <p class="text-lg font-semibold">{{ $selectedUser->name }}</p>
                                {{-- <span class="text-xs text-gray-500">Online</span> --}}
                            </div>
                        </div>
                    </div>

                    <!-- Messages -->
                    <div id="messages" class="flex flex-col h-full overflow-y-auto mb-4">
                        <div class="flex flex-col h-full">
                            @forelse ($messages as $message)
                                <div class="grid grid-cols-12 gap-y-2">
                                    @if ($message->sender_id == Auth::id())
                                        <!-- My message -->
                                        <div class="col-start-5 md:col-start-6 col-end-13 p-3 rounded-lg">
                                            <div class="flex items-center justify-start flex-row-reverse">
                                                <div class="flex items-center justify-center h-10 w-10 rounded-full bg-indigo-500 flex-shrink-0">
                                                    {{ substr(Auth::user()->name, 0, 1) }}
                                                </div>
                                                <div class="relative mr-3 text-sm bg-indigo-100 dark:bg-indigo-800 dark:text-gray-200 py-2 px-4 shadow rounded-xl">
                                                    @if($message->image_path)
                                                        <img src="{{ Storage::url($message->image_path) }}" alt="Image" class="rounded-lg max-w-xs mb-2">
                                                    @endif
                                                    @if($message->content)
                                                        <div>{{ $message->content }}</div>
                                                    @endif
                                                    <div class="text-right text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $message->created_at->format('h:i A') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <!-- Their message -->
                                        <div class="col-start-1 col-end-9 md:col-end-8 p-3 rounded-lg">
                                            <div class="flex flex-row items-center">
                                                <div class="flex items-center justify-center h-10 w-10 rounded-full bg-gray-500 flex-shrink-0">
                                                    {{ substr($selectedUser->name, 0, 1) }}
                                                </div>
                                                <div class="relative ml-3 text-sm bg-white dark:bg-gray-800 dark:text-gray-200 py-2 px-4 shadow rounded-xl">
                                                    @if($message->image_path)
                                                        <img src="{{ Storage::url($message->image_path) }}" alt="Image" class="rounded-lg max-w-xs mb-2">
                                                    @endif
                                                    @if($message->content)
                                                        <div>{{ $message->content }}</div>
                                                    @endif
                                                    <div class="text-right text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $message->created_at->format('h:i A') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="flex items-center justify-center h-full">
                                    <p class="text-gray-500">Send a message to start the conversation.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Message Input -->
                    <form wire:submit.prevent="sendMessage" class="flex flex-row items-center h-16 rounded-xl bg-white dark:bg-gray-800 w-full px-4">
                        <div>
                            <label for="file-upload" class="flex items-center justify-center text-gray-400 hover:text-gray-600 cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                                </svg>
                                <input id="file-upload" type="file" class="hidden" wire:model="newMessageImage">
                            </label>
                        </div>
                        <div class="flex-grow ml-4">
                            <div class="relative w-full">
                                <input type="text" wire:model.defer="newMessageText"
                                       class="flex w-full border rounded-xl focus:outline-none focus:border-indigo-300 pl-4 h-10 bg-gray-50 dark:bg-gray-700 dark:border-gray-600"
                                       placeholder="Type your message..."/>
                                @if ($newMessageImage)
                                    <span class="text-xs text-gray-500 absolute -bottom-4 left-1">Image ready to send.</span>
                                @endif
                            </div>
                        </div>
                        <div class="ml-4">
                            <button type="submit"
                                    class="flex items-center justify-center bg-indigo-500 hover:bg-indigo-600 rounded-xl text-white px-4 py-2 flex-shrink-0">
                                <span>Send</span>
                                <span class="ml-2">
                                    <svg class="w-4 h-4 transform rotate-45 -mt-px" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </form>
                @else
                    <div class="flex flex-col items-center justify-center h-full text-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        <h2 class="mt-2 text-lg font-medium text-gray-900 dark:text-gray-200">Select a conversation</h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Choose from an existing conversation on the left, or go to your <a href="{{ route('contacts') }}" class="text-indigo-500 hover:underline">contacts</a> to start a new one.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:load', function () {
        const messageContainer = document.getElementById('messages');

        const scrollToBottom = () => {
            if (messageContainer) {
                messageContainer.scrollTo({ top: messageContainer.scrollHeight, behavior: 'smooth' });
            }
        };

        // Initial scroll on page load if a chat is selected
        scrollToBottom();

        // Listen for specific browser events dispatched from the component
        window.addEventListener('chat-selected', event => {
            setTimeout(scrollToBottom, 50);
        });

        window.addEventListener('chat-sent', event => {
            setTimeout(scrollToBottom, 50);
        });

        window.addEventListener('chat-received', event => {
            // Only scroll if user is already near the bottom, to avoid interrupting them
            const isScrolledToBottom = messageContainer.scrollHeight - messageContainer.clientHeight <= messageContainer.scrollTop + 100; // 100px tolerance
            if (isScrolledToBottom) {
                setTimeout(scrollToBottom, 50);
            }
        });

        // Manually subscribe to the private channel
        if (window.Echo) {
            window.Echo.private('chat.{{ auth()->id() }}')
                .listen('.NewChatMessage', (e) => { 
                    @this.call('listenForNewMessage', e);
                });
        } else {
            console.error('Laravel Echo not initialized.');
        }
    });
</script>
@endpush
