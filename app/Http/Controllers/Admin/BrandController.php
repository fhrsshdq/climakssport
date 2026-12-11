<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Tampilkan halaman kelola Showcase Brand & Video (seperti di screenshot user)
     */
    public function index()
    {
        $brands = Brand::orderBy('order')->get();
        $totalAllVehicles = Kendaraan::count();

        return view('admin.brand.index', compact('brands', 'totalAllVehicles'));
    }

    /**
     * Diagnostik error upload PHP mentah ($_FILES['...']['error']) sebelum Laravel validate()
     * agar kode error numerik asli dan batas php.ini aktif terlihat jelas.
     */
    private function diagnoseUploadFailure(Request $request, string $field = 'video_file'): ?string
    {
        $rawError = $_FILES[$field]['error'] ?? null;
        $uploadedFile = $request->file($field);

        if ($uploadedFile && !$uploadedFile->isValid()) {
            $rawError = $uploadedFile->getError();
        }

        if ($rawError !== null && (int) $rawError !== UPLOAD_ERR_OK && (int) $rawError !== UPLOAD_ERR_NO_FILE) {
            $code = (int) $rawError;
            $map = [
                UPLOAD_ERR_INI_SIZE   => 'UPLOAD_ERR_INI_SIZE (1): Ukuran file melebihi upload_max_filesize di php.ini.',
                UPLOAD_ERR_FORM_SIZE  => 'UPLOAD_ERR_FORM_SIZE (2): Ukuran file melebihi batas MAX_FILE_SIZE pada form.',
                UPLOAD_ERR_PARTIAL    => 'UPLOAD_ERR_PARTIAL (3): File hanya terunggah sebagian.',
                UPLOAD_ERR_NO_TMP_DIR => 'UPLOAD_ERR_NO_TMP_DIR (6): Folder temporary upload PHP tidak ditemukan.',
                UPLOAD_ERR_CANT_WRITE => 'UPLOAD_ERR_CANT_WRITE (7): Gagal menulis file ke disk temporary.',
                UPLOAD_ERR_EXTENSION  => 'UPLOAD_ERR_EXTENSION (8): Upload dihentikan oleh ekstensi PHP.',
            ];
            $reason = $map[$code] ?? "Kode error upload PHP tidak dikenal ({$code}).";
            $iniPath = php_ini_loaded_file() ?: '(none)';
            $limits = sprintf(
                'upload_max_filesize=%s, post_max_size=%s, memory_limit=%s, php.ini=%s',
                ini_get('upload_max_filesize'),
                ini_get('post_max_size'),
                ini_get('memory_limit'),
                $iniPath
            );

            return "Upload gagal [Error {$code}] — {$reason} Konfigurasi server aktif saat ini: {$limits}. (Jika php.ini baru diubah, restart php artisan serve terlebih dahulu.)";
        }

        // Kasus khusus: payload melebihi post_max_size menyebabkan $_POST & $_FILES kosong total
        $contentLength = (int) ($request->server('CONTENT_LENGTH') ?? 0);
        if ($contentLength > 0 && empty($_POST) && empty($_FILES)) {
            $sizeMb = round($contentLength / 1048576, 2);
            return sprintf(
                'Upload gagal (melebihi post_max_size): Ukuran request %s MB melebihi batas post_max_size server aktif (%s, php.ini: %s). Restart php artisan serve jika php.ini baru saja diperbarui.',
                $sizeMb,
                ini_get('post_max_size'),
                php_ini_loaded_file() ?: '(none)'
            );
        }

        return null;
    }

    /**
     * Perbarui data brand, cover image kartu showcase, dan file/URL video
     */
    public function update(Request $request, Brand $brand)
    {
        if ($diagError = $this->diagnoseUploadFailure($request, 'video_file')) {
            return redirect()->back()->withErrors(['video_file' => $diagError]);
        }
        if ($diagError = $this->diagnoseUploadFailure($request, 'cover_image_file')) {
            return redirect()->back()->withErrors(['cover_image_file' => $diagError]);
        }

        $request->validate([
            'collection_title' => 'nullable|string|max:255',
            'tagline'          => 'nullable|string|max:255',
            'slogan'           => 'nullable|string|max:255',
            'desc'             => 'nullable|string',
            'origin'           => 'nullable|string|max:255',
            'cover_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:12288', // 12 MB
            'cover_image_url'  => 'nullable|string|max:500',
            'video_file'       => 'nullable|file|mimes:mp4,webm,ogg,mov,qt,m4v,jpeg,jpg,png,webp|max:131072', // 128 MB (Video atau Gambar Banner)
            'video_url'        => 'nullable|string|max:500',
            'order'            => 'nullable|integer',
        ]);

        // 1. Handle Upload Video atau Gambar Hero Banner
        if ($request->hasFile('video_file')) {
            $uploadedFile = $request->file('video_file');
            $ext = strtolower($uploadedFile->getClientOriginalExtension());
            $isImage = str_starts_with((string) $uploadedFile->getMimeType(), 'image/')
                || in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true);

            if ($isImage) {
                if ($brand->hero_img && !Str::startsWith($brand->hero_img, ['http://', 'https://', '/']) && Storage::disk('public')->exists($brand->hero_img)) {
                    Storage::disk('public')->delete($brand->hero_img);
                }
                if ($brand->video_path && Storage::disk('public')->exists($brand->video_path)) {
                    Storage::disk('public')->delete($brand->video_path);
                }

                $heroName = $brand->slug . '-hero-' . time() . '.' . $ext;
                $heroPath = $uploadedFile->storeAs('brands/heroes', $heroName, 'public');
                $brand->hero_img = $heroPath;
                $brand->video_path = null;
                $brand->video_url = null;
            } else {
                // Hapus video lama jika ada file di storage
                if ($brand->video_path && Storage::disk('public')->exists($brand->video_path)) {
                    Storage::disk('public')->delete($brand->video_path);
                }

                $videoName = $brand->slug . '-' . time() . '.' . $ext;
                $path = $uploadedFile->storeAs('brands/videos', $videoName, 'public');
                $brand->video_path = $path;
                $brand->video_url = null; // Prioritas file yang diupload
            }
        } elseif ($request->filled('video_url')) {
            $brand->video_url = $request->video_url;
        }

        // 2. Handle Upload Cover Image (Kartu Showcase di Homepage)
        if ($request->hasFile('cover_image_file')) {
            if ($brand->cover_image && !Str::startsWith($brand->cover_image, ['http://', 'https://']) && Storage::disk('public')->exists($brand->cover_image)) {
                Storage::disk('public')->delete($brand->cover_image);
            }

            $imgFile = $request->file('cover_image_file');
            $imgName = $brand->slug . '-cover-' . time() . '.' . $imgFile->getClientOriginalExtension();
            $imgPath = $imgFile->storeAs('brands/covers', $imgName, 'public');
            $brand->cover_image = $imgPath;
        } elseif ($request->filled('cover_image_url')) {
            $brand->cover_image = $request->cover_image_url;
        }

        // 3. Update Text Metadata
        if ($request->filled('collection_title')) {
            $brand->collection_title = $request->collection_title;
        }
        if ($request->has('tagline')) {
            $brand->tagline = $request->tagline;
        }
        if ($request->has('slogan')) {
            $brand->slogan = $request->slogan;
        }
        if ($request->has('desc')) {
            $brand->desc = $request->desc;
        }
        if ($request->has('origin')) {
            $brand->origin = $request->origin;
        }
        if ($request->filled('order')) {
            $brand->order = (int) $request->order;
        }

        $brand->save();

        return redirect()->back()->with('success', "Data Brand, Kartu Showcase & Video untuk {$brand->name} berhasil diperbarui!");
    }

    /**
     * Upload / Ganti file video atau gambar hero banner langsung dari banner garasi brand
     */
    public function uploadVideo(Request $request, Brand $brand)
    {
        if ($diagError = $this->diagnoseUploadFailure($request, 'video_file')) {
            return redirect()->back()->withErrors(['video_file' => $diagError]);
        }

        $request->validate([
            'video_file' => 'nullable|file|mimes:mp4,webm,ogg,mov,qt,m4v,jpeg,jpg,png,webp|max:131072',
            'video_url'  => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('video_file')) {
            $uploadedFile = $request->file('video_file');
            $ext = strtolower($uploadedFile->getClientOriginalExtension());
            $isImage = str_starts_with((string) $uploadedFile->getMimeType(), 'image/')
                || in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true);

            if ($isImage) {
                if ($brand->hero_img && !Str::startsWith($brand->hero_img, ['http://', 'https://', '/']) && Storage::disk('public')->exists($brand->hero_img)) {
                    Storage::disk('public')->delete($brand->hero_img);
                }
                if ($brand->video_path && Storage::disk('public')->exists($brand->video_path)) {
                    Storage::disk('public')->delete($brand->video_path);
                }

                $heroName = $brand->slug . '-hero-' . time() . '.' . $ext;
                $heroPath = $uploadedFile->storeAs('brands/heroes', $heroName, 'public');
                $brand->hero_img = $heroPath;
                $brand->video_path = null;
                $brand->video_url = null;
                $brand->save();

                return redirect()->back()->with('success', "Gambar hero banner {$brand->name} berhasil diunggah!");
            }

            if ($brand->video_path && Storage::disk('public')->exists($brand->video_path)) {
                Storage::disk('public')->delete($brand->video_path);
            }

            $videoName = $brand->slug . '-' . time() . '.' . $ext;
            $path = $uploadedFile->storeAs('brands/videos', $videoName, 'public');
            $brand->video_path = $path;
            $brand->video_url = null;
            $brand->save();

            return redirect()->back()->with('success', "Video showroom {$brand->name} berhasil diunggah!");
        }

        if ($request->filled('video_url')) {
            $brand->video_url = $request->video_url;
            $brand->save();

            return redirect()->back()->with('success', "URL Video showroom {$brand->name} berhasil disimpan!");
        }

        return redirect()->back()->with('error', "Pilih file video/gambar atau masukkan URL video terlebih dahulu.");
    }

    /**
     * Hapus video atau gambar hero banner showroom brand
     */
    public function deleteVideo(Brand $brand)
    {
        $hadVideo = !empty($brand->video_path) || !empty($brand->video_url);

        if ($brand->video_path && Storage::disk('public')->exists($brand->video_path)) {
            Storage::disk('public')->delete($brand->video_path);
        }

        $brand->video_path = null;
        $brand->video_url = null;

        if (!$hadVideo && $brand->hero_img && !Str::startsWith($brand->hero_img, ['http://', 'https://', '/'])) {
            if (Storage::disk('public')->exists($brand->hero_img)) {
                Storage::disk('public')->delete($brand->hero_img);
            }
            $brand->hero_img = null;
        }

        $brand->save();

        return redirect()->back()->with('success', "Banner showroom {$brand->name} berhasil dihapus!");
    }
}
