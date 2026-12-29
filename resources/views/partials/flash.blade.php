@if (session('sukses'))
    <div class="alert alert-sukses" role="status">{{ session('sukses') }}</div>
@endif
@if (session('gagal'))
    <div class="alert alert-gagal" role="alert">{{ session('gagal') }}</div>
@endif
