<?php

use App\Models\games;
use App\Models\images;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;


new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;
    #[Validate('required')]
    public $game_name;
    #[Validate('required')]
    public $game_date;
    #[Validate('required')]
    public $cup_name;
    #[Validate('required')]
    public $team1;
    #[Validate('required')]
    public $team2;
    #[Validate('required|max:5000')]
    public $image;
    public $score;
    #[Validate('required')]
    public $description;
    #[Validate('required|max:500|min:3')]
    public $location;
    #[Validate('required')]
    public $time;
    public $is_completed;

    public function save()
    {
        $this->validate();
        $imagepath = $this->image->store('game', 'public');

        $game = games::create([
            'game_name' => $this->game_name,
            'game_date' => $this->game_date,
            'cup_name' => $this->cup_name,
            'team1' => $this->team1,
            'team2' => $this->team2,
            'score' => $this->score,
            'description' => $this->description,
            'location' => $this->location,
            'time' => $this->time,
            'is_completed' => $this->is_completed,
        ]);
        images::create([
            'games_id' => $game->id,
            'image' => $imagepath
        ]);
        session()->flash('status', 'CMS successfully Created.');

        return $this->redirect('/dashboard');
    }
};
?>
<div class="py-4 px-4 md:px-100">

    <div class=" bg-white rounded-3xl shadow-2xl overflow-hidden">

        <!-- Header -->
        <div class="bg-[#233144] px-8 py-6">
            <h2 class="text-3xl font-bold text-white">
                Add Game
            </h2>
        </div>

        <form wire:submit="save" class="p-8 space-y-8">

            <!-- Image -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Image</label>

                <input type="file" wire:model="image"
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('image')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror

                @if ($image)
                <div class="mt-4">
                    <img src="{{ $image->temporaryUrl() }}"
                        class="w-28 h-28 object-cover rounded-xl border border-gray-300 shadow-sm">
                </div>
                @endif
            </div>

            <!-- Game Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Game Name</label>

                <input type="text" wire:model="game_name"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('game_name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>

                <textarea wire:model="description" rows="4"
                    class="w-full rounded-2xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500"></textarea>

                @error('description')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Game Date -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Game Date</label>

                <input type="date" wire:model="game_date"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('game_date')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Cup Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Cup Name</label>

                <input type="text" wire:model="cup_name"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('cup_name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Teams -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">First Team</label>
                    <input type="text" wire:model="team1"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @error('team1')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Second Team</label>
                    <input type="text" wire:model="team2"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @error('team2')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <!-- Score -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Score</label>

                <input type="text" wire:model="score"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('score')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Location -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Location</label>

                <input type="text" wire:model="location"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('location')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Time -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Time</label>

                <input type="time" wire:model="time"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                @error('time')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Completed -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Completed</label>

                <div class="flex gap-6">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="radio" wire:model="is_completed" value="1">
                        True
                    </label>

                    <label class="flex items-center gap-2 text-sm">
                        <input type="radio" wire:model="is_completed" value="0">
                        False
                    </label>
                </div>
            </div>

            <!-- Submit -->
            <button type="submit"
                class="w-full md:w-auto bg-amber-500 hover:bg-amber-600 text-white font-semibold px-10 py-4 rounded-2xl shadow-lg transition">
                Save Game
            </button>

        </form>

    </div>

</div>