<?php

use App\Models\Cms;
use App\Models\coaching_programs;
use App\Models\special;
use Livewire\Component;

new class extends Component
{
    public $cmsSections;
    public $programs;
    public $events;

    public function mount()
    {
        $this->cmsSections = Cms::all()->keyBy('type');
        $this->programs = coaching_programs::with('divisions')
            ->with('days')
            ->with('image')
            ->limit(3)
            ->latest()
            ->get();
        $this->events = special::where('is_completed', false)->latest()->first();
    }
};
?>
<div class="flex flex-col pt-18 gap-4">
    <div class="flex flex-col md:flex-row md:px-35 md:pt-20 md:pb-4 md:gap-5 md:w-full md:h-100">
        <div class="flex flex-col gap-2 md:w-150 md:h-150 ">
            <p class="mb-2">
                <span class=" bg-amber-600  rounded-2xl p-2">{{$cmsSections['program_banner']->title ?? ''}}</span>
            </p>
            <h1 class="text-5xl mb-2">Nurturing the <span class="text-amber-600">Next Generation</span> of Nepalese Athletes</h1>
            <p>{{$cmsSections['program_banner']->description ?? ''}}</p>
        </div>
        <div class="flex">
            <img src="{{asset('storage/'.($cmsSections['program_banner']->image->image ?? ''))}}" alt="" class="md:w-150 md:h-full">
        </div>
    </div>

    <div id="program" class=" flex flex-col gap-10 p-5 md:p-12 ">
        <h1 class="text-4xl text-center">
            Our Coaching Programs
        </h1>
        <div class="flex flex-col md:flex-row gap-4 md:gap-10 md:justify-between md:w-full md:px-25">
            @forelse ($programs as $program)
            <div class="flex flex-col gap-3 bg-gray-100 rounded-xl border-t-8 p-2 md:p-5 md:w-100 border-[#934B00] ">
                <div class="flex flex-col md:flex-row md:justify-between ">
                    <img src="{{asset('storage/'.($program->image->image ?? ''))}}" alt="" class=" size-5 md:size-10  ">
                    <p class="border rounded-2xl bg-[#959EFD] p-2">{{$program->tag}}</p>
                </div>
                <div class="flex flex-col gap-3 ">
                    <div class="flex flex-col gap-2 ">
                        <h1 class="text-4xl text-gray-800">{{$program->title }}</h1>
                        <p class="text-gray-800 ">{{$program->description}}</p>
                    </div>
                    <div class="flex flex-col text-gray-800 gap-2">
                        <div class="flex flex-row">
                            @forelse ($program->divisions as $divi)
                            {{$divi->name}},
                            @empty
                            <p>no divisions</p>
                            @endforelse
                        </div>
                        <div>
                            @forelse($program->days as $day)
                            {{$day->day}},
                            @empty
                            <p>no day</p>
                            @endforelse
                            {{$program->time}} AM
                        </div>
                        <div class="p-2">
                            <a
                                href="{{ route('contact', ['id' => $program->id]) }}#join-now"
                                wire:navigate
                                class="text-xl border p-2 rounded-4xl bg-gray-800 text-white w-full">
                                Join Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div> no coaching program yet</div>
            @endforelse
        </div>
    </div>

    <div id="special" class="flex flex-col md:px-34 md:p-12 pt-4">
        <div class="border-0 rounded-2xl flex flex-col md:flex-row ">
            <div class="relative">
                <p class=" absolute top-1 border-0 rounded-3xl px-4 py-2 bg-amber-700 text-white">{{$events->tag ?? ''}}</p>
                <img src="{{asset('storage/'.($events->image->image ?? ''))}}" alt="" class="w-100  rounded-l-2xl">
            </div>
            <div class="flex flex-col px-8 gap-3">
                <div class="flex flex-col gap-1">
                    <h1 class="text-black text-4xl ">{{$events->title ?? ''}}</h1>
                    <p class=" text-gray-700 text-xl font-extralight ">{{$events->description ?? ''}}</p>
                </div>
                <div class="flex flex-row gap-8">
                    <p class="text-amber-700">Ages {{$events->age_group ?? ''}}</p>
                    <p class="text-amber-700">Time {{$events->day->format('F j, Y') ?? ''}} / {{$events->from->format('g:i A') ?? ''}} - {{$events->to->format('g:i A') ?? ''}}</p>
                    <p class="text-amber-700"><img src="" alt="">certified coaches</p>
                </div>
                <div class="pt-8 pb-4">
                    <a href="{{ route('contact', ['id' => $events->id]) }}#join-now" wire:navigate class="px-4 py-2 bg-amber-600 rounded-xl text-accent-foreground">Explore Workshop details</a>
                </div>
            </div>
        </div>
    </div>


    <div class="flex flex-col md:flex-row bg-[#233144] pt-2 md:p-5 md:px-25">
        <div class="flex flex-col md:basis-2/3 p-10 gap-6">
            <h1 class="text-[#FFDCC5] text-3xl">{{$cmsSections['facilities']->title ?? ''}}</h1>
            <p class="text-[#D5E3FCCC]">{{$cmsSections['facilities']->description ?? ''}}</p>
            <div class="text-white">
                <p>FIFA Standard Artificial Turf pitches</p>
                <p>Professional IIC Standard Cricket Nets</p>
                <p>Indoor Olympic size Basketball Court</p>
                <p>Advance Strength & Conditioning Center</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-5 p-12 md:basis-1/3 ">
            @forelse ($cmsSections['facilities']->images ?? [] as $image)
            <img src="{{asset('storage/'.($image->image))}}" alt="" class="size-30 rounded-2xl ">
            @empty
            <p>no image</p>
            @endforelse
        </div>
    </div>

    <div class=" flex flex-col bg-amber-600 items-center p-2 md:p-12 md:m-20 md:rounded-4xl">
        <div class="flex flex-col text-amber-950 mt-12 p-2 ">
            <h1 class="text-7xl "> Ready To start your journey?</h1>
            <p>join hundred of youth athletes who are transforming their potential into exigence with Subharambh Sports.</p>
        </div>

        <div class=" flex flex-col md:flex-row mt-12 mb-12 gap-12">
            <a href="/contact" wire:navigate class=" bg-[#233144] border rounded-xl text-white px-20 py-6"> Register for a Program</a>
            <a href="/talk" wire:navigate class=" border-2 rounded-xl px-20 py-6"> Talk to a Coach</a>
        </div>
    </div>
</div>