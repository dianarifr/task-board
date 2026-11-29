@extends('layouts.guest')

@section('title', 'Masuk · Task Board')

@section('content')
    <div class="w-full max-w-md">
        <div class="panel">
            <div class="border-b border-line px-6 py-5">
                <h1 class="text-2xl">Kerja rapi dalam satu board.</h1>
                <p class="mt-2 text-sm text-ink-soft">
                    Catat task, pecah jadi sub task, dan pantau deadline. Masuk dengan akun Google, datamu hanya terlihat olehmu.
                </p>
            </div>

            <div class="px-6 py-6">
                @if ($errors->any())
                    <p class="mb-4 border border-danger px-3 py-2 text-sm text-danger" role="alert">
                        {{ $errors->first() }}
                    </p>
                @endif

                <a href="{{ route('auth.google.redirect') }}" class="btn btn-primary w-full">
                    Lanjut dengan Google
                </a>

                <p class="mt-4 text-xs text-muted">
                    Tanpa password. Nama dan foto diambil dari akun Google. Dengan masuk, kamu menyetujui pemrosesan data akun untuk keperluan login.
                </p>
            </div>
        </div>
    </div>
@endsection