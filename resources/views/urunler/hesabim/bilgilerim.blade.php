@extends('urunler.hesabim.layout')

@section('title', 'Bilgilerim')

@section('hesabim_content')
<div class="hesabim-page-modern">
    <h1 class="hesabim-page-title">Kullanıcı Bilgilerim</h1>
    @php $names = explode(' ', auth()->user()->name ?? '', 2); @endphp

    <div class="hesabim-form-section">
        <form method="post" class="hesabim-form-modern">
            @csrf
            <input type="hidden" name="form_type" value="name">
            <div class="hesabim-form-row">
                <div class="hesabim-form-group">
                    <label class="hesabim-form-label">Ad</label>
                    <input type="text" name="first_name" class="hesabim-form-input" value="{{ e($names[0] ?? '') }}" placeholder="Adınız">
                </div>
                <div class="hesabim-form-group">
                    <label class="hesabim-form-label">Soyad</label>
                    <input type="text" name="last_name" class="hesabim-form-input" value="{{ e($names[1] ?? '') }}" placeholder="Soyadınız">
                </div>
            </div>
            <button type="submit" class="btn-hesabim-kaydet">KAYDET</button>
        </form>
    </div>

    <hr class="hesabim-section-divider">

    <div class="hesabim-form-section">
        <form method="post" class="hesabim-form-modern">
            @csrf
            <input type="hidden" name="form_type" value="telefon">
            <div class="hesabim-form-group">
                <label class="hesabim-form-label">Telefon</label>
                <input type="text" name="telefon" class="hesabim-form-input" value="{{ e($profil->telefon ?? '') }}" placeholder="05XX XXX XX XX">
            </div>
            <button type="submit" class="btn-hesabim-kaydet">KAYDET</button>
        </form>
    </div>
</div>
@endsection
