@php
    $digits = preg_replace('/\D/', '', (string) $contact->phone);
    $wa = strlen($digits) === 10 ? '91'.$digits : ltrim($digits, '0');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New enquiry</title>
</head>
<body style="margin:0;background:#f3eef1;font-family:Arial,sans-serif;color:#1b1024">
<div style="max-width:560px;margin:0 auto;padding:24px 16px">
    <div style="background:#ffffff;border-radius:14px;padding:26px">
        <h1 style="font-size:23px;margin:0 0 16px">New enquiry from {{ $contact->name }}</h1>
        <table style="width:100%;font-size:16px;line-height:1.5" cellpadding="6">
            <tr><td style="width:96px;vertical-align:top;color:#6a5866">Phone</td><td><strong>{{ $contact->phone ?: 'Not given' }}</strong></td></tr>
            <tr><td style="vertical-align:top;color:#6a5866">Email</td><td>{{ $contact->email ?: 'Not given' }}</td></tr>
            <tr><td style="vertical-align:top;color:#6a5866">Needs</td><td>{{ $contact->subject ?: 'Not given' }}</td></tr>
            <tr><td style="vertical-align:top;color:#6a5866">Message</td><td>{!! nl2br(e($contact->message ?: 'No message')) !!}</td></tr>
            <tr><td style="vertical-align:top;color:#6a5866">Received</td><td>{{ $contact->created_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}</td></tr>
        </table>
        @if($digits)
        <p style="margin:22px 0 0">
            <a href="tel:+{{ $wa }}" style="display:inline-block;background:#df0827;color:#ffffff;text-decoration:none;border-radius:99px;padding:12px 22px;font-weight:bold">Call</a>
            <a href="https://wa.me/{{ $wa }}" style="display:inline-block;background:#0e7a63;color:#ffffff;text-decoration:none;border-radius:99px;padding:12px 22px;font-weight:bold">WhatsApp</a>
        </p>
        @endif
    </div>
    <p style="font-size:14px;color:#6a5866">Every enquiry is also saved in the admin panel under Contact Messages.</p>
</div>
</body>
</html>
