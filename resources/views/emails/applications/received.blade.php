<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Lamaran KMID</title>
</head>
<body>
    <h1>Lamaran Anda telah diterima</h1>
    <p>Halo {{ $application->user->name }},</p>
    <p>
        Terima kasih telah melamar untuk
        <strong>{{ $application->recruitmentOpening?->title ?? $application->first_division }}</strong>
        di Komunitas Programmer KMID.
    </p>
    <p>Lamaran Anda sedang diproses oleh tim KMID. CV yang Anda kirim dapat diunduh melalui tautan berikut:</p>
    <p><a href="{{ $cvDownloadUrl }}">Unduh CV</a></p>
    <p>Tautan unduhan berlaku selama tiga hari.</p>
    <p>Salam,<br>Tim {{ config('app.name') }}</p>
</body>
</html>
