<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Task</h2>
    </x-slot>
  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
    <div class="py-6 max-w-3xl mx-auto">
        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf @method('PUT')

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="w-full border p-2" value="{{ $task->title }}" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="w-full border p-2">{{ $task->description }}</textarea>
            </div>

            <div class="mb-3">
                <label>Due Date</label>
                <input type="date" name="due_date" class="w-full border p-2" value="{{ $task->due_date }}">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="w-full border p-2">
                    <option value="Pending" {{ $task->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="In Progress" {{ $task->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="Completed" {{ $task->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>

            <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
            <a href="{{ route('tasks.index') }}" class="ml-2 text-gray-600">Cancel</a>
        </form>
    </div>
    </div>
    </div>
    </div>
</x-app-layout>
