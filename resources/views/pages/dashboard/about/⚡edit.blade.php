<?php

use App\Models\about;
use App\Models\images;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;


    #[Validate('required|max:5000')]
    public $image;

    #[Validate('required')]
    public $title;

    #[Validate('required')]
    public $description;

    public $aboutId;
    public $existingImage;

    public function mount($id)
    {
        $about = about::with('image')->findOrFail($id);

        $this->aboutId  = $about->id;
        $this->title   = $about->title;
        $this->description = $about->description;
        $this->existingImage = $about->image;
    }

    public function update()
    {
        $this->validate();
        $about = about::findOrFail($this->aboutId);

        $about->update([
            'title'   => $this->title,
            'description' => $this->description,
        ]);
        if ($this->image) {
            $imagepath = $this->image->store('about', 'public');
            images::create([
                'about_id' => $about->id,
                'image' => $imagepath,
            ]);
        }

        session()->flash('message', 'ABOUT updated successfully.');

        return $this->redirect('/dashboard/about-table');
    }

    public function deleteImage($id)
    {
        $image = images::findOrFail($id);
        $image->delete();
    }
};
?><div class=" py-10 px-4 md:px-100">
    <div class="max-w-4xl  rounded-3xl shadow-2xl overflow-hidden">

        <div class="bg-[#233144] px-8 py-6">
            <h1 class="text-3xl font-bold text-white">
                Update About
            </h1>
        </div>

        @if (session()->has('message'))
        <div class="mx-8 mt-6 px-4 py-3 bg-green-100 text-green-700 border border-green-300 rounded-xl">
            {{ session('message') }}
        </div>
        @endif
        <form wire:submit="update" class="p-8 space-y-8">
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

                @if ($image)
                <div class="mt-4">
                    <img src="{{ $image->temporaryUrl() }}" class="w-28 h-28 object-cover rounded-2xl border border-gray-300 shadow-sm">
                </div>
                @endif

                @if ($existingImage)
                <div class="mt-6 p-5 border border-gray-200 rounded-2xl bg-gray-50">
                    <p class="text-sm font-medium text-gray-600 mb-3">
                        Current Icon:
                    </p>

                    <img src="{{ asset('storage/' . $existingImage->image) }}" class="w-28 h-28 object-cover rounded-2xl border border-gray-300 shadow-sm">

                    <button
                        type="button"
                        wire:click="deleteImage({{ $existingImage->id }})"
                        class="mt-4 inline-flex items-center px-5 py-2 rounded-xl bg-red-100 text-red-600 hover:bg-red-200 font-medium transition">
                        Delete Image
                    </button>
                </div>
                @endif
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

            <div class="flex flex-row gap-2 pt-2">
                <button
                    type="submit"
                    class="w-full md:w-auto bg-amber-500 hover:bg-amber-600 text-white font-semibold px-10 py-4 rounded-2xl shadow-lg transition duration-200">
                    Update About Section
                </button>
                <a href="{{ url()->previous() }}" class="bg-amber-500 hover:bg-amber-600 text-white font-semibold  p-5 rounded-2xl shadow-lg transition duration-200 "> back </a>
            </div>

        </form>
    </div>
</div>