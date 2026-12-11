<x-mail::message>
# Welcome, {{ $student->name }}!

You have been registered with **{{ config('app.name') }}**.

Your personal QR code is attached to this email. Please show it at every class so your attendance can be marked.

<x-mail::panel>
**Name:** {{ $student->name }}<br>
**Email:** {{ $student->email }}<br>
**Contact No:** {{ $student->contact_no }}
</x-mail::panel>

Keep this QR code safe and don't share it with others.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
