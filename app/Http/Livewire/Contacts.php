<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;

class Contacts extends Component
{
    public $search = '';
    public $users;
    public $contacts;

    protected $listeners = ['contactAdded' => 'loadContacts', 'contactRemoved' => 'loadContacts'];

    public function mount()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $this->loadContacts();
        $this->users = collect();
    }

    public function updatedSearch()
    {
        // If search is empty, clear results and stop.
        if (trim($this->search) === '') {
            $this->users = collect();
            return;
        }

        // Get IDs of users who are already contacts to exclude them from the search
        $existingContactIds = Auth::user()->contacts()->pluck('contact_id');

        $this->users = User::where('id', '!=', Auth::id())
                           ->whereNotIn('id', $existingContactIds)
                           ->where(function($query) {
                               $query->where('name', 'like', '%' . $this->search . '%')
                                     ->orWhere('email', 'like', '%' . $this->search . '%');
                           })
                           ->limit(10)
                           ->get();
    }

    public function addContact(User $contactUser)
    {
        if (!Auth::check()) {
            return;
        }

        // Prevent adding self as contact
        if ($contactUser->id === Auth::id()) {
            session()->flash('error', 'You cannot add yourself as a contact.');
            return;
        }

        // Check if already a contact using the relationship for better readability
        if (Auth::user()->contacts()->where('contact_id', $contactUser->id)->exists()) {
            session()->flash('error', 'This user is already in your contacts.');
            return;
        }

        try {
            // Create the contact using the authenticated user's relationship
            Auth::user()->contacts()->create([
                'contact_id' => $contactUser->id,
            ]);

            $this->search = ''; // Clear search after adding
            $this->users = collect(); // Clear search results
            $this->loadContacts(); // Refresh the contacts list
            session()->flash('success', "{$contactUser->name} has been added to your contacts!");
        } catch (\Exception $e) {
            // Log the actual error for debugging, but show a generic message to the user.
            \Log::error('Error adding contact for user ' . Auth::id() . ': ' . $e->getMessage());
            session()->flash('error', 'An unexpected error occurred while adding the contact.');
        }
    }

    public function removeContact($contactId)
    {
        if (!Auth::check()) {
            return;
        }

        // Find the contact record using the relationship for better code clarity and security.
        $contact = Auth::user()->contacts()->where('contact_id', $contactId)->first();

        if ($contact) {
            $contact->delete();
            $this->loadContacts(); // Refresh the contacts list
            session()->flash('success', 'Contact removed successfully!');
        } else {
            session()->flash('error', 'Could not find the contact to remove.');
        }
    }

    public function loadContacts()
    {   
        if (Auth::check()) {
            // Eager load the contactUser relationship to prevent N+1 issues.
            $this->contacts = Auth::user()->contacts()->with('contactUser')->get();
        } else {
            $this->contacts = collect();
        }
    }

    public function render()
    {
        return view('livewire.contacts')->layout('layouts.app');
    }
}
