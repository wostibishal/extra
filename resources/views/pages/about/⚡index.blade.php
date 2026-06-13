<?php

use App\Models\Cms;
use App\Models\coaches;
use Livewire\Component;

new class extends Component
{
    public $cmsSections = [];
    public $coaches;

    public function mount()
    {
        $this->cmsSections = Cms::all()->keyBy('type');
        $this->coaches = coaches::with('image')->limit(3)->get();
    }
};
?>

<div class="pt-18 ">
    <div class="flex flex-row bg-[#233144] ">
        <div class="flex flex-col p-2 md:p-20 gap-4">
            <h1 class=" text-7xl text-mauve-200">{{$cmsSections['about_banner']->title ?? ''}}</h1>
            <p class="text-xl text-mauve-200">{{$cmsSections['about_banner']->description ?? ''}}</p>
        </div>
        <div class="">
            <img class="opacity-20 w-0 md:w-250 h-0 md:h-100" src="{{asset('storage/'.($cmsSections['about_banner']->image->image ?? ''))}}" alt="">
        </div>
    </div>
    <div class="flex flex-col md:flex-row md:mx-20 my-20 gap-6 bg-mist-100 rounded-3xl">
        <div class="flex flex-col gap-10 p-4 md:w-170">
            <h1 class=" text-amber-800 text-3xl">{{$cmsSections['our_journey']->title ?? ''}}</h1>
            <p class="">{{$cmsSections['our_journey']->description ?? ''}}</p>
        </div>
        <div class="flex flex-col md:flex-row md:gap-10 p-10">
            @forelse ($cmsSections['our_journey']->images ?? [] as $image)
            <img class=" rounded-4xl md:h-60 md:w-70 mt-10" src="{{asset('storage/'.($image->image))}}" alt="">
            @empty
            <p>no images</p>
            @endforelse
        </div>
    </div>
    <div class="flex flex-col px-4 md:p-9 gap-10 md:mx-20">
        <div class="flex flex-col items-center ">
            <h1 class=" text-3xl text-amber-700">{{$cmsSections['philosophy']->title ?? ''}}</h1>
            <p class="text-xl">{{$cmsSections['philosophy']->description ?? ''}}</p>
        </div>
        <div class="flex flex-col gap-6">
            <div class="flex flex-col md:flex-row gap-3">
                <div class=" md:basis-2/3 flex flex-col rounded-3xl bg-red-200 p-12 gap-3">
                    <p class="text-amber-700"><img src="{{asset('storage/'.($cmsSections['tech']->image->image ?? ''))}}" alt="" class="size-10"></p>
                    <h1 class=" text-2xl text-amber-700">{{$cmsSections['tech']->title ?? ''}}</h1>
                    <p class=" text-wrap">{{$cmsSections['tech']->description ?? ''}}</p>
                    <div class="flex flex-row gap-4">
                        <a href="" class="border bg-amber-700 rounded-xl p-1 text-cyan-50">procedure </a>
                        <a href="" class="border bg-amber-700 rounded-xl p-1 text-cyan-50">catalogue</a>
                    </div>
                </div>
                <div class="flex flex-col md:basis-1/3 bg-blue-200 rounded-3xl p-10 gap-3">
                    <p class=" text-[#0a1c33d9]"><img src="{{asset('storage/'.($cmsSections['mental']->image->image ?? ''))}}" alt="" class="size-10"></p>
                    <h1 class="text-2xl">{{$cmsSections['mental']->title ?? ''}}</h1>
                    <p>{{$cmsSections['mental']->description ?? ''}}</p>
                </div>
            </div>
            <div class="flex flex-col md:flex-row gap-3">
                <div class=" flex flex-col basis-1/3 bg-blue-200 rounded-3xl p-10 gap-3">
                    <p class=" text-amber-700"> <img src="{{asset('storage/'.($cmsSections['character']->image->image ?? ''))}}" alt="" class="size-10"></p>
                    <h1 class="text-2xl">{{$cmsSections['character']->title ?? ''}}</h1>
                    <p>{{$cmsSections['character']->description ?? ''}}</p>
                </div>
                <div class="flex flex-row basis-2/3 bg-[#233144] rounded-xl p-3 md:p-10 gap-3">
                    <img class="rounded-3xl size-40" src="{{asset('storage/'.($cmsSections['global']->image->image ?? ''))}}" alt="">
                    <div class="flex flex-col gap-3 justify-center items-baseline">
                        <h1 class="text-2xl text-cyan-100">{{$cmsSections['global']->title ?? ''}}</h1>
                        <p class=" text-blue-100">{{$cmsSections['global']->description ?? ''}}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="flex flex-col bg-blue-50 p-12 md:px-30">
        <h1 class="text-3xl text-amber-700">{{$cmsSections['staff']->title ?? ''}}</h1>
        <div class="flex flex-col md:flex-row justify-between m-5">
            <p class="p-5">{{$cmsSections['staff']->description ?? ''}}</p>
            <a href="/staff" class="border-2 border-amber-700 rounded-xl p-5">View All Staff</a>
        </div>
        <div class="flex flex-col gap-4 md:gap-0 md:flex-row justify-around md:mt-2 ">
            @forelse ($coaches as $coach)
            <div class="flex flex-col rounded-3xl bg-mauve-50">
                <div class="relative">
                    <img src="{{asset('storage/'.($coach->image->image))}}" alt="" class="rounded-t-4xl size-70">
                    @if($coach->tag)
                    <p class=" bg-amber-600 rounded-3xl p-2 float-end absolute top-1 right-3">{{$coach->tag}}</p>
                    @endif
                </div>
                <div class="flex flex-col gap-2 mb-2 p-4">
                    <h1 class=" text-3xl font-bold">{{$coach->name ?? ''}}</h1>
                    <p class=" text-amber-700">{{$coach->title ?? ''}}</p>
                    <p class=" font-light text-black w-60">{{$coach->description ?? ''}}</p>
                </div>
            </div>
            @empty
            <p> there no coaches</p>
            @endforelse
        </div>
    </div>
    <div class="bg-[#233144] text-accent-foreground flex flex-col md:flex-row gap-12 p-8 md:p-12 px-10 md:px-24 ">
        <div class="flex flex-col md:p-12 gap-4">
            <div class="flex flex-col gap-5 ">
                <h1 class="text-3xl font-bold text-amber-600">{{$cmsSections['impact']->title ?? '' }}</h1>
                <p class="text-sm ">{{$cmsSections['impact']->description ?? ''}}</p>
            </div>
            <div class="flex flex-col gap-5">
                <div class="flex flex-row gap-4">
                    <img src="{{asset('storage/'.($cmsSections['scholarship']->image->image ?? ''))}}" alt="" class="size-10 bg-red-200 rounded-full p-2">
                    <div class="flex flex-col gap-1">
                        <h1 class=" ">{{$cmsSections['scholarship']->title ?? ''}}</h1>
                        <p>{{$cmsSections['scholarship']->description ?? ''}}</p>
                    </div>
                </div>
                <div class="flex flex-row gap-4">
                    <img src="{{asset('storage/'.($cmsSections['outreach']->image->image ?? ''))}}" alt="" class="size-10 bg-red-200 rounded-full p-2">
                    <div class="flex flex-col gap-1">
                        <h1>{{$cmsSections['outreach']->title ?? ''}}</h1>
                        <p>{{$cmsSections['outreach']->description ?? ''}}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-wrap gap-12  ">
            <div class="rounded-3xl bg-[#FFFFFF0D] p-8 w-70">
                <h3 class=" text-4xl text-amber-600">{{$cmsSections['athletes_no']->description ?? ''}}+</h3>
                <p class=" text-2xl">{{$cmsSections['athletes_no']->title ?? ''}}</p>
            </div>
            <div class="rounded-3xl bg-[#FFFFFF0D] p-8 w-70">
                <h3 class="text-4xl text-amber-600">{{$cmsSections['professional_no']->description ?? ''}}+</h3>
                <p class="text-2xl">{{$cmsSections['professional_no']->title ?? ''}}</p>
            </div>
            <div class="rounded-3xl bg-[#FFFFFF0D] p-8 w-70">
                <h3 class="text-4xl text-amber-600">{{$cmsSections['satisfaction_percentage']->description ?? ''}}%</h3>
                <p class="text-2xl">{{$cmsSections['satisfaction_percentage']->title ?? ''}} </p>
            </div>
            <div class="rounded-3xl bg-[#FFFFFF0D] p-8 w-70">
                <h3 class="text-4xl text-amber-600">{{$cmsSections['female_percentage']->description ?? ''}}% </h3>
                <p class="text-2xl">{{$cmsSections['female_percentage']->title ?? ''}}</p>
            </div>
        </div>
    </div>

    <div class="flex flex-col py-9 px-5 md:p-30 bg-amber-500 gap-8">
        <div class="flex flex-col justify-center items-center gap-4 ">
            <h1 class=" text-5xl md:text-7xl">Ready to start your journey?</h1>
            <p class="text-sm md:text-xl">Join the next generation of Nepalese sport icons. Applications for our summer program are now open.</p>
        </div>
        <div class="flex flex-col md:flex-row md:justify-center md:items-center gap-8">
            <a href="/contact#join-now" wire:navigate class="p-4 md:py-4 md:px-12 border rounded-lg bg-[#233144] text-accent-foreground">Register Now</a>
            <a href="/talk" wire:navigate class="border rounded-lg p-4 md:px-12 md:py-4">Contact Administration</a>
        </div>
    </div>
</div>