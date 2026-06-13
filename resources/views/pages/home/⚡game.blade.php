<?php

use App\Models\games;
use Livewire\Component;

new class extends Component
{
    public $game;
    public function mount($id)
    {
        $this->game = games::with('image')->where('id', $id)->first();
    }
};
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-20">

    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

        <div class="flex flex-col lg:flex-row">

            <!-- Image -->
            <div class="lg:w-1/2">
                <img
                    src="{{ asset('storage/' . $game->image->image) }}"
                    alt="{{ $game->game_name }}"
                    class="w-full h-64 sm:h-96 lg:h-full object-cover">
            </div>

            <!-- Content -->
            <div class="lg:w-1/2 p-6 sm:p-8 lg:p-10">

                <!-- Game Name -->
                <div class="mb-6">
                    <p class="text-sm font-semibold uppercase tracking-wider text-amber-600">
                        Game
                    </p>
                    <h1 class="text-3xl sm:text-4xl font-bold text-[#233144]">
                        {{ $game->game_name }}
                    </h1>
                </div>

                <!-- Details -->
                <div class="space-y-4">

                    <div class="flex flex-col sm:flex-row gap-2">
                        <span class="font-semibold text-amber-700 min-w-[140px]">
                            Game Date
                        </span>
                        <span class="text-gray-700">
                            {{ $game->game_date->format('D, d M Y') }}
                        </span>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2">
                        <span class="font-semibold text-amber-700 min-w-[140px]">
                            Cup Name
                        </span>
                        <span class="text-gray-700">
                            {{ $game->cup_name }}
                        </span>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2">
                        <span class="font-semibold text-amber-700 min-w-[140px]">
                            Location
                        </span>
                        <span class="text-gray-700">
                            {{ $game->location }}
                        </span>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2">
                        <span class="font-semibold text-amber-700 min-w-[140px]">
                            Time
                        </span>
                        <span class="text-gray-700">
                            {{ $game->time->format('h:i A') }}
                        </span>
                    </div>

                    @if($game->score)
                    <div class="flex flex-col sm:flex-row gap-2">
                        <span class="font-semibold text-amber-700 min-w-[140px]">
                            Score
                        </span>
                        <span class="text-gray-700">
                            {{ $game->score }}
                        </span>
                    </div>
                    @endif

                </div>

                <!-- Teams -->
                <div class="mt-8 p-6 bg-gray-50 rounded-2xl">

                    <h2 class="text-lg font-semibold text-gray-600 mb-4">
                        Matchup
                    </h2>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">

                        <div class="text-center">
                            <h3 class="text-xl sm:text-2xl font-bold text-[#233144]">
                                {{ $game->team1 }}
                            </h3>
                        </div>

                        <div class="text-4xl font-bold text-amber-500">
                            VS
                        </div>

                        <div class="text-center">
                            <h3 class="text-xl sm:text-2xl font-bold text-[#233144]">
                                {{ $game->team2 }}
                            </h3>
                        </div>

                    </div>

                </div>

                <!-- Description -->
                <div class="mt-8">
                    <h2 class="text-2xl font-bold text-amber-700 mb-3">
                        Game Description
                    </h2>

                    <p class="text-gray-600 leading-relaxed">
                        {{ $game->description }}
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>