@if (session('success'))
    <div class="alert alert--success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert--error">{{ session('error') }}</div>
@endif

@if ($errors->any() && ! request()->is('login'))
    <div class="alert alert--error">
        <strong>Periksa kembali isian Anda.</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
