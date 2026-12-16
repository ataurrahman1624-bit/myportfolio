<p>New contact message received on your portfolio website:</p>

<ul>
    <li><strong>Name:</strong> {{ $contactMessage->name }}</li>
    <li><strong>Email:</strong> {{ $contactMessage->email }}</li>
    <li><strong>Subject:</strong> {{ $contactMessage->subject }}</li>
    <li><strong>IP Address:</strong> {{ $contactMessage->ip_address ?? 'N/A' }}</li>
    <li><strong>Received:</strong> {{ $contactMessage->created_at?->toDateTimeString() }}</li>
</ul>

<p><strong>Message:</strong></p>
<p>{!! nl2br(e($contactMessage->message)) !!}</p>
