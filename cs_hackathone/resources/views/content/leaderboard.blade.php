@extends('master')

@push('styles')
<style>
    /* Variabel Kustom */
    :root {
        --bs-primary-blue: #5a55c2;
    }

    /* 1. Animasi Fade In (Item muncul secara berurutan) */
    .leaderboard-item {
        opacity: 0;
        transform: translateY(20px);
        animation: fadeIn 0.5s ease-out forwards;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    /* Efek hover untuk setiap item */
    .leaderboard-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        z-index: 10;
        cursor: pointer;
    }

    /* Kunci Animasi */
    @keyframes fadeIn {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* 2. Styling Medali (Peringkat 1, 2, 3) */

    /* Peringkat 1 (Emas) */
    .rank-1-style {
        background: linear-gradient(90deg, #ffc720, #ffeb99);
        border: 2px solid #ffaa00 !important;
        transform: scale(1.02);
        /* Lebih besar */
        box-shadow: 0 5px 15px rgba(255, 199, 32, 0.4);
    }

    /* Peringkat 2 (Perak) */
    .rank-2-style {
        background-color: #e0e0e0 !important;
        border: 2px solid #b0b0b0 !important;
    }

    /* Peringkat 3 (Perunggu) */
    .rank-3-style {
        background-color: #cd7f3230 !important;
        /* Warna perunggu transparan */
        border: 2px solid #cd7f32 !important;
    }

    /* Highlight Poin */
    .score-points {
        color: var(--bs-primary-blue);
        font-size: 1.6rem;
    }
</style>
@endpush

@section('main-panel')



<div class="row">
    <div class="col-12 text-center">
        <h1 class="display-5 fw-bold mb-5">
            <span class="text-primary" style="color: var(--bs-primary-blue);">🏆 Leaderboard</span> Poin Quiz
        </h1>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="card shadow-lg border-0 overflow-hidden">
            <div class="card-header text-white text-center py-3 bg-primary"
                style="background-color: var(--bs-primary-blue) !important;">
                <h4 class="mb-0 fw-bold">Peringkat Top 10</h4>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">

                    {{-- Looping Data Leaderboard --}}
                    @forelse($leaderboard as $index => $user)

                    @php
                    $rank = $index + 1;
                    $itemClass = '';
                    $badgeClass = 'bg-secondary';

                    // Tentukan styling medali dan badge
                    if ($rank === 1) {
                    $itemClass = 'rank-1-style text-dark';
                    $badgeClass = 'bg-dark';
                    } elseif ($rank === 2) {
                    $itemClass = 'rank-2-style text-dark';
                    $badgeClass = 'bg-dark';
                    } elseif ($rank === 3) {
                    $itemClass = 'rank-3-style text-dark';
                    $badgeClass = 'bg-dark';
                    }

                    // Highlight pengguna saat ini
                    $isCurrentUser = (auth()->check() && auth()->user()->id == $user['id']);
                    if ($isCurrentUser && $rank > 3) {
                    $itemClass = 'bg-success bg-opacity-10 fw-bold border border-success';
                    $badgeClass = 'bg-primary';
                    }
                    @endphp

                    <li class="list-group-item d-flex justify-content-between align-items-center leaderboard-item {{ $itemClass }} py-3 px-4"
                        style="animation-delay: {{ $index * 0.1 }}s;">

                        <div class="d-flex align-items-center">
                            {{-- Rank Badge --}}
                            <span class="badge rounded-pill me-4 {{ $badgeClass }}"
                                style="width: 35px; height: 35px; line-height: 35px; font-size: 1.1rem;">
                                {{ $rank }}
                            </span>

                            {{-- Nama Pengguna --}}
                            <span class="text-start fs-5 {{ $isCurrentUser ? 'text-primary' : 'text-dark' }}">
                                {{ $user['name'] }}
                                @if($isCurrentUser)
                                <small class="text-primary fw-normal ms-2">(Anda)</small>
                                @endif
                            </span>
                        </div>

                        {{-- Poin dengan Partikel Bintang --}}
                        <span class="fw-bolder score-points text-end">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                class="bi bi-star-fill me-1 text-warning" viewBox="0 0 16 16">
                                <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                            </svg>
                            {{ number_format($user['points'] ?? 0, 0, ',', '.') }}
                        </span>
                    </li>

                    @empty
                    <li class="list-group-item text-center text-muted py-4">
                        Belum ada data leaderboard.
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>


@endsection

@push('scripts')
<script>
    // Script opsional: Memberi sedikit animasi pada judul saat dimuat
    document.addEventListener('DOMContentLoaded', function() {
        const title = document.querySelector('.display-5');
        if (title) {
            title.style.opacity = 0;
            title.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                title.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
                title.style.opacity = 1;
                title.style.transform = 'translateY(0)';
            }, 100);
        }
    });
</script>
@endpush