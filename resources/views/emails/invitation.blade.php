<x-mail::message>
# Halo {{ $expertName }},

Anda diundang sebagai pakar untuk memberikan penilaian pada penelitian:
**{{ $projectTitle }}**

Kuesioner yang akan Anda isi adalah:
**{{ $questionnaireTitle }}**

Silakan klik tombol di bawah ini untuk memulai kuesioner. Tautan ini bersifat unik dan hanya untuk Anda.

<x-mail::button :url="$verifyUrl">
Mulai Kuesioner
</x-mail::button>

Jika tombol di atas tidak berfungsi, Anda bisa menyalin tautan berikut ke browser:
[{{ $verifyUrl }}]({{ $verifyUrl }})

Terima kasih atas partisipasi Anda.

Salam,<br>
{{ config('app.name') }}
</x-mail::message>
