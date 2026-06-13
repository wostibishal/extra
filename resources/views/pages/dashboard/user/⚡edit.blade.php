<?php

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Layout('layouts::dashboard')] class extends Component
{
    #[Validate('required')]
    public $name;

    #[Validate('required')]
    public $email;

    #[Validate('required')]
    public $role;

    public $userId;

    public function mount($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
    }

    public function update()
    {
        $this->validate();
        $user = User::findOrFail($this->userId);
        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ]);

        if ($this->role == 'Admin') {
            $user->update([
                'is_admin' => true
            ]);
        }
        session()->flash('message', 'user was updated successfully');
        return $this->redirect('/user');
    }
};
?>

<div class=" py-4 px-4 md:px-100">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="bg-[#233144] px-8 py-6">
            <h2 class="text-3xl font-bold text-white">
                Update CMS Section
            </h2>
        </div>
        <form wire:submit="update" class="p-8 space-y-8">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Name
                </label>

                <input type="text" wire:model="name" placeholder="Enter Name"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('Name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Email
                </label>

                <input type="email" wire:model="email" placeholder="jon@gmail.com"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('email')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Section Type
                </label>

                <select wire:model="role"
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    <option value="">Select Role</option>

                    @foreach (User::Types as $key => $value)
                    <option value="{{ $key }}">{{ $value }}</option>
                    @endforeach

                </select>

                @error('Role')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="pt-2">
                <button type="submit"
                    class="w-full md:w-auto bg-amber-500 hover:bg-amber-600 text-white font-semibold px-10 py-4 rounded-2xl shadow-lg transition duration-200">
                    Update USER
                </button>
            </div>
        </form>
    </div>