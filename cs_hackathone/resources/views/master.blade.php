<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flashcard Bumatara - Sidebar Fixed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    /* Variabel Kustom */
    :root {
        --sidebar-width: 280px;
        --bs-sidebar-bg: #222044;
        --bs-primary-blue: #5a55c2;
        --bs-sidebar-item-bg: #3b395b;
        --bs-text-muted-dark: rgba(255, 255, 255, 0.5);
    }

    /* 1. Kustomisasi Warna */
    .bg-sidebar {
        background-color: var(--bs-sidebar-bg) !important;
    }

    .bg-primary {
        background-color: var(--bs-primary-blue) !important;
        border-color: var(--bs-primary-blue) !important;
    }

    .bg-active-item {
        background-color: var(--bs-sidebar-item-bg) !important;
    }

    .text-muted-dark {
        color: var(--bs-text-muted-dark) !important;
    }

    .border-dashed {
        border-style: dashed !important;
    }

    /* 2. Layout Desktop (Layar >= lg) */
    @media (min-width: 992px) {

        /* Sidebar: Fixed, Full Height, Lebar Kustom */
        .sidebar-lg-fixed {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            flex-shrink: 0;
        }

        /* Konten Utama: Beri margin agar tidak tertutup sidebar */
        .main-content-wrapper {
            margin-left: var(--sidebar-width);
        }
    }

    /* 3. Layout Mobile (Layar < lg) */
    @media (max-width: 991.98px) {

        /* Pastikan konten utama menggunakan lebar penuh di mobile */
        .main-content-wrapper {
            margin-left: 0;
            width: 100%;
        }
    }
    </style>
    @stack('styles')
</head>

<body class="bg-light">

    <button class="btn btn-dark d-lg-none position-fixed top-0 start-0 m-3 z-3" type="button" data-bs-toggle="offcanvas"
        data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="bg-sidebar text-white offcanvas-lg offcanvas-start sidebar-lg-fixed" tabindex="-1" id="sidebarOffcanvas"
        aria-labelledby="sidebarOffcanvasLabel">

        <div class="offcanvas-body d-flex flex-column h-100 p-3">

            <div class="fs-4 fw-bold pb-4 d-flex align-items-center">
                Flashcard Bumatara
                <button type="button" class="btn-close btn-close-white ms-auto d-lg-none" data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
            </div>

            <button
                class="btn btn-primary bg-primary text-white w-100 mb-4 d-flex align-items-center justify-content-center py-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                    class="bi bi-file-earmark-plus me-2" viewBox="0 0 16 16">
                    <path
                        d="M8 6.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V11a.5.5 0 0 1-1 0V9.5H6a.5.5 0 0 1 0-1h1.5V7a.5.5 0 0 1 .5-.5z" />
                    <path
                        d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 0 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z" />
                </svg>
                New Document
            </button>

            <div class="mb-4">
                <div class="input-group">
                    <span class="input-group-text bg-active-item border-0 text-muted-dark pe-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-search" viewBox="0 0 16 16">
                            <path
                                d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
                        </svg>
                    </span>
                    <input type="text" class="form-control bg-active-item border-0 text-white" placeholder="Search"
                        aria-label="Search">
                </div>
            </div>

            <div class="mb-4">
                <div class="bg-active-item rounded p-3 d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                        class="bi bi-file-earmark-text me-2" viewBox="0 0 16 16">
                        <path
                            d="M5.5 7a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zM5 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5z" />
                        <path
                            d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 0 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z" />
                    </svg>
                    <div>
                        <div class="fw-bold">Nama dokumen.pdf</div>
                        <small class="text-muted-dark">01 Nov 2023</small>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <div class="text-uppercase text-muted-dark mb-2 small px-3">History Topics</div>
                <div class="bg-active-item rounded p-2 mb-1 text-white">Apa alasan Max Verstappen menang</div>
                <div class="rounded p-2 mb-1 text-muted-dark">Apa maksud dari under steering</div>
                <div class="rounded p-2 mb-1 text-muted-dark">Kontrak George Russell sampai kapan</div>
            </div>

            <div class="mt-auto"></div>
        </div>
    </div>

    <div class="main-content-wrapper d-flex flex-column flex-grow-1">
        <header class="bg-white shadow-sm d-flex justify-content-end align-items-center p-3 sticky-top">
            <span class="me-3 fw-bold">Hi, Jack Piastri</span>
            <button class="navbar-toggler p-0 border-0" type="button">
                <span class="navbar-toggler-icon"></span>
            </button>
        </header>

        <main class="container-fluid text-center p-5 flex-grow-1">

            @yield('main-panel')

        </main>
    </div>

    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>