<x-email-layout title="Kredensial Login Karyawan" headerTitle="Manajemen Perangkat Pembelajaran" headerSubtitle="Informasi Akun Masuk">
    
    <h2 style="margin: 0 0 10px; color: #1e293b;">Halo, {{ $karyawan->nama_karyawan }}! 👋</h2>
    
    <div class="info-box">
        <p><strong>Email:</strong> {{ $karyawan->user->email }}</p>
        <p><strong>Kata Sandi:</strong> {{ $password }}</p>
        <p><strong>Masuk via:</strong> <a href="{{ $loginUrl }}" style="color: #2563eb;">{{ $loginUrl }}</a></p>
    </div>

    <p style="color: #475569; font-size: 13px;">
        ⚠️ Segera ganti kata sandi setelah masuk.
    </p>
    
</x-email-layout>