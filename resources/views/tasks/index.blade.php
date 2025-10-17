<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">My Tasks</h2>
    </x-slot>
    <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
    <div class="py-6 max-w-4xl mx-auto">
        <a href="{{ route('tasks.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Task</a>
        <br>
        <br>
        <form method="GET" action="{{ route('tasks.index') }}" class="mb-4 flex gap-2">
    <input 
        type="text" 
        name="search" 
        value="{{ request('search') }}" 
        placeholder="Search tasks..." 
        class="border border-gray-300 rounded-lg px-3 py-2 w-1/3 focus:outline-none focus:ring focus:ring-blue-300"
    />
    <button 
        type="submit" 
        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
    >
        Search
    </button>
    @if(request('search'))
    <a href="{{ route('tasks.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
        Reset
    </a>
@endif
</form>

    @if(session('success'))
        <div id="alert-box" class="mt-3 text-green-600">{{ session('success') }}</div>
    @endif

        <table class="w-full mt-5 border text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 border">Title</th>
                    <th class="p-2 border">Due Date</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                    <tr id="task-{{ $task->id }}">
                        <td class="p-2 border">{{ $task->title }}</td>
                        <td class="p-2 border">{{ $task->due_date }}</td>
                        <td class="p-2 border">
                            <select class="status-select border p-1 rounded" data-id="{{ $task->id }}">
                                <option value="Pending" {{ $task->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="In Progress" {{ $task->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Completed" {{ $task->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </td>
                        <td class="p-2 border">
                            <a href="{{ route('tasks.edit', $task->id) }}" class="text-blue-600">Edit</a> |
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Delete this task?')" class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{-- Pagination Links --}}
        <div class="mt-4">
            {{ $tasks->links() }}
        </div>
    </div>
    </div>
    </div>
</div>
    {{-- jQuery (from CDN) --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.status-select').change(function() {
                let taskId = $(this).data('id');
                let newStatus = $(this).val();
                let csrfToken = '{{ csrf_token() }}';

                $.ajax({
                    url: '/tasks/' + taskId + '/update-status',
                    type: 'POST',
                    data: {
                        _token: csrfToken,
                        status: newStatus
                    },
                    success: function(response) {
                        $('#alert-box').html(
                            '<div class="mt-3 p-2 bg-green-200 text-green-800 rounded">' + response.success + '</div>'
                        );
                        setTimeout(() => { $('#alert-box').html(''); }, 2000);
                    },
                    error: function(xhr) {
                        $('#alert-box').html(
                            '<div class="mt-3 p-2 bg-red-200 text-red-800 rounded">Error updating status.</div>'
                        );
                    }
                });
            });
        });
    </script>
</x-app-layout>
