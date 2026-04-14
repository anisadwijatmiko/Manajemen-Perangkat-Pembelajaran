<x-email-layout title="Notifikasi Upload Ulang" headerTitle="📋 Manajemen Perangkat Pembelajaran">
    <h2 style="margin: 0 0 10px; color: #1e293b;">Halo, {{ $userName }}! 👋</h2>
    <p style="color: #475569; line-height: 1.6;">
        Guru <strong>{{ $guruNama }}</strong> telah mengupload ulang file perangkat pembelajaran:
    </p>

    <div class="info-box info-box-warning">
        <h3 style="margin: 0 0 8px; color: #1e293b;">📄 {{ $perangkat->nama_dokumen }}</h3>
        <p>Status sekarang: <strong>🟡 Menunggu Review</strong></p>
    </div>

    <div class="text-center">
        <a href="{{ $url }}" class="btn-link">
            🔍 Review File
        </a>
    </div>
</x-email-layout>