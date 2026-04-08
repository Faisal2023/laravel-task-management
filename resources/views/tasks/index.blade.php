<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Task Manager') }}</h2>
                <p class="mt-1 text-sm text-gray-600">Manage your tasks with status tracking and quick actions.</p>
            </div>

            <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap items-center gap-2">
                <label for="status" class="sr-only">Status filter</label>
                <select id="status" name="status" class="rounded-lg border-gray-300 bg-white text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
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
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            <section class="grid gap-6 lg:grid-cols-[320px_1fr]">
                <aside class="space-y-6">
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
                            </form>
                        </div>
                    </div>
                </aside>

                <main class="space-y-6">
                    <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">Create a new task</h3>
                        <p class="mt-2 text-sm text-gray-600">Add a task title and optional description to keep your checklist organized.</p>

                        <form action="{{ route('tasks.store') }}" method="POST" class="mt-6 space-y-4">
                            @csrf

                            <div>
                                <label for="title" class="text-sm font-medium text-gray-700">Title</label>
                                <input id="title" name="title" type="text" value="{{ old('title') }}" required maxlength="255" class="mt-2 block w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500" />
                                @error('title')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="description" class="text-sm font-medium text-gray-700">Description</label>
                                <textarea id="description" name="description" rows="4" class="mt-2 block w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">Add task</button>
                        </form>
                    </div>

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
                                No tasks found. Start by adding a task above.
                            </div>
                        @else
                            <div class="mt-6 space-y-4">
                                @foreach ($tasks as $task)
                                    <article class="rounded-3xl border border-gray-200 bg-slate-50 p-5 shadow-sm">
                                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                            <div class="space-y-2">
                                                <div class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                                                    <span class="rounded-full px-2.5 py-1 {{ $task->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ ucfirst($task->status) }}</span>
                                                    <span class="text-gray-500">Created {{ $task->created_at->diffForHumans() }}</span>
                                                </div>
                                                <h4 class="text-xl font-semibold text-gray-900">{{ $task->title }}</h4>
                                                <p class="text-sm leading-6 text-gray-600">{{ $task->description ?: 'No description added.' }}</p>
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

                                                <button type="button" x-data="{}" x-on:click="document.getElementById('edit-{{ $task->id }}').classList.toggle('hidden')" class="rounded-2xl border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">Edit</button>

                                                <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline-flex">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100">Delete</button>
                                                </form>
                                            </div>
                                        </div>

                                        <div id="edit-{{ $task->id }}" class="mt-5 hidden rounded-3xl border border-gray-200 bg-white p-5">
                                            <form method="POST" action="{{ route('tasks.update', $task) }}" class="space-y-4">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="{{ $task->status }}">

                                                <div>
                                                    <label for="title-{{ $task->id }}" class="text-sm font-medium text-gray-700">Title</label>
                                                    <input id="title-{{ $task->id }}" name="title" type="text" value="{{ old('title', $task->title) }}" required maxlength="255" class="mt-2 block w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500" />
                                                </div>

                                                <div>
                                                    <label for="description-{{ $task->id }}" class="text-sm font-medium text-gray-700">Description</label>
                                                    <textarea id="description-{{ $task->id }}" name="description" rows="3" class="mt-2 block w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500">{{ old('description', $task->description) }}</textarea>
                                                </div>

                                                <div class="flex flex-wrap gap-2">
                                                    <button type="submit" class="rounded-2xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">Save changes</button>
                                                    <button type="button" onclick="document.getElementById('edit-{{ $task->id }}').classList.add('hidden')" class="rounded-2xl border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">Cancel</button>
                                                </div>
                                            </form>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </main>
            </section>
        </div>
    </div>
</x-app-layout>
