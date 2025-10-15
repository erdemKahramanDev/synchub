@extends('layouts/contentNavbarLayout')

@section('title', 'Server Command Execution')

@section('page-style')
<link rel="stylesheet" href="{{ asset('assets/css/server-update.css') }}">
@endsection

@section('content')
<div class="container">
    <h2>{{ $command->name }}</h2>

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

    <form id="server-execute-form">
        @csrf
        <div class="mb-3">
            <label for="serverCommand" class="form-label">Bash Komutunu Çalıştır</label>

            <textarea name="command" id="serverCommand" class="form-control terminal-textarea" rows="25" readonly>{{ $command->command }}</textarea>
        </div>

        <div>
            <button type="submit" class="btn btn-success">Komutu Çalıştır</button>
        </div>
    </form>

    <hr>

    <div id="logs-container" class="logs-container">
        <h4>Logs</h4>
        <textarea id="logs" class="form-control" rows="15" readonly style="white-space: pre-line;"></textarea>
    </div>

    <!-- Add the 'Next' button below the logs container -->
    <div class="mt-4">
        <a href="{{ route('update-server') }}" class="btn btn-primary">Next</a>
    </div>
</div>
@endsection

@section('page-script')
<script>
    function updateLogs() {
        $.ajax({
            url: '/fetch-server-logs',
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(data) {
                let logsText = '';
                data.forEach(function(log) {
                    let logClass = '';
                    if (log.type === 'success') {
                        logClass = 'log-success';
                    } else if (log.type === 'error') {
                        logClass = 'log-error'; 
                    } else if (log.type === 'info') {
                        logClass = 'log-info'; 
                    }

                   logsText += `${log.message}\n`;
                });

                const isScrolledToBottom = $('#logs')[0].scrollHeight - $('#logs').scrollTop() === $('#logs')[0].clientHeight;
                $('#logs').html(logsText);

                if (isScrolledToBottom) {
                    $('#logs').scrollTop($('#logs')[0].scrollHeight);
                }
            },
            error: function(error) {
                console.error('Loglar alınırken hata oluştu:', error);
            }
        });
    }

    $(document).ready(function() {
        updateLogs();
        setInterval(updateLogs, 1000);

        $('#server-execute-form').submit(function(e) {
            e.preventDefault();

            let command = $('#serverCommand').val();

            $.ajax({
                url: "{{ route('server-execute') }}",
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    command: command
                },
                success: function(response) {
                    if (response.successMessages) {
                        let successMessages = response.successMessages;
                        let alertSuccess = $('<div>').addClass('alert alert-success').append('<ul>');
                        successMessages.forEach(function(message) {
                            alertSuccess.append('<li>' + message + '</li>');
                        });
                        alertSuccess.append('</ul>');
                        $('.container').prepend(alertSuccess);
                    }

                    if (response.errorMessages) {
                        let errorMessages = response.errorMessages;
                        let alertError = $('<div>').addClass('alert alert-danger').append('<ul>');
                        errorMessages.forEach(function(message) {
                            alertError.append('<li>' + message + '</li>');
                        });
                        alertError.append('</ul>');
                        $('.container').prepend(alertError);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error);
                }
            });
        });
    });
</script>
@endsection
