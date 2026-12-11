<x-mail::message>
# Hello {{ $adminName }},

Your admin account for **{{ config('app.name') }}** has been removed by {{ $removedBy }}.

You can no longer log in to the system. If you believe this is a mistake, please contact the super admin.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
