@extends('layouts/layoutMaster')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Veri Yönetimi /</span> Taşıma & Yükleme
</h4>

@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
  {{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
  {{ session('error') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row">
  <div class="col-lg-10 mx-auto">
    <div class="card shadow-sm">
      <h5 class="card-header bg-primary text-white">📂 Veri Taşıma İşlemleri</h5>
      <div class="card-body">

        <div class="row">
          <div class="col-md-6">
            <div class="card border-left-primary shadow-sm mb-3">
              <div class="card-body text-center">
                <h6 class="card-title">📁 Tüm Verileri Taşı</h6>
                <p class="card-text text-muted">Resim ve JSON dosyalarını belirlenen dizinlere taşı.</p>
                <form action="{{ route('daktilo-transfer-all') }}" method="POST">
                  @csrf
                  <button type="submit" class="btn btn-primary w-100">Taşı</button>
                </form>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card border-left-success shadow-sm mb-3">
              <div class="card-body text-center">
                <h6 class="card-title">🗂️ Tüm Verileri Yükle</h6>
                <p class="card-text text-muted">Veritabanına tüm JSON ve common verilerini yükle.</p>
                <form action="{{ route('daktilo-upload-all') }}" method="POST">
                  @csrf
                  <button type="submit" class="btn btn-success w-100">Yükle</button>
                </form>
              </div>
            </div>
          </div>
        </div>

        <div class="text-center mt-3">
          <a href="{{ route('daktilo.data') }}" class="btn btn-outline-dark">3. Aşamaya Geç</a>
        </div>

      </div>
    </div>
  </div>
</div>

@endsection
