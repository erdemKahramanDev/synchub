@extends('layouts/layoutMaster')

@section('title', 'CM Aktarım - CM Converter')

@section('page-script')
    <script>
        var token = '{{ csrf_token() }}';
    </script>
    <script src="{{ asset('assets/js/general-converter.js') }}"></script>
@endsection

@section('content')

    <div class="card mb-6" data-type="cm" id="converter">
        <h5 class="card-header">CM Aktarım</h5>
        <div class="card-body">
            <div class="demo-vertical-spacing demo-only-element">
                <!-- Kullanıcıları Aktar -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-info" role="progressbar"
                                style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                id="userProgressBar">
                                <span id="userProgressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="users_id" class="form-control text-center" value="0"
                            id="usersIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-info btn-block" id="exportUsersButton">Kullanıcıları Aktar</button>
                    </div>
                </div>

                <!-- Arşiv Tablosunu Aktar -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                id="progressBar">
                                <span id="progressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="archive_id" class="form-control text-center" value="0"
                            id="archiveIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-block" id="exportButton">Arşiv Tablosunu Aktar</button>
                    </div>
                </div>

                <!-- Haberleri Aktar -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                                role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                id="PostProgressBar">
                                <span id="PostProgressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="posts_id" class="form-control text-center" value="0"
                            id="postsIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-danger btn-block" id="PostButton">Haberleri Aktar</button>
                    </div>
                </div>

                <!-- Resmi İlanları Aktar -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-dark" role="progressbar"
                                style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                id="NewsPostProgressBar">
                                <span id="NewsPostProgressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="bik_id" class="form-control text-center" value="0"
                            id="bikIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-dark btn-block" id="NewsPostButton">Resmi İlanları Aktar</button>
                    </div>
                </div>

                <!-- Yazarları Aktar -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning"
                                role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                id="authorsProgressBar">
                                <span id="authorsProgressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="authors_id" class="form-control text-center" value="0"
                            id="authorsIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-warning btn-block" id="exportAuthorsButton">Yazarları Aktar</button>
                    </div>
                </div>


                <!-- Kategorileri Aktar -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-info"
                                role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0"
                                aria-valuemax="100" id="categoriesProgressBar">
                                <span id="categoriesProgressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="categories_id" class="form-control text-center" value="0"
                            id="categoriesIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-info btn-block" id="exportCategoriesButton">Kategorileri Aktar</button>
                    </div>
                </div>

                <!-- Galeri Kategorileri Aktar -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-info"
                                role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0"
                                aria-valuemax="100" id="galleryCategoriesProgressBar">
                                <span id="galleryCategoriesProgressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="galleryCategories_id" class="form-control text-center"
                            value="0" id="galleryCategoriesIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-block" id="exportGalleryCategoriesButton">Galeri Kategorileri
                            Aktar</button>
                    </div>
                </div>

                <!-- Video Kategorileri Aktar -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-info"
                                role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0"
                                aria-valuemax="100" id="videoCategoriesProgressBar">
                                <span id="videoCategoriesProgressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="videoCategories_id" class="form-control text-center" value="0"
                            id="videoCategoriesIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-danger btn-block" id="exportVideoCategoriesButton">Video Kategorileri
                            Aktar</button>
                    </div>
                </div>
                <!-- Etiketleri Aktar -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary"
                                role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0"
                                aria-valuemax="100" id="tagsProgressBar">
                                <span id="tagsProgressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="tags_id" class="form-control text-center" value="0"
                            id="tagsIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-secondary btn-block" id="exportTagsButton">Etiketleri Aktar</button>
                    </div>
                </div>

                <!-- Etiketleri Eşleştir -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0"
                                aria-valuemax="100" id="PostTagsProgressBar">
                                <span id="PostTagsProgressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="tag_posts_id" class="form-control text-center" value="0"
                            id="postTagsIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-block" id="exportPostTagsButton">Etiketleri Eşleştir</button>
                    </div>
                </div>

                <!-- Galeri Aktar -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning"
                                role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0"
                                aria-valuemax="100" id="GalleryProgressBar">
                                <span id="GalleryProgressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="galleries_id" class="form-control text-center" value="0"
                            id="GalleryIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-warning btn-block" id="GalleryButton">Galeri Aktar</button>
                    </div>
                </div>

                <!-- Video Aktar -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                                role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0"
                                aria-valuemax="100" id="VideoProgressBar">
                                <span id="VideoProgressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="videos_id" class="form-control text-center" value="0"
                            id="VideoIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-success btn-block" id="VideoButton">Video Aktar</button>
                    </div>
                </div>

                <!-- Yorumları Aktar -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-dark"
                                role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0"
                                aria-valuemax="100" id="CommentProgressBar">
                                <span id="CommentProgressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="comment_id" class="form-control text-center" value="0"
                            id="CommentIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-dark btn-block" id="ExportCommentButton">Yorumları Aktar</button>
                    </div>
                </div>

                <!-- Makaleleri Aktar -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning"
                                role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0"
                                aria-valuemax="100" id="articlesProgressBar">
                                <span id="articlesProgressText">0%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="articles_id" class="form-control text-center" value="0"
                            id="articlesIdInput">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-danger btn-block" id="exportArticlesButton">Makaleleri Aktar</button>
                    </div>
                </div>

                <div class="d-flex justify-content-start mt-8">
                    <a href="{{ route('cm.settings') }}" class="btn btn-outline-primary">Sonraki Aşamaya Geç</a>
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
