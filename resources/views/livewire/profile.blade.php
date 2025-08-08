<div>
    <h2 class="text-2xl font-bold mb-4">Profile Settings</h2>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-md p-6">
        <h3 class="text-xl font-semibold mb-4">Push Notifications (OneSignal)</h3>
        <p class="mb-4 text-gray-600">
            Your OneSignal Player ID is crucial for receiving push notifications.
            If you are prompted by your browser, please allow notifications.
        </p>

        <div class="mb-4">
            <label for="onesignalPlayerId" class="block text-gray-700 text-sm font-bold mb-2">
                Your OneSignal Player ID:
            </label>
            <input type="text" id="onesignalPlayerId" wire:model.defer="onesignalPlayerId" readonly
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline bg-gray-100">
        </div>

        <button wire:click="updateOneSignalPlayerId" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
            Save OneSignal ID
        </button>
        <p class="text-sm text-gray-500 mt-2">This ID is usually populated automatically by the OneSignal SDK.</p>
        <p class="text-sm text-red-500 mt-2">
            **Note:** You will need to integrate the OneSignal JavaScript SDK into your `app.blade.php` to get the player ID.
        </p>
    </div>
</div>