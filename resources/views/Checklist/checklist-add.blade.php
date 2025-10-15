@extends('layouts/layoutMaster')

@section('title', 'eCommerce Add Product - Apps')

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/masonry/masonry.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/toastr/toastr.js') }}"></script>
@endsection

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/toastr/toastr.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/animate-css/animate.css') }}" />
@endsection

@section('page-script')
<script src="{{ asset('assets/js/ui-toasts.js') }}"></script>
<script src="{{ asset('assets/js/ui-toasts.js') }}"></script>
<script>
  $(document).ready(function() {
    function loadCategories() {
      $.ajax({
        url: '/get-categories',
        method: 'GET',
        success: function(data) {
          $('#category-org').empty();
          $('#category-org').append(new Option(''));
          data.forEach(function(category) {
            $('#category-org').append(new Option(category.theme));
          });
        },
        error: function(xhr, status, error) {
          console.error('Kategorileri alırken hata:', xhr.responseText);
          $('#errorMessage').text('Kategorileri alırken bir hata oluştu.');
          $('#toastError').toast('show');
        }
      });
    }

    loadCategories();

    $('#addTaskButton').on('click', function() {
      const taskCount = $('.task-input').length + 1;
      const taskInputHtml = `
      <div class="mb-3 col-12 task-input">
        <label for="task-${taskCount}" class="form-label">Görev ${taskCount}</label>
        <input type="text" class="form-control" id="task-${taskCount}" name="title[]" placeholder="Görev adı" required>
      </div>`;
      $('#taskContainer').append(taskInputHtml);
    });

    $('#taskForm').on('submit', function(e) {
      e.preventDefault();
      const formData = $(this).serialize();

      $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: formData,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          if (response.success) {
            $('#successMessage').text(response.message);
            $('#toastSuccess').toast('show');
            $('#taskContainer').empty();
            $('#category-org').val('').trigger('change'); 
          } else {
            $('#errorMessage').text(response.message);
            $('#toastError').toast('show');
            $('#taskContainer').empty();
          }
        },
        error: function(xhr, status, error) {
          let errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Görevler kaydedilirken bir hata oluştu.';
          console.error('Görevler kaydedilirken hata:', errorMessage);
          $('#errorMessage').text(errorMessage);
          $('#toastError').toast('show');
        }
      });
    });

    $('#addCategoryModal form').on('submit', function(e) {
      e.preventDefault();
      const formData = $(this).serialize();

      $.ajax({
        url: '/add-theme',
        method: 'POST',
        data: formData,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          if (response.success) {
            $('#addCategoryModal').modal('hide');
            loadCategories();
            $('#successMessage').text(response.message);
            $('#toastSuccess').toast('show');
            $('#new-category').val('');
          } else {
            $('#errorMessage').text(response.message);
            $('#toastError').toast('show');
            $('#new-category').val('');
          }
        },
        error: function(xhr, status, error) {
          let errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Kategori eklenirken bir hata oluştu.';
          console.error('Kategori eklerken hata:', errorMessage);
          $('#errorMessage').text(errorMessage);
          $('#toastError').toast('show');
          $('#new-category').val('');
        }
      });
    });
  });
</script>
@endsection

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Görev /</span><span> Listesi Ekle</span>
</h4>

<div class="app-ecommerce">
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header">
          <h4 class="card-title mb-0">Görevler</h4>
        </div>
        <div class="card-body">
          <form id="taskForm" action="{{ url('add-checklist') }}" method="POST">
            @csrf
            <div class="mb-3 col ecommerce-select2-dropdown">
              <label class="form-label mb-1 d-flex justify-content-between align-items-center" for="category-org">
                <span>Tema</span><a href="#" class="fw-medium" data-bs-toggle="modal" data-bs-target="#addCategoryModal">Yeni Tema Ekleyin</a>
              </label>
              <select id="category-org" class="select2 form-select" data-placeholder="Select Category" name="theme">
                <!-- Dinamik kategoriler buraya yüklenecek -->
              </select>
            </div>

            <div id="taskContainer"></div>

            <button id="addTaskButton" type="button" class="btn btn-primary mb-3">Yeni Görev Ekle</button>

            <button type="submit" class="btn btn-success mb-3">Görevleri Kaydet</button>
          </form>

        </div>
      </div>
    </div>
  </div>

  <!-- Add Category Modal -->
  <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addCategoryModalLabel">Yeni Tema Ekle</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form>
            @csrf
            <div class="mb-3">
              <label for="new-category" class="form-label">Tema Adı</label>
              <input type="text" class="form-control" id="new-category" name="theme" required>
            </div>
            <button type="submit" class="btn btn-primary">Yeni Tema Ekle</button>
          </form>
        </div>
      </div>
    </div>
  </div>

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
</div>

@endsection