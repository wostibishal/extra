<?php

use App\Models\coaches;
use Livewire\Component;

new class extends Component
{
    public $staffs;

    public function mount()
    {
        $this->staffs = coaches::all();
    }
};
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">

    @forelse ($staffs as $coach)

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8 hover:shadow-xl transition duration-300">

        <div class="flex flex-col md:flex-row">

            <!-- Image Section -->
            <div class="md:w-1/3">
                <img
                    src="{{ asset('storage/' . $coach->image->image) }}"
                    alt="{{ $coach->name }}"
                    class="w-full h-64 object-cover">
            </div>

            <!-- Content Section -->
            <div class="md:w-2/3 p-6 lg:p-8 flex flex-col justify-center">

                @if($coach->tag)
                <span class="inline-block w-fit px-3 py-1 mb-3 text-sm font-semibold text-amber-700 bg-amber-100 rounded-full">
                    {{ $coach->tag }}
                </span>
                @endif

                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">
                    {{ $coach->name ?? '' }}
                </h2>

                <p class="text-lg font-medium text-blue-600 mb-4">
                    {{ $coach->title ?? '' }}
                </p>

                <p class="text-gray-600 leading-relaxed">
                    {{ $coach->description ?? '' }}
                </p>

            </div>

        </div>

    </div>

    @empty

    <div class="text-center py-16">
        <p class="text-xl text-gray-500">
            There are no coaches available.
        </p>
    </div>

    @endforelse

</div>