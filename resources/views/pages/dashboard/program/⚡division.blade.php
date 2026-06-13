<?php

use App\Models\divisions;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::dashboard')] class extends Component
{
    #[Validate('required')]
    public $name;
    public function save()
    {
        $this->validate();
        divisions::create([
            'name' => $this->name
        ]);
        session()->flash('status', 'division created');
        return $this->redirect('/dashboard/division');
    }
};
?>
<div class="flex items-center justify-center px-100">

    <div class="w-full  rounded-3xl shadow-2xl overflow-hidden">

        <div class="bg-[#233144] px-6 py-5">
            <h2 class="text-2xl font-bold text-white">
                Add Division Name
            </h2>
        </div>

        <form wire:submit="save" class="p-6 space-y-6">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Name
                </label>

                <input type="text" wire:model="name" placeholder="U-18"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500 ">

                @error('name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit"
                class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold py-3 rounded-2xl shadow-md transition">
                Save
            </button>

        </form>

    </div>

</div>