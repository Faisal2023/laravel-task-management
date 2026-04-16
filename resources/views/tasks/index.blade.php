<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
<<<<<<< HEAD
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Task Manager') }}</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage your tasks with status tracking and quick actions.</p>
=======
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Task Manager') }}</h2>
                <p class="mt-1 text-sm text-gray-600">Manage your tasks with status tracking and quick actions.</p>
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
            </div>

            <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap items-center gap-2">
                <label for="status" class="sr-only">Status filter</label>
<<<<<<< HEAD
                <select id="status" name="status" class="rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-gray-900 dark:text-gray-100">
=======
                <select id="status" name="status" class="rounded-lg border-gray-300 bg-white text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
                    <option value="" {{ $status === null ? 'selected' : '' }}>All statuses</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">Filter</button>
            </form>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
<<<<<<< HEAD
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 dark:bg-emerald-900/20 p-4 text-sm text-emerald-900 dark:text-emerald-200">
=======
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
                    {{ session('success') }}
                </div>
            @endif

            <section class="grid gap-6 lg:grid-cols-[320px_1fr]">
                <aside class="space-y-6">
<<<<<<< HEAD
                    <div class="rounded-3xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Welcome back, {{ auth()->user()->name }}</h3>
                        <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">Use the panel below to create tasks, update status, and keep track of what matters.</p>
                    </div>

                    <div class="rounded-3xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Quick actions</h3>
                        <div class="mt-4 space-y-3">
                            <a href="{{ route('profile.edit') }}" class="block rounded-2xl border border-gray-200 dark:border-gray-600 bg-indigo-50 dark:bg-indigo-900/20 px-4 py-3 text-sm font-medium text-indigo-700 dark:text-indigo-300 transition hover:bg-indigo-100 dark:hover:bg-indigo-900/40">Manage profile</a>
                            <a href="{{ route('tasks.table') }}" class="block rounded-2xl border border-gray-200 dark:border-gray-600 bg-slate-50 dark:bg-slate-900/30 px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-200 transition hover:bg-slate-100 dark:hover:bg-slate-800">View task table</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full rounded-2xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300 transition hover:bg-gray-50 dark:hover:bg-gray-600">Log out</button>
=======
                    <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">Welcome back, {{ auth()->user()->name }}</h3>
                        <p class="mt-3 text-sm text-gray-600">Use the panel below to create tasks, update status, and keep track of what matters.</p>
                    </div>

                    <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">Quick actions</h3>
                        <div class="mt-4 space-y-3">
                            <a href="{{ route('profile.edit') }}" class="block rounded-2xl border border-gray-200 bg-indigo-50 px-4 py-3 text-sm font-medium text-indigo-700 transition hover:bg-indigo-100">Manage profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-left text-sm font-medium text-gray-700 transition hover:bg-gray-50">Log out</button>
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
                            </form>
                        </div>
                    </div>
                </aside>

                <main class="space-y-6">
<<<<<<< HEAD
                    <div class="rounded-3xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Create a new task</h3>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Add a task title and optional description to keep your checklist organized.</p>
=======
                    <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">Create a new task</h3>
                        <p class="mt-2 text-sm text-gray-600">Add a task title and optional description to keep your checklist organized.</p>
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08

                        <form action="{{ route('tasks.store') }}" method="POST" class="mt-6 space-y-4">
                            @csrf

                            <div>
<<<<<<< HEAD
                                <label for="title" class="text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                                <input id="title" name="title" type="text" value="{{ old('title') }}" required maxlength="255" class="mt-2 block w-full rounded-2xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-sm text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('title')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
=======
                                <label for="title" class="text-sm font-medium text-gray-700">Title</label>
                                <input id="title" name="title" type="text" value="{{ old('title') }}" required maxlength="255" class="mt-2 block w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500" />
                                @error('title')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
                                @enderror
                            </div>

                            <div>
<<<<<<< HEAD
                                <label for="description" class="text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                                <textarea id="description" name="description" rows="4" class="mt-2 block w-full rounded-2xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-sm text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="priority" class="text-sm font-medium text-gray-700 dark:text-gray-300">Priority</label>
                                <select id="priority" name="priority" required class="mt-2 block w-full rounded-2xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-sm text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="low" {{ old('priority', 'medium') === 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ old('priority', 'medium') === 'high' ? 'selected' : '' }}>High</option>
                                </select>
                                @error('priority')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="due_date" class="text-sm font-medium text-gray-700 dark:text-gray-300">Due date</label>
                                <input id="due_date" name="due_date" type="date" value="{{ old('due_date') }}" class="mt-2 block w-full rounded-2xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-sm text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('due_date')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
=======
                                <label for="description" class="text-sm font-medium text-gray-700">Description</label>
                                <textarea id="description" name="description" rows="4" class="mt-2 block w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
                                @enderror
                            </div>

                            <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">Add task</button>
                        </form>
                    </div>

<<<<<<< HEAD
                    <div class="rounded-3xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-sm">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Task list</h3>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Showing tasks ordered by priority, then by creation time.</p>
                            </div>
                            <span class="rounded-full bg-gray-100 dark:bg-gray-700 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-gray-700 dark:text-gray-300">{{ $tasks->count() }} {{ \Illuminate\Support\Str::plural('task', $tasks->count()) }}</span>
                        </div>

                        @if ($tasks->isEmpty())
                            <div class="mt-8 rounded-3xl border border-dashed border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 p-8 text-center text-sm text-gray-500 dark:text-gray-400">
=======
                    <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Task list</h3>
                                <p class="mt-1 text-sm text-gray-600">Showing latest tasks first.</p>
                            </div>
                            <span class="rounded-full bg-gray-100 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-gray-700">{{ $tasks->count() }} {{ \Illuminate\Support\Str::plural('task', $tasks->count()) }}</span>
                        </div>

                        @if ($tasks->isEmpty())
                            <div class="mt-8 rounded-3xl border border-dashed border-gray-200 bg-gray-50 p-8 text-center text-sm text-gray-500">
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
                                No tasks found. Start by adding a task above.
                            </div>
                        @else
                            <div class="mt-6 space-y-4">
                                @foreach ($tasks as $task)
<<<<<<< HEAD
                                    <article class="rounded-3xl border border-gray-200 dark:border-gray-700 bg-slate-50 dark:bg-gray-700 p-5 shadow-sm">
                                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                            <div class="space-y-2">
                                                <div class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                                    <span class="rounded-full px-2.5 py-1 {{ $task->status === 'completed' ? 'bg-emerald-100 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-300' : 'bg-amber-100 dark:bg-amber-900/20 text-amber-700 dark:text-amber-300' }}">{{ ucfirst($task->status) }}</span>
                                                    <span class="rounded-full px-2.5 py-1 {{ $task->priority === 'high' ? 'bg-red-100 dark:bg-red-900/20 text-red-700 dark:text-red-300' : ($task->priority === 'medium' ? 'bg-yellow-100 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-300' : 'bg-green-100 dark:bg-green-900/20 text-green-700 dark:text-green-300') }}">{{ ucfirst($task->priority) }}</span>
                                                </div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    <span>Created {{ $task->created_at->diffForHumans() }} ({{ $task->created_at->format('M j, Y \a\t g:i A') }})</span>
                                                    @if ($task->due_date)
                                                        <span class="mx-1">·</span>
                                                        <span>Due {{ $task->due_date->format('M j, Y') }}</span>
                                                    @endif
                                                </div>
                                                <h4 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $task->title }}</h4>
                                                <p class="text-sm leading-6 text-gray-600 dark:text-gray-400">{{ $task->description ?: 'No description added.' }}</p>
=======
                                    <article class="rounded-3xl border border-gray-200 bg-slate-50 p-5 shadow-sm">
                                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                            <div class="space-y-2">
                                                <div class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                                                    <span class="rounded-full px-2.5 py-1 {{ $task->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ ucfirst($task->status) }}</span>
                                                    <span class="text-gray-500">Created {{ $task->created_at->diffForHumans() }}</span>
                                                </div>
                                                <h4 class="text-xl font-semibold text-gray-900">{{ $task->title }}</h4>
                                                <p class="text-sm leading-6 text-gray-600">{{ $task->description ?: 'No description added.' }}</p>
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
                                            </div>

                                            <div class="flex flex-wrap items-center gap-2">
                                                <form method="POST" action="{{ route('tasks.update', $task) }}" class="inline-flex">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="title" value="{{ $task->title }}">
                                                    <input type="hidden" name="description" value="{{ $task->description }}">
                                                    <input type="hidden" name="status" value="{{ $task->status === 'pending' ? 'completed' : 'pending' }}">
                                                    <button type="submit" class="rounded-2xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">{{ $task->status === 'pending' ? 'Mark completed' : 'Mark pending' }}</button>
                                                </form>

<<<<<<< HEAD
                                                <button type="button" x-data="{}" x-on:click="document.getElementById('edit-{{ $task->id }}').classList.toggle('hidden')" class="rounded-2xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-600 px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-300 transition hover:bg-gray-100 dark:hover:bg-gray-500">Edit</button>
=======
                                                <button type="button" x-data="{}" x-on:click="document.getElementById('edit-{{ $task->id }}').classList.toggle('hidden')" class="rounded-2xl border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">Edit</button>
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08

                                                <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline-flex">
                                                    @csrf
                                                    @method('DELETE')
<<<<<<< HEAD
                                                    <button type="submit" class="rounded-2xl border border-red-200 dark:border-red-700 bg-red-50 dark:bg-red-900/20 px-4 py-2 text-sm font-semibold text-red-700 dark:text-red-300 transition hover:bg-red-100 dark:hover:bg-red-900/40">Delete</button>
=======
                                                    <button type="submit" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100">Delete</button>
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
                                                </form>
                                            </div>
                                        </div>

<<<<<<< HEAD
                                        <div id="edit-{{ $task->id }}" class="mt-5 hidden rounded-3xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5">
=======
                                        <div id="edit-{{ $task->id }}" class="mt-5 hidden rounded-3xl border border-gray-200 bg-white p-5">
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
                                            <form method="POST" action="{{ route('tasks.update', $task) }}" class="space-y-4">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="{{ $task->status }}">

                                                <div>
<<<<<<< HEAD
                                                    <label for="title-{{ $task->id }}" class="text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                                                    <input id="title-{{ $task->id }}" name="title" type="text" value="{{ old('title', $task->title) }}" required maxlength="255" class="mt-2 block w-full rounded-2xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-sm text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                                </div>

                                                <div>
                                                    <label for="description-{{ $task->id }}" class="text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                                                    <textarea id="description-{{ $task->id }}" name="description" rows="3" class="mt-2 block w-full rounded-2xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-sm text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $task->description) }}</textarea>
                                                </div>

                                                <div>
                                                    <label for="priority-{{ $task->id }}" class="text-sm font-medium text-gray-700 dark:text-gray-300">Priority</label>
                                                    <select id="priority-{{ $task->id }}" name="priority" required class="mt-2 block w-full rounded-2xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-sm text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                        <option value="low" {{ old('priority', $task->priority) === 'low' ? 'selected' : '' }}>Low</option>
                                                        <option value="medium" {{ old('priority', $task->priority) === 'medium' ? 'selected' : '' }}>Medium</option>
                                                        <option value="high" {{ old('priority', $task->priority) === 'high' ? 'selected' : '' }}>High</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label for="due_date-{{ $task->id }}" class="text-sm font-medium text-gray-700 dark:text-gray-300">Due date</label>
                                                    <input id="due_date-{{ $task->id }}" name="due_date" type="date" value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}" class="mt-2 block w-full rounded-2xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-sm text-gray-900 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
=======
                                                    <label for="title-{{ $task->id }}" class="text-sm font-medium text-gray-700">Title</label>
                                                    <input id="title-{{ $task->id }}" name="title" type="text" value="{{ old('title', $task->title) }}" required maxlength="255" class="mt-2 block w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500" />
                                                </div>

                                                <div>
                                                    <label for="description-{{ $task->id }}" class="text-sm font-medium text-gray-700">Description</label>
                                                    <textarea id="description-{{ $task->id }}" name="description" rows="3" class="mt-2 block w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500">{{ old('description', $task->description) }}</textarea>
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
                                                </div>

                                                <div class="flex flex-wrap gap-2">
                                                    <button type="submit" class="rounded-2xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">Save changes</button>
<<<<<<< HEAD
                                                    <button type="button" onclick="document.getElementById('edit-{{ $task->id }}').classList.add('hidden')" class="rounded-2xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-600 px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-300 transition hover:bg-gray-100 dark:hover:bg-gray-500">Cancel</button>
=======
                                                    <button type="button" onclick="document.getElementById('edit-{{ $task->id }}').classList.add('hidden')" class="rounded-2xl border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">Cancel</button>
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
                                                </div>
                                            </form>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
<<<<<<< HEAD

=======
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
                </main>
            </section>
        </div>
    </div>
</x-app-layout>
<<<<<<< HEAD

=======
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
