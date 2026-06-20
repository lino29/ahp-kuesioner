# ADR-002: Metode Perhitungan AHP

## Status
Diterima

## Konteks
Dalam perhitungan AHP, diperlukan metode untuk menghitung eigen vector (bobot kriteria) dari matriks perbandingan berpasangan, serta agregasi penilaian dari beberapa pakar.

## Keputusan
Kami akan menggunakan metode Geometric Mean untuk perhitungan bobot individual AHP, karena metode ini lebih stabil secara numerik, mudah diverifikasi secara test, dan menghasilkan error yang minimal. Untuk agregasi antarpakar, akan digunakan Aggregation of Individual Judgments (AIJ) menggunakan Geometric Mean.

## Konsekuensi
Positif: Unit test akan lebih mudah dibuat dan dapat divalidasi dengan kalkulator standar.
Negatif: -
