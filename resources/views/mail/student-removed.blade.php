<x-mail::message>
# Hello {{ $studentName }},

Your student registration with **{{ config('app.name') }}** has been removed by {{ $removedBy }}.

Your QR code is no longer valid. If you believe this is a mistake, please contact the class administration.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
