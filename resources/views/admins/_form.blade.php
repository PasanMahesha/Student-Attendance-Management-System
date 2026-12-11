<div class="space-y-4">
    <x-field name="name" label="Name" :value="$admin->name" required />
    <x-field name="email" label="Email" type="email" :value="$admin->email" required autocomplete="off" />
    <x-field name="contact_no" label="Contact No" type="tel" :value="$admin->contact_no" required />
    <x-field name="address" label="Home Address" :value="$admin->address" textarea />
    <x-field name="password" :label="$admin->exists ? 'New password (leave blank to keep current)' : 'Password'" type="password" :required="! $admin->exists" autocomplete="new-password" />
    <x-field name="password_confirmation" label="Confirm password" type="password" :required="! $admin->exists" autocomplete="new-password" />
</div>
