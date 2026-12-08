@extends('layouts.site')
@section('title', 'FAQ — Bale Haven')
@section('content')
<div class="wrap"><article class="prose">
  <h1>Pertanyaan Umum</h1>
  <details><summary>Apa itu leasehold?</summary><p>Hak sewa jangka panjang atas unit, bukan hak milik tanah.</p></details>
  <details><summary>Kapan unit diserahterimakan?</summary><p>Konstruksi mulai 1 Desember 2026, target selesai Januari 2028, dalam kondisi fully furnished.</p></details>
  <details><summary>Bagaimana skema pembayarannya?</summary><p>Booking Fee, 30% bulan berikutnya, 40% pada Mei 2027, dan 30% pada Januari 2028.</p></details>
  <details><summary>Apakah jaminan sewa 8% berlaku selamanya?</summary><p>Tidak. Jaminan net 8% berlaku 12 bulan pertama setelah serah terima. Tahun berikutnya adalah estimasi, bukan jaminan.</p></details>
  <details><summary>Berapa lama tim menghubungi saya?</summary><p>Maksimal 15 menit pada jam kerja setelah formulir dikirim.</p></details>
</article></div>
<p style="text-align:center;padding-bottom:60px"><a class="btn btn-dark" href="{{ route('home') }}#minat">Jadwalkan Kunjungan</a></p>
@endsection
