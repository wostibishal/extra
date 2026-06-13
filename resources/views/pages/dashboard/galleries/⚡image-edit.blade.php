<?php

use App\Models\images;
use App\Models\galleries;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;

    #[Validate('nullable|image|max:5000')]
    public $images = [];

    public $imagesid;

    public $all_galleries = [];

    public $selected_gallery;

    public $existingImage;

    public function mount($id)
    {
        $image = images::findOrFail($id);

        $this->all_galleries = galleries::all();

        $this->imagesid = $image->id;
        $this->selected_gallery = $image->gallery_id;
        $this->existingImage = $image->image;
    }

    public function update()
    {
        $this->validate();

        $image = images::findOrFail($this->galleryimagesid);

        $imagepath = $this->existingImage;

        if ($this->image) {
            $imagepath = $this->image->store('image', 'public');
        }

        $image->update([
            'image' => $imagepath,
            'gallery_id' => $this->selected_gallery,
        ]);

        session()->flash('message', 'Image updated successfully.');

        return $this->redirect('/dashboard/galleries-table');
    }
};
?>

<div>
    <div>
        <form wire:submit="save">
            <label>Gallery</label>

            <select wire:model="selected_gallery">
                <option value="">Select a Gallery</option>
                @foreach ($all_galleries as $gallery)
                <option value="{{ $gallery->id }}">
                    {{ $gallery->name }}
                </option>
                @endforeach
            </select>

            <label>Image</label>

            <input type="file" wire:model="image">

            <button type="submit">Save</button>
        </form>
    </div>
</div>