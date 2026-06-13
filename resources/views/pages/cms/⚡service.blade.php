<?php

use App\Models\Cms;
use Livewire\Component;

new class extends Component
{
    public $cms;

    public function mount()
    {
        $this->cms = Cms::where('Type', 'term_of_Service')->first();
    }
};
?>

<div class="flex flex-col p-12 py-24">
    <h1 class=" text-4xl text-center">{{$cms->title}}</h1>
    <p class="text-xl text-center px-80 py-10">
        {{$cms->description}}
    </p>
</div>