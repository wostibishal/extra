<?php

use App\Models\special;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';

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
        $this->resetPage(pageName: 'special-page');
    }

    public function special()
    {
        return special::with('image')
            ->where(function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%')
                    ->orWhere('tag', 'like', '%' . $this->search . '%')
                    ->orWhere('age_group', 'like', '%' . $this->search . '%')
                    ->orWhere('about_event', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10, pageName: 'special-page');
    }

    public function delete($id)
    {
        $special = special::with('image')->findOrFail($id);

        if ($special->image) {
            $special->image()->delete();
        }

        $special->delete();

        session()->flash('message', 'Special Event deleted successfully.');
    }
};
?>

<div class="p-6 max-w-7xl w-80 md:w-full md:mx-auto">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">

        <h2 class="text-2xl font-semibold text-gray-800">
            Special Events
        </h2>

        <div class="flex flex-col md:flex-row items-center gap-3">

            <input
                type="text"
                wire:model.live="search"
                placeholder="Search special events..."
                class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none w-64">

            <a href="/dashboard/special"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                + Add Special
            </a>

        </div>
        @if (session()->has('status'))

        <div class="mx-8 mt-6 rounded-xl border border-green-300 bg-green-100 px-4 py-3 text-green-700">
            {{ session('status') }}
        </div>

        @endif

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

                    <th class="px-4 py-3 border-b">Image</th>

                    <th wire:click="sortBy('title')" class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Title
                            @if($sortField === 'title')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>
                    </th>

                    <th class="px-4 py-3 border-b">Description</th>
                    <th class="px-4 py-3 border-b">Age Group</th>
                    <th wire:click="sortBy('from')" class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            from
                            @if($sortField === 'from')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>
                    </th>
                    <th wire:click="sortBy('to')" class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            to
                            @if($sortField === 'to')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>
                    </th>

                    <th wire:click="sortBy('day')" class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            day
                            @if($sortField === 'day')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>
                    </th>

                    <th class="px-4 py-3 border-b">Tag</th>
                    <th class="px-4 py-3 border-b">button</th>
                    <th class="px-4 py-3 border-b">About</th>
                    <th class="px-4 py-3 border-b">Completed</th>
                    <th class="px-4 py-3 border-b text-center">Action</th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($this->special() as $event)

                <tr class="hover:bg-gray-50 transition">

                    <td class="px-4 py-3">

                        @if($event->image)

                        <img src="{{ asset('storage/' . $event->image->image) }}"
                            class="w-10 h-10 rounded-md object-cover border">

                        @else

                        <span class="text-gray-400 text-xs">No image</span>

                        @endif

                    </td>

                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $event->title }}
                    </td>

                    <td class="px-4 py-3 text-gray-600">
                        {{ Str::limit($event->description, 80) }}
                    </td>

                    <td class="px-4 py-3 text-gray-700">
                        {{ $event->age_group }}
                    </td>
                    <td class="px-4 py-3 text-gray-700">
                        {{ $event->from->format('g:i A') }}
                    </td>
                    <td class="px-4 py-3 text-gray-700">
                        {{ $event->to->format('g:i A') }}
                    </td>
                    <td class="px-4 py-3 text-gray-700">
                        {{ $event->day }}
                    </td>
                    <td class="px-4 py-3 text-gray-700">
                        {{ $event->button }}
                    </td>
                    <td class="px-4 py-3 text-gray-700">
                        {{ $event->tag }}
                    </td>

                    <td class="px-4 py-3 text-gray-600">
                        {{ Str::limit($event->about_event, 60) }}
                    </td>

                    <td class="px-4 py-3">
                        @if($event->is_completed)
                        <span class="text-green-600 font-medium">Yes</span>
                        @else
                        <span class="text-red-600 font-medium">No</span>
                        @endif
                    </td>

                    <td class="px-4 py-3 text-center space-x-2">

                        <button
                            wire:click="delete({{ $event->id }})"
                            onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                            class="text-red-600 hover:text-red-800 font-medium">
                            Delete
                        </button>

                        <a href="/dashboard/special/{{$event->id}}"
                            class="text-blue-600 hover:text-blue-800 font-medium">
                            Edit
                        </a>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="9" class="px-4 py-6 text-center text-gray-500">
                        No special events found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="mt-4 flex justify-center">
        {{ $this->special()->links() }}
    </div>

</div>