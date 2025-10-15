@extends('layouts/layoutMaster')

@section('title', 'Daktilo Aktarım - Daktilo Converter')

@section('page-script')
    <script>
        var token = '{{ csrf_token() }}';
    </script>
    <script src="{{ asset('assets/js/general-converter.js') }}"></script>
@endsection

@section('content')

    <div class="card mb-6" data-type="daktilo" id="converter">
        <h5 class="card-header">Daktilo Aktarım</h5>
        <div class="card-body">
            <div class="demo-vertical-spacing demo-only-element">
                <!-- Kullanıcıları Aktar -->
                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-info" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="userProgressBar">
                            <span id="userProgressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-info py-3 flex-grow-1" id="exportUsersButton">Kullanıcıları Aktar</button>
                </div>

                <!-- Arşiv Tablosunu Aktar -->
                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="progressBar">
                            <span id="progressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-primary py-3 flex-grow-1" id="exportButton">Arşiv Tablosunu Aktar</button>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                            id="commentsProgressBar">
                            <span id="commentsProgressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-warning py-3 flex-grow-1" id="exportCommentsButton">Yorumları Aktar</button>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="PostProgressBar">
                            <span id="PostProgressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-danger py-3 flex-grow-1" id="PostButton">Haberleri Aktar</button>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-dark" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                            id="NewsPostProgressBar">
                            <span id="NewsPostProgressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-dark py-3 flex-grow-1" id="NewsPostButton">Resmi İlanları Aktar</button>
                </div>

                <!-- Yazarları Aktar -->
                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                            id="authorsProgressBar">
                            <span id="authorsProgressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-warning py-3 flex-grow-1" id="exportAuthorsButton">Yazarları Aktar</button>
                </div>

                <!-- Makaleleri Aktar -->
                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                            id="articlesProgressBar">
                            <span id="articlesProgressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-success py-3 flex-grow-1" id="exportArticlesButton">Makaleleri Aktar</button>
                </div>
                <!-- Kategorileri Eşleştir -->
                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                            id="categorieablesProgressBar">
                            <span id="categorieablesProgressText" class="d-block text-center"
                                style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-danger py-3 flex-grow-1" id="exportCategorieablesButton">Kategorileri
                        Eşleştir</button>
                </div>
                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-info" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                            id="categoriesProgressBar">
                            <span id="categoriesProgressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-info py-3 flex-grow-1" id="exportCategoriesButton">Kategorileri Aktar</button>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary"
                            role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0"
                            aria-valuemax="100" id="tagsProgressBar">
                            <span id="tagsProgressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-secondary py-3 flex-grow-1" id="exportTagsButton">Etiketleri Aktar</button>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                            id="PostTagsProgressBar">
                            <span id="PostTagsProgressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-primary py-3 flex-grow-1" id="exportPostTagsButton">Etiketleri
                        Eşleştir</button>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                            id="GalleryProgressBar">
                            <span id="GalleryProgressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-warning py-3 flex-grow-1" id="GalleryButton">Galeri Aktar</button>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                            id="VideoProgressBar">
                            <span id="VideoProgressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-success py-3 flex-grow-1" id="VideoButton">Video Aktar</button>
                </div>
                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-dark" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                            id="ReportageProgressBar">
                            <span id="ReportageProgressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-dark py-3 flex-grow-1" id="ReportageButton">Röportaj Aktar</button>
                </div>
                <div class="d-flex align-items-center mb-4">
                    <div class="progress" style="width: 80%; margin-right: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-info" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                            id="DeceaseProgressBar">
                            <span id="DeceaseProgressText" class="d-block text-center" style="color: white;">0%</span>
                        </div>
                    </div>
                    <button class="btn btn-info py-3 flex-grow-1" id="DeceaseButton">Vefat Aktar</button>
                </div>

                <div class="d-flex justify-content-start mt-8">
                    <a href="{{ route('daktilo.settings') }}" class="btn btn-outline-primary">Sonraki Aşamaya Geç</a>
                </div>




            </div>
        </div>
    </div>




    <!-- Success and Error Toasts -->
    <div id="toastSuccess" class="toast align-items-center text-white bg-success border-0" role="alert"
        aria-live="assertive" aria-atomic="true" style="position: fixed; bottom: 20px; right: 20px; z-index: 1050;">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bx bx-check-circle me-2"></i>
                <span id="successMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                aria-label="Close"></button>
        </div>
    </div>

    <div id="toastError" class="toast align-items-center text-white bg-danger border-0" role="alert"
        aria-live="assertive" aria-atomic="true" style="position: fixed; bottom: 20px; right: 20px; z-index: 1050;">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bx bx-error-circle me-2"></i>
                <span id="errorMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                aria-label="Close"></button>
        </div>
    </div>

@endsection
