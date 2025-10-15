@extends('layouts/contentNavbarLayout')

@section('title', 'Update Server')

@section('page-style')
<link rel="stylesheet" href="{{ asset('assets/css/server-update.css') }}">
@endsection

@section('content')
<div class="container">
    <h2>Sunucu Bilgileri</h2>

    @if(session('successMessages'))
    <div class="alert alert-success">
        <ul>
            @foreach(session('successMessages') as $message)
            <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session('errorMessages'))
    <div class="alert alert-danger">
        <ul>
            @foreach(session('errorMessages') as $message)
            <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session('commandOutput'))
    <div class="alert alert-info">
        <h5>Komut Çıktısı:</h5>
        <pre>{{ session('commandOutput') }}</pre> <!-- Komut çıktısını burada gösterin -->
    </div>
    @endif

    <!-- Arama Formu -->
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="search" value="{{ old('search', $searchTerm) }}" placeholder="IP adresi veya isimle ara...">
    </div>

    <!-- Server IP Listesi -->
    <div id="server-ips-container">
        <div class="row">
            @foreach($serverIps as $serverIp)
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">IP: {{ $serverIp->ip_address }}</h5>
                        <p class="card-text">Name: {{ $serverIp->name }}</p>
                        <div class="d-flex justify-content-end mt-3">
                            <a href="{{ route('server-ip-update', ['id' => $serverIp->id]) }}" class="btn btn-primary">Güncelle</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Logs -->
    <div id="logs-container" class="logs-container">
        <h4>Logs</h4>
        <textarea id="logs" class="form-control" rows="15" readonly style="white-space: pre-line;"></textarea>
    </div>
</div>
@endsection

@section('page-script')
<script>
    $('#search').on('input', function() {
        let searchTerm = $(this).val();

        // AJAX isteği gönder
        $.ajax({
            url: "{{ route('update-server') }}",
            type: 'GET',
            data: {
                search: searchTerm
            },
            success: function(response) {
                // Server IP'leri yeniden yükle
                $('#server-ips-container').html($(response).find('#server-ips-container').html());
            },
            error: function(xhr, status, error) {
                console.error('Arama sırasında bir hata oluştu:', error);
            }
        });
    });

    // Anlık log güncellenmesi
    function updateLogs(log) {
        const logArea = document.getElementById('logs');
        logArea.value += '\n' + log;
        logArea.scrollTop = logArea.scrollHeight; // Son logu görünür yapmak için
    }

    // AJAX ile log'ları almak
    function fetchLogs() {
        $.ajax({
            url: "{{ url('get-logs-update') }}",  // Laravel route: get-logs-update
            type: 'GET',
            success: function(data) {
                data.logs.forEach(function(log) {
                    updateLogs(log.message); // Yeni log mesajı ekle
                });
            },
            error: function(xhr, status, error) {
                console.error('Log alırken bir hata oluştu:', error);
            }
        });
    }

    // 2 saniyede bir logları yenile
    setInterval(fetchLogs, 2000);
</script>
@endsection
