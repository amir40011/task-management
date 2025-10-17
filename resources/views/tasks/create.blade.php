<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Add Task</h2>
    </x-slot>
  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
    <div class="py-6 max-w-3xl mx-auto">
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="w-full border p-2" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="w-full border p-2"></textarea>
            </div>

            <div class="mb-3">
                <label>Due Date</label>
                <input type="date" name="due_date" class="w-full border p-2">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="w-full border p-2">
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>

            <button class="bg-green-600 text-white px-4 py-2 rounded">Save</button>
            <a href="{{ route('tasks.index') }}" class="ml-2 text-gray-600">Cancel</a>
        </form>
    </div>
    </div>
    </div>
    </div>
</x-app-layout>
