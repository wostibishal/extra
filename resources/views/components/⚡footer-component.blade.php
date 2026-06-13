<?php

use App\Models\Cms;
use Livewire\Component;

new class  extends Component
{
    public $cmsSections = [];
    public function mount()
    {
        $this->cmsSections = Cms::all()->keyBy('type');
    }
};
?>
<div class="flex flex-col bg-[#233144] text-[#D5E3FC] gap-2 ">
    <div class="flex flex-col gap-3 md:gap-0 md:flex-row md:justify-around px-2 md:px-30 py-10 ">
        <div class="flex flex-col">
            <h1 class="text-4xl text-[#FFDCC5]">{{$cmsSections['logo']->title ?? ''}}</h1>
            <p class="text-xl w-70">{{$cmsSections['logo']->description ?? ''}}</p>
        </div>
        <div class="flex flex-col gap-2">
            <h1 class="text-[#FFDCC5] text-2xl">Quick Links</h1>
            <ul>
                <li><u><a href="/privacy_policy">{{$cmsSections['private_policy']->title ?? ''}}</a></u></li>
                <li><u><a href="/terms_of_service">{{$cmsSections['term_of_Service']->title ?? ''}}</a></u></li>
                <li><u><a href="/contact#f-a-q" wire:navigate>FAQ</a></u></li>
                <li><u><a href="/talk">Support</a></u></li>
            </ul>
        </div>
        <div class="flex flex-col gap-2">
            <h1 class="text-[#FFDCC5] text-2xl">Programs</h1>
            <ul>
                <li><u><a href="/program#program" wire:navigate>Soccer Academy</a></u> </li>
                <li><u><a href="/program#program" wire:navigate>Cricket Coaching</a></u></li>
                <li><u><a href="/program#program" wire:navigate>Basketball Elite</a></u></li>
                <li><u><a href="/program#special" wire:navigate>Workshops</a></u></li>
            </ul>
        </div>
        <div>
            <h1>{{$cmsSections['follow_us']->title ?? ''}}</h1>
            <div class="flex flex-row gap-2 ">
                @forelse($cmsSections['follow_us']->images ?? [] as $image)
                <img src="{{asset('storage/'.($image->image))}}" alt="" class="size-10 p-2 border bg-amber-500 rounded-full">
                @empty
                <p>{{$cmsSections['follow_us']->title ?? ''}}</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="text-center pb-10 pt-3 border-t border-[#8973641A]">
        <h3>© 2024 Subharambh Sports Coaching Nepal. All rights reserved.</h3>
    </div>
</div>