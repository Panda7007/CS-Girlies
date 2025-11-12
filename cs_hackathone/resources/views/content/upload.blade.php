@extends('master')

@push('styles')

@endpush
@section('main-panel')
<div class="pt-5 mt-5">
    <h1 class="display-5 fw-bold">Chat with any <span class="text-primary"
            style="color: var(--bs-primary-blue);">PDF</span></h1>
    <p class="lead text-muted mb-5">Get Midmapping, Flashcard, Quiz, and Resume</p>
    <div class="border border-secondary border-3 border-dashed rounded-3 mx-auto p-4 p-md-5" style="max-width: 600px;">
        <div class="d-flex flex-column align-items-center">
            <div class="mb-3" style="color: var(--bs-primary-blue);">
                <svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" fill="currentColor"
                    class="bi bi-file-earmark-arrow-up-fill" viewBox="0 0 16 16">
                    <path
                        d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0zM9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1zM6.354 9.854a.5.5 0 0 1-.708-.708l1.75-1.75a.5.5 0 0 1 .708 0l1.75 1.75a.5.5 0 0 1-.708.708L8.5 8.707V12.5a.5.5 0 0 1-1 0V8.707L6.354 9.854z" />
                </svg>
            </div>
            <p class="text-muted mb-4">Click to upload, or drag PDF here</p>
            <button class="btn btn-lg bg-primary text-white d-flex align-items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                    class="bi bi-cloud-arrow-up-fill me-2" viewBox="0 0 16 16">
                    <path
                        d="M8 2a5.53 5.53 0 0 0-3.594 1.342c-.766.66-1.321 1.52-1.464 2.383C1.266 6.095 0 7.555 0 9.318 0 11.366 1.708 13 3.781 13h8.927c1.407 0 2.532-1.077 2.532-2.318 0-1.379-.92-2.175-2.102-2.364.354-1.127.367-2.14.043-3.115zM7.646 5.146a.5.5 0 0 1 .708 0l1.5 1.5a.5.5 0 0 1-.708.708L8.5 6.707V9.5a.5.5 0 0 1-1 0V6.707L6.854 7.354a.5.5 0 1 1-.708-.708l1.5-1.5z" />
                </svg>
                Upload PDF
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')

@endpush