<?php

use App\Exports\UsersExport;
use App\Imports\UsersImport;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\WithFileUploads;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination, WithFileUploads;


    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';
    public $file;

    #[Computed()]
    public function users()
    {
        return User::where(function ($query) {
            $query->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('email', 'like', '%' . $this->search . '%')
                ->orWhere('role', 'like', '%' . $this->search . '%');
        })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {

            $this->sortDirection =
                $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {

            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function delete($id)
    {
        $user = User::findOrFail($id);
        if ($user->role == 'Admin') {
            session()->flash('message', "you Can't delete Admin");
        }
        $user->delete();
        session()->flash('message', "User is Deleted Successfully");
    }
    public function export()
    {
        return Excel::download(new UsersExport, 'users.csv');
    }
    public function import()
    {
        if ($this->file) {
            Excel::import(new UsersImport, $this->file);
            return redirect('/user')->with('success', 'Imported All good!');
        }
        session()->flash('message', 'choose a file');
    }
};
?>

<div class="p-12 max-w-7xl mx-auto md:w-full w-80">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
        <h2 class="text-2xl font-semibold text-gray-800">
            User Table
        </h2>
        <div class="flex items-center gap-3">
            <input
                type="text"
                wire:model.live="search"
                placeholder="Search CMS..."
                class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none w-64">
            <button type="button" wire:click="export">export</button>
            <form wire:submit="import"> <input type="file" wire:model="file"> <button type="submit">import</button></input></form>



        </div>
    </div>
    @if(session()->has('message'))
    <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 border border-green-300 rounded-lg">
        {{ session('message') }}
    </div>
    @endif
    <div class="overflow-x-auto bg-white border border-gray-200 shadow-md rounded-lg">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                <tr>
                    <th wire:click="sortBy('name')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Name
                            @if($sortField === 'name')
                            <span>
                                {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                            </span>
                            @endif
                        </div>
                    </th>
                    <th wire:click="sortBy('email')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Email
                            @if($sortField === 'email')
                            <span>
                                {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                            </span>
                            @endif
                        </div>
                    </th>

                    <th wire:click="sortBy('role')"
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Role
                            @if($sortField === 'role')
                            <span>
                                {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                            </span>
                            @endif
                        </div>
                    </th>
                    <th
                        class="px-4 py-3 border-b cursor-pointer hover:bg-gray-200 transition">
                        <div class="flex items-center gap-2">
                            Is Admin
                        </div>
                    </th>
                    <th class="px-4 py-3 border-b text-center">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($this->users as $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{$user->name}}
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{$user->email}}
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{$user->Role}}
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{$user->is_admin}}
                    </td>

                    <td class="px-4 py-3 text-center space-x-3">

                        <button
                            wire:click="delete({{ $user->id }})"
                            onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                            class="text-red-600 hover:text-red-800 font-medium">
                            Delete
                        </button>

                        <a
                            href="/user/{{ $user->id }}"
                            class="text-blue-600 hover:text-blue-800 font-medium">
                            Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>

                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        No User found.
                    </td>

                </tr>
                @endForelse
            </tbody>
        </table>
    </div>
    <div class="mt-4 flex justify-center">

        {{ $this->users->links() }}

    </div>
</div>