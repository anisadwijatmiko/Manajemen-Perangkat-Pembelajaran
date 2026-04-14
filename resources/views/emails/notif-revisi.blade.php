<x-email-layout title="Notifikasi Revisi Perangkat" headerTitle=" Manajemen Perangkat Pembelajaran" headerSubtitle="Sistem Arsip Digital Perangkat Pembelajaran Guru">
    @php
        $statusClass = match($status) {
            'perbaikan' => 'status-perbaikan',
            'disetujui' => 'status-disetujui',
            default => 'status-menunggu'
        };
        $statusText = match($status) {
            'perbaikan' => '🟠 Perlu Perbaikan',
            'disetujui' => '🟢 Disetujui',
            default => '🟡 Menunggu Review'
        };
    @endphp

    <div class="status-badge {{ $statusClass }}">
        {{ $statusText }}
    </div>

    <h2 style="margin: 0 0 10px; color: #1e293b;">Halo, {{ $userName }}! 👋</h2>
    <p style="color: #475569; line-height: 1.6;">
        File perangkat pembelajaran Anda telah direview oleh <strong>Waka Kurikulum</strong>.
    </p>

    <div class="info-box">
        <h3 style="margin: 0 0 8px; color: #1e293b;">📄 {{ $perangkat->nama_dokumen }}</h3>
        <p><strong>Jenis:</strong> {{ $perangkat->jenisPerangkat->nama_jenis ?? '-' }}</p>
        <p><strong>Mata Pelajaran:</strong> {{ $perangkat->guruMapel->mataPelajaran->nama_mapel ?? '-' }}</p>
        <p><strong>Tahun Ajaran:</strong> {{ $perangkat->tahun_ajaran }}</p>
        <p><strong>Semester:</strong> {{ $perangkat->semester }}</p>
    </div>

    @if($catatan)
    <div class="catatan-box">
        <p><strong>✍️ Catatan Revisi:</strong></p>
        <p style="margin-top: 8px;">{{ $catatan }}</p>
    </div>
    @endif

    <div class="text-center">
        <a href="{{ $url }}" class="btn-link">
            🔍 Lihat & Perbaiki File
        </a>
    </div>

    <p class="text-muted text-center">
        Klik tombol di atas untuk login dan melihat detail file.
    </p>
</x-email-layout>