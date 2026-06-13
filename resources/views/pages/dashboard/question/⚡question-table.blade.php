<?php

use App\Models\common_question;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;


new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination;
    #[Computed()]
    public function questions()
    {
        return common_question::paginate(10, pageName: 'common-quest-page');
    }

    public function delete($id)
    {
        $question = common_question::findOrFail($id);

        $question->delete();

        session()->flash('message', ' Common Question deleted successfully.');
    }
};
?>

<div class="p-6 w-80 md:w-full md:mx-auto">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
        <h2 class=" mb-4 text-xl font-bold text-gray-700">
            Common Question
        </h2>
        <div class="flex items-center gap-3">
            <a href="/dashboard/question"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                + ADD Question</a>
        </div>
    </div>
    @if (session()->has('message'))
    <div class="mb-4 rounded bg-green-100 p-3 text-green-700">
        {{ session('message') }}
    </div>
    @endif

    <div class="overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">
        <table class="min-w-full text-sm text-left text-gray-700">

            <thead class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-4 py-3 border-b">
                        id</th>
                    <th class="px-4 py-3 border-b">
                        Question</th>
                    <th class="px-4 py-3 border-b">
                        Answer</th>
                    <th class="px-4 py-3 border-b text-center">
                        Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse($this->questions as $question)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3">
                        {{ $question->id }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $question->question}}
                    </td>

                    <td class="px-4 py-3">
                        {{ $question->ans }}
                    </td>


                    <td class="px-4 py-3 text-center space-x-2">
                        <button
                            wire:click="image({{ $question->id }})"
                            onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                            class="text-red-600 hover:text-red-800 font-medium">
                            Delete
                        </button>
                        <a href="/dashboard/question/{{$question->id}}"
                            class="text-blue-600 hover:text-blue-800 font-medium">
                            edit</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                        No galleries found.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-4 flex justify-center">
        {{ $this->questions->links() }}
    </div>
</div>