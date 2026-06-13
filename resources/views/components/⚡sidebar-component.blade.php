<?php

use Livewire\Component;

new class extends Component
{
    public bool $open = false;

    public function toggle()
    {
        $this->open = !$this->open;
    }
};
?>
<div class="flex flex-x-auto ">
    <button
        class="md:hidden fixed top-4 left-4 z-50 bg-gray-900 text-white p-2 rounded"
        wire:click="toggle">
        ☰
    </button>

    @if($open)
    <div class="fixed inset-0 bg-black/50 md:hidden z-30" wire:click="toggle"></div>
    @endif

    <aside class=" overflow-auto
    fixed md:static z-40
    h-full md:h-auto
    w-64 md:w-42
    bg-gray-900 text-white flex flex-col shadow-lg
    transition-transform duration-300
    {{ $open ? 'translate-x-0' : '-translate-x-full md:translate-x-0' }}
">

        <!-- Logo -->
        <div class="px-2 py-5 border-b border-gray-800 justify-center items-center">
            <h1 class="text-2xl font-bold text-amber-400 ">
                Subharambh
            </h1>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-6 space-y-2 items-center">
            <a href="/" wire:navigate class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-500 hover:text-black transition duration-200">
                <span>Home</span>
            </a>

            <a href="/dashboard" wire:navigate class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-500 hover:text-black transition duration-200 data-current:text-amber-700">
                <span>Dashboard</span>
            </a>

            <a href="/dashboard/cms-table" wire:navigate class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-500 hover:text-black transition duration-200 data-current:text-amber-700">
                <span>CMS</span>
            </a>

            <a href="/dashboard/galleries-table" wire:navigate class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-500 hover:text-black transition duration-200 data-current:text-amber-700">
                <span>Gallery</span>
            </a>

            <a href="/dashboard/coaches-table" wire:navigate class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-500 hover:text-black transition duration-200 data-current:text-amber-700">
                <span>Coaches</span>
            </a>

            <a href="/dashboard/about-table" wire:navigate class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-500 hover:text-black transition duration-200 data-current:text-amber-700">
                <span>About</span>
            </a>

            <a href="/dashboard/program-table" wire:navigate class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-500 hover:text-black transition duration-200 data-current:text-amber-700">
                <span>Coaching Program</span>
            </a>

            <a href="/dashboard/game-table" wire:navigate class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-500 hover:text-black transition duration-200 data-current:text-amber-700">
                <span>Games</span>
            </a>

            <a href="/dashboard/special-table" wire:navigate class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-500 hover:text-black transition duration-200 data-current:text-amber-700">
                <span>Special</span>
            </a>

            <a href="/dashboard/question-table" wire:navigate class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-500 hover:text-black transition duration-200 data-current:text-amber-700">
                <span>Questioner</span>
            </a>

            <a href="/user" wire:navigate class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-amber-500 hover:text-black transition duration-200 data-current:text-amber-700">
                <span>User</span>
            </a>
        </nav>

        <!-- Logout -->
        <div class="p-12 border-t border-gray-800">
            <a href="/logout" class="w-full bg-red-500 hover:bg-red-600 text-white py-3 px-4 rounded-xl transition duration-200">
                Logout
            </a>
        </div>

    </aside>
</div>