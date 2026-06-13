<?php

use App\Models\coaches;
use App\Models\images;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::dashboard')] class extends Component
{
    #[Validate('required|image|max:3000')]
    public $image;
    #[Validate('required')]
    public $title;
    #[Validate('required')]
    public $description;
    #[Validate('required')]
    public $name;
    #[Validate('nullable')]
    public $tag;
    public $coaches_id;
    public $existingImage;

    public function mount($id)
    {
        $coaches = coaches::with('image')->findOrFail($id);

        $this->coaches_id = $coaches->id;
        $this->name = $coaches->name;
        $this->title = $coaches->title;
        $this->description = $coaches->description;
        $this->existingImage = $coaches->image;
        $this->tag = $coaches->tag;
    }
    public function update()
    {
        $this->validate();
        $imagepath = $this->image->store('coaches', 'public');
        $coaches =  coaches::with('image')->findOrFail($this->coaches_id);

        $coaches->update([
            'name' => $this->name,
            'description' => $this->description,
            'title' => $this->title,
            'tag' => $this->tag,
        ]);

        images::update([
            'coaches_id' => $coaches->id,
            'image' => $imagepath,
        ]);

        session()->flash('message', 'couch is updated successfully.');
        return $this->redirect('/dashboard/coaches-table');
    }
    public function deleteImage($id)
    {
        $image = images::findOrFail($id);
        $image->delete();
    }
};
?>

<div class="= py-10 px-4 md:px-100">
    <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-2xl overflow-hidden">

        <div class="bg-[#233144] px-8 py-6">
            <h2 class="text-3xl font-bold text-white">
                Update Form
            </h2>
        </div>

        <form wire:submit="update" class="p-8 space-y-6">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Name</label>
                <input type="text" wire:model="name" placeholder="{{ $name }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Title</label>
                <input type="text" wire:model="title" placeholder="{{ $title }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <input type="text" wire:model="description" placeholder="{{ $description }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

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

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tag</label>
                <input type="text" wire:model="tag"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <button type="submit"
                class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold py-3 rounded-2xl shadow-md transition">
                Update
            </button>

        </form>
    </div>
</div>