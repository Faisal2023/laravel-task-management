<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Task Table') }}</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">View all tasks in a sortable table layout.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('tasks.index') }}" class="rounded-2xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-sm font-medium text-gray-700 dark:text-gray-200 transition hover:bg-gray-50 dark:hover:bg-gray-600">Back to task cards</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-3xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="space-y-2">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Task table</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Sort by priority, status, or name to quickly locate tasks.</p>
                    </div>

                    <form method="GET" action="{{ route('tasks.table') }}" class="flex flex-wrap items-center gap-2">
                        <label for="status" class="sr-only">Status filter</label>
                        <select id="status" name="status" class="rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-gray-900 dark:text-gray-100">
                            <option value="" {{ $status === null ? 'selected' : '' }}>All statuses</option>
                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">Filter</button>
                    </form>
                </div>

                <div class="mt-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-900 text-left text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            <tr>
                                <th class="px-4 py-3">
                                    <a href="{{ route('tasks.table', array_merge(request()->query(), ['sort' => 'priority', 'direction' => request('sort') === 'priority' && request('direction') === 'asc' ? 'desc' : 'asc'])) }}" class="inline-flex items-center gap-2">Priority</a>
                                </th>
                                <th class="px-4 py-3">
                                    <a href="{{ route('tasks.table', array_merge(request()->query(), ['sort' => 'status', 'direction' => request('sort') === 'status' && request('direction') === 'asc' ? 'desc' : 'asc'])) }}" class="inline-flex items-center gap-2">Status</a>
                                </th>
                                <th class="px-4 py-3">
                                    <a href="{{ route('tasks.table', array_merge(request()->query(), ['sort' => 'title', 'direction' => request('sort') === 'title' && request('direction') === 'asc' ? 'desc' : 'asc'])) }}" class="inline-flex items-center gap-2">Name</a>
                                </th>
                                <th class="px-4 py-3">Due date</th>
                                <th class="px-4 py-3">Created</th>
                                <th class="px-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($tasks as $task)
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                        <span class="rounded-full px-2.5 py-1 {{ $task->priority === 'high' ? 'bg-red-100 dark:bg-red-900/20 text-red-700 dark:text-red-300' : ($task->priority === 'medium' ? 'bg-yellow-100 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-300' : 'bg-green-100 dark:bg-green-900/20 text-green-700 dark:text-green-300') }}">{{ ucfirst($task->priority) }}</span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                        <span class="rounded-full px-2.5 py-1 {{ $task->status === 'completed' ? 'bg-emerald-100 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-300' : 'bg-amber-100 dark:bg-amber-900/20 text-amber-700 dark:text-amber-300' }}">{{ ucfirst($task->status) }}</span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">{{ $task->title }}</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ $task->due_date ? $task->due_date->format('M j, Y') : 'No due date' }}</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $task->created_at->format('M j, Y g:i A') }}</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                        <button type="button" onclick="document.getElementById('edit-{{ $task->id }}').classList.toggle('hidden');" class="rounded-full bg-gray-100 dark:bg-gray-700 px-3 py-1 text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">Edit</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
