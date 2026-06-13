<?php

use App\Models\games;
use Livewire\Component;

new class extends Component
{
    public $histories;

    public function mount()
    {
        $this->histories = games::where('is_completed', true)->get();
    }
};
?>

<div>
    <div class="flex flex-row gap-4 p-24 ">
        @forelse ($histories as $game)
        <a href="/game/{{$game->id}}" class="flex flex-wrap">
            <img src="{{asset('storage/'.($game->image->image))}}" alt="" class="size-80 rounded-4xl">
            <div class="flex flex-col gap-2 p-2">
                <p class="text-2xl text-amber-500 w-43">{{$game->game_name}}.{{$game->game_date->format('F j, Y')}}</p>
                <h1 class=" ">{{$game->cup_name}}</h1>
            </div>
        </a>
        @empty
        <p>no game history yet</p>
        @endforelse
    </div>
</div>