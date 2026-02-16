@extends('base')

@section('title', 'Satıcı Başvurusu')

@section('content')
<div class="container py-5" style="max-width: 600px;">
    <h1 class="mb-4">Satıcı Başvurusu</h1>
    <p class="mb-4">Satıcı olmak için aşağıdaki formu doldurun. Admin onayından sonra satıcı paneliniz aktif olacaktır.</p>
    <form method="post" action="{{ route('satici_basvuru') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Başvuru Notu (isteğe bağlı)</label>
            <textarea name="aciklama" class="form-control" rows="4">{{ old('aciklama') }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Başvuruyu Gönder</button>
    </form>
</div>
@endsection
