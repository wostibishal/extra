<?php

use App\Models\about;
use App\Models\Cms;
use App\Models\galleries;
use App\Models\games;
use Livewire\Component;

new class extends Component
{
    public $games;
    public $up_coming_games;
    public $galleries;
    public $abouts;

    public $cmsSections = [];
    public $imageSections = [];


    public function mount()
    {
        $this->games = games::where('is_completed', true)->get();

        $this->up_coming_games = games::where('is_completed', false)
            ->oldest()
            ->limit(3)
            ->get();

        $this->galleries = galleries::limit(6)->get();
        $this->cmsSections = Cms::all()->keyBy('type');
        $this->abouts = about::limit(6)->get();
    }
};
?>

<div class="flex flex-col py-15 md:py-0">
    <div
        style="background-image: url('{{ isset($cmsSections['home_banner']) 
        ? asset('storage/' . $cmsSections['home_banner']->image->image) 
        : asset('image/background_image.webp') }}')"
        class="flex flex-row bg-cover md:bg-center p-0">
        <div class="flex flex-col md:gap-4 md:px-35 md:py-40  md:w-250 md:h-150">
            <div class="md:flex ">
                <p class=" bg-[#F68B2E] rounded-3xl text-xl font-stretch mt-5 mb-2 mx-12 px-4 py-1">
                    ENROLMENT OPEN 2026
                </p>
                <div class="">
                </div>
            </div>
            <div class="flex flex-col text-5xl font-bold text-blue-50 mx-12 mb-2">
                {{$cmsSections['home_banner']->title ?? ''}}
            </div>
            <div class="flex text-cyan-50 mx-12 mb-2 ">
                <p>{{$cmsSections['home_banner']->description ?? ''}}</p>
            </div>
            <div class="flex mx-10 p-2 gap-2 md:gap-12">
                <a href="/program#program" wire:navigate class="bg-[#F68B2E] rounded-lg px-10 py-4 ">View Programs </a>
                <a href="/contact#join-now" wire:navigate class="border-3 rounded-lg px-10 py-4 text-accent-foreground">Contact Us</a>
            </div>
        </div>
    </div>
    <div class="flex flex-col md:flex-row  md:px-40 py-10 gap-8 relative ">
        {{-- LEFT --}}
        <div class="flex flex-col ">
            <img
                src="{{ asset('storage/' . ($cmsSections['about_us']->image->image ?? '')) }}"
                alt="football"
                class="object-cover rounded-2xl shadow-lg md:size-150">
            <div
                class=" absolute top-100 md:top-140 md:left-135 md:w-60
                rounded-2xl bg-[#f8f6f2b0] md:bg-[#f8f6f2eb] p-5
                    shadow-3xl text-[#934B00] ">
                <h3 class=" text-xl font-bold mb-2">
                    10+ year
                </h3>
                <p class="text-sm leading-6 text-[#554336]">
                    Experience in youth sports exercise
                </p>
            </div>
        </div>

        <div class="flex-1 flex flex-col md:p-8 ">
            <div>
                <p class="mb-4 text-4xl font-bold text-gray-900">
                    {{$cmsSections['about_us']->title ?? ''}}
                </p>

                <p class="leading-8 text-gray-700">
                    {{$cmsSections['about_us']->description ?? ''}}
                </p>
            </div>
            <div class="flex flex-row justify-between gap-8">
                <div class=" rounded-lg border border-[#ddc6c67f] m-5 p-3 w-50">
                    <img src="{{$cmsSections['about_us_sub1']->image->image ?? ''}}" alt="" class="size-10">
                    <p class=" text-lg text-bold">{{$cmsSections['about_us_sub1']->title ?? ''}}</p>
                    <p class="text-sm">{{$cmsSections['about_us_sub1']->description ?? ''}}</p>
                </div>
                <div class=" rounded-lg border border-[#ddc6c67f] m-5 p-3 w-50">
                    <img src="{{$cmsSections['about_us_sub2']->image->image ?? ''}}" alt="" class="size-10">
                    <p class=" text-lg text-bold">{{$cmsSections['about_us_sub2']->title ?? ''}} </p>
                    <p class="text-sm">{{$cmsSections['about_us_sub2']->description ?? ''}} </p>
                </div>
            </div>
        </div>
    </div>
    <div class="flex flex-col md:px-10">
        <div class="flex flex-col m-12 justify-center items-center">
            <p class="text-3xl font-bold ">{{$cmsSections['about_sub']->title ?? ''}}</p>
            <p class="text-xl font-light ">{{$cmsSections['about_sub']->description ?? ''}}</p>
        </div>
        <div class="flex flex-col gap-12 md:flex-row  md:gap-30 md:mt-5 md:mx-30 md:justify-around p-2">
            @forelse ($abouts as $about)
            <div class="flex flex-col md:gap-3 md:p-12 bg-[#F8F9FF] rounded-4xl hover:bg-[#934c00db] hover:text-white hover:m-1 hover:border-2 hover:rounded-4xl hover:transition ">
                <div>
                    <img src="{{asset('storage/' . $about->image->image ?? '')}}" alt="" class=" w-7 md:w-10">
                </div>
                <div class="flex  md:p-2">{{$about->title ?? ''}}</div>
                <div class="flex md:p-2">{{$about->description ?? ''}}</div>
            </div>
            @empty
            <div>no thing to show</div>
            @endforelse
        </div>
    </div>
    <div class="flex flex-col gap-8 pt-10 md:pt-12 md:mx-25 md:px-20 md:py-20">
        <div class="flex flex-row justify-between">
            <div class="flex flex-col">
                <p class="text-2xl font-bold">{{$cmsSections['history']->title ?? ''}}</p>
                <p class=" text-xl font-light ">{{$cmsSections['history']->description ?? ''}}</p>
            </div>
            <div class="flex mt-5 md:m-0">
                <a href="/histories" wire:navigate class="text-red-400"> VIEW ALL History</a>
            </div>
        </div>
        <div class=" md:flex flex-col md:flex-row gap-2 md:gap-6 md:py-2 shadow-accent justify-around ">
            @forelse($games as $game)
            <a href="/game/{{$game->id}}" class="flex flex-col md:rounded-3xl p-3 md:p-0 gap-2 md:gap-0 border-b md:border-0 ">
                <img src="{{asset('storage/' . $game->image->image)}}" alt="" class="rounded-4xl w-100 h-100 md:w-fill md:h-fill md:size-60 ">
                <h2 class="text-sm text-amber-700 pt-2 w-50">
                    {{ $game->game_name ?? '' }}.{{$game->game_date->format('D M Y') ?? ''}}
                </h2>
                <p class="mt-2  text-sm font-extralight w-50">
                    {{ $game->cup_name ?? ''}}
                </p>
            </a>
            @empty
            <p>don't have any games yet</p>
            @endforelse
        </div>
    </div>
    <div class="flex flex-col mt-5 md:m-0 md:flex-row bg-[#233144] px-2 md:px-35">
        <div class="flex flex-col p-12  gap-6 md:w-100">
            <div class="flex flex-col gap-4">
                <h1 class="text-3xl text-taupe-50">
                    {{$cmsSections['arena']->title ?? ''}}
                </h1>
                <p class=" text-sm  text-taupe-50">
                    {{$cmsSections['arena']->description ?? ''}}
                </p>
            </div>
            <div class="flex flex-col text-taupe-50 bg-[#32445d] rounded-lg p-6 justify-center">
                <p class="text-amber-600">"Every champion start with a single practice." </p>
                <p>join over 500+ young athletes this month.</p>
            </div>
        </div>
        <div class="flex flex-col md:ml-20 mt-1 md:gap-1 text-mauve-100 md:p-15 ">
            @forelse ($up_coming_games as $game)
            <div class="flex flex-col md:flex-row  bg-[#FFFFFF0D] rounded-3xl p-5 md:justify-between my-2  hover:text-amber-700 hover:border-l-4 md:w-150">
                <div class="text-4xl hover:text-amber-700 text-aline-center">{{$game->game_date->format('d M')}}</div>
                <div class="flex flex-row md:flex-col text-sm">
                    <p class=" text-accent-foreground font-medium">{{$game->cup_name}}</p>
                    <p class="text-accent-foreground">{{$game->location}}.{{$game->time->format('h:i A')}}</p>
                </div>
                <a href="/game/{{$game->id}}" class=" p-0 md:p-3 border-2 rounded-xl hover:text-amber-700">View deatil</a>
            </div>
            @empty
            <p> there is no upcoming games</p>
            @endforelse
        </div>
    </div>
    <div class="flex flex-col md:mx-25 mt-10">
        <div class="flex flex-col justify-center items-center gap-5">
            <h1 class=" text-4xl font-bold">{{$cmsSections['album']->title ?? ''}}</h1>
            <p class=" text-amber-950 px-10">{{$cmsSections['album']->description ?? ''}}</p>
        </div>
        <div class="flex flex-wrap gap-5 justify-around m-4 p-4 ">
            @forelse($galleries as $gallery)
            <a href="/galleries/{{$gallery->id}}" class=" ">
                <img src="{{asset('storage/' . $gallery->thumbnail)}}" alt="" class="size-80 rounded-3xl w-fill p-3">
            </a>
            @empty
            <p>no image</p>
            @endforelse
        </div>
    </div>
    <div class="flex flex-col py-10 md:px-25 md:py-25 bg-blue-200  ">
        <img src="" alt="">
        <div class="flex flex-col justify-center item-center gap-8">
            <p class=" text-3xl font-light text-center md:px-25">{{$cmsSections['testimony']->description ?? ''}}</p>
            <div class=" flex flex-col justify-center items-center-safe gap-2">
                <img src="{{$cmsSections['testimony']->image->image ?? ''}}" alt="" class=" size-10 md:size-20 border-2 rounded-full border-amber-600">
                <p class="">{{$cmsSections['testimony']->title ?? ''}}</p>
                <p class=" font-extralight">parent of u-12 student</p>
            </div>
        </div>
    </div>
</div>