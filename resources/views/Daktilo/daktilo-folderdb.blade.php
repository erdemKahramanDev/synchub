@extends('layouts/contentNavbarLayout')

@section('title', 'Daktilo')

@section('vendor-style')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="{{ url('assets/css/info.css') }}" rel="stylesheet">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
@endsection

@section('page-script')
<script src="{{ asset('assets/js/ui-toasts.js') }}"></script>
<script src="{{ asset('assets/js/daktilo.js') }}"></script>
@endsection

@section('content')

@if(session('error'))
<div class="alert alert-danger">
  {{ session('error') }}
</div>
@endif

<!-- Başarı mesajı varsa göster -->
@if(session('success'))
<div class="alert alert-success">
  {{ session('success') }}
</div>
@endif

<form action="{{ route('daktilo-database-folder-create') }}" method="POST">
  @csrf
  <div class="col-xl-12">
    <div class="card mb-6">
      <h5 class="card-header">Aktarım Bilgileri</h5>
      <div class="card-body">

        <!-- Kaynak Veritabanı Adı input -->
        <div class="mb-4 row">
          <label for="source_db" class="col-md-2 col-form-label">Kaynak Veritabanı Adı</label>
          <div class="col-md-10">
            <input class="form-control" type="text" name="source_db" placeholder="Kaynak Veritabanı Adı" value="orneksiteadi" id="source_db" required />
          </div>
        </div>

        <!-- Hedef Veritabanı Adı input -->
        <div class="mb-4 row">
          <label for="te_db" class="col-md-2 col-form-label">Hedef Veritabanı Adı</label>
          <div class="col-md-10">
            <input class="form-control" type="text" name="te_db" placeholder="Hedef Veritabanı Adı" value="tebilisim_te" id="te_db" required />
          </div>
        </div>

        <!-- Görsel Klasörü input -->
        <div class="mb-4 row">
          <label for="image_folder" class="col-md-2 col-form-label">Resimlerin Bulunduğu Klasör</label>
          <div class="col-md-10">
            <input class="form-control" type="text" name="image_folder" placeholder="Görsel Klasörü" value="C:\Users\Erdem PC\Downloads\sonsoz\202503" id="image_folder" required />
          </div>
        </div>

        <!-- Görsel Klasör Son Durum input -->
        <div class="mb-4 row">
          <label for="image_folder_last" class="col-md-2 col-form-label">Resimlerin Toplanacağı Klasör</label>
          <div class="col-md-10">
            <input class="form-control" type="text" name="image_folder_last" placeholder="Görsel Klasörü Son Durum" value="C:\Users\Erdem PC\Desktop\sites" id="image_folder_last" required />
            <small class="form-text text-muted info-box">
            <i class="bi bi-info-circle"></i> Görsel dosyalarının toplandığı klasör adını değiştirebilirsiniz. (Örnek: `C:\Users\Erdem PC\Desktop\images`)
        </small>
          </div>
        </div>

        <!-- Veri Klasörü input -->
        <div class="mb-4 row">
          <label for="data_folder" class="col-md-2 col-form-label">Dataların Bulunduğu Klasör</label>
          <div class="col-md-10">
            <input class="form-control" type="text" name="data_folder" placeholder="Veri Klasörü" value="C:\Users\Erdem PC\Downloads\sonsoz\202503" id="data_folder" required />
            <small class="form-text text-muted info-box">
            <i class="bi bi-info-circle"></i> Json dosyalarının toplandığı klasör adını değiştirebilirsiniz. (Örnek: `C:\Users\Erdem PC\Desktop\json`)
        </small>
          </div>
        </div>

        <!-- Veri Klasör Son Durum input -->
        <div class="mb-4 row">
          <label for="data_folder_last" class="col-md-2 col-form-label">Dataların Toplanacağı Klasör</label>
          <div class="col-md-10">
            <input class="form-control" type="text" name="data_folder_last" placeholder="Veri Klasörü Son Durum" value="C:\Users\Erdem PC\Desktop\data" id="data_folder_last" required />
          </div>
        </div>

        <!-- Ortak Klasör input -->
        <div class="mb-4 row">
          <label for="common_folder" class="col-md-2 col-form-label">Common Klasör Yolu</label>
          <div class="col-md-10">
            <input class="form-control" type="text" name="common_folder" placeholder="Ortak Klasör" value="C:\Users\Erdem PC\Downloads\sonsoz\common" id="common_folder" required />
          </div>
        </div>

        <!-- Formu Gönderme Butonu -->
        <div class="mb-4 row">
          <div class="col-md-10 offset-md-2">
            <button type="submit" class="btn btn-primary">Oluştur ve Diğer Adıma Geç</button>
          </div>
        </div>

      </div>
    </div>
  </div>
</form>

@endsection
