
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        @auth
        <meta name="user-id" content="{{ Auth::id() }}">
        @endauth

        <link rel="stylesheet" href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        @livewireStyles
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    </head>
    <body class="font-sans antialiased">
        @livewireScripts
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation') {{-- If using Breeze --}}

            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>
        @stack('scripts') {{-- For custom JS like the chat scroll --}}

        {{-- OneSignal SDK --}}
        <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
        <script>
            // Wrap all Livewire-dependent scripts in this event listener.
            document.addEventListener('livewire:load', function () {
                window.OneSignal = window.OneSignal || [];
                OneSignal.push(function() {
                    OneSignal.init({
                        appId: "{{ env('ONESIGNAL_APP_ID') }}",
                        safari_web_id: 'YOUR_SAFARI_WEB_PUSH_ID', // Optional: if supporting Safari
                        notifyButton: {
                            enable: false, // Hide the default OneSignal button
                        },
                        allowLocalhostAsSecureOrigin: true,
                    });

                    OneSignal.on('subscriptionChange', function (isSubscribed) {
                        if (isSubscribed) {
                            OneSignal.getUserId(function (userId) {
                                if (userId) {
                                    Livewire.emit('onesignalPlayerIdUpdated', userId);
                                }
                            });
                        }
                    });

                    OneSignal.isPushNotificationsEnabled(function(isEnabled) {
                        if (isEnabled) {
                            OneSignal.getUserId(function(userId) {
                                if (userId) {
                                    Livewire.emit('onesignalPlayerIdUpdated', userId);
                                }
                            });
                        } else {
                            // Prompt user to enable notifications if they haven't already
                            OneSignal.push(function() {
                                OneSignal.showNativePrompt();
                            });
                        }
                    });
                });
            });
        </script>
    </body>
</html>