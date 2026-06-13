<?php

use App\Models\CMS;
use App\Models\images;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;

    #[Validate('required')]
    public $title;

    #[Validate('required')]
    public $description;

    #[Validate(['images.*' => 'nullable|max:5000'])]
    public $images = [];

    #[Validate('required')]
    public $type;

    public function save()
    {
        $this->validate();

        $cms = CMS::create([
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
        ]);

        $imagePaths = [];

        if ($this->images) {
            foreach ($this->images as $image) {
                $imagePaths[] = $image->store('cms', 'public');
            }
        }

        foreach ($imagePaths as $path) {
            images::create([
                'cms_id' => $cms->id,
                'image' => $path,
            ]);
        }

        session()->flash('status', 'CMS successfully Created.');

        return $this->redirect('/dashboard/cms');
    }
};
?>
<div class="px-4 md:px-100 pt-4">

    <div class=" rounded-3xl shadow-2xl overflow-hidden">

        <!-- Header -->
        <div class="bg-[#233144] px-8 py-6">
            <h2 class="text-3xl font-bold text-white">
                Create CMS Section
            </h2>
        </div>

        @if (session()->has('status'))

        <div class="mx-8 mt-6 rounded-xl border border-green-300 bg-green-100 px-4 py-3 text-green-700">
            {{ session('status') }}
        </div>

        @endif
        <form wire:submit="save" class="p-8 space-y-8">


            <!-- Title -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Title
                </label>

                <input type="text"
                    wire:model="title"
                    placeholder="Enter section title"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('title')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Description
                </label>

                <textarea wire:model="description"
                    rows="4"
                    placeholder="Write section description..."
                    class="w-full rounded-2xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500"></textarea>

                @error('description')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Images -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Upload Images
                </label>

                <input type="file"
                    wire:model="images"
                    multiple
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                <p class="text-xs text-gray-500 mt-2">
                    Upload multiple section images
                </p>

                @error('images.*')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror

                @if($images)
                <div class="flex gap-3 mt-4 flex-wrap">
                    @foreach($images as $image)
                    <img src="{{ $image->temporaryUrl() }}"
                        class="w-24 h-24 object-cover rounded-xl border border-gray-300 shadow-sm">
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Section Type -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Section Type
                </label>

                <select wire:model="type"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    <option value="">Select Type</option>

                    @foreach(CMS::TYPES as $key => $value)
                    <option value="{{ $key }}">
                        {{ $value }}
                    </option>
                    @endforeach

                </select>

                @error('type')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit -->
            <button type="submit"
                class="w-full md:w-auto bg-amber-500 hover:bg-amber-600 text-white font-semibold px-10 py-4 rounded-2xl shadow-lg transition">
                Save CMS Section
            </button>
        </form>
    </div>
</div>