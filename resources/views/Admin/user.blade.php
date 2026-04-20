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

@if ($errors->any())
    <div class="bg-red-100 text-red-600 p-2 mb-3">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
    @include('Admin.sidebar')

    <main class="pt-[90px] lg:ml-[280px] p-6 bg-slate-50 min-h-screen">
        <main class="min-h-screen bg-gray-50 p-6 font-sans antialiased text-slate-900">

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
            @endif

            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight">User Management</h1>
                    <p class="text-sm text-slate-500">Manage all users and their roles</p>
                </div>

                <!-- ADD BUTTON -->
                <button onclick="openAddModal()"
                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                    + Add User
                </button>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="border-b border-slate-100 text-[13px] font-semibold text-slate-500">
                            <tr>
                                <th class="px-6 py-4">Name</th>
                                <th class="px-6 py-4">Email</th>
                                <th class="px-6 py-4">Role</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Join Date</th>
                                <th class="px-6 py-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-50 text-slate-600">

                            @foreach($users as $user)
                            <tr class="hover:bg-slate-50">

                                <td class="flex items-center gap-3 px-6 py-4 font-medium text-slate-900">
                                    <div
                                        class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-600 text-white">
                                        {{ strtoupper(substr($user->name,0,1)) }}
                                    </div>
                                    {{ $user->name }}
                                </td>

                                <td class="px-6 py-4">{{ $user->email }}</td>

                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs text-indigo-600">
                                        {{ $user->role }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="text-green-600">Active</span>
                                </td>

                                <td class="px-6 py-4 text-slate-400">
                                    {{ $user->created_at->format('Y-m-d') }}
                                </td>

                                <td class="px-6 py-4 flex gap-3">

                                    <!-- ✅ FIXED EDIT BUTTON -->
                                    <button onclick='openEditModal(@json($user))' class="text-indigo-600">✏️</button>

                                    <!-- DELETE -->
                                    <form method="POST" action="{{ route('user.destroy',$user->id) }}">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this user?')"
                                            class="text-red-500">
                                            🗑️
                                        </button>
                                    </form>

                                </td>

                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ================= MODAL ================= -->

            <div id="userModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">

                <div class="bg-white rounded-lg p-6 w-[400px]">

                    <h2 id="modalTitle" class="text-lg font-bold mb-4">Add User</h2>

                    <form id="userForm" method="POST">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod">

                        <input id="name" name="name" placeholder="Name" required class="w-full mb-2 border p-2 rounded">
                        <input id="email" name="email" placeholder="Email" required
                            class="w-full mb-2 border p-2 rounded">
                        <input id="password" name="password" type="password" placeholder="Password"
                            class="w-full mb-2 border p-2 rounded">

                        <select id="role" name="role" class="w-full mb-3 border p-2 rounded">
                            <option value="user">Candidate</option>
                            <option value="employee">Employee</option>
                            <option value="project_manager">Project Manager</option>
                            <option value="hr">HR</option>
                        </select>

                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="closeModal()" class="px-3 py-1 bg-gray-300 rounded">
                                Cancel
                            </button>
                            <button class="px-3 py-1 bg-indigo-600 text-white rounded">
                                Save
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </main>
    </main>

    <!-- ================= JS ================= -->

    <script>
    function openAddModal() {
        document.getElementById('modalTitle').innerText = "Add User";

        let form = document.getElementById('userForm');
        form.action = "{{ route('user.store') }}";
        document.getElementById('formMethod').value = "";

        form.reset();

        document.getElementById('userModal').classList.remove('hidden');
    }

    function openEditModal(user) {

        document.getElementById('modalTitle').innerText = "Edit User";

        let form = document.getElementById('userForm');

        // ✅ FIXED ROUTE (NO CHANGE IN ROUTES, JUST CORRECT URL)
        form.action = "/user/" + user.id;

        document.getElementById('formMethod').value = "PUT";

        document.getElementById('name').value = user.name;
        document.getElementById('email').value = user.email;
        document.getElementById('role').value = user.role;
        document.getElementById('password').value = "";

        document.getElementById('userModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('userModal').classList.add('hidden');
    }
    </script>

</body>

</html>