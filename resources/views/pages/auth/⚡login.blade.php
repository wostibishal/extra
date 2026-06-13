<?php

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    #[Validate('required|email')]
    public $email;
    #[Validate('required')]
    public $password;

    public function authenticate()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->regenerate();
            return $this->redirect('/dashboard');
        } else {
            session()->flash('message', 'invalid credential');
        }
    }
};

?>

<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-800">
                Login
            </h1>

            <p class="text-gray-500 mt-2">
                Sign in to your account
            </p>
        </div>
        @if (session()->has('message'))
        <div class="mb-4 rounded-lg bg-red-100 p-3 text-red-700 border border-red-200">
            {{ session('message') }}
        </div>
        @endif

        <form wire:submit="authenticate" class="space-y-6">


            <!-- Email -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Email
                </label>

                <input
                    type="email"
                    wire:model="email"
                    placeholder="Enter your email"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3
                           focus:outline-none focus:ring-2 focus:ring-blue-500
                           focus:border-blue-500 transition">

                @error('email')
                <span class="text-sm text-red-500 mt-1 block">
                    {{ $message }}
                </span>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    wire:model="password"
                    placeholder="Enter your password"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3
                           focus:outline-none focus:ring-2 focus:ring-blue-500
                           focus:border-blue-500 transition">

                @error('password')
                <span class="text-sm text-red-500 mt-1 block">
                    {{ $message }}
                </span>
                @enderror
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white
                       font-semibold py-3 rounded-xl transition duration-200
                       shadow-lg hover:shadow-xl">
                Login
            </button>
            <div class="flex flex-row gap-25">
                <a href="/forgot-password">Forgot Password</a>
                <a href="/register">Register As Coach</a>
            </div>

        </form>

    </div>

</div>