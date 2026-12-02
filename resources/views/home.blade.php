@extends('layout.template')

@section('title', 'Roti Wonosari')

@push('styles')
    <link rel="stylesheet" href="/css/home.css">
    {{-- Pastikan Bootstrap Icons sudah terpasang, jika belum aktifkan baris di bawah --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endpush

@section('content')
    {{-- Baris Atas: Alert Selamat Datang & Ikon Notifikasi --}}
    <div class="d-flex justify-content-between align-items-center mb-4 gap-3">
        <div class="alert alert-success mb-0 flex-grow-1">
            Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Kamu berhasil login.
        </div>

        {{-- Komponen Ikon Notifikasi (Dropdown) --}}
        <div class="dropdown">
            <button class="btn btn-light border shadow-sm position-relative p-2 rounded-circle" 
                    type="button" 
                    id="notifDropdown" 
                    data-bs-toggle="dropdown" 
                    data-bs-auto-close="outside" 
                    aria-expanded="false"
                    title="Notifikasi">
                <i class="bi bi-bell fs-5"></i>
                
                {{-- Badge Merah jika ada notifikasi belum dibaca --}}
                @if ($user->unreadNotifications->count() > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $user->unreadNotifications->count() }}
                        <span class="visually-hidden">notifikasi belum dibaca</span>
                    </span>
                @endif
            </button>

            {{-- Isi Tampilan Notifikasi saat Ikon Diklik --}}
            <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0" aria-labelledby="notifDropdown" style="width: 340px; max-height: 400px; overflow-y: auto;">
                
                <div class="p-3 border-bottom bg-white sticky-top d-flex justify-content-between align-items-center">
                    <strong class="mb-0">Notifikasi</strong>
                    @if ($user->unreadNotifications->count())
                        <form action="{{ route('notifikasi.baca') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-link text-decoration-none p-0">
                                Tandai semua dibaca
                            </button>
                        </form>
                    @endif
                </div>

                <ul class="list-group list-group-flush">
                    @forelse ($notifikasi as $n)
                        <li class="list-group-item d-flex flex-column gap-1 {{ $n->read_at ? 'bg-white' : 'bg-light fw-semibold' }}">
                            <span class="small">{{ $n->data['pesan'] }}</span>
                            <small class="text-muted" style="font-size: 0.75rem;">
                                {{ $n->created_at->diffForHumans() }}
                            </small>
                        </li>
                    @empty
                        <li class="list-group-item text-muted text-center py-4 small">
                            Belum ada notifikasi.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    {{-- Konten Utama Halaman Home Kamu di Sini --}}
@endsection