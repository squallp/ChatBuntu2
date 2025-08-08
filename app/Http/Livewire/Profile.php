<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class Profile extends Component
{
    public ?string $onesignalPlayerId = null;

    public function mount()
    {
        // Fetch a fresh, reliable User model instance from the database.
        $user = User::find(Auth::id());

        if (!$user) {
            return redirect()->route('login');
        }
        $this->onesignalPlayerId = $user->onesignal_player_id;
    }

    public function updateOneSignalPlayerId()
    {
        $this->validate([
            'onesignalPlayerId' => ['nullable', 'string', 'max:255'],
        ]);

        // Fetch a fresh User model instance to ensure we can call methods on it.
        // This bypasses any issues with the object returned by Auth::user().
        $user = User::find(Auth::id());

        if (!$user) {
            return redirect()->route('login');
        }

        // The update() method is a clean and safe way to update the model.
        $user->update([
            'onesignal_player_id' => $this->onesignalPlayerId,
        ]);

        session()->flash('success', 'OneSignal Player ID updated successfully!');
    }

    public function render()
    {
        // By passing the user object explicitly to the view, we avoid using the
        // potentially problematic Auth::user() helper in the Blade file.
        // This should resolve the "undefined method" error, which is likely
        // occurring within the view itself.
        return view('livewire.profile', [
            'user' => User::find(Auth::id()),
        ])->layout('layouts.app');
    }
}