<?php

use App\Exports\CmsExport;
use App\Imports\CmsImport;
use App\Models\CMS;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\WithFileUploads;


new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';
    public $file;

    #[Computed()]
    public function cms()
    {
        return CMS::with('images')

            ->where(function ($query) {

                $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%')
                    ->orWhere('type', 'like', '%' . $this->search . '%');
            })

            ->orderBy($this->sortField, $this->sortDirection)

            ->paginate(10);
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
        $this->resetPage();
    }

    public function delete($id)
    {
        $cms = CMS::with('images')->findOrFail($id);
        foreach ($cms->images as $image) {
            if ($image->image && Storage::exists('public/' . $image->image)) {
                Storage::delete('public/' . $image->image);
            }
            $image->delete();
        }
        $cms->delete();

        session()->flash('message', 'CMS deleted successfully.');
    }
    public function export()
    {
        return Excel::download(new CmsExport, 'Cms.csv');
    }
    public function import()
    {
        if ($this->file) {
            Excel::import(new CmsImport, $this->file);
            return redirect('/user')->with('massage', 'Imported All good!');
        }
        session()->flash('message', 'no file selected');
    }
};

?>
<div class="p-4 sm:p-6 max-w-7xl mx-auto min-w-20">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">

        <h2 class="text-xl sm:text-2xl font-semibold text-gray-800">
            Content Management System
        </h2>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto">
            <!-- Search -->
            <input
                type="text"
                wire:model.live="search"
                placeholder="Search CMS..."
                class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none w-full sm:w-64">

            <!-- Add Button -->
            <a href="/dashboard/cms"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition text-center">
                + Add CMS
            </a>
            <button type="button" wire:click="export">export</button>
            <form wire:submit="import"> <input type="file" wire:model="file"> <button type="submit">import</button></input></form>

        </div>

    </div>

    <!-- Flash Message -->
    @if(session()->has('message'))
    <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 border border-green-300 rounded-lg">
        {{ session('message') }}
    </div>
    @endif

    <!-- Table -->
    <div class="overflow-x-auto bg-white border border-gray-200 shadow-md rounded-lg">

        <table class="min-w-175 w-full text-sm text-left text-gray-700">

            <thead class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">

                <tr>

                    <th wire:click="sortBy('title')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition whitespace-nowrap">

                        <div class="flex items-center gap-2">
                            Title
                            @if($sortField === 'title')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>

                    </th>

                    <th wire:click="sortBy('description')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition whitespace-nowrap">

                        <div class="flex items-center gap-2">
                            Description
                            @if($sortField === 'description')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>

                    </th>

                    <th class="px-4 py-3 border-b whitespace-nowrap">
                        Images
                    </th>

                    <th wire:click="sortBy('type')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition whitespace-nowrap">

                        <div class="flex items-center gap-2">
                            Type
                            @if($sortField === 'type')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>

                    </th>

                    <th class="px-4 py-3 border-b text-center whitespace-nowrap">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($this->cms as $contain)

                <tr class="hover:bg-gray-50 transition">

                    <!-- Title -->
                    <td class="px-4 py-3 font-medium text-gray-800 min-w-37.5">
                        {{ $contain->title }}
                    </td>

                    <!-- Description -->
                    <td class="px-4 py-3 text-gray-600 min-w-50">
                        {{ Str::limit($contain->description, 80) }}
                    </td>

                    <!-- Images -->
                    <td class="px-4 py-3 min-w-30">

                        <div class="flex gap-2 flex-wrap">

                            @forelse($contain->images as $img)

                            <img
                                src="{{ asset('storage/' . $img->image) }}"
                                class="w-10 h-10 object-cover rounded border">

                            @empty

                            <span class="text-gray-400 text-sm">
                                No image
                            </span>

                            @endforelse

                        </div>

                    </td>

                    <!-- Type -->
                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">

                        {{ CMS::TYPES[$contain->type] ?? $contain->type }}

                    </td>

                    <!-- Actions -->
                    <td class="px-4 py-3 text-center whitespace-nowrap space-x-3">

                        <button
                            wire:click="delete({{ $contain->id }})"
                            onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                            class="text-red-600 hover:text-red-800 font-medium">

                            Delete

                        </button>

                        <a
                            href="/dashboard/cms/{{ $contain->id }}"
                            class="text-blue-600 hover:text-blue-800 font-medium">

                            Edit

                        </a>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        No CMS found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="mt-4 flex justify-center">
        {{ $this->cms->links() }}
    </div>

</div>