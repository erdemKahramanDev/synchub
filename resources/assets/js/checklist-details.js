$(function() {
    var dt_basic_table = $('#myTable');

    if ($.fn.dataTable.isDataTable(dt_basic_table)) {
      dt_basic_table.DataTable().clear().destroy();
    }

    dt_basic_table.DataTable({
      ajax: {
        url: '/get-checklist',
        method: 'GET',
        dataSrc: ''
      },
      columns: [{
          data: null
        }, // Checkbox
        {
          data: 'id'
        }, // Placeholder for future data
        {
          data: 'id'
        }, // ID
        {
          data: 'theme'
        }, // Theme
        {
          data: 'title'
        }, // Title
        {
          data: 'user_id'
        }, // User ID
        {
          data: 'created_at'
        }, // Created At
        {
          data: 'status'
        }, // Status
        {
          data: null
        } // Actions
      ],
      columnDefs: [{
          // For Responsive
          className: 'control',
          orderable: false,
          searchable: false,
          responsivePriority: 2,
          targets: 0,
          render: function(data, type, full, meta) {
            return '';
          }
        },
        {
          // For Checkboxes
          targets: 1,
          orderable: false,
          searchable: false,
          responsivePriority: 3,
          checkboxes: true,
          render: function() {
            return '<input type="checkbox" class="dt-checkboxes form-check-input">';
          },
          checkboxes: {
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        {
          targets: 5,
          responsivePriority: 4,
          render: function(data, type, full, meta) {
            var $user_img = full['avatar'], // User avatar
              $name = full['user_full_name'], // User's full name
              $post = full['department']; // User's department

            // Avatar image handling
            var $output;
            if ($user_img) {
              $output =
                '<img src="' + assetsPath + 'img/avatars/' + $user_img + '" alt="Avatar" class="rounded-circle">';
            } else {
              var stateNum = Math.floor(Math.random() * 6);
              var states = ['success', 'danger', 'warning', 'info', 'dark', 'primary', 'secondary'];
              var $state = states[stateNum],
                $initials = $name.match(/\b\w/g) || []; // Initials from name
              $initials = (($initials.shift() || '') + ($initials.pop() || '')).toUpperCase();
              $output = '<span class="avatar-initial rounded-circle bg-label-' + $state + '">' + $initials + '</span>';
            }

            var $row_output =
              '<div class="d-flex justify-content-start align-items-center user-name">' +
              '<div class="avatar-wrapper">' +
              '<div class="avatar me-2">' +
              $output +
              '</div>' +
              '</div>' +
              '<div class="d-flex flex-column">' +
              '<span class="emp_name text-truncate">' +
              $name + // User's full name
              '</span>' +
              '<small class="emp_post text-truncate text-muted">' +
              $post + // User's department
              '</small>' +
              '</div>' +
              '</div>';
            return $row_output; // Row output
          }
        },
        {
          targets: 7,
          render: function(data) {
            var statusMap = {
              1: {
                title: 'Aktif',
                class: 'bg-label-success'
              },
              0: {
                title: 'Pasif',
                class: 'bg-label-danger'
              },
            };
            return statusMap[data] ? '<span class="badge ' + statusMap[data].class + '">' + statusMap[data].title + '</span>' : data;
          }
        },
        {
          targets: 8,
          render: function(data, type, full) {
            return (
              '<div class="d-inline-block">' +
              '<a href="javascript:;" class="btn btn-sm btn-icon text-success confirm-action" data-id="' + full.id + '" title="Confirm Action"><i class="bx bx-check"></i></a>' +
              '<a href="javascript:;" class="btn btn-sm btn-icon text-danger delete-record" data-id="' + full.id + '" title="Delete"><i class="bx bx-trash"></i></a>' +
              '</div>'
            );
          }
        }
      ],
      order: [
        [2, 'desc']
      ],
      dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100],
      buttons: [{
        extend: 'collection',
        className: 'btn btn-label-primary dropdown-toggle me-2',
        text: '<i class="bx bx-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
        buttons: [{
            extend: 'print',
            text: '<i class="bx bx-printer me-1"></i> Print',
            className: 'dropdown-item',
            exportOptions: {
              columns: ':visible'
            }
          },
          {
            extend: 'csv',
            text: '<i class="bx bx-file me-1"></i> CSV',
            className: 'dropdown-item',
            exportOptions: {
              columns: ':visible'
            }
          },
          {
            extend: 'excel',
            text: '<i class="bx bxs-file-export me-1"></i> Excel',
            className: 'dropdown-item',
            exportOptions: {
              columns: ':visible'
            }
          },
          {
            extend: 'pdf',
            text: '<i class="bx bxs-file-pdf me-1"></i> PDF',
            className: 'dropdown-item',
            exportOptions: {
              columns: ':visible'
            }
          },
          {
            extend: 'copy',
            text: '<i class="bx bx-copy me-1"></i> Copy',
            className: 'dropdown-item',
            exportOptions: {
              columns: ':visible'
            }
          }
        ]
      }],
      responsive: true
    });

    function showToast(message, type) {
      $('#successMessage').text(message); // Set the message text
      $('#toastSuccess').removeClass('bg-success bg-danger').addClass(type === 'success' ? 'bg-success' : 'bg-danger'); // Change toast background color based on type
      var toast = new bootstrap.Toast($('#toastSuccess')[0]); // Create a new Bootstrap toast instance
      toast.show(); // Show the toast
    }

    let deleteRecordId; // Variable to store the ID of the record to delete

    $('#myTable').on('click', '.delete-record', function() {
      deleteRecordId = $(this).data('id'); // Get the ID of the record
      // Show the confirmation modal
      $('#deleteConfirmModal').modal('show');
    });

    // Handle the confirmation button click
    $('#confirmDeleteBtn').on('click', function() {
      $.ajax({
        url: '/delete-checklist-' + deleteRecordId, // Adjust this URL based on your route
        method: 'DELETE',
        data: {
          _token: $('meta[name="csrf-token"]').attr('content') // Include CSRF token for security
        },
        success: function(response) {
          if (response.success) {
            dt_basic_table.DataTable().ajax.reload(); // Reload the table data
            showToast('Kayıt başarıyla silindi.', 'success'); // Show success toast
          } else {
            showToast('Kayıt silinirken hata oluştu: ' + response.message, 'error'); // Show error toast
          }
        },
        error: function(xhr) {
          // Check if the response has a message
          var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
            xhr.responseJSON.message :
            'Kayıt silinirken hata oluştu.'; // Default message
          showToast(errorMessage, 'error'); // Show error toast
        }
      });
      $('#deleteConfirmModal').modal('hide'); // Hide the modal after the delete operation
    });


    $(document).on('click', '.confirm-action', function() {
      var rowData = dt_basic_table.DataTable().row($(this).closest('tr')).data();
      var checklistId = rowData.id; // 'id' assumed to be the unique identifier
      var currentStatus = rowData.status; // Assuming 'status' holds the current state (1 for active, 0 for passive)

      var actionUrl = currentStatus ? '/deactivate-checklist-' + checklistId : '/activate-checklist-' + checklistId;
      var actionType = currentStatus ? 'POST' : 'POST'; // Assuming both actions are POST

      $.ajax({
        url: actionUrl,
        method: actionType,
        data: {
          _token: $('meta[name="csrf-token"]').attr('content') // Include CSRF token for security
        },
        success: function(response) {
          var message, toastClass;
          if (response.success) {
            message = currentStatus ? 'Kayıt pasif hale getirildi.' : 'Kayıt aktif hale getirildi.';
            toastClass = currentStatus ? 'bg-warning' : 'bg-success'; // Use bg-warning for passive, bg-success for active
            $('#successMessage').text(message); // Display success message
          } else {
            $('#errorMessage').text('Kayıt güncellenirken hata oluştu: ' + response.message); // Display error message
            toastClass = 'bg-danger'; // Use bg-danger for errors
          }

          var toast = new bootstrap.Toast(document.getElementById('toastSuccess'));
          $('#toastSuccess').removeClass('bg-success bg-warning bg-danger').addClass(toastClass); // Set toast class dynamically
          toast.show(); // Show success toast
          dt_basic_table.DataTable().ajax.reload(); // Reload the table data
        },
        error: function(xhr) {
          $('#errorMessage').text('Kayıt güncellenirken hata oluştu: ' + xhr.responseText); // Display error message
          var toast = new bootstrap.Toast(document.getElementById('toastError'));
          $('#toastError').removeClass('bg-success bg-warning bg-danger').addClass('bg-danger'); // Set error toast class
          toast.show(); // Show error toast
        }
      });
    });

    $('div.head-label').html('<h5 class="card-title mb-0"></h5>');
  });