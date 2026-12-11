<x-mail::message>
# Hello {{ $adminName }},

Your admin password for **{{ config('app.name') }}** has been reset by {{ $resetBy }}.

<x-mail::panel>
**Login email:** {{ $adminEmail }}<br>
**New password:** {{ $password }}
</x-mail::panel>

<x-mail::button :url="route('login')">
Log in
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
