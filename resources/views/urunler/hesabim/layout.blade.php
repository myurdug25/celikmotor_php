@extends('base')

@section('title')
@yield('title', 'Hesabım')
@endsection
@section('body_class', 'hesabim-page-body')

@section('content')
<div class="container hesabim-container py-5">
    <div class="row g-4">
        <div class="col-12 col-lg-4 col-xl-3 mb-4 mb-lg-0">
            <button class="btn btn-outline-dark w-100 d-lg-none hesabim-sidebar-toggle mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#hesabimSidebarCollapse" aria-expanded="false" aria-controls="hesabimSidebarCollapse">
                <i class="fas fa-bars me-2"></i>Hesap Menüsü
                <i class="fas fa-chevron-down ms-2 hesabim-toggle-chevron"></i>
            </button>
            <div class="collapse d-lg-block" id="hesabimSidebarCollapse">
                @include('urunler.hesabim._sidebar')
            </div>
        </div>
        <div class="col-lg-8 col-xl-9">
            <div class="hesabim-content-card">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    {{ e(session('success')) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
                </div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    {{ e(session('error')) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
                </div>
                @endif
                @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
                    {{ e(session('info')) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
                </div>
                @endif
                @if($errors->any())
                <div class="alert alert-danger mb-4">
                    @foreach($errors->all() as $e){{ $e }}@endforeach
                </div>
                @endif
                @yield('hesabim_content')
            </div>
        </div>
    </div>
</div>
@endsection
