<?php

use App\Models\images;
use App\Models\special;
use Illuminate\Support\Facades\File;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;


new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;
    #[Validate('required')]
    public $title;
    #[Validate('required')]
    public $age_group;
    #[Validate('required')]
    public $description;
    #[Validate('required')]
    public $day;
    #[Validate('required')]
    public $from;
    #[Validate('required')]
    public $to;
    #[Validate('required')]
    public $button;
    #[Validate('required')]
    public $tag;
    public $image;
    #[Validate('required')]
    public $about_event;
    #[Validate('required')]
    public $is_completed;
    public $specialId;
    public $existingImage;


    public function mount($id)
    {
        $special = special::with('image')->findOrFail($id);
        $this->specialId  = $special->id;
        $this->title   = $special->title;
        $this->description = $special->description;
        $this->age_group = $special->age_group;
        $this->day = $special->day;
        $this->from = $special->from->format('g:i A');
        $this->to = $special->to->format('g:i A');
        $this->button = $special->button;
        $this->tag = $special->tag;
        $this->existingImage  = $special->image;
        $this->about_event = $special->about_event;
        $this->is_completed = $special->is_completed;
    }

    public function update()
    {
        $this->validate();
        $special = special::with('image')->findOrFail($this->specialId);
        if ($this->image) {
            $special->update([
                'title'   => $this->title,
                'description' => $this->description,
                'age_group' => $this->age_group,
                'day' => $this->day,
                'from' => $this->from,
                'to' => $this->to,
                'button' => $this->button,
                'tag' => $this->tag,
                'about_event' => $this->about_event,
                'is_completed' => $this->is_completed
            ]);
            $imagepath = $this->image->store('special', 'public');
            images::update([
                'special_id' => $special->id,
                'image' => $imagepath
            ]);
        }
        $special->update([
            'title'   => $this->title,
            'description' => $this->description,
            'age_group' => $this->age_group,
            'day' => $this->day,
            'from' => $this->from,
            'to' => $this->to,
            'button' => $this->button,
            'tag' => $this->tag,
            'about_event' => $this->about_event,
            'is_completed' => $this->is_completed
        ]);
        session()->flash('message', 'ABOUT updated successfully.');
        return $this->redirect('/dashboard/special-table');
    }

    public function deleteImage($id)
    {
        $image = images::findOrFail($id);
        File::delete(public_path('storage/' . $image->image));
        $image->delete();
    }
};
?>
<div class=" py-10 px-4 md:px-100">
    <div class="max-w-4xl  rounded-3xl shadow-2xl overflow-hidden">
        <!-- Header -->
        <div class="bg-[#233144] px-8 py-6">
            <h2 class="text-3xl font-bold text-white">
                Update Event
            </h2>
        </div>
        <form wire:submit="update" class="p-8 space-y-8">
            <!-- Image -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Image</label>
                <input type="file" wire:model="image"
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('image')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
                @if ($image)
                <div class="mt-4">
                    <img src="{{ $image->temporaryUrl() }}"
                        class="w-28 h-28 object-cover rounded-xl border border-gray-300 shadow-sm">
                </div>
                @endif
                @if ($existingImage)
                <div class="mt-4 p-4 border border-gray-200 rounded-xl bg-gray-50">
                    <p class="text-sm font-medium text-gray-600 mb-2">Current Image:</p>
                    <img src="{{ asset('storage/' . $existingImage->image) }}"
                        class="w-28 h-28 object-cover rounded-xl border border-gray-300 shadow-sm">
                    <button type="button"
                        wire:click="deleteImage({{ $existingImage->id }})"
                        class="mt-3 text-sm font-medium text-red-600 hover:text-red-800">
                        Delete Image
                    </button>
                </div>
                @endif
            </div>
            <!-- Title -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Title</label>
                <input type="text" wire:model="title"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('title')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <!-- Description -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <input type="text" wire:model="description"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('description')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <!-- Age Group -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Age Group</label>
                <input type="text" wire:model="age_group"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('age_group')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <!-- Date -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Day</label>
                <input type="date" wire:model="day"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('day')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">From</label>
                <input type="time" wire:model="from"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('from')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">To</label>
                <input type="time" wire:model="to"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('to')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <!-- Tag -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tag</label>
                <input type="text" wire:model="tag"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('tag')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <!-- button -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">button</label>
                <input type="text" wire:model="button"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('button')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <!-- About Event -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">About Event</label>
                <input type="text" wire:model="about_event"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('about_event')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <!-- Completed -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Completed</label>
                <div class="flex gap-6">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="radio" wire:model="is_completed" value="1">
                        True
                    </label>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="radio" wire:model="is_completed" value="0">
                        False
                    </label>
                </div>
            </div>
            <!-- Submit -->
            <button type="submit"
                class="w-full md:w-auto bg-amber-500 hover:bg-amber-600 text-white font-semibold px-10 py-4 rounded-2xl shadow-lg transition">
                Save
            </button>
        </form>
    </div>
</div>