<?php

use App\Models\common_question;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;


new #[Layout('layouts::dashboard')] class extends Component
{
    #[Validate('required')]
    public $question;
    #[Validate('required')]
    public $ans;

    public function save()
    {
        $this->validate();
        common_question::create([
            'question' => $this->question,
            'ans' => $this->ans,
        ]);
        session()->flash('status', 'Common question successfully Created.');
        return $this->redirect('/dashboard');
    }
};
?><div class=" flex items-center justify-center py-12 md:py-12 px-4 md:px-100">

    <div class="w-full  rounded-3xl shadow-2xl overflow-hidden">

        <div class="bg-[#233144] px-6 py-5">
            <h2 class="text-2xl font-bold text-white">
                Create FAQ
            </h2>
        </div>

        <form wire:submit="save" class="p-6 space-y-6">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Question
                </label>

                <input type="text" wire:model="question"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('question')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Answer
                </label>

                <input type="text" wire:model="ans"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('ans')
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