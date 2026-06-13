<?php

use App\Models\coaching_programs;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\days;
use Livewire\Attributes\Layout;
use App\Models\divisions;
use Illuminate\Support\Facades\Storage;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';

    #[Computed()]
    public function programs()
    {
        return coaching_programs::with(['image', 'days', 'divisions'])
            ->where(function ($query) {

                $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%')
                    ->orWhere('tag', 'like', '%' . $this->search . '%')
                    ->orWhere('time', 'like', '%' . $this->search . '%')
                    ->orWhere('capacity', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10, pageName: 'program-page');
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
        $this->resetPage(pageName: 'program-page');
    }

    #[Computed()]
    public function days()
    {
        return days::paginate(5, pageName: 'game-page');
    }

    #[Computed()]
    public function divisions()
    {
        return divisions::paginate(5, pageName: 'game-page');
    }

    public function delete_program($id)
    {
        $program = coaching_programs::with('image')->findOrFail($id);
        foreach ($program->image as $img) {

            if ($img->image && Storage::exists('public/' . $img->image)) {

                Storage::delete('public/' . $img->image);
            }

            $img->delete();
        }
        $program->delete();

        session()->flash('message', 'program deleted successfully.');
    }

    public function delete_day($id)
    {
        $day = days::findOrFail($id);
        $day->delete();
        session()->flash('message', 'day deleted successfully.');
    }

    public function delete_division($id)
    {
        $division = divisions::findOrFail($id);
        $division->delete();

        session()->flash('message', 'division deleted successfully.');
    }
};
?>
<div class="md:p-12 p-4 flex flex-col w-80 md:w-full">
    <div class="max-w-7xl mx-auto w-full">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
            <h2 class="text-2xl font-semibold text-gray-800">
                Coaching Program
            </h2>
            <div class="flex flex-col md:flex-row md:items-center gap-3">
                <!-- Search -->
                <input
                    type="text"
                    wire:model.live="search"
                    placeholder="Search CMS..."
                    class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none w-64">
                <!-- Add Button -->
                <a href="/dashboard/program"
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                    + Add Program
                </a>
            </div>
        </div>
        @if (session()->has('message'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 border border-green-300 rounded-lg">
            {{ session('message') }}
        </div>
        @endif
        <div class="overflow-x-auto bg-white border border-gray-200 shadow-md rounded-lg ">
            <table class="min-w-full text-sm text-left text-gray-700">
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                    <tr>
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
                        <th class="px-4 py-3 border-b">
                            Images
                        </th>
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
                        <th
                            wire:click="sortBy('time')"
                            class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                            <div class="flex items-center gap-2">
                                Time
                                @if($sortField === 'time')
                                <span>
                                    {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                                </span>
                                @endif
                            </div>
                        </th>
                        <th
                            wire:click="sortBy('fee')"
                            class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                            <div class="flex items-center gap-2">
                                Fee
                                @if($sortField === 'fee')
                                <span>
                                    {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                                </span>
                                @endif
                            </div>
                        </th>
                        <th
                            wire:click="sortBy('capacity')"
                            class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                            <div class="flex items-center gap-2">
                                Capacity
                                @if($sortField === 'capacity')
                                <span>
                                    {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                                </span>
                                @endif
                            </div>
                        </th>
                        <th class="px-4 py-3 border-b">
                            Divisions</th>
                        <th class="px-4 py-3 border-b">
                            Days</th>
                        <th class="px-4 py-3 border-b">
                            Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($this->programs as $program)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $program->title }}
                        </td>
                        <td class="px-4 py-3 text-gray-600">
                            {{ Str::limit($program->description, 80) }}
                        </td>
                        <td class="px-4 py-3">
                            @if($program->image)
                            <img
                                src="{{ asset('storage/' . $program->image->image) }}"
                                class="w-10 h-10 rounded-md object-cover border">
                            @else
                            <span class="text-gray-400 text-xs">
                                No image
                            </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-700">
                            {{ $program->tag }}
                        </td>
                        <td class="px-4 py-3 text-gray-700">
                            {{ $program->time }}
                        </td>
                        <td class="px-4 py-3 text-gray-700">
                            {{ $program->fee }}
                        </td>
                        <td class="px-4 py-3 text-gray-700">
                            {{ $program->capacity }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2 flex-wrap">
                                @forelse($program->divisions as $div)
                                <span> {{ $div->name }}</span><br>
                                @empty
                                <span class="text-gray-400 text-sm">
                                    No division
                                </span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2 flex-wrap">
                                @forelse($program->days as $day)
                                <span> {{ $day->day }}</span>
                                @empty
                                <span class="text-gray-400 text-sm">
                                    No day
                                </span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center space-x-3">
                            <button
                                wire:click="delete_program({{ $program->id }})"
                                onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                                class="text-red-600 hover:text-red-800 font-medium">
                                Delete
                            </button>
                            <a
                                href="/dashboard/program/{{ $program->id }}"
                                class="text-blue-600 hover:text-blue-800 font-medium">
                                Edit
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            No game found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 flex justify-center">
            {{ $this->programs->links() }}
        </div>
    </div>
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
        <h2 class="text-2xl font-semibold text-gray-800">
            Days
        </h2>
        <div class="flex items-center gap-3">
            <a href="/dashboard/day"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                + Add Day</a>
        </div>
    </div>
    <div class="overflow-x-auto bg-white border border-gray-200 shadow-md rounded-lg">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        id</th>
                    <th class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        day</th>
                    <th class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse($this->days as $day)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $day->id }}
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $day->day }}
                    </td>
                    <td class="px-4 py-3 text-center space-x-3">
                        <button
                            wire:click="delete_day({{ $day->id }})"
                            onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                            class="text-red-600 hover:text-red-800 font-medium">
                            Delete
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        No Days found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4 flex justify-center">
        {{ $this->days->links() }}
    </div>

    <div>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
            <h2 class="text-2xl font-semibold text-gray-800">
                Divisions
            </h2>
            <div class="flex items-center gap-3">
                <a href="/dashboard/division" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                    + Add Division</a>
            </div>
        </div>
        <div class="overflow-x-auto bg-white border border-gray-200 shadow-md rounded-lg">
            <table class="min-w-full text-sm text-left text-gray-700">
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                            id</th>
                        <th class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                            Name</th>
                        <th class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                            Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($this->divisions as $division)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $division->id }}
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $division->name }}
                        </td>
                        <td class="px-4 py-3 text-center space-x-3">
                            <button
                                wire:click="delete_division({{ $division->id }})"
                                onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                                class="text-red-600 hover:text-red-800 font-medium">
                                Delete
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            No division found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4 flex justify-center">
                {{ $this->divisions->links() }}
            </div>
        </div>
    </div>
</div>