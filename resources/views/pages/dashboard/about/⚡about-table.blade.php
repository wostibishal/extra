<?php

use App\Models\about;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';

    #[Computed()]
    public function about()
    {
        return about::with('image')
            ->where(function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10, pageName: 'about-page');
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function updatingSearch()
    {
        $this->resetPage('about-page');
    }

    public function delete($id)
    {
        $about = about::with('image')->findOrFail($id);
        $about->delete();

        session()->flash('message', 'About deleted successfully.');
    }
};
?>

<div class="p-6 max-w-7xl mx-auto w-80 md:w-full ">
    @if (session()->has('message'))
    <div class="mx-8 mt-6 px-4 py-3 bg-green-100 text-green-700 border border-green-300 rounded-xl">
        {{ session('message') }}
    </div>
    @endif

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">

        <h2 class="text-2xl font-semibold text-gray-800">
            About
        </h2>

        <div class="flex flex-col md:flex-row md:items-center gap-3">

            <!-- Search -->
            <input
                type="text"
                wire:model.live="search"
                placeholder="Search..."
                class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none w-64">

            <!-- Add Button -->
            <a href="/dashboard/about"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                + Add About
            </a>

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
                        Icon
                    </th>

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

                    <th class="px-4 py-3 border-b text-center">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($this->about as $ab)

                <tr class="hover:bg-gray-50 transition">

                    <td class="px-4 py-3">

                        @if($ab->image)

                        <img
                            src="{{ asset('storage/' . $ab->image->image) }}"
                            class="w-10 h-10 rounded-md object-cover border">

                        @else

                        <span class="text-gray-400 text-xs">
                            No image
                        </span>

                        @endif

                    </td>

                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $ab->title }}
                    </td>

                    <td class="px-4 py-3 text-gray-600">
                        {{ Str::limit($ab->description, 80) }}
                    </td>

                    <td class="px-4 py-3 text-center space-x-2">

                        <button
                            wire:click="delete({{ $ab->id }})"
                            onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                            class="text-red-600 hover:text-red-800 font-medium">

                            Delete

                        </button>

                        <a
                            href="/dashboard/about/{{ $ab->id }}"
                            class="text-blue-600 hover:text-blue-800 font-medium">

                            Edit

                        </a>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                        No About records found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="mt-4 flex justify-center">
        {{ $this->about->links() }}
    </div>

</div>