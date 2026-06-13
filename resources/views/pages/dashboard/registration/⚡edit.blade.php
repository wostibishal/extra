<?php

use App\Models\coaching_programs;
use App\Models\games;
use App\Models\registrations;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;


new #[Layout('layouts::dashboard')] class extends Component
{
    #[Validate('required')]
    public $full_name;
    #[Validate('required')]
    public $email;
    #[Validate('required')]
    public $phone;
    #[Validate('required')]
    public $massage;
    #[Validate('required')]
    public $coaching_program_id;
    public $registration_id;
    public $game;

    public function mount($id)
    {

        $registration = registrations::findOrFail($id);
        $this->game = coaching_programs::all();

        $this->registration_id = $registration->id;
        $this->full_name = $registration->full_name;
        $this->email = $registration->email;
        $this->phone = $registration->phone;
        $this->massage = $registration->massage;
        $this->coaching_program_id = $registration->coaching_program_id;
    }

    public function update()
    {
        $this->validate();
        $registration = registrations::with('coaching_program')->findOrFail($this->registration_id);
        $registration->update([
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'massage' => $this->massage,
            'caching_program_id' => $this->coaching_program_id,
        ]);
        session()->flash('message', 'Registration updated successfully');
        return redirect('/dashboard/registration');
    }
};
?>

<div class=" py-4 px-4 md:px-100">
    <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-2xl overflow-hidden">

        <div class="bg-[#233144] px-8 py-6">
            <h2 class="text-3xl font-bold text-white">
                Update Registration
            </h2>
        </div>

        <form wire:submit="update" class="p-8 space-y-8">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                <input type="text" wire:model="full_name"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('full_name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                <input type="text" wire:model="email"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('email')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Phone</label>
                <input type="text" wire:model="Phone"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('phone')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="pt-6">
                <select
                    wire:model="coaching_program_id"
                    class="w-50 h-10 rounded-xl border border-gray-300 px-2 py-2
                    focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Program</option>

                    <!-- @foreach($specials as $special)
                    <option value="{{ $special->id }}">
                        {{ $special->title }}
                    </option>
                    @endforeach -->

                    @foreach($game as $program)
                    <option value="{{ $program->id }}">
                        {{ $program->title }}
                    </option>
                    @endforeach
                </select>

                @error('coaching_program_id')
                <span class="text-red-500 text-sm">
                    {{ $message }}
                </span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Massage</label>
                <input type="text" wire:model="massage"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('massage')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit"
                class="w-full md:w-auto bg-amber-500 hover:bg-amber-600 text-white font-semibold px-10 py-4 rounded-2xl shadow-lg transition">
                Save
            </button>
        </form>
    </div>
</div>