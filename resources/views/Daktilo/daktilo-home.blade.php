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

<div class="col-lg-12 mb-4 order-0">
  <div class="card">
    <div class="d-flex align-items-end row">
      <div class="col-sm-7">
        <div class="card-body">
          <h5 class="card-title text-primary">Daktilo Aktarım Listesi🎉</h5>
        </div>
      </div>
      <div class="col-sm-5 text-center text-sm-left">
        <div class="card-body pb-0 px-0 px-md-4">
          <img src="{{ asset('assets/img/illustrations/man-with-laptop-light.png') }}" height="140" alt="View Badge User">
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <h5 class="card-header">Görevler</h5>
  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>Görevler</th>
          <th>Durum</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @if($checkList->isEmpty() || !$checkList->contains('status', 1))
        <tr>
          <td colspan="2" class="text-center">
            Yeni görevler oluşturabilirsiniz
          </td>
        </tr>
        @else
        @foreach($checkList as $item)
          @if($item['status'] == 1)
          <tr class="table-default">
            <td>
              <i class="bx bxl-sketch bx-sm text-warning me-2 task-icon"></i>
              <span class="fw-medium">{{ $item['title'] }}</span>
            </td>
            <td>
              <span
                class="badge bg-label-primary me-1 status-badge"
                id="status-badge"
                onclick="toggleStatus()">
                Active
              </span>
            </td>
          </tr>
          @endif
        @endforeach
        @endif
      </tbody>
    </table>
  </div>

  <div class="card-footer text-end">
    <a href="{{ route('daktilo-folder-db') }}" class="btn btn-secondary proceed-button disabled" disabled>2. Aşamaya Geç</a>
  </div>
</div>

@endsection
