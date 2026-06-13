<?php

use App\Models\Cms;
use Livewire\Component;

new class extends Component {
    public $cmsSections = [];

    public function mount()
    {
        $this->cmsSections = Cms::all()->keyBy('type');
    }
};
?>

<div class="overflow-y-auto">
    <nav class="fixed top-0 left-0 right-0 bg-white/80 backdrop-blur-md border-b border-gray-200 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <!-- Logo -->
                <a href="/" class="flex items-center gap-2 font-bold text-xl text-indigo-600">
                    <img
                        src="{{ asset('storage/' . ($cmsSections['logo']->image?->image ?? '')) }}"
                        alt="Logo"
                        class="size-10">
                    <span>{{ $cmsSections['logo']->title ?? '' }}</span>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center gap-1">

                    <a href="/" wire:navigate
                        class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 data-current:text-amber-700 data-current:underline data-current:text-xl">
                        Home
                    </a>

                    <a href="/about" wire:navigate
                        class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 data-current:text-amber-700 data-current:underline data-current:text-xl">
                        About Us
                    </a>

                    <a href="/program" wire:navigate
                        class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 data-current:text-amber-700 data-current:underline data-current:text-xl">
                        Programs
                    </a>

                    <a href="/contact" wire:navigate
                        class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 data-current:text-amber-700 data-current:underline data-current:text-xl">
                        Contact Us
                    </a>

                    @auth
                    <a href="/dashboard" wire:navigate
                        class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 data-current:text-amber-700 data-current:underline data-current:text-xl">
                        Dashboard
                    </a>
                    @else
                    <a href="/login" wire:navigate
                        class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900data-current:text-amber-700 data-current:underline data-current:text-xl">
                        Login
                    </a>
                    @endauth

                </div>

                <!-- Mobile Menu Button -->
                <button
                    class="md:hidden p-2 rounded-lg hover:bg-gray-100"
                    onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

            </div>
        </div>

        <div id="mobileMenu" class="md:hidden hidden border-t border-gray-200 bg-white">
            <div class="px-4 py-3 space-y-2">
                <a href="/" wire:navigate class="block px-3 py-2 rounded-lg hover:bg-gray-100">
                    Home
                </a>
                <a href="/about" wire:navigate class="block px-3 py-2 rounded-lg hover:bg-gray-100">
                    About US
                </a>
                <a href="/program" wire:navigate class="block px-3 py-2 rounded-lg hover:bg-gray-100">
                    Programs
                </a>
                <a href="/contact" wire:navigate class="block px-3 py-2 rounded-lg hover:bg-gray-100">
                    Contact Us
                </a>
                @if (auth()->user())
                <a href="/dashboard" wire:navigate class="block px-3 py-2 rounded-lg hover:bg-gray-100">
                    dashboard
                </a>
                @endif
            </div>
        </div>
    </nav>
</div>