@extends('layouts/contentNavbarLayout')

@section('title', 'Veritabanı Aktarımı')

@section('page-script')
<script src="{{ asset('assets/js/ui-toasts.js') }}"></script>
@endsection

@section('content')

    <form action="{{ route('backup.export') }}" method="POST">
        @csrf
        <div class="col-xl-12">
            <div class="card mb-6">
                <h5 class="card-header">Veritabanı Aktarım Bilgileri</h5>
                <div class="card-body">
                    <div class="mb-4 row">
                        <label for="host-input" class="col-md-2 col-form-label">IP</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text" name="host" placeholder="localhost" id="host-input" required />
                        </div>
                    </div>
                    <div class="mb-4 row">
                        <label for="user-input" class="col-md-2 col-form-label">Kullanıcı Adı</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text" name="user" placeholder="root" id="user-input" required />
                        </div>
                    </div>
                    <div class="mb-4 row">
                        <label for="password-input" class="col-md-2 col-form-label">Şifre</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text" name="password" placeholder="Şifrenizi giriniz" id="password-input" required />
                        </div>
                    </div>
                    <div class="mb-4 row">
                        <label for="database-input" class="col-md-2 col-form-label">Veritabanı Adı</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text" name="database" placeholder="veritabani_adi" id="database-input" required />
                        </div>
                    </div>
                    <div class="mb-4 row">
                        <div class="col-md-10 offset-md-2">
                            <button type="submit" class="btn btn-primary">Bağlan ve Aktar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Success Toast -->
    <div id="toastSuccess" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" style="position: fixed; bottom: 20px; right: 20px; z-index: 1050;">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bx bx-check-circle me-2"></i>
                <span id="successMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>

    <!-- Error Toast -->
    <div id="toastError" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" style="position: fixed; bottom: 20px; right: 20px; z-index: 1050;">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bx bx-error-circle me-2"></i>
                <span id="errorMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // Success Toast
        @if(session('success'))
            document.getElementById('successMessage').innerText = "{{ session('success') }}";
            var successToast = new bootstrap.Toast(document.getElementById('toastSuccess'));
            successToast.show();
        @endif

        // Error Toast
        @if(session('error'))
            // Mesajın HTML özel karakterlerini düzgün işleyelim
            document.getElementById('errorMessage').innerText = "{!! session('error') !!}";
            var errorToast = new bootstrap.Toast(document.getElementById('toastError'));
            errorToast.show();
        @endif
    });
</script>


@endsection
