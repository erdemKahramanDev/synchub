@extends('layouts/contentNavbarLayout')

@section('title', 'Daktilo')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
@endsection

@section('page-script')
<script src="{{ asset('assets/js/ui-toasts.js') }}"></script>
<script src="{{ asset('assets/js/daktilo.js') }}"></script>
@endsection

@section('content')

<form action="{{ route('daktilo-data-create') }}" method="POST">
    @csrf
    <div class="col-xl-12">
        <div class="card mb-6">
            <h5 class="card-header">Aktarım Bilgileri</h5>
            <div class="card-body">
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Aktarmak İstediğiniz Veritabanı Adı</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="old_db_name" placeholder="tebilisim" value="daktilo veritabanı adı" id="html5-text-input" required/>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">TE Bilişim Veritabanı Adı</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="new_db_name" placeholder="tebilisim_te" value="tebilisim_te" id="html5-text-input" required/>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Aktarmak İstediğiniz Sitenin Uzantısını Giriniz</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="site_extension" placeholder="/tebilisim-com   /tebilisim-com-tr" value="orneksite-com" id="html5-text-input" required />
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Aktarmak İstediğiniz Sitenin Resim Yolunu Giriniz</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="image_extension" placeholder="/tebilisim-com/sites/"  value="/tebilisim-com/sites" id="html5-text-input" required />
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Reporter sütunu için varsayılan değer giriniz</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="reporter" placeholder="Haber Merkezi" value="Haber Merkezi" id="html5-text-input" required />
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Röportaj için varsayılan değer giriniz</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="reporterReportage" placeholder="Güneş TV"  value="TE Ajans" id="html5-text-input" required />
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-text-input" class="col-md-2 col-form-label">Video için varsayılan değer giriniz</label>
                    <div class="col-md-10">
                        <input class="form-control" type="text" name="video" placeholder="https://gunestvcom.tevideo.org/gunestv-com/video/"  value="https://sitediadicom.tevideo.org/siteadi-com/video/" id="html5-text-input" required />
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="html5-search-input" class="col-md-2 col-form-label">Resmi İlan Kategori id Değeri</label>
                    <div class="col-md-10">
                        <input class="form-control" type="search" name="bik_category_id" placeholder="Resmi İlan Kategori İd Değeri" value="43252"  id="html5-search-input" />
                    </div>
                </div>
                <div class="mb-4 row">
                    <label for="month-select" class="col-md-2 col-form-label">Kaç Ay Öncesi Arşive Aktarılsın</label>
                    <div class="col-md-10">
                        <select class="form-control" name="archive_months" id="month-select">
                            <option value="0">Arşive Aktarma</option>
                            <option value="3">3 Ay</option>
                            <option value="6">6 Ay</option>
                            <option value="9">9 Ay</option>
                            <option value="12">12 Ay</option>
                            <option value="15">15 Ay</option>
                            <option value="18">18 Ay</option>
                            <option value="24">24 Ay</option>
                            <option value="36">36 Ay</option>
                            <option value="48">48 Ay</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4 row">
                    <div class="col-md-10 offset-md-2">
                        <button type="submit" class="btn btn-primary">Aktarım Aşamasına Geç</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>


@endsection
