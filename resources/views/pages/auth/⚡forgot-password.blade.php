<?php

use Illuminate\Support\Facades\Password;
use Livewire\Component;


new class extends Component
{
    public $email = '';

    public function sendResetLink()
    {
        $this->validate([
            'email' => 'required|email'
        ]);

        $status = Password::sendResetLink([
            'email' => $this->email
        ]);

        session()->flash(
            'status',
            __($status)
        );
    }
};
?>

<div class="p-40">
    <div class="max-w-md mx-auto p-6 bg-white rounded-xl shadow ">

        @if (session('status'))
        <div class="mb-4 text-green-600">
            {{ session('status') }}
        </div>
        @endif

        <form wire:submit="sendResetLink">

            <input
                type="email"
                wire:model="email"
                placeholder="Email"
                class="w-full border rounded-lg p-3">

            @error('email')
            <span class="text-red-500 text-sm">
                {{ $message }}
            </span>
            @enderror

            <button
                type="submit"
                class="mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg">
                Send Reset Link
            </button>

        </form>
    </div>
</div>