<div>
    <h2 class="text-2xl font-bold mb-4">Contacts</h2>

    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="mb-6">
        <h3 class="text-xl font-semibold mb-2">Add New Contact</h3>
        <input type="text" wire:model.debounce.300ms="search" placeholder="Search users by name or email..." class="w-full p-2 border border-gray-300 rounded-md">

        @if (!empty($search) && $users->count() > 0)
            <div class="mt-4 bg-white shadow-md rounded-md p-4">
                <h4 class="font-medium mb-2">Search Results:</h4>
                <ul>
                    @foreach ($users as $user)
                        <li class="flex justify-between items-center py-2 border-b last:border-b-0">
                            <span>{{ $user->name }} ({{ $user->email }})</span>
                            <button wire:click="addContact({{ $user->id }})" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm">Add</button>
                        </li>
                    @endforeach
                </ul>
            </div>
        @elseif (!empty($search) && $users->count() == 0)
            <p class="mt-4 text-gray-600">No users found for "{{ $search }}".</p>
        @endif
    </div>

    <div>
        <h3 class="text-xl font-semibold mb-2">My Contacts</h3>
        @if ($contacts->count() > 0)
            <ul class="bg-white shadow-md rounded-md p-4">
                @foreach ($contacts as $contact)
                    <li class="flex justify-between items-center py-2 border-b last:border-b-0">
                        <a href="{{ route('chats', ['userId' => $contact->contactUser->id]) }}" wire:navigate class="text-blue-600 hover:underline">
                            {{ $contact->contactUser->name }} ({{ $contact->contactUser->email }})
                        </a>
                        <button wire:click="removeContact({{ $contact->contactUser->id }})" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-sm">Remove</button>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-600">You don't have any contacts yet. Search above to add some!</p>
        @endif
    </div>
</div>