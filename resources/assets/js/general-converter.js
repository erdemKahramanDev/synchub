$(document).ready(function() {

  const converterType = document.querySelector("#converter")?.getAttribute("data-type");

  $('#exportButton').click(function() {
      $('#ProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#progressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-archive`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response, textStatus, xhr) {
          // Yalnızca HTTP 2xx status kodları başarı olarak kabul edilsin
          if (xhr.status >= 200 && xhr.status < 300) {
            $('#progressBar').css('width', '98%').attr('aria-valuenow', 98);
            $('#progressText').text('98%');

            $('#successMessage').text(response.message);
            var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
            toastSuccess.show();

            setTimeout(function() {
              $('#progressBar').css('width', '100%').attr('aria-valuenow', 100);
              $('#progressText').text('100%');
              clearInterval(simulationInterval);
            }, 1000);
          } else {
            handleError(xhr); // Hata durumu
          }
        },
        error: function(xhr, textStatus, errorThrown) {
          // Hata durumu: 4xx veya 5xx yanıtları durumunda
          handleError(xhr);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#progressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#progressText').text(width + '%');
        }
      }, 100);

      // Hata işleme fonksiyonu
      function handleError(xhr) {
        $('#progressBar').css('width', '0%').attr('aria-valuenow', 0);
        $('#progressText').text('0%');

        var errorMessage = 'Bir hata oluştu!';
        try {
          var response = JSON.parse(xhr.responseText);
          if (response.error) {
            errorMessage = response.error;
          }
          if (response.details) {
            var details = response.details;
            var maxLength = 250;
            if (details.length > maxLength) {
              details = details.substring(0, maxLength) + '...';
            }
            errorMessage += ' - ' + details;
          }
        } catch (e) {}
        $('#errorMessage').text(errorMessage);
        var toastError = new bootstrap.Toast($('#toastError')[0]);
        toastError.show();

        clearInterval(simulationInterval);
      }
    });


    $('#exportUsersButton').click(function() {
      $('#userProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#userProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-users`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#userProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#userProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#userProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#userProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          // Reset progress bar to 0% on error
          $('#userProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#userProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#userProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#userProgressText').text(width + '%');
        }
      }, 100);
    });


    $('#exportAuthorsButton').click(function() {
      $('#authorsProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#authorsProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-authors`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#authorsProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#authorsProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#authorsProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#authorsProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          // Reset progress bar to 0% on error
          $('#authorsProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#authorsProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#authorsProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#authorsProgressText').text(width + '%');
        }
      }, 100);
    });

    $('#exportCommentsButton').click(function() {
      $('#commentsProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#commentsProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-comments`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#commentsProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#commentsProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#commentsProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#commentsProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          // Reset progress bar to 0% on error
          $('#commentsProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#commentsProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#commentsProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#commentsProgressText').text(width + '%');
        }
      }, 100);
    });

    $('#exportCategorieablesButton').click(function() {
      $('#categorieablesProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#categorieablesProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-categorieables`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#categorieablesProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#categorieablesProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#categorieablesProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#categorieablesProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          $('#categorieablesProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#categorieablesProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#categorieablesProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#categorieablesProgressText').text(width + '%');
        }
      }, 100);
    });

    $('#exportCategoriesButton').click(function() {
      $('#categoriesProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#categoriesProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-categories`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#categoriesProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#categoriesProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#categoriesProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#categoriesProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          // Reset progress bar to 0% on error
          $('#categoriesProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#categoriesProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#categoriesProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#categoriesProgressText').text(width + '%');
        }
      }, 100);
    });

    $('#exportTagsButton').click(function() {
      $('#tagsProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#tagsProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-tags`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#tagsProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#tagsProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#tagsProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#tagsProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          // Reset progress bar to 0% on error
          $('#tagsProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#tagsProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#tagsProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#tagsProgressText').text(width + '%');
        }
      }, 100);
    });


    $('#exportPostTagsButton').click(function() {
      $('#PostTagsProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#PostTagsProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-PostTag`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#PostTagsProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#PostTagsProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#PostTagsProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#PostTagsProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          // Reset progress bar to 0% on error
          $('#PostTagsProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#PostTagsProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#PostTagsProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#PostTagsProgressText').text(width + '%');
        }
      }, 100);
    });

    $('#GalleryButton').click(function() {
      $('#GalleryProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#GalleryProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-gallery`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#GalleryProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#GalleryProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#GalleryProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#GalleryProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          // Reset progress bar to 0% on error
          $('#GalleryProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#GalleryProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#GalleryProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#GalleryProgressText').text(width + '%');
        }
      }, 100);
    });

    $('#VideoButton').click(function() {
      $('#VideoProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#VideoProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-video`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#VideoProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#VideoProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#VideoProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#VideoProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          // Reset progress bar to 0% on error
          $('#VideoProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#VideoProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#VideoProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#VideoProgressText').text(width + '%');
        }
      }, 100);
    });

    $('#ReportageButton').click(function() {
      $('#ReportageProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#ReportageProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-reportage`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#ReportageProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#ReportageProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#ReportageProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#ReportageProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          // Reset progress bar to 0% on error
          $('#ReportageProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#ReportageProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#ReportageProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#ReportageProgressText').text(width + '%');
        }
      }, 100);
    });

    $('#DeceaseButton').click(function() {
      $('#DeceaseProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#DeceaseProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-decease`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#DeceaseProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#DeceaseProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#DeceaseProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#DeceaseProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          // Reset progress bar to 0% on error
          $('#DeceaseProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#DeceaseProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#DeceaseProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#DeceaseProgressText').text(width + '%');
        }
      }, 100);
    });


    $('#PostButton').click(function() {
      $('#PostProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#PostProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-post`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#PostProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#PostProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#PostProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#PostProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          // Reset progress bar to 0% on error
          $('#PostProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#PostProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#PostProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#PostProgressText').text(width + '%');
        }
      }, 100);
    });

    $('#NewsPostButton').click(function() {
      $('#NewsPostProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#NewsPostProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-newspost`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#NewsPostProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#NewsPostProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#NewsPostProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#NewsPostProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          // Reset progress bar to 0% on error
          $('#NewsPostProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#NewsPostProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#NewsPostProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#NewsPostProgressText').text(width + '%');
        }
      }, 100);
    });


    $('#exportArticlesButton').click(function() {
      $('#articlesProgressBar').css('width', '0%').attr('aria-valuenow', 0);
      $('#articlesProgressText').text('0%');

      $.ajax({
        url: `/${converterType}-insert-articles`,
        method: 'POST',
        data: {
          _token: token,
        },
        success: function(response) {
          $('#articlesProgressBar').css('width', '98%').attr('aria-valuenow', 98);
          $('#articlesProgressText').text('98%');

          $('#successMessage').text(response.message);
          var toastSuccess = new bootstrap.Toast($('#toastSuccess')[0]);
          toastSuccess.show();

          setTimeout(function() {
            $('#articlesProgressBar').css('width', '100%').attr('aria-valuenow', 100);
            $('#articlesProgressText').text('100%');
            clearInterval(simulationInterval);
          }, 1000);
        },
        error: function(xhr) {
          $('#articlesProgressBar').css('width', '0%').attr('aria-valuenow', 0);
          $('#articlesProgressText').text('0%');

          var errorMessage = 'Bir hata oluştu!';
          try {
            var response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {}
          $('#errorMessage').text(errorMessage);
          var toastError = new bootstrap.Toast($('#toastError')[0]);
          toastError.show();

          clearInterval(simulationInterval);
        }
      });

      var width = 0;
      var simulationInterval = setInterval(function() {
        if (width >= 98) {
          clearInterval(simulationInterval);
        } else {
          width++;
          $('#articlesProgressBar').css('width', width + '%').attr('aria-valuenow', width);
          $('#articlesProgressText').text(width + '%');
        }
      }, 100);
    });

  });
