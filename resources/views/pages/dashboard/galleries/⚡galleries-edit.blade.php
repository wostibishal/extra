<?php

use App\Models\galleries;
use App\Models\images;
use Illuminate\Support\Facades\File;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;


    public $thumbnail;
    #[Validate('required')]
    public $title;
    #[Validate('required')]
    public $description;
    #[Validate('required')]
    public $event_date;
    public $gallery_id;
    public $existingImage;
    public $existingThumbnail;
    #[Validate(['images.*' => 'nullable|image|max:5000'])]
    public $images = [];


    public function mount($id)
    {
        $gallery = galleries::with('images')->findOrFail($id);
        $this->gallery_id  = $gallery->id;
        $this->title   = $gallery->title;
        $this->description = $gallery->description;
        $this->existingThumbnail  = $gallery->thumbnail;
        $this->event_date = $gallery->event_date;
        $this->existingImage = $gallery->images;
    }

    public function update()
    {
        $this->validate();
        $gallery = galleries::findOrFail($this->gallery_id);
        if ($this->thumbnail) {
            $oldImagePath = public_path('storage/' . $gallery->image);
            File::delete($oldImagePath);
            $imagepath = $this->thumbnail->store('galleries', 'public');
            $gallery->update([
                'title'   => $this->title,
                'description' => $this->description,
                'thumbnail'  => $imagepath,
                'event_date' => $this->event_date,
            ]);
        }
        $gallery->update([
            'title'   => $this->title,
            'description' => $this->description,
            'event_date' => $this->event_date,
        ]);

        if ($this->images) {
            foreach ($this->images as $img) {
                $path = $img->store('galleries', 'public');
                images::create([
                    'gallery_id' => $gallery->id,
                    'image' => $path,
                ]);
            }
        }

        session()->flash('message', 'gallery updated successfully.');

        return $this->redirect('/dashboard/galleries-table');
    }

    public function deleteImage($id)
    {
        $image = images::findOrFail($id);
        $oldImagePath = public_path('storage/' . $image->image);
        File::delete($oldImagePath);
        $image->delete();
    }
};
?><div class=" py-4 px-4 md:px-100">

    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden ">

        <!-- Header -->
        <div class="bg-[#233144] px-8 py-6">
            <h2 class="text-3xl font-bold text-white">
                Galleries Update
            </h2>
        </div>

        <form wire:submit="update" class="p-8 space-y-8">

            <!-- Thumbnail -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Thumbnail</label>

                <input type="file" wire:model="thumbnail"
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('thumbnail')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            @if ($thumbnail)
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-3">New Image Preview</h3>

                <img src="{{ $thumbnail->temporaryUrl() }}"
                    class="w-16 h-16 object-cover rounded-xl border border-gray-300 shadow-sm">
            </div>
            @endif

            @if($existingThumbnail)
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Existing Thumbnail</h3>

                <img src="{{ asset('storage/' . $existingThumbnail) }}"
                    class="w-16 h-16 object-cover rounded-xl border border-gray-300 shadow-sm">
            </div>
            @endif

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

            <!-- Event Date -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Event Date</label>

                <input type="date" wire:model="event_date"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('event_date')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Upload Images -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Upload New Images</label>

                <input type="file" wire:model="images" multiple
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                <p class="text-sm text-gray-500 mt-2">
                    Upload multiple images for this section
                </p>

                @error('images.*')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            @if ($images)
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-3">New Image Preview</h3>

                <div class="flex gap-3 flex-wrap">
                    @foreach ($images as $img)
                    <img src="{{ $img->temporaryUrl() }}"
                        class="w-16 h-16 object-cover rounded-xl border border-gray-300 shadow-sm">
                    @endforeach
                </div>
            </div>
            @endif

            @if ($existingImage)
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Existing Images</h3>
                <div class="flex gap-3 flex-wrap">
                    @foreach ($existingImage as $img)
                    <div class="relative">
                        <img src="{{ asset('storage/' . $img->image) }}"
                            class="w-16 h-16 object-cover rounded-xl border border-gray-300 shadow-sm">
                        <button type="button"
                            wire:click="deleteImage({{ $img->id }})"
                            class="absolute -top-2 -right-2 text-xs bg-red-600 text-white px-2 py-0.5 rounded-full hover:bg-red-700">
                            ×
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            <button type="submit"
                class="w-full md:w-auto bg-amber-500 hover:bg-amber-600 text-white font-semibold px-10 py-4 rounded-2xl shadow-lg transition">
                Save
            </button>
        </form>
    </div>
</div>