@component('mail::message')
# Invitation to join team {{ $invitation->team->name }}

Hello,

You have been invited by **{{ $invitation->inviter->name }}** to join the team **{{ $invitation->team->name }}**.

@if ($invitation->allow_subteams)
You will have permission to create subteams.
@else
You will **not** have permission to create subteams.
@endif

@component('mail::button', ['url' => $acceptUrl])
Accept Invitation
@endcomponent

This invitation expires on {{ $invitation->expires_at->toDayDateTimeString() }}.

Thanks,<br>
{{ config('app.name') }}
@endcomponent