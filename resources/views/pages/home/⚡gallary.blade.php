<?php

use App\Models\images;
use Livewire\Component;

new class extends Component
{
    public $images = [];

    public function mount($id)
    {
        $this->images[] = images::where('gallery_id', $id)->get();
    }
};
?>

<div class="flex flex-row flex-wrap gap-4 p-4 mx-5 py-24">
    @forelse ($images as $img)
    @foreach ($img as $image)
    <img src="{{asset('storage/'. ($image->image))}}" alt="" class=" rounded-4xl size-75 flex  ">
    @endforeach
    @empty
    <p>No Images in galleries</p>
    @endforelse
</div>