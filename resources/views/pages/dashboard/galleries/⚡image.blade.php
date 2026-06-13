<?php

use App\Models\galleries;
use App\Models\images;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;

    public $allgalleries = [];

    public function mount()
    {
        $this->allgalleries = galleries::all();
    }

    public function save()
    {
        $this->validate();
        $imagepath = [];
        if ($this->images) {
            foreach ($this->images as $image) {
                $imagePaths[] = $image->store('galleries', 'public');
            }
        }
        foreach ($this->images as $image) {
            $path = $image->store('galleries', 'public');

            images::create([
                'gallery_id' => $this->selected_gallery,
                'image' => $path,
            ]);
        }

        session()->flash('status', 'Images uploaded successfully.');

        return $this->redirect('/dashboard/galleries-table');
    }
};
?>

<div>
    <form wire:submit="save">
        <label>Gallery</label>

        <select wire:model="selected_gallery">
            <option value="">Select a Gallery</option>

            @foreach ($allgalleries as $gallery)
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