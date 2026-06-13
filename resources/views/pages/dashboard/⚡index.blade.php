<?php

use App\Models\CMS;
use App\Models\coaches;
use App\Models\coaching_programs;
use App\Models\games;
use App\Models\registrations;
use App\Models\special;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination;
    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';

    public $totalGames;
    public $totalPrograms;
    public $totalRegistrations;
    public $totalCms;
    public $totalCoaches;
    public $totalCompletedGame;
    public $totalYetToCompleteGame;
    public $totalCompletedSpecial;
    public $totalUser;
    public $latestRegistrations;

    public function mount()
    {
        $this->totalGames = games::count();
        $this->totalCompletedGame = games::where('is_completed', true)->count();
        $this->totalYetToCompleteGame = games::where('is_completed', false)->count();

        $this->totalPrograms = coaching_programs::count();

        $this->totalCompletedSpecial = special::where('is_completed', true)->count();
        
        $this->totalRegistrations = registrations::count();
        $this->totalCms = CMS::count();
        $this->totalCoaches = coaches::count();
        $this->totalUser = User::count();

        $this->latestRegistrations = registrations::latest()->take(5)->get();
    }
}
?>
<div class="flex flex-1 px-4 sm:px-6 lg:px-10 py-10 sm:py-16 lg:py-20">

    <div class="w-full max-w-7xl space-y-6 sm:space-y-8">

        {{-- Header --}}
        <div class="flex flex-col gap-2">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                Sports Coaching Dashboard
            </h1>
            <p class="text-sm text-gray-500">
                Overview of system statistics and latest registrations
            </p>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:gap-6 md:grid-cols-2 lg:grid-cols-4">

            <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-gray-200 hover:shadow-md transition">
                <p class="text-sm font-medium text-gray-500">Total Games</p>
                <p class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-bold text-blue-600">
                    {{ $totalGames }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-gray-200 hover:shadow-md transition">
                <p class="text-sm font-medium text-gray-500">Coaching Programs</p>
                <p class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-bold text-green-600">
                    {{ $totalPrograms }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-gray-200 hover:shadow-md transition">
                <p class="text-sm font-medium text-gray-500">Registrations</p>
                <p class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-bold text-purple-600">
                    {{ $totalRegistrations }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-gray-200 hover:shadow-md transition">
                <p class="text-sm font-medium text-gray-500">CMS</p>
                <p class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-bold text-indigo-600">
                    {{ $totalCms }}
                </p>
            </div>

        </div>

        {{-- Latest Registrations --}}
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden w-80 md:w-200">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b px-4 sm:px-6 py-3 sm:py-4 ">
                <h2 class="text-base sm:text-lg font-semibold text-gray-800">
                    Registrations
                </h2>
                <div class="flex items-center gap-3">

                    <input
                        type="text"
                        wire:model.live="search"
                        placeholder="Search registrations..."
                        class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none w-64">

                </div>
            </div>

            <div class="overflow-x-auto ">
                <table class="text-sm">

                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs ">
                        <tr>
                            <th
                                wire:click="sortBy('coaching_program_id')"
                                class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                                <div class="flex items-center gap-2">
                                    Program ID
                                    @if($sortField === 'coaching_program_id')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </div>
                            </th>
                            <th
                                wire:click="sortBy('name')"
                                class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                                <div class="flex items-center gap-2">
                                    Name
                                    @if($sortField === 'name')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </div>
                            </th>
                            <th class="px-4 sm:px-6 py-3 text-left border-b">Email</th>
                            <th class="px-4 sm:px-6 py-3 text-left border-b">Phone</th>
                            <th class="px-4 sm:px-6 py-3 text-left border-b">Message</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($latestRegistrations as $registration)
                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-4 sm:px-6 py-3 sm:py-4 font-medium text-gray-700">
                                {{ $registration->coaching_program_id }}
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-gray-700">
                                {{ $registration->full_name }}
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-gray-600 break-all">
                                {{ $registration->email }}
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-gray-600">
                                {{ $registration->phone }}
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-gray-600">
                                {{ Str::limit($registration->message, 60) }}
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                No registrations found
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>


        </div>

    </div>
</div>