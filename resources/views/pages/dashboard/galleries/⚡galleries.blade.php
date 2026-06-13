<?php

use App\Models\galleries;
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
    public $description;
    public $event_date;
    #[validate('required')]
    public $thumbnail;
    #[Validate(['images.*' => 'nullable|max:5000'])]
    public $images = [];

    public function save()
    {
        $this->validate();
        $imagepath = $this->thumbnail->store('galleries', 'public');
        $gallery = galleries::create([
            'title' => $this->title,
            'description' => $this->description,
            'event_date' => $this->event_date,
            'thumbnail' => $imagepath,
        ]);
        $paths = [];
        if ($this->images) {
            foreach ($this->images as $image) {
                $paths[] = $image->store('galleries', 'public');
            }
        }
        foreach ($paths as $path) {
            images::create([
                'gallery_id' => $gallery->id,
                'image' => $path,
            ]);
        }
        session()->flash('status', 'galleries has been added successfully');
        return $this->redirect('/dashboard/galleries-table');
    }
};
?><div class="flex px-100 py-4">

    <div class=" bg-white rounded-3xl shadow-2xl overflow-hidden ">

        <!-- Header -->
        <div class="bg-[#233144] px-8 py-6">
            <h2 class="text-3xl font-bold text-white">
                Create Galleries
            </h2>
        </div>

        <form wire:submit="save" class="p-8 space-y-8">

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
            </div>

            <!-- Event Date -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Event Date</label>
                <input type="date" wire:model="event_date"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <!-- Thumbnail -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Thumbnail</label>
                <input type="file" wire:model="thumbnail"
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('thumbnail')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Images -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Upload Images</label>
                <input type="file" wire:model="images" multiple
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                <p class="text-sm text-gray-500 mt-2">
                    Upload multiple section images
                </p>

                @error('images.*')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror

                @if($images)
                <div class="flex gap-3 mt-4 flex-wrap">
                    @foreach($images as $image)
                    <img src="{{ $image->temporaryUrl() }}"
                        class="w-16 h-16 object-cover rounded-xl border border-gray-300 shadow-sm">
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Submit -->
            <button type="submit"
                class="w-full md:w-auto bg-amber-500 hover:bg-amber-600 text-white font-semibold px-10 py-4 rounded-2xl shadow-lg transition">
                Save Event
            </button>

        </form>

    </div>

</div>