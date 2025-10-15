@extends('layouts/contentNavbarLayout')

@section('title', 'Server Update')

@section('content')
<div class="container">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('server-bash-save') }}" method="POST" class="mb-3">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Bash Dosya Adı</label>
            <input type="text" name="name" id="name" class="form-control" required placeholder="Komut dosyasının adını girin">
        </div>

        <div class="mb-3">
            <label for="command" class="form-label">Bash Komutu</label>
            <textarea name="command" id="command" class="form-control" rows="5" required></textarea>
        </div>

        <div>
            <button type="submit" id="nextButton" class="btn btn-secondary">İleri</button>
        </div>
    </form>
</div>
@endsection
