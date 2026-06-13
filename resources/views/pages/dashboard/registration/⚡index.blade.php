<?php

use App\Models\coaching_programs;
use App\Models\registrations;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;



new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';
    public $type;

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
        $this->resetPage(pageName: 'registration-page');
    }

    public function registrations()
    {
        return registrations::with('coaching_programs')
            ->where(function ($query) {
                $query->where('full_name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('phone', 'like', '%' . $this->search . '%')
                    ->orWhere('coaching_programs_id', 'like', '%' . $this->search . '%')
                    ->orWhere('massage', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10, pageName: 'registration-page');
    }
};
?>

<div class="p-6 max-w-7xl w-80 md:w-full md:mx-auto">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
        <h2 class="text-2xl font-semibold text-gray-800">
            Registration
        </h2>

        <div class="flex flex-col md:flex-col md:items-center gap-3">

            <input
                type="text"
                wire:model.live="search"
                placeholder="Search games..."
                class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none w-64">

        </div>
    </div>
    <!-- Flash Message -->
    @if(session()->has('message'))
    <div class="mb-4 px-4 py-3 rounded-lg bg-green-100 text-green-700 border border-green-300">
        {{ session('message') }}
    </div>
    @endif
    <div class="overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                <tr>
                    <th
                        wire:click="sortBy('coaching_program_id')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            coachingProgram
                            @if($sortField === 'coaching_program_id')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>
                    </th>
                    <th
                        wire:click="sortBy('full_name')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Full Name
                            @if($sortField === 'full_name')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>
                    </th>
                    <th
                        wire:click="sortBy('email')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Email
                            @if($sortField === 'email')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>
                    </th>
                    <th
                        wire:click="sortBy('phone')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Phone Number
                            @if($sortField === 'phone')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>
                    </th>
                    <th
                        wire:click="sortBy('massage')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Massage
                            @if($sortField === 'massage')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </div>
                    </th>

                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($this->registrations() as $registration)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $registered->coaching_program_id }}
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $registered->full_name }}
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $registered->email }}
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $registered->phone }}
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $registered->massage }}
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        <a href="/dashboard/registration/{{ $registered->id }}"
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
    <div class="mt-4 flex justify-center">
        {{ $this->games()->links() }}
    </div>
</div>