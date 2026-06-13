<?php

use App\Models\common_question;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;


new #[Layout('layouts::dashboard')] class extends Component
{
    #[Validate('required')]
    public $question;
    #[Validate('required')]
    public $ans;
    public $question_id;

    public function mount($id)
    {
        $questions = common_question::findOrFail($id);

        $this->question_id = $questions->id;
        $this->question = $questions->question;
        $this->ans = $questions->ans;
    }
    public function update()
    {
        $this->validate();
        $questions = common_question::findorFail($this->question_id);
        $questions->update([
            'question' => $this->question,
            'ans' => $this->ans,
        ]);
        session()->flash('message', 'common question updated successfully.');

        return $this->redirect('/dashboard');
    }
};
?>
<div class=" flex items-center justify-center px-12 md:px-100">

    <div class="w-full rounded-3xl shadow-2xl overflow-hidden">

        <div class="bg-[#233144] px-6 py-5">
            <h2 class="text-2xl font-bold text-white">
                Update FAQ
            </h2>
        </div>

        <form wire:submit="update" class="p-6 space-y-6">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Question
                </label>

                <input type="text" wire:model="question" id="question"
                    placeholder="{{ $question }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('question')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Answer
                </label>

                <input type="text" wire:model="ans" id="ans"
                    placeholder="{{ $ans }}"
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