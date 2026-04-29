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

    <!-- SUCCESS -->
    @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
    </div>
    @endif

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">User Management</h1>
            <p class="text-sm text-slate-500">Manage all users and roles</p>
        </div>

        <button onclick="openAddModal()"
            class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
            + Add User
        </button>
    </div>

    <!-- TABLE -->
    <div class="rounded-xl border bg-white shadow-sm">
        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="border-b text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Phone</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Join Date</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($users as $user)
                    <tr class="border-b hover:bg-slate-50">

                        <td class="px-6 py-4 font-medium">{{ $user->name }}</td>
                        <td class="px-6 py-4">{{ $user->email }}</td>
                        <td class="px-6 py-4">{{ $user->phone }}</td>

                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-indigo-50 text-indigo-600 rounded">
                                {{ $user->role }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            @if($user->status == 'active')
                                <span class="text-green-600">Active</span>
                            @elseif($user->status == 'inactive')
                                <span class="text-red-600">Inactive</span>
                            @else
                                <span class="text-yellow-600">Pending</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            {{ $user->created_at->format('Y-m-d') }}
                        </td>

                        <td class="px-6 py-4 flex gap-2">

                            <button onclick='openEditModal(@json($user))'
                                class="text-indigo-600">✏️</button>

                            <form method="POST" action="{{ route('user.destroy',$user->id) }}">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    onclick="return confirm('Delete this user?')"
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

</main>

<!-- ================= MODAL ================= -->
<div id="userModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">

    <div class="bg-white rounded-lg p-6 w-[420px]">

        <h2 id="modalTitle" class="text-lg font-bold mb-4">Add User</h2>

        <form id="userForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod">

            <!-- NAME -->
            <input id="name" name="name" placeholder="Name" required class="w-full mb-2 border p-2 rounded">

            <!-- EMAIL -->
            <input id="email" name="email" placeholder="Email" required class="w-full mb-2 border p-2 rounded">

            <!-- PHONE -->
            <input id="phone" name="phone" placeholder="Phone" required class="w-full mb-2 border p-2 rounded">

            <!-- PASSWORD -->
            <input id="password" name="password" type="password" placeholder="Password"
                class="w-full mb-2 border p-2 rounded">

            <!-- ROLE -->
            <select id="role" name="role" class="w-full mb-2 border p-2 rounded">
                <option value="candidate">Candidate</option>
                <option value="employee">Employee</option>
                <option value="manager">Manager</option>
                <option value="hr">HR</option>
                <option value="admin">Admin</option>
            </select>

            <!-- STATUS -->
            <select id="status" name="status" class="w-full mb-3 border p-2 rounded">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="pending_verification">Pending</option>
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

<!-- ================= JS ================= -->
<script>

function openAddModal() {
    document.getElementById('modalTitle').innerText = "Add User";

    let form = document.getElementById('userForm');
    form.action = "{{ route('user.store') }}";

    document.getElementById('formMethod').value = "";

    form.reset();

    document.getElementById('status').value = 'active';
    document.getElementById('userModal').classList.remove('hidden');
}

function openEditModal(user) {

    document.getElementById('modalTitle').innerText = "Edit User";

    let form = document.getElementById('userForm');

    form.action = "/user/" + user.id;

    document.getElementById('formMethod').value = "PUT";

    document.getElementById('name').value = user.name;
    document.getElementById('email').value = user.email;
    document.getElementById('phone').value = user.phone;
    document.getElementById('role').value = user.role;
    document.getElementById('status').value = user.status;
    document.getElementById('password').value = "";

    document.getElementById('userModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('userModal').classList.add('hidden');
}

</script>

</body>
</html>