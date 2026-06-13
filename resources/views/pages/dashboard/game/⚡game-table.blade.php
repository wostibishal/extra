<?php

use App\Exports\gameExport;
use App\Imports\gameImport;
use App\Models\games;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';
    public $file;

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
        $this->resetPage(pageName: 'game-page');
    }

    public function games()
    {
        return games::with('image')
            ->where(function ($query) {
                $query->where('game_name', 'like', '%' . $this->search . '%')
                    ->orWhere('cup_name', 'like', '%' . $this->search . '%')
                    ->orWhere('team1', 'like', '%' . $this->search . '%')
                    ->orWhere('team2', 'like', '%' . $this->search . '%')
                    ->orWhere('location', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10, pageName: 'game-page');
    }

    public function delete($id)
    {
        $game = games::with('image')->findOrFail($id);
        $game->delete();

        session()->flash('message', 'Game deleted successfully.');
    }
    public function export()
    {
        return Excel::download(new gameExport, 'games.csv');
    }
    public function import()
    {
        if ($this->file) {
            Excel::import(new gameImport, $this->file);
            return redirect('/user')->with('success', 'Imported All good!');
        }
        session()->flash('message', 'choose a file');
    }
};
?>

<div class="p-6 max-w-7xl w-80 md:w-full md:mx-auto">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">

        <h2 class="text-2xl font-semibold text-gray-800">
            Games
        </h2>

        <div class="flex flex-col md:flex-col md:items-center gap-3">

            <input
                type="text"
                wire:model.live="search"
                placeholder="Search games..."
                class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none w-64">

            <a href="/dashboard/game"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                + Add Game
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

                    <th
                        wire:click="sortBy('game_name')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Game Name
                            @if($sortField === 'game_name')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>
                    </th>

                    <th
                        wire:click="sortBy('cup_name')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Cup Name
                            @if($sortField === 'cup_name')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>
                    </th>

                    <th class="px-4 py-3 border-b">Team 1</th>
                    <th class="px-4 py-3 border-b">Team 2</th>

                    <th
                        wire:click="sortBy('game_date')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Date
                            @if($sortField === 'game_date')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>
                    </th>

                    <th class="px-4 py-3 border-b">Score</th>
                    <th class="px-4 py-3 border-b">Location</th>
                    <th class="px-4 py-3 border-b">Completed</th>
                    <th class="px-4 py-3 border-b">Image</th>
                    <th class="px-4 py-3 border-b text-center">Action</th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($this->games() as $game)

                <tr class="hover:bg-gray-50 transition">

                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $game->game_name }}
                    </td>

                    <td class="px-4 py-3 text-gray-700">
                        {{ $game->cup_name }}
                    </td>

                    <td class="px-4 py-3 text-gray-700">
                        {{ $game->team1 }}
                    </td>

                    <td class="px-4 py-3 text-gray-700">
                        {{ $game->team2 }}
                    </td>

                    <td class="px-4 py-3 text-gray-700">
                        {{ $game->game_date }}
                    </td>

                    <td class="px-4 py-3 text-gray-700">
                        {{ $game->score }}
                    </td>

                    <td class="px-4 py-3 text-gray-700">
                        {{ $game->location }}
                    </td>

                    <td class="px-4 py-3">
                        @if($game->is_completed)
                        <span class="text-green-600 font-medium">Yes</span>
                        @else
                        <span class="text-red-600 font-medium">No</span>
                        @endif
                    </td>

                    <td class="px-4 py-3">
                        @if($game->image)
                        <img src="{{ asset('storage/' . $game->image->image) }}"
                            class="w-10 h-10 rounded-md object-cover border">
                        @else
                        <span class="text-gray-400 text-xs">No image</span>
                        @endif
                    </td>

                    <td class="px-4 py-3 text-center space-x-2">

                        <button
                            wire:click="delete({{ $game->id }})"
                            onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                            class="text-red-600 hover:text-red-800 font-medium">
                            Delete
                        </button>

                        <a href="/dashboard/game/{{ $game->id }}"
                            class="text-blue-600 hover:text-blue-800 font-medium">
                            Edit
                        </a>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="10" class="px-4 py-6 text-center text-gray-500">
                        No games found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="mt-4 flex justify-center">
        {{ $this->games()->links() }}
    </div>

</div>