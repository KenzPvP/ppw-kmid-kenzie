<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Lamaran KMID</title>
</head>
<body>
    <h1>Status lamaran Anda diperbarui</h1>
    <p>Halo {{ $application->user->name }},</p>
    <p>
        Lamaran Anda untuk
        <strong>{{ $application->recruitmentOpening?->title ?? $application->first_division }}</strong>
        telah diperbarui menjadi <strong>{{ ucfirst($application->status) }}</strong>.
    </p>
    @if ($application->status === 'accepted')
        <p>Selamat! Tim KMID akan menghubungi Anda mengenai langkah selanjutnya.</p>
    @else
        <p>Terima kasih atas minat dan waktu yang telah Anda berikan kepada KMID.</p>
    @endif
    <p>Salam,<br>Tim {{ config('app.name') }}</p>
</body>
</html>
