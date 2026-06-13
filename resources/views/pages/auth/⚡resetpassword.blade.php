<?php

use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $token = '';

    public function mount($token)
    {
        $this->token = $token;
        $this->email = request()->email;
    }

    public function resetPassword()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            [
                'email' => $this->email,
                'password' => $this->password,
                'password_confirmation' => $this->password_confirmation,
                'token' => $this->token,
            ],
            function (User $user, string $password) {

                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {

            session()->flash('success', __($status));

            return redirect('/login');
        }

        $this->addError('email', __($status));
    }
};
?>

<div class="p-35">
    <div class="max-w-md mx-auto p-6 bg-white rounded-xl shadow">

        <form wire:submit="resetPassword">

            <input
                type="email"
                wire:model="email"
                placeholder="Email"
                class="w-full border rounded-lg p-3 mb-3">

            <input
                type="password"
                wire:model="password"
                placeholder="Password"
                class="w-full border rounded-lg p-3 mb-3">
            <input
                type="password"
                wire:model="password_confirmation"
                placeholder="Confirm Password"
                class="w-full border rounded-lg p-3 mb-3">
            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                Reset Password
            </button>
        </form>
    </div>
</div>