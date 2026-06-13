<?php

use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    #[Validate('required')]
    public $name;
    #[Validate('required|email')]
    public $email;
    #[Validate('required')]
    public $password;



    public function save()
    {

        $this->validate();
        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'role' => 'COACHES'
        ]);
        session()->flash('status', 'user created');
        return $this->redirect('/dashboard');
    }
};
?>
<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">
                Create Account
            </h1>

            <p class="text-gray-500 mt-2">
                Register a new user account
            </p>
        </div>

        <form wire:submit="save" class="space-y-6">

            <!-- Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Name
                </label>

                <input
                    type="text"
                    wire:model="name"
                    placeholder="Enter your name"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3
                           focus:outline-none focus:ring-2 focus:ring-blue-500
                           focus:border-blue-500 transition">

                @error('name')
                <span class="text-sm text-red-500 mt-1 block">
                    {{ $message }}
                </span>
                @enderror
            </div>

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

            <!-- Submit -->
            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white
                       font-semibold py-3 rounded-xl transition duration-200
                       shadow-lg hover:shadow-xl">
                Save
            </button>

        </form>

    </div>

</div>