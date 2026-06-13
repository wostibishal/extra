<?php

use App\Models\coaching_programs;
use App\Models\images;
use App\Models\days;
use App\Models\divisions;
use Illuminate\Support\Facades\File;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;

    public $coaching_program_id;

    #[Validate('required')]
    public $title;

    #[Validate('required')]
    public $description;

    public $tag;
    public $time;
    public $fee;
    public $capacity;
    public $is_filled = 0;

    public $image;
    public $existingImage;
    public $allDays;
    public $allDivisions;

    public $selectedDays = [];
    public $selectedDivisions = [];

    public function mount($id)
    {
        $program = coaching_programs::with(['days', 'divisions', 'image'])
            ->findOrFail($id);

        $this->coaching_program_id = $program->id;

        $this->title = $program->title;
        $this->description = $program->description;
        $this->tag = $program->tag;
        $this->time = $program->time;
        $this->fee = $program->fee;
        $this->capacity = $program->capacity;
        $this->is_filled = $program->is_filled;

        $this->existingImage = $program->image;
        $this->allDays = days::all();
        $this->allDivisions = divisions::all();
        $this->selectedDays = $program->days->pluck('id')->toArray();
        $this->selectedDivisions = $program->divisions->pluck('id')->toArray();
    }

    public function update()
    {
        $this->validate();
        $program = coaching_programs::findOrFail($this->coaching_program_id);

        // Update main fields
        $program->update([
            'title' => $this->title,
            'description' => $this->description,
            'tag' => $this->tag,
            'time' => $this->time,
            'fee' => $this->fee,
            'capacity' => $this->capacity,
            'is_filled' => $this->is_filled,
        ]);

        // Sync relations
        $program->days()->sync($this->selectedDays);
        $program->divisions()->sync($this->selectedDivisions);

        // Image update (hasOne)
        if ($this->image) {

            if ($this->existingImage) {
                $oldPath = public_path('storage/' . $this->existingImage->image);
                File::delete($oldPath);
                $this->existingImage->delete();
            }
            $path = $this->image->store('coaching_programs', 'public');
            images::create([
                'coaching_program_id' => $program->id,
                'image' => $path,
            ]);
        }
        session()->flash('message', 'Coaching program updated successfully.');
        return $this->redirect('/dashboard/program-table');
    }
};
?>

<div>
    <div class=" py-10 px-100">
        <div class=" bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="bg-[#233144] px-8 py-6">
                <h2 class="text-3xl font-bold text-white">
                    Edit Coaching Program
                </h2>
            </div>
            <form wire:submit="update" class="p-8 space-y-6">
                {{-- Title --}}
                <input type="text" wire:model="title" placeholder="Title"
                    class="w-full border rounded-xl px-4 py-3">

                {{-- Description --}}
                <input type="text" wire:model="description" placeholder="Description"
                    class="w-full border rounded-xl px-4 py-3">

                {{-- Tag --}}
                <input type="text" wire:model="tag" placeholder="Tag"
                    class="w-full border rounded-xl px-4 py-3">

                {{-- Time / Fee / Capacity --}}
                <div class="grid grid-cols-3 gap-3">
                    <input type="time" wire:model="time" placeholder="Time"
                        class="border rounded-xl px-4 py-3">

                    <input type="number" wire:model="fee" placeholder="Fee"
                        class="border rounded-xl px-4 py-3">

                    <input type="number" wire:model="capacity" placeholder="Capacity"
                        class="border rounded-xl px-4 py-3">
                </div>

                {{-- Is Filled --}}
                <label class="flex items-center gap-2">
                    <input type="checkbox" wire:model="is_filled">
                    Is Filled
                </label>

                {{-- Image --}}
                <input type="file" wire:model="image" class="w-full">

                @if($image)
                {{dd($image->temporaryUrl)()}}
                <img src="{{ $image->temporaryUrl() }}" class="w-20 h-20 rounded-xl">
                @endif

                @if($existingImage)
                <img src="{{ asset('storage/' . $existingImage->image) }}"
                    class="w-20 h-20 rounded-xl">
                @endif

                {{-- Days --}}
                <div>
                    <label class="font-semibold">Days</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach($allDays as $day)
                        <label class="flex gap-2">
                            <input type="checkbox"
                                value="{{ $day->id }}"
                                wire:model="selectedDays">
                            {{ $day->name }}
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Divisions --}}
                <div>
                    <label class="font-semibold">Divisions</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach($allDivisions as $div)
                        <label class="flex gap-2">
                            <input type="checkbox"
                                value="{{ $div->id }}"
                                wire:model="selectedDivisions">
                            {{ $div->name }}
                        </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="bg-amber-500 text-white px-6 py-3 rounded-xl">
                    Update
                </button>

            </form>
        </div>
    </div>
</div>