<?php

use App\Models\galleries;
use App\Models\images;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';


    #[Computed()]
    public function Galleries()
    {
        return galleries::with('images')
            ->where(function ($query) {

                $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%')
                    ->orWhere('event_date', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(6, pageName: 'gallery-page');
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {

            $this->sortDirection =
                $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {

            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
    public function updatingSearch()
    {
        $this->resetPage('gallery-page');
    }

    #[Computed()]
    public function image()
    {
        return images::paginate(10, pageName: 'image-page');
    }

    public function delete_galleries($id)
    {
        $gallerie = galleries::with('images')->findOrFail($id);
        foreach ($gallerie->images as $image) {

            if ($image->image && Storage::exists('public/' . $image->image)) {

                Storage::delete('public/' . $image->image);
            }

            $image->delete();
        }
        $gallerie->delete();

        session()->flash('message', 'gallerie deleted successfully.');
    }
    public function delete_image($id)
    {
        $image = images::findOrFail($id);
        if ($image->image && Storage::exists('public/' . $image->image)) {

            Storage::delete('public/' . $image->image);
        }
        $image->delete();

        session()->flash('message', 'image deleted successfully.');
    }
};
?>
<div class="p-6 max-w-7xl mx-auto min-w-30">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">

        <h2 class="text-2xl font-semibold text-gray-800">
            Content Management System
        </h2>

        <div class="flex flex-col md:flex-row md:items-center gap-3">

            <!-- Search -->
            <input
                type="text"
                wire:model.live="search"
                placeholder="Search CMS..."
                class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none w-64">

            <!-- Add Button -->
            <a href="/dashboard/galleries"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">

                + Add Galleries
            </a>

        </div>

    </div>

    @if (session()->has('message'))
    <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-700 border border-green-200">
        {{ session('message') }}
    </div>
    @endif

    <div class="overflow-x-auto bg-white border border-gray-200 shadow-md rounded-lg">

        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                <tr>
                    <th wire:click="sortBy('title')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Title
                            @if($sortField === 'title')
                            <span>
                                {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                            </span>
                            @endif
                        </div>
                    </th>
                    <th class="px-4 py-3 border-b">
                        Description</th>
                    <th
                        wire:click="sortBy('event_date')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Event Date
                            @if($sortField === 'event_date')
                            <span>
                                {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                            </span>
                            @endif
                        </div>
                    </th>
                    <th class="px-4 py-3 border-b">
                        Thumbnail
                    </th>
                    <th class="px-4 py-3 border-b text-center">
                        Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse($this->galleries as $gallerie)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $gallerie->title }}
                    </td>
                    <td class="px-4 py-3 text-gray-600">
                        {{ Str::limit($gallerie->description, 80) }}
                    </td>
                    <td class="px-4 py-3 text-gray-700">
                        {{ $gallerie->event_date }}
                    </td>
                    <td class="px-4 py-3">
                        <img src="{{ asset('storage/'.$gallerie->thumbnail) }}"
                            class="w-10 h-10 object-cover rounded border">
                    </td>
                    <td class="px-4 py-3 text-center space-x-3">
                        <button wire:click="delete_galleries({{ $gallerie->id }})"
                            onclick="confirm('Are you sure?')||event.stopImmediatePropagation()"
                            class="text-red-600 hover:text-red-800 font-medium">
                            Delete
                        </button>
                        <a href="/dashboard/galleries/{{ $gallerie->id }}"
                            class="text-blue-600 hover:text-blue-800 font-medium">
                            Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">No Galleries found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex justify-center">
        {{ $this->galleries->links() }}
    </div>

    <div class="mt-8">
        <h2 class="mb-4 text-xl font-bold text-gray-700">Images</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 text-sm">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 border-b">
                            ID</th>
                        <th class="px-4 py-3 border-b">
                            Image</th>
                        <th class="px-4 py-3 border-b text-center">
                            Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($this->image as $img)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $img->id }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2 flex-wrap">
                                <img src="{{ asset('storage/'.$img->image) }}"
                                    class="w-10 h-10 object-cover rounded border">
                            </div>

                        </td>
                        <td class="px-4 py-3 text-center space-x-3">
                            <button wire:click="delete_image({{ $img->id }})"
                                onclick="confirm('Are you sure?')||event.stopImmediatePropagation()"
                                class="text-red-600 hover:text-red-800 font-medium">
                                Delete
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            No galleries images found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-center">
            {{ $this->image->links() }}
        </div>
    </div>
</div>