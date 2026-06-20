# ADR-001: Arsitektur Modular Monolith

## Status
Diterima

## Konteks
Aplikasi kuesioner pakar AHP memerlukan struktur yang dapat memisahkan domain AHP dan modul kuesioner tanpa menambah beban devops yang tidak perlu (seperti microservices).

## Keputusan
Kami menggunakan pola Modular Monolith dalam Laravel. Aplikasi akan memiliki struktur monolitik tetapi domain logic akan dipisahkan dalam direktori seperti `app/Domain`, terisolasi dari controller dan framework spesifik jika memungkinkan.

## Konsekuensi
Positif: Deployment lebih mudah, tidak perlu distributed tracing, lebih mudah dikelola tim kecil.
Negatif: Disiplin developer diperlukan agar tidak mencampuradukkan batasan modul.
