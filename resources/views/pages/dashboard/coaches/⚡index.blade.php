<?php

use App\Models\coaches;
use App\Models\images;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;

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

    public function save()
    {
        $this->validate();

        $imagepath = $this->image->store('coaches', 'public');

        $coach = coaches::create([
            'title' => $this->title,
            'name' => $this->name,
            'description' => $this->description,
            'tag' => $this->tag,
        ]);

        images::create([
            'coaches_id' => $coach->id,
            'image' => $imagepath
        ]);

        session()->flash('status', 'Coach successfully created.');

        return $this->redirect('/dashboard/coaches');
    }
};
?>
<div class="py-4 px-4 md:px-100">

    <div class="max-w-3xl ">

        <div class="bg-white shadow-2xl rounded-3xl border border-gray-200 overflow-hidden">

            <!-- Header -->
            <div class="px-8 py-6 bg-[#233144]">

                <h2 class="text-3xl font-bold text-white">
                    Add Coach
                </h2>

                <p class="text-sm text-gray-200 mt-1">
                    Create a new coach profile
                </p>

            </div>

            <!-- Flash Message -->
            @if (session()->has('status'))

            <div class="mx-8 mt-6 rounded-xl border border-green-300 bg-green-100 px-4 py-3 text-green-700">
                {{ session('status') }}
            </div>

            @endif

            <!-- Form -->
            <form wire:submit="save" class="p-8 space-y-6">

                <!-- Name -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Name
                    </label>

                    <input
                        type="text"
                        wire:model="name"
                        placeholder="Enter coach name"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @error('name')
                    <p class="mt-2 text-sm text-red-500">
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Title -->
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
                    <p class="mt-2 text-sm text-red-500">
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Description
                    </label>

                    <textarea
                        wire:model="description"
                        rows="5"
                        placeholder="Write description..."
                        class="w-full rounded-2xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500 resize-none"></textarea>

                    @error('description')
                    <p class="mt-2 text-sm text-red-500">
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Tag -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tag
                    </label>

                    <input
                        type="text"
                        wire:model="tag"
                        placeholder="Optional tag"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @error('tag')
                    <p class="mt-2 text-sm text-red-500">
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Image -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Upload Image
                    </label>

                    <input
                        type="file"
                        wire:model="image"
                        class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @error('image')
                    <p class="mt-2 text-sm text-red-500">
                        {{ $message }}
                    </p>
                    @enderror

                    <!-- Preview -->
                    @if ($image)

                    <div class="mt-4">
                        <img
                            src="{{ $image->temporaryUrl() }}"
                            class="h-32 w-32 rounded-xl border border-gray-300 object-cover shadow-sm">
                    </div>

                    @endif
                </div>

                <!-- Submit -->
                <div class="pt-2">

                    <button
                        type="submit"
                        class="w-full md:w-auto bg-amber-500 hover:bg-amber-600 text-white font-semibold px-10 py-4 rounded-2xl shadow-lg transition">

                        Save Coach

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>