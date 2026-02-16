<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index()
    {
        $bannerlar = Banner::orderBy('sira')->orderBy('id')->paginate(20);
        return view('admin.banner.index', compact('bannerlar'));
    }

    public function create()
    {
        return view('admin.banner.create');
    }

    public function store(Request $request)
    {
        // Dosya yükleme hatası kontrolü
        if ($request->hasFile('resim')) {
            $file = $request->file('resim');
            if (!$file->isValid()) {
                $msg = match ($file->getError()) {
                    UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Dosya boyutu çok büyük. En fazla 20 MB yükleyebilirsiniz.',
                    UPLOAD_ERR_PARTIAL => 'Dosya kısmen yüklendi. Lütfen tekrar deneyin.',
                    UPLOAD_ERR_NO_FILE => 'Dosya seçilmedi.',
                    default => 'Dosya yüklenemedi. Lütfen daha küçük bir resim deneyin (max 20 MB).',
                };
                return back()->withInput()->withErrors(['resim' => $msg]);
            }
        }

        $data = $request->validate([
            'baslik' => 'required|string|max:200',
            'aciklama' => 'nullable|string',
            'buton_metni' => 'nullable|string|max:50',
            'buton_url' => 'nullable|string|max:500',
            'sayfa_turu' => 'required|in:ANA,KATEGORI,URUN',
            'sira' => 'nullable|integer',
            'aktif' => 'boolean',
            'resim' => 'nullable|file|image|mimes:jpeg,jpg,png,gif,webp|max:20480',
        ], [
            'resim.uploaded' => 'Resim yüklenemedi. Dosya boyutu en fazla 20 MB olmalıdır. Lütfen daha küçük bir resim deneyin.',
            'resim.image' => 'Geçerli bir resim dosyası seçin (JPEG, PNG, GIF, WebP).',
        ]);
        $data['aktif'] = $request->has('aktif');
        if ($request->hasFile('resim')) {
            $dir = public_path('images/bannerlar');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('resim');
            $ext = $file->getClientOriginalExtension() ?: 'jpg';
            $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '_' . time() . '.' . $ext;
            if (!$file->move($dir, $name)) {
                return back()->withInput()->withErrors(['resim' => 'Dosya kaydedilemedi. Klasör izinlerini kontrol edin.']);
            }
            $data['resim'] = 'bannerlar/' . $name;
        } else {
            $data['resim'] = '';
        }
        Banner::create($data);
        return redirect()->route('admin.banner.index')->with('success', 'Banner eklendi.');
    }

    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.banner.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);
        // Dosya yükleme hatası kontrolü
        if ($request->hasFile('resim')) {
            $file = $request->file('resim');
            if (!$file->isValid()) {
                $msg = match ($file->getError()) {
                    UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Dosya boyutu çok büyük. En fazla 20 MB yükleyebilirsiniz.',
                    UPLOAD_ERR_PARTIAL => 'Dosya kısmen yüklendi. Lütfen tekrar deneyin.',
                    UPLOAD_ERR_NO_FILE => 'Dosya seçilmedi.',
                    default => 'Dosya yüklenemedi. Lütfen daha küçük bir resim deneyin (max 20 MB).',
                };
                return back()->withInput()->withErrors(['resim' => $msg]);
            }
        }

        $data = $request->validate([
            'baslik' => 'required|string|max:200',
            'aciklama' => 'nullable|string',
            'buton_metni' => 'nullable|string|max:50',
            'buton_url' => 'nullable|string|max:500',
            'sayfa_turu' => 'required|in:ANA,KATEGORI,URUN',
            'sira' => 'nullable|integer',
            'aktif' => 'boolean',
            'resim' => 'nullable|file|image|mimes:jpeg,jpg,png,gif,webp|max:20480',
        ], [
            'resim.uploaded' => 'Resim yüklenemedi. Dosya boyutu en fazla 20 MB olmalıdır.',
            'resim.image' => 'Geçerli bir resim dosyası seçin (JPEG, PNG, GIF, WebP).',
        ]);
        $data['aktif'] = $request->has('aktif');
        if ($request->hasFile('resim')) {
            $dir = public_path('images/bannerlar');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('resim');
            $ext = $file->getClientOriginalExtension() ?: 'jpg';
            $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '_' . time() . '.' . $ext;
            if (!$file->move($dir, $name)) {
                return back()->withInput()->withErrors(['resim' => 'Dosya kaydedilemedi. Klasör izinlerini kontrol edin.']);
            }
            $data['resim'] = 'bannerlar/' . $name;
        } else {
            $data['resim'] = $banner->resim ?? '';
        }
        $banner->update($data);
        return redirect()->route('admin.banner.index')->with('success', 'Banner güncellendi.');
    }

    public function destroy($id)
    {
        Banner::findOrFail($id)->delete();
        return redirect()->route('admin.banner.index')->with('success', 'Banner silindi.');
    }
}
