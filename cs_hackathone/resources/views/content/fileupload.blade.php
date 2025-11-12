@extends('master')

@push('styles')
<style>
    /* Styling untuk Icon File berdasarkan jenis */
    .file-icon {
        font-size: 2rem;
        width: 40px;
        text-align: center;
        margin-right: 15px;
    }

    .file-pdf {
        color: #dc3545;
        /* Merah untuk PDF */
    }

    .file-doc {
        color: #007bff;
        /* Biru untuk DOCX/DOC */
    }

    .file-img {
        color: #28a745;
        /* Hijau untuk Gambar */
    }

    .file-other {
        color: #6c757d;
        /* Abu-abu untuk Lainnya */
    }

    /* Efek hover pada baris tabel */
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        cursor: pointer;
    }

    /* Tombol Aksi */
    .btn-action {
        font-size: 0.9rem;
        padding: 0.25rem 0.5rem;
    }
</style>
@endpush

@section('main-panel')


<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h1 class="display-5 fw-bold mb-0">
            <span class="text-primary" style="color: var(--bs-primary-blue);">📂 File Anda</span>
        </h1>

        {{-- Tombol Tambah File (Opsional) --}}
        <button class="btn btn-primary" type="button" style="background-color: var(--bs-primary-blue) !important;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-cloud-arrow-up-fill me-1" viewBox="0 0 16 16">
                <path
                    d="M8 2a5.53 5.53 0 0 0-3.594 1.342c-.766.66-1.321 1.52-1.464 2.383C1.266 6.095 0 7.555 0 9.318 0 11.366 1.708 13 3.781 13h8.927c1.407 0 2.532-1.077 2.532-2.318 0-1.379-.92-2.175-2.102-2.364.354-1.127.367-2.14.043-3.115zM7.646 5.146a.5.5 0 0 1 .708 0l1.5 1.5a.5.5 0 0 1-.708.708L8.5 6.707V9.5a.5.5 0 0 1-1 0V6.707L6.854 7.354a.5.5 0 1 1-.708-.708l1.5-1.5z" />
            </svg>
            Upload Baru
        </button>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12">
        <div class="card shadow-lg border-0">
            <div class="card-body p-0">

                {{-- Tabel Responsif untuk File List --}}
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="py-3 px-4" style="width: 50%;">Nama File</th>
                                <th scope="col" class="py-3">Ukuran</th>
                                <th scope="col" class="py-3">Diunggah Pada</th>
                                <th scope="col" class="py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Data dummy untuk demonstrasi. Ganti dengan $uploadedFiles --}}
                            @php
                            // Contoh data yang diharapkan dari controller
                            $uploadedFiles = [
                            ['name' => 'Dokumen Penting Skripsi.pdf', 'size' => 2.5, 'type' => 'pdf', 'date' =>
                            '2025-10-20 14:30:00'],
                            ['name' => 'Laporan Keuangan Q3.xlsx', 'size' => 0.8, 'type' => 'xlsx', 'date' =>
                            '2025-10-25 09:15:00'],
                            ['name' => 'Foto Profil Baru.jpg', 'size' => 0.1, 'type' => 'jpg', 'date' => '2025-11-01
                            11:00:00'],
                            ['name' => 'Rancangan Kontrak.docx', 'size' => 1.2, 'type' => 'docx', 'date' => '2025-11-05
                            16:45:00'],
                            ['name' => 'Data Backup Nov.zip', 'size' => 15.7, 'type' => 'zip', 'date' => '2025-11-10
                            08:00:00'],
                            ];

                            // Fungsi helper untuk menentukan ikon (biasanya di file helper/utility)
                            function getFileIconClass($type) {
                            $type = strtolower($type);
                            if ($type == 'pdf') return ['icon' => 'bi-file-earmark-pdf-fill', 'class' => 'file-pdf'];
                            if (in_array($type, ['docx', 'doc'])) return ['icon' => 'bi-file-earmark-word-fill', 'class'
                            => 'file-doc'];
                            if (in_array($type, ['jpg', 'jpeg', 'png', 'gif'])) return ['icon' =>
                            'bi-file-earmark-image-fill', 'class' => 'file-img'];
                            if (in_array($type, ['xlsx', 'csv'])) return ['icon' => 'bi-file-earmark-excel-fill',
                            'class' => 'file-doc'];
                            return ['icon' => 'bi-file-earmark', 'class' => 'file-other'];
                            }
                            @endphp

                            @forelse($uploadedFiles as $file)
                            @php
                            $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
                            $iconData = getFileIconClass($fileExtension);
                            @endphp

                            <tr>
                                <td class="px-4">
                                    <div class="d-flex align-items-center">
                                        {{-- Icon File --}}
                                        <div class="file-icon {{ $iconData['class'] }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                fill="currentColor" class="bi {{ $iconData['icon'] }}"
                                                viewBox="0 0 16 16">
                                                {{-- Path SVG harus disesuaikan dengan icon yang dipilih, disini hanya contoh umum --}}
                                                <path
                                                    d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $file['name'] }}</div>
                                            <small class="text-muted">{{ strtoupper($fileExtension) }} File</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ number_format($file['size'], 2) }} MB</td>
                                <td>{{ \Carbon\Carbon::parse($file['date'])->format('d M Y, H:i') }}</td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="#" class="btn btn-outline-primary btn-action">Proses</a>
                                        <a href="#" class="btn btn-outline-secondary btn-action">Lihat</a>
                                        <button type="button" class="btn btn-outline-danger btn-action">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    <p class="mb-2">Anda belum mengunggah file apa pun.</p>
                                    <button class="btn btn-primary btn-sm" type="button"
                                        style="background-color: var(--bs-primary-blue) !important;">
                                        Upload Sekarang
                                    </button>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>


@endsection

@push('scripts')
{{-- Diperlukan jika ingin menggunakan ikon Bootstrap (bi-...) yang lengkap. Pastikan Anda sudah mengimpor pustaka ikonnya di master.blade.php. --}}
@endpush