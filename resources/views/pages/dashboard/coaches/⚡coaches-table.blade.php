<?php

use App\Exports\coachesExport;
use App\Imports\coachesImport;
use App\Models\coaches;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';
    public $file;

    #[Computed()]
    public function coaches()
    {
        return coaches::with('image')

            ->where(function ($query) {

                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%')
                    ->orWhere('tag', 'like', '%' . $this->search . '%');
            })

            ->orderBy($this->sortField, $this->sortDirection)

            ->paginate(6, pageName: 'coaches-page');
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
        $this->resetPage('coaches-page');
    }

    public function delete($id)
    {
        $coach = coaches::with('image')->findOrFail($id);

        if ($coach->image) {

            if (
                $coach->image->image &&
                Storage::exists('public/' . $coach->image->image)
            ) {
                Storage::delete('public/' . $coach->image->image);
            }

            $coach->image()->delete();
        }

        $coach->delete();

        session()->flash('message', 'Coach deleted successfully.');
    }
    public function export()
    {
        return Excel::download(new coachesExport, 'users.csv');
    }
    public function import()
    {
        if ($this->file) {
            Excel::import(new coachesImport, $this->file);
            return redirect('/user')->with('success', 'Imported All good!');
        }
        session()->flash('message', 'choose a file');
    }
};

?>

<div class="p-6 max-w-7xl mx-auto min-w-30">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">

        <h2 class="text-2xl font-semibold text-gray-800">
            Coaches
        </h2>

        <div class="flex flex-col md:items-center gap-3">

            <!-- Search -->
            <input
                type="text"
                wire:model.live="search"
                placeholder="Search coaches..."
                class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none w-64">

            <!-- Add Button -->
            <a
                href="/dashboard/coaches"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">

                + Add Coaches

            </a>
            <button type="button" wire:click="export">export</button>
            <form wire:submit="import"> <input type="file" wire:model="file"> <button type="submit">import</button></input></form>


        </div>

    </div>

    <!-- Flash Message -->
    @if(session()->has('message'))

    <div class="mb-4 px-4 py-3 rounded-lg bg-green-100 text-green-700 border border-green-300">

        {{ session('message') }}

    </div>

    @endif

    <!-- Table -->
    <div class="overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">

        <table class="min-w-full text-sm text-left text-gray-700">

            <thead class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">

                <tr>

                    <th class="px-4 py-3 border-b">
                        Image
                    </th>

                    <!-- Name -->
                    <th
                        wire:click="sortBy('name')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">

                        <div class="flex items-center gap-2">

                            Name

                            @if($sortField === 'name')
                            <span>
                                {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                            </span>
                            @endif

                        </div>

                    </th>

                    <!-- Title -->
                    <th
                        wire:click="sortBy('title')"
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

                    <!-- Description -->
                    <th
                        wire:click="sortBy('description')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">

                        <div class="flex items-center gap-2">

                            Description

                            @if($sortField === 'description')
                            <span>
                                {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                            </span>
                            @endif

                        </div>

                    </th>

                    <!-- Tag -->
                    <th
                        wire:click="sortBy('tag')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">

                        <div class="flex items-center gap-2">

                            Tag

                            @if($sortField === 'tag')
                            <span>
                                {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                            </span>
                            @endif

                        </div>

                    </th>

                    <th class="px-4 py-3 border-b text-center">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($this->coaches as $coach)

                <tr class="hover:bg-gray-50 transition">

                    <!-- Image -->
                    <td class="px-4 py-3">

                        @if($coach->image)

                        <img
                            src="{{ asset('storage/' . $coach->image->image) }}"
                            class="w-10 h-10 rounded-md object-cover border">

                        @else

                        <span class="text-gray-400 text-xs">
                            No image
                        </span>

                        @endif

                    </td>

                    <!-- Name -->
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $coach->name }}
                    </td>

                    <!-- Title -->
                    <td class="px-4 py-3 text-gray-700">
                        {{ $coach->title }}
                    </td>

                    <!-- Description -->
                    <td class="px-4 py-3 text-gray-600">
                        {{ Str::limit($coach->description, 80) }}
                    </td>

                    <!-- Tag -->
                    <td class="px-4 py-3 text-gray-600">
                        {{ $coach->tag }}
                    </td>

                    <!-- Actions -->
                    <td class="px-4 py-3 text-center space-x-2">

                        <button
                            wire:click="delete({{ $coach->id }})"
                            onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                            class="text-red-600 hover:text-red-800 font-medium">

                            Delete

                        </button>

                        <a
                            href="/dashboard/coaches/{{ $coach->id }}"
                            class="text-blue-600 hover:text-blue-800 font-medium">

                            Edit

                        </a>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">

                        No Coaches records found.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="mt-4 flex justify-center">
        {{ $this->coaches->links() }}
    </div>

</div>