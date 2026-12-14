@if ($ticketNo)Ticket ID: {{ $ticketNo }}

@endif{!! $body !!}
@if ($buttonUrl)

{{ $buttonText ?: 'Open' }}: {!! $buttonUrl !!}
@endif

--
Automated message from the SSM Service Desk, MESH. Please do not reply to this email.
