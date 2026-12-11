<x-layouts.app title="Admins">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Admin List</h1>
        <a href="{{ route('admins.create') }}" class="btn-primary">Add new admin</a>
    </div>

    <form method="GET" class="mb-4 flex flex-col gap-2 sm:flex-row">
        <input type="search" name="q" value="{{ $search }}" placeholder="Search name or email" class="input sm:flex-1">
        <select name="sort" onchange="this.form.submit()" class="input sm:w-48" aria-label="Sort">
            <option value="asc" @selected($sort === 'asc')>Sort: Name (A-Z)</option>
            <option value="desc" @selected($sort === 'desc')>Sort: Name (Z-A)</option>
        </select>
        <button class="btn-secondary sm:hidden">Search</button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <ul class="divide-y divide-slate-100">
            @forelse ($admins as $admin)
                <li>
                    <a href="{{ route('admins.show', $admin) }}" class="flex items-center justify-between gap-3 px-4 py-4 hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ $admin->name }}</p>
                            <p class="truncate text-sm text-slate-500">{{ $admin->email }}</p>
                        </div>
                        <span class="text-slate-400">&rsaquo;</span>
                    </a>
                </li>
            @empty
                <li class="px-4 py-10 text-center text-slate-500">No admins found.</li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">{{ $admins->links() }}</div>
</x-layouts.app>
