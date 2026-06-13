<?php

use App\Models\coaching_programs;
use App\Models\days;
use App\Models\divisions;
use App\Models\images;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;
    #[Validate('required')]
    public $title;
    #[Validate('required')]
    public $description;
    #[Validate('required|max:5000')]
    public $image;
    #[Validate('required')]
    public $tag;
    #[Validate('required')]
    public $time;
    #[Validate('required')]
    public $fee;
    #[Validate('required')]
    public $capacity;
    public $is_filled;
    public $Selected_days = [];
    public $Selected_divisions = [];
    public $allDays = [];
    public $allDivisions = [];

    public function mount()
    {
        $this->allDays = days::all();
        $this->allDivisions = divisions::all();
    }

    public function save()
    {
        $this->validate();

        $imagePath = $this->image->store('program', 'public');

        $program = coaching_programs::create([
            'title' => $this->title,
            'description' => $this->description,
            'tag' => $this->tag,
            'time' => $this->time,
            'fee' => $this->fee,
            'capacity' => $this->capacity,
            'is_filled' => $this->is_filled,
        ]);
        images::create([
            'coaching_program_id' => $program->id,
            'image' => $imagePath,
        ]);
        $program->days()->sync($this->Selected_days);
        $program->divisions()->sync($this->Selected_divisions);
        session()->flash('status', 'Program successfully created.');

        return redirect('/dashboard');
    }
};
?>
<div class=" bg-gray-100 py-10 px-100">

    <div class="max-w-4xl rounded-3xl shadow-2xl overflow-hidden">

        <div class="bg-[#233144] px-8 py-6">
            <h1 class="text-3xl font-bold text-white">
                Create Coaching Program
            </h1>
        </div>

        <form wire:submit="save" class="p-8 space-y-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Title
                    </label>

                    <input
                        type="text"
                        wire:model="title"
                        placeholder="Program title"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @error('title')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tag
                    </label>

                    <input
                        type="text"
                        wire:model="tag"
                        placeholder="Elite / Beginner / Advanced"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @error('tag')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Time
                    </label>

                    <input
                        type="time"
                        wire:model="time"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @error('time')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Fee
                    </label>

                    <input
                        type="text"
                        wire:model="fee"
                        placeholder="Rs. 5000"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @error('fee')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Capacity
                    </label>

                    <input
                        type="text"
                        wire:model="capacity"
                        placeholder="50 Students"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @error('capacity')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Upload Icon
                    </label>

                    <input
                        type="file"
                        wire:model="image"
                        class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @error('image')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Description
                </label>

                <textarea
                    wire:model="description"
                    rows="5"
                    placeholder="Write program details..."
                    class="w-full rounded-2xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500"></textarea>

                @error('description')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Select Training Days
                </label>

                <select
                    wire:model="Selected_days"
                    multiple
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 min-h-32 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @foreach($allDays as $day)
                    <option value="{{ $day->id }}">{{ $day->day }}</option>
                    @endforeach

                </select>

                <p class="text-sm text-gray-500 mt-2">
                    Hold Ctrl (Windows) / Cmd (Mac) to select multiple days
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Select Divisions
                </label>

                <select
                    wire:model="Selected_divisions"
                    multiple
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 min-h-32 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @foreach($allDivisions as $division)
                    <option value="{{ $division->id }}">{{ $division->name }}</option>
                    @endforeach

                </select>

                <p class="text-sm text-gray-500 mt-2">
                    Hold Ctrl (Windows) / Cmd (Mac) to select multiple divisions
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    Program Status
                </label>

                <div class="flex flex-wrap gap-6">

                    <label class="flex items-center gap-3 px-5 py-3 rounded-xl border border-red-200 bg-red-50 cursor-pointer">
                        <input type="radio" wire:model="is_filled" value="1" class="text-red-500">
                        <span class="text-red-700 font-medium">Filled</span>
                    </label>

                    <label class="flex items-center gap-3 px-5 py-3 rounded-xl border border-green-200 bg-green-50 cursor-pointer">
                        <input type="radio" wire:model="is_filled" value="0" class="text-green-500">
                        <span class="text-green-700 font-medium">Available</span>
                    </label>

                </div>
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="w-full md:w-auto bg-amber-500 hover:bg-amber-600 text-white font-semibold px-10 py-4 rounded-2xl shadow-lg transition">
                    Save Program
                </button>
            </div>

        </form>

    </div>

</div>