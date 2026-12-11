<x-layouts.app :title="$admin->name">
    <a href="{{ route('admins.index') }}" class="mb-4 inline-block text-sm text-slate-500 hover:text-slate-800">&larr; Admin list</a>

    <div class="mx-auto max-w-lg">
        <section class="card">
            <h1 class="text-2xl font-bold">{{ $admin->name }}</h1>
            <h2 class="mt-4 mb-3 text-lg font-semibold text-emerald-700">Personal Information</h2>

            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-slate-500">Contact No</dt>
                    <dd class="font-medium">{{ $admin->contact_no ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Email</dt>
                    <dd class="break-all font-medium">{{ $admin->email }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Home Address</dt>
                    <dd class="font-medium whitespace-pre-line">{{ $admin->address ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Password</dt>
                    @if (session('new_password'))
                        <dd class="mt-1 rounded-lg border border-amber-200 bg-amber-50 p-3">
                            <span class="font-mono text-base font-semibold select-all">{{ session('new_password') }}</span>
                            <span class="mt-1 block text-xs text-amber-800">Shown only once. It was also emailed to {{ $admin->name }}.</span>
                        </dd>
                    @else
                        <dd class="font-medium">••••••••</dd>
                        <dd class="mt-1 text-xs text-slate-400">Passwords are stored encrypted and can't be displayed. Use Reset password to generate a new one.</dd>
                    @endif
                </div>
            </dl>

            <form method="POST" action="{{ route('admins.reset-password', $admin) }}" class="mt-4"
                  onsubmit="return confirm('Generate a new password for {{ addslashes($admin->name) }}? Their current password will stop working.')">
                @csrf
                <button class="btn-secondary w-full">Reset password</button>
            </form>

            <div class="mt-6 flex flex-col gap-2 sm:flex-row">
                <form method="POST" action="{{ route('admins.destroy', $admin) }}" class="sm:flex-1"
                      onsubmit="return confirm('Remove {{ addslashes($admin->name) }}? They will no longer be able to log in, and an email will be sent to them and the super admin.')">
                    @csrf
                    @method('DELETE')
                    <button class="btn-danger w-full">Remove Admin</button>
                </form>
                <a href="{{ route('admins.edit', $admin) }}" class="btn-secondary sm:flex-1">Edit Personal Info</a>
            </div>
        </section>
    </div>
</x-layouts.app>
