<?php

use App\Models\about;
use App\Models\images;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;
    #[Validate('required|max:1024')]
    public $image;
    #[Validate('required')]
    public $title;
    #[Validate('required')]
    public $description;

    public function save()
    {
        $this->validate();
        $imagepath = $this->image->store('about', 'public');
        $about = about::create([
            'title' => $this->title,
            'description' => $this->description
        ]);
        images::create([
            'about_id' => $about->id,
            'image' => $imagepath
        ]);

        session()->flash('status', 'about successfully Created.');

        return $this->redirect('/dashboard/about-table');
    }
}
?><div class=" py-4 px-4 md:px-100">
    <div class="max-w-4xl  rounded-3xl shadow-2xl overflow-hidden">
        <div class="bg-[#233144] px-8 py-6">
            <h2 class="text-3xl font-bold text-white">
                Add About
            </h2>
        </div>
        @if (session()->has('message'))
        <div class="mx-8 mt-6 px-4 py-3 bg-green-100 text-green-700 border border-green-300 rounded-xl">
            {{ session('message') }}
        </div>
        @endif
        <form wire:submit="save" class="p-8 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Icon
                    </label>
                    <input
                        type="file"
                        wire:model="image"
                        class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    @error('image')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Title
                    </label>
                    <input
                        type="text"
                        wire:model="title"
                        placeholder="Enter title"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    @error('title')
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
                    placeholder="Enter description"
                    class="w-full rounded-2xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500"></textarea>
                @error('description')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class=" flex flex-col pt-4">
                <button
                    type="submit"
                    class="w-full md:w-auto bg-amber-500 hover:bg-amber-600 text-white font-semibold px-10 py-4 rounded-2xl shadow-lg transition duration-200">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>