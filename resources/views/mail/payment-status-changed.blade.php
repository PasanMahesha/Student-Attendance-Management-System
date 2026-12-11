<x-mail::message>
# Hello {{ $studentName }},

@if ($paid)
Your monthly payment for **{{ $monthLabel }}** has been received.

<x-mail::panel>
**Month:** {{ $monthLabel }}<br>
**Paid on:** {{ $paidOn }}<br>
**Marked by:** {{ $changedBy }}
</x-mail::panel>
@else
Your payment status for **{{ $monthLabel }}** has been changed to **unpaid**.

<x-mail::panel>
**Month:** {{ $monthLabel }}<br>
**Changed by:** {{ $changedBy }}
</x-mail::panel>

If you believe this is a mistake, please contact the class administration.
@endif

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
