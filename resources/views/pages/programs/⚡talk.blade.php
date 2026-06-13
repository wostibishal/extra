<?php

use App\Mail\ContactAdminMail;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    #[Validate('required')]
    public $name;
    #[Validate('required')]
    public $contactmessage;
    #[Validate('required|email')]
    public $email;

    public function send()
    {
        $this->validate();
        try {
            $message = ContactMessage::create([
                'name' => $this->name,
                'email' => $this->email,
                'contactmessage' => $this->contactmessage,
            ]);
            Mail::to('bishalwasti1@gmail.com')
                ->send(
                    new ContactAdminMail(
                        $this->name,
                        $this->contactmessage,
                        $this->email
                    )
                );
            $message->update([
                'is_sent' => true,
            ]);
            session()->flash('success', 'Message sent successfully!');
            $this->reset();
        } catch (\Exception $e) {

            session()->flash('error', $e->getMessage());
        }
    }
};
?>
<div class="py-20">

    <div class="flex items-center justify-center px-4 md:px-100  ">
        <div class="w-full  rounded-3xl shadow-2xl overflow-hidden">
            <div class="bg-[#233144] px-6 py-5">
                <h2 class="text-2xl font-bold text-white">
                    Connect With Our Staff
                </h2>
            </div>
            @if(session()->has('success'))
            <div class="text-green-600">
                {{ session('success') }}
            </div>
            @endif
            @if(session()->has('error'))
            <div class="text-red-600">
                {{ session('error') }}
            </div>
            @endif
            <form wire:submit="send" class="p-6 space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Name
                    </label>
                    <input type="text" wire:model="name"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    @error('name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Email
                    </label>
                    <input type="email" wire:model="email"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">

                    @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Massage
                    </label>
                    <textarea wire:model="contactmessage" placeholder="Your Message"
                        class="border p-2 w-full rounded-xl"></textarea>
                    @error('contactmessage')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2">
                    Send
                </button>
            </form>
        </div>
    </div>
</div>