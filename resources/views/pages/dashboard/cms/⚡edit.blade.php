<?php

use App\Models\CMS;
use App\Models\images;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;

    #[Validate(['images.*' => 'nullable|max:5000'])]
    public $images = [];

    #[Validate('required')]
    public $title;

    #[Validate('required')]
    public $description;

    #[Validate('required')]
    public $type;

    public $cmsId;

    public $existingImages = [];

    public function mount($id)
    {
        $CMS = CMS::with('images')->findOrFail($id);

        $this->cmsId = $CMS->id;
        $this->title = $CMS->title;
        $this->description = $CMS->description;
        $this->type = $CMS->type;

        $this->existingImages = $CMS->images;
    }

    public function update()
    {
        $this->validate();

        $CMS = CMS::findOrFail($this->cmsId);

        $CMS->update([
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
        ]);

        if ($this->images) {

            foreach ($this->images as $img) {

                $path = $img->store('cms', 'public');

                images::create([
                    'cms_id' => $CMS->id,
                    'image' => $path,
                ]);
            }
        }
        session()->flash('message', 'CMS updated successfully.');
        return $this->redirect('/dashboard/cms-table');
    }

    public function deleteImage($id)
    {
        $image = images::findOrFail($id);
        $image->delete();
        Storage::delete(asset('storage/' . $image->image));
    }

    public function tem_Image()
    {
        $this->images = '';
    }
};
?><div class=" py-4 px-4 md:px-100">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="bg-[#233144] px-8 py-6">
            <h2 class="text-3xl font-bold text-white">
                Update CMS Section
            </h2>
        </div>

        <form wire:submit="update" class="p-8 space-y-8">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Upload New Images
                </label>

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

                <div class="flex gap-3 flex-wrap relative">
                    @foreach ($images as $img)
                    <img src="{{$img->temporaryUrl()}}"
                        class="w-16 h-16 object-cover rounded-xl border border-gray-300 shadow-sm">
                    <button type="button" wire:click="tem_Image()"
                        class="absolute -top-2 -right-2 text-xs bg-red-600 text-white px-2 py-0.5 rounded-full hover:bg-red-700">
                        ×
                    </button>
                    @endforeach
                </div>
            </div>
            @endif

            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Existing Images</h3>

                <div class="flex gap-3 flex-wrap">
                    @foreach ($existingImages as $img)
                    <div class="relative">
                        <img src="{{ asset('storage/' . $img->image) }}"
                            class="w-16 h-16 object-cover rounded-xl border border-gray-300 shadow-sm">

                        <button type="button" wire:click="deleteImage({{ $img->id }})"
                            class="absolute -top-2 -right-2 text-xs bg-red-600 text-white px-2 py-0.5 rounded-full hover:bg-red-700">
                            ×
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Title
                </label>

                <input type="text" wire:model="title" placeholder="Enter section title"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('title')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Description
                </label>

                <textarea wire:model="description" rows="5"
                    placeholder="Write section description..."
                    class="w-full rounded-2xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500"></textarea>

                @error('description')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Section Type
                </label>

                <select wire:model="type"
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    <option value="">Select Type</option>

                    @foreach (CMS::TYPES as $key => $value)
                    <option value="{{ $key }}">{{ $value }}</option>
                    @endforeach

                </select>

                @error('type')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="w-full md:w-auto bg-amber-500 hover:bg-amber-600 text-white font-semibold px-10 py-4 rounded-2xl shadow-lg transition duration-200">
                    Update CMS Section
                </button>
            </div>
        </form>
    </div>
</div>