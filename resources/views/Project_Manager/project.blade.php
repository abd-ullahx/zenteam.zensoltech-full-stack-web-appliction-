<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Zen Teams | Admin Dashboard</title>
</head>

<body>
    @include('Project_Manager.sidebar')
    <main class="pt-[90px] lg:ml-[280px] p-6">

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<div class="max-w-7xl mx-auto space-y-8">

    <!-- Header -->
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight">Projects</h1>
            <p class="text-slate-500 mt-1">Manage and track all your active initiatives</p>
        </div>

        <!-- Modal -->
        <div x-data="{ open: false }">

            <button @click="open = true"
                class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold">
                New Project
            </button>

            <div x-show="open"
                class="fixed inset-0 flex items-center justify-center bg-slate-900/40">

                <div @click.away="open = false"
                    class="bg-white rounded-2xl w-full max-w-md p-6">

                    <h3 class="text-xl font-bold mb-4">Create Project</h3>

                    <form method="POST" action="{{ route('project_manager.project.store') }}">
                        @csrf

                        <input name="name" type="text" placeholder="Project Name" required
                            class="w-full mb-3 p-2 border rounded">

                        <textarea name="description" placeholder="Description"
                            class="w-full mb-3 p-2 border rounded"></textarea>

                        <input name="start_date" type="date" required
                            class="w-full mb-3 p-2 border rounded">

                        <input name="end_date" type="date"
                            class="w-full mb-3 p-2 border rounded">

                        <input name="team_size" type="number" placeholder="Team Size"
                            class="w-full mb-3 p-2 border rounded">

                        <select name="status" class="w-full mb-3 p-2 border rounded">
                            <option value="active">Active</option>
                            <option value="on_hold">On Hold</option>
                            <option value="completed">Completed</option>
                            <option value="archived">Archived</option>
                        </select>

                        <div class="flex gap-2">
                            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                                Save
                            </button>
                            <button type="button" @click="open=false"
                                class="border px-4 py-2 rounded">
                                Cancel
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </header>

    <!-- PROJECT CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mt-6">

        @foreach($project as $project)
        <div class="bg-white p-6 rounded-2xl border shadow-sm">

            <div class="flex justify-between mb-4">
                <h4 class="font-bold">{{ $project->name }}</h4>

                <span class="text-[10px] font-bold px-2 py-1 rounded
                    @if($project->status == 'active') bg-emerald-50 text-emerald-600
                    @elseif($project->status == 'on_hold') bg-yellow-50 text-yellow-600
                    @elseif($project->status == 'completed') bg-blue-50 text-blue-600
                    @else bg-gray-50 text-gray-600
                    @endif">
                    {{ strtoupper($project->status) }}
                </span>
            </div>

            <p class="text-sm text-slate-500 mb-6">
                {{ $project->description }}
            </p>

            <div class="flex justify-between text-xs text-slate-400">
                <span>{{ $project->start_date }}</span>
                <span>{{ $project->team_size }} members</span>
            </div>

            <!-- DELETE -->
            <form method="POST"
                action="{{ route('project_manager.project.delete', $project->id) }}">
                @csrf
                @method('DELETE')
                <button class="text-red-500 mt-3">Delete</button>
            </form>

        </div>
        @endforeach

    </div>

</div>
</main>
</body>

</html>