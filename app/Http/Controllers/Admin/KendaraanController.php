<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\KategoriKendaraan;
use App\Support\SupercarCatalog;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\File\UploadedFile as SymfonyUploadedFile;

class KendaraanController extends Controller
{
    public function index(Request $request)
    {
        $query = Kendaraan::with('kategori');

        $activeBrand = $request->filled('brand') && $request->brand !== 'all' ? trim($request->brand) : null;

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")
                  ->orWhere('brand', 'LIKE', "%{$s}%")
                  ->orWhere('model', 'LIKE', "%{$s}%");
            });
        }

        if ($activeBrand) {
            $query->where('brand', 'LIKE', '%' . $activeBrand . '%');
            }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('kategori_kendaraan_id', $request->category);
            }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', 'LIKE', '%' . $request->status . '%');
            }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'oldest':
                    $query->oldest();
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'year_high':
                    $query->orderBy('year', 'desc');
                    break;
                case 'latest':
                    $query->latest();
                    break;
                default:
                    $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
                    break;
            }
        } else {
            $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
        }

        $kendaraans = $query->paginate(12)->withQueryString();
        $kategoriList = KategoriKendaraan::all();
        $brandList = Kendaraan::select('brand')->distinct()->whereNotNull('brand')->pluck('brand');

        // Brand catalog definitions with metadata and presets
        $brandDefinitions = [
            'Mercedes-Benz' => [
                'name' => 'Mercedes-Benz',
                'badge' => 'AMG & Maybach',
                'slug' => 'mercedes-benz',
                'color' => '#ffffff',
                'bg_gradient' => 'linear-gradient(135deg, #18181b 0%, #09090b 100%)',
                'accent' => '#e30613',
                'icon' => 'bi-star-fill',
                'logo' => 'mercedes-benz.svg',
                'origin' => 'Affalterbach & Stuttgart, Jerman 🇩🇪',
                'models' => ['Mercedes-AMG ONE', 'Mercedes-AMG GT Black Series', 'Mercedes-AMG G 63 (G-Wagon)', 'Mercedes-Maybach S 680', 'Mercedes-AMG SL 63 Roadster', 'Mercedes-EQS 53 4MATIC+'],
            ],
            'Porsche' => [
                'name' => 'Porsche',
                'badge' => 'GT Motorsport',
                'slug' => 'porsche',
                'color' => '#ef4444',
                'bg_gradient' => 'linear-gradient(135deg, #271212 0%, #0e0505 100%)',
                'accent' => '#ef4444',
                'icon' => 'bi-shield-shaded',
                'logo' => 'porsche.svg',
                'origin' => 'Stuttgart-Zuffenhausen, Jerman 🇩🇪',
                'models' => ['Porsche 911 GT3 RS (992)', 'Porsche Taycan Turbo GT', 'Porsche 911 Turbo S Cabriolet', 'Porsche Cayenne Turbo GT', 'Porsche 718 Cayman GT4 RS'],
            ],
            'Ferrari' => [
                'name' => 'Ferrari',
                'badge' => 'Cavallino Rampante',
                'slug' => 'ferrari',
                'color' => '#dc2626',
                'bg_gradient' => 'linear-gradient(135deg, #2a0b0b 0%, #110303 100%)',
                'accent' => '#dc2626',
                'icon' => 'bi-fire',
                'logo' => 'ferrari.svg',
                'origin' => 'Maranello, Italia 🇮🇹',
                'models' => ['Ferrari SF90 XX Stradale', 'Ferrari 296 GTB Assetto Fiorano', 'Ferrari Purosangue V12', 'Ferrari Daytona SP3', 'Ferrari Roma Spider'],
            ],
            'Lamborghini' => [
                'name' => 'Lamborghini',
                'badge' => 'Sant\'Agata Bulls',
                'slug' => 'lamborghini',
                'color' => '#eab308',
                'bg_gradient' => 'linear-gradient(135deg, #2a1f06 0%, #110c01 100%)',
                'accent' => '#eab308',
                'icon' => 'bi-lightning-charge-fill',
                'logo' => 'lamborghini.svg',
                'origin' => 'Sant\'Agata Bolognese, Italia 🇮🇹',
                'models' => ['Lamborghini Revuelto V12 HPEV', 'Lamborghini Aventador SVJ Roadster', 'Lamborghini Huracán Tecnica', 'Lamborghini Urus Performante'],
            ],
            'McLaren' => [
                'name' => 'McLaren',
                'badge' => 'Carbon Monocell',
                'slug' => 'mclaren',
                'color' => '#f97316',
                'bg_gradient' => 'linear-gradient(135deg, #2b1405 0%, #100600 100%)',
                'accent' => '#f97316',
                'icon' => 'bi-speedometer2',
                'logo' => 'mclaren-icon.svg',
                'origin' => 'Woking, Surrey, Inggris 🇬🇧',
                'models' => ['McLaren 750S Spider', 'McLaren 765LT Coupe', 'McLaren Artura Spider', 'McLaren Speedtail', 'McLaren Senna Hypercar'],
            ],
            'BMW' => [
                'name' => 'BMW',
                'badge' => 'M Motorsport',
                'slug' => 'bmw',
                'color' => '#3b82f6',
                'bg_gradient' => 'linear-gradient(135deg, #0b1a30 0%, #030812 100%)',
                'accent' => '#3b82f6',
                'icon' => 'bi-circle-half',
                'logo' => 'bmw.svg',
                'origin' => 'Munich, Bavaria, Jerman 🇩🇪',
                'models' => ['BMW M4 CSL Lightweight', 'BMW M3 CS Sedan', 'BMW M8 Competition Gran Coupe', 'BMW XM Label Red 748 HP'],
            ],
        ];

        // Total mobil & hitung per brand
        $totalAllVehicles = Kendaraan::count();
        $brandCounts = [];
        foreach ($brandDefinitions as $bKey => $bData) {
            $brandCounts[$bKey] = Kendaraan::where('brand', 'LIKE', '%' . $bKey . '%')->count();
            }

        return view('admin.kendaraan.index', compact(
            'kendaraans',
            'kategoriList',
            'brandList',
            'activeBrand',
            'brandDefinitions',
            'brandCounts',
            'totalAllVehicles'
        ));
        }

    public function create(Request $request)
    {
        $kategoriList = KategoriKendaraan::all();
        $selectedBrand = $request->query('brand');
        $supercarPresets = SupercarCatalog::all();
        $presetCategories = SupercarCatalog::categories();
        return view('admin.kendaraan.create', compact('kategoriList', 'selectedBrand', 'supercarPresets', 'presetCategories'));
    }

    public function store(Request $request)
    {
        // 0. Auto-create or resolve category if new category input is provided
        if ($request->filled('kategori_baru')) {
            $katName = trim($request->kategori_baru);
            $kategori = KategoriKendaraan::whereRaw('LOWER(name) = ?', [strtolower($katName)])->first();
            if (!$kategori) {
                $kategori = KategoriKendaraan::create([
                    'name' => ucwords(strtolower($katName)),
                    'description' => 'Kategori supercar ' . ucwords(strtolower($katName)) . ' di Climax Sport Showroom',
                ]);
                }
            $request->merge(['kategori_kendaraan_id' => $kategori->id]);
            }

        // 0.5. Inspect & sanitize gallery_files before validation (prevent empty slots or cryptic PHP upload errors)
        if ($uploadErrorResponse = $this->sanitizeAndValidateGalleryUpload($request)) {
            return $uploadErrorResponse;
        }

        $storeRules = [
            'kategori_kendaraan_id' => 'required|exists:kategori_kendaraans,id',
            'name'                  => 'required|string|max:255',
            'brand'                 => 'required|string|max:255',
            'model'                 => 'required|string|max:255',
            'year'                  => 'required|integer|digits:4',
            'price'                 => 'required|numeric|min:0',
            'description'           => 'nullable|string',
            'image'                 => 'nullable|file|mimes:jpeg,png,jpg,webp,avif,jfif,gif|max:10240',
            'image_url_input'       => 'nullable|string',
            'power'                 => 'nullable|string|max:100',
            'torque'                => 'nullable|string|max:100',
            'acceleration'          => 'nullable|string|max:100',
            'top_speed'             => 'nullable|string|max:100',
            'engine'                => 'nullable|string|max:255',
            'transmission'          => 'nullable|string|max:255',
            'drive_type'            => 'nullable|string|max:255',
            'fuel_type'             => 'nullable|string|max:255',
            'body_type'             => 'nullable|string|max:100',
            'key_features'          => 'nullable|string',
            'status'                => 'nullable|string|max:100',
            'exterior_color'        => 'nullable|string|max:255',
            'interior_color'        => 'nullable|string|max:255',
            'limited_to'            => 'nullable|string|max:255',
            'car_id_code'           => 'nullable|string|max:100',
            'specs_origin'          => 'nullable|string|max:100',
            'warranty'              => 'nullable|string|max:255',
            'kilometer'             => 'nullable|string|max:100',
            'gallery_urls'          => 'nullable|string',
            'gallery_base64'        => 'nullable|array',
            'gallery_base64.*'      => 'nullable|string',
        ];
        if ($request->files->has('gallery_files')) {
            $storeRules['gallery_files'] = 'nullable|array';
            $storeRules['gallery_files.*'] = 'nullable|file|mimes:jpeg,png,jpg,webp,avif,jfif,gif|max:10240';
        }

        $validated = $request->validate($storeRules, [
            'image.max'             => 'Ukuran foto utama maksimal 10 MB.',
            'gallery_files.array'   => 'Format upload galeri foto tidak valid.',
            'gallery_files.*.file'  => 'Setiap file galeri yang diunggah harus berupa file valid.',
            'gallery_files.*.mimes' => 'Format foto galeri harus berupa JPG, JPEG, PNG, WEBP, AVIF, JFIF, atau GIF.',
            'gallery_files.*.max'   => 'Ukuran setiap foto galeri maksimal 10 MB.',
        ]);

        // 1. Process Gallery Photos (Native uploaded files, or Base64 fallback if PHP upload_tmp_dir failed)
        $gallery = [];
        $storedNewPaths = [];
        $uploadedFiles = array_values(array_filter(
            (array) $request->file('gallery_files', []),
            fn ($f) => $f instanceof SymfonyUploadedFile && $f->isValid()
        ));
        foreach ($uploadedFiles as $file) {
            $storedPath = $file->store('kendaraan/gallery', 'public');
            $storedNewPaths[] = $storedPath;
            $gallery[] = '/storage/' . $storedPath;
        }
        if (empty($storedNewPaths) && is_array($request->input('gallery_base64'))) {
            foreach ($this->storeBase64GalleryImages($request->input('gallery_base64')) as $storedPath) {
                $storedNewPaths[] = $storedPath;
                $gallery[] = '/storage/' . $storedPath;
            }
        }
        if (!empty($request->gallery_urls)) {
            $lines = preg_split('/\r\n|\r|\n/', $request->gallery_urls);
            foreach ($lines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    $gallery[] = $line;
                }
            }
        }

        // 2. Process Main Thumbnail Image (Prioritize uploaded files over preset/URL inputs)
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $directPath = $request->file('image')->store('kendaraan', 'public');
            $validated['image'] = $directPath;
            array_unshift($gallery, '/storage/' . $directPath);
        } elseif (!empty($storedNewPaths[0])) {
            $validated['image'] = $storedNewPaths[0];
        } elseif ($request->filled('image_url_input')) {
            $validated['image'] = $this->normalizeImageValue(trim($request->image_url_input));
        } elseif (!empty($gallery[0])) {
            $validated['image'] = $this->normalizeImageValue($gallery[0]);
        }

        // 3. Package luxury specs into features JSON
        $keyFeatures = [];
        if ($request->filled('key_features')) {
            $lines = preg_split('/\r\n|\r|\n/', (string)$request->key_features);
            foreach ($lines as $line) {
                $clean = trim(ltrim(trim($line), "-•* \t"));
                if (!empty($clean)) {
                    $keyFeatures[] = $clean;
                    }
                }
            }

        $features = [
            'body_type'      => $request->body_type,
            'exterior_color' => $request->exterior_color,
            'interior_color' => $request->interior_color,
            'limited_to'     => $request->limited_to,
            'car_id_code'    => $request->car_id_code,
            'specs_origin'   => $request->specs_origin ?? 'EUROPE SPECS',
            'warranty'       => $request->warranty ?? 'Garansi CBU Resmi',
            'kilometer'      => $request->kilometer ?? '0 KM',
            'key_features'   => array_values(array_unique($keyFeatures)),
            'gallery'        => $this->deduplicateGalleryUrls($gallery),
        ];
        $validated['features'] = $features;

        $validated['sort_order'] = (int) (Kendaraan::max('sort_order') ?? 0) + 1;

        Kendaraan::create($validated);

        $redirectUrl = route('admin.kendaraan.index');
        if ($request->filled('return_brand')) {
            $redirectUrl = route('admin.kendaraan.index', ['brand' => $request->return_brand]);
        } elseif ($request->filled('brand')) {
            $redirectUrl = route('admin.kendaraan.index', ['brand' => $request->brand]);
        }

        return redirect($redirectUrl)->with('success', 'Data Supercar ' . $validated['name'] . ' berhasil ditambahkan!');
        }

    public function edit(Kendaraan $kendaraan)
    {
        $kategoriList = KategoriKendaraan::all();
        return view('admin.kendaraan.edit', compact('kendaraan', 'kategoriList'));
        }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        // 0. Auto-create or resolve category if new category input is provided
        if ($request->filled('kategori_baru')) {
            $katName = trim($request->kategori_baru);
            $kategori = KategoriKendaraan::whereRaw('LOWER(name) = ?', [strtolower($katName)])->first();
            if (!$kategori) {
                $kategori = KategoriKendaraan::create([
                    'name' => ucwords(strtolower($katName)),
                    'description' => 'Kategori supercar ' . ucwords(strtolower($katName)) . ' di Climax Sport Showroom',
                ]);
                }
            $request->merge(['kategori_kendaraan_id' => $kategori->id]);
            }

        // 0.5. Inspect & sanitize gallery_files before validation (prevent empty slots or cryptic PHP upload errors)
        if ($uploadErrorResponse = $this->sanitizeAndValidateGalleryUpload($request)) {
            return $uploadErrorResponse;
        }

        $updateRules = [
            'kategori_kendaraan_id' => 'required|exists:kategori_kendaraans,id',
            'name'                  => 'required|string|max:255',
            'brand'                 => 'required|string|max:255',
            'model'                 => 'required|string|max:255',
            'year'                  => 'required|integer|digits:4',
            'price'                 => 'required|numeric|min:0',
            'description'           => 'nullable|string',
            'image'                 => 'nullable|file|mimes:jpeg,png,jpg,webp,avif,jfif,gif|max:10240',
            'image_url_input'       => 'nullable|string',
            'power'                 => 'nullable|string|max:100',
            'torque'                => 'nullable|string|max:100',
            'acceleration'          => 'nullable|string|max:100',
            'top_speed'             => 'nullable|string|max:100',
            'engine'                => 'nullable|string|max:255',
            'transmission'          => 'nullable|string|max:255',
            'drive_type'            => 'nullable|string|max:255',
            'fuel_type'             => 'nullable|string|max:255',
            'body_type'             => 'nullable|string|max:100',
            'key_features'          => 'nullable|string',
            'status'                => 'nullable|string|max:100',
            'exterior_color'        => 'nullable|string|max:255',
            'interior_color'        => 'nullable|string|max:255',
            'limited_to'            => 'nullable|string|max:255',
            'car_id_code'           => 'nullable|string|max:100',
            'specs_origin'          => 'nullable|string|max:100',
            'warranty'              => 'nullable|string|max:255',
            'kilometer'             => 'nullable|string|max:100',
            'gallery_urls'          => 'nullable|string',
            'gallery_base64'        => 'nullable|array',
            'gallery_base64.*'      => 'nullable|string',
            'existing_gallery'      => 'nullable|array',
            'cover_new_file_index'  => 'nullable|integer|min:0',
        ];
        if ($request->files->has('gallery_files')) {
            $updateRules['gallery_files'] = 'nullable|array';
            $updateRules['gallery_files.*'] = 'nullable|file|mimes:jpeg,png,jpg,webp,avif,jfif,gif|max:10240';
        }

        $validated = $request->validate($updateRules, [
            'image.max'             => 'Ukuran foto utama maksimal 10 MB.',
            'gallery_files.array'   => 'Format upload galeri foto tidak valid.',
            'gallery_files.*.file'  => 'Setiap file galeri yang diunggah harus berupa file valid.',
            'gallery_files.*.mimes' => 'Format foto galeri harus berupa JPG, JPEG, PNG, WEBP, AVIF, JFIF, atau GIF.',
            'gallery_files.*.max'   => 'Ukuran setiap foto galeri maksimal 10 MB.',
        ]);

        // 1. Maintain existing gallery photos that were kept
        $existingGallery = $request->input('existing_gallery', []);
        if (!is_array($existingGallery)) {
            $existingGallery = [];
        }
        $existingGallery = array_values(array_filter(array_map('trim', $existingGallery)));

        // 2. Store newly uploaded gallery photos to storage/app/public/kendaraan/gallery
        //    Fallback otomatis ke gallery_base64[] jika PHP upload_tmp_dir bermasalah di php artisan serve Windows
        $uploadedFiles = array_values(array_filter(
            (array) $request->file('gallery_files', []),
            fn ($f) => $f instanceof SymfonyUploadedFile && $f->isValid()
        ));
        $storedNewItems = [];
        $usedBase64Fallback = false;
        foreach ($uploadedFiles as $idx => $file) {
            $storedPath = $file->store('kendaraan/gallery', 'public');
            $storedNewItems[$idx] = [
                'path' => $storedPath,
                'url'  => '/storage/' . $storedPath,
            ];
        }
        if (empty($storedNewItems) && is_array($request->input('gallery_base64'))) {
            $usedBase64Fallback = true;
            foreach ($this->storeBase64GalleryImages($request->input('gallery_base64')) as $idx => $storedPath) {
                $storedNewItems[$idx] = [
                    'path' => $storedPath,
                    'url'  => '/storage/' . $storedPath,
                ];
            }
        }

        // 2.5. Store direct main thumbnail file if uploaded via `image` input
        $directImagePath = null;
        $directImageUrl = null;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($kendaraan->image && str_starts_with($kendaraan->image, 'kendaraan/') && Storage::disk('public')->exists($kendaraan->image)) {
                Storage::disk('public')->delete($kendaraan->image);
            }
            $directImagePath = $request->file('image')->store('kendaraan', 'public');
            $directImageUrl = '/storage/' . $directImagePath;
        }

        // 3. Collect newly input gallery URLs
        $newUrlGallery = [];
        if (!empty($request->gallery_urls)) {
            $lines = preg_split('/\r\n|\r|\n/', $request->gallery_urls);
            foreach ($lines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    $newUrlGallery[] = $line;
                }
            }
        }

        // 4. Process Main Thumbnail & Gallery Ordering
        // Prioritaskan urutan eksplisit dari frontend (`gallery_order`) agar seluruh posisi
        // (#1 Thumbnail, Foto #2, Foto #3, dst.) persis mengikuti susunan admin di layar.
        $hasNewFileUpload = ($directImagePath !== null) || !empty($storedNewItems);
        $coverNewIdx = $request->filled('cover_new_file_index') ? (int) $request->input('cover_new_file_index') : null;
        $rawGalleryOrder = $request->input('gallery_order');
        $parsedOrder = is_string($rawGalleryOrder) && $rawGalleryOrder !== ''
            ? json_decode($rawGalleryOrder, true)
            : null;

        if (is_array($parsedOrder) && !empty($parsedOrder)) {
            $orderedGallery = [];
            $usedNewIndices = [];
            $base64Cursor = 0;
            $firstNewPath = null;

            if ($directImagePath !== null) {
                $orderedGallery[] = $directImageUrl;
                $validated['image'] = $directImagePath;
            }

            foreach ($parsedOrder as $token) {
                if (!is_string($token)) {
                    continue;
                }

                if (str_starts_with($token, 'new:')) {
                    $idx = $usedBase64Fallback ? $base64Cursor++ : (int) substr($token, 4);
                    if (isset($storedNewItems[$idx]) && !isset($usedNewIndices[$idx])) {
                        if (empty($orderedGallery) && $directImagePath === null) {
                            $firstNewPath = $storedNewItems[$idx]['path'];
                        }
                        $orderedGallery[] = $storedNewItems[$idx]['url'];
                        $usedNewIndices[$idx] = true;
                    }
                } elseif (str_starts_with($token, 'existing:')) {
                    $url = trim(substr($token, 9));
                    if ($url === '') {
                        continue;
                    }
                    if ($hasNewFileUpload && $this->isPresetImageUrl($url)) {
                        continue;
                    }
                    $orderedGallery[] = $url;
                }
            }

            // Safety net: sertakan file baru yang belum tercantum di gallery_order
            foreach ($storedNewItems as $idx => $item) {
                if (!isset($usedNewIndices[$idx])) {
                    if (empty($orderedGallery) && $directImagePath === null) {
                        $firstNewPath = $item['path'];
                    }
                    $orderedGallery[] = $item['url'];
                }
            }

            $gallery = array_merge($orderedGallery, $newUrlGallery);

            if ($directImagePath === null) {
                if ($firstNewPath !== null) {
                    $validated['image'] = $firstNewPath;
                } elseif (!empty($gallery[0])) {
                    $validated['image'] = $this->normalizeImageValue($gallery[0]);
                }
            }

            // Hapus file upload lama dari storage jika sudah tidak dipakai di galeri
            if (
                $hasNewFileUpload
                && $kendaraan->image
                && str_starts_with($kendaraan->image, 'kendaraan/')
                && ($validated['image'] ?? null) !== $kendaraan->image
                && !in_array('/storage/' . $kendaraan->image, $gallery, true)
                && !in_array(asset('storage/' . $kendaraan->image), $gallery, true)
                && Storage::disk('public')->exists($kendaraan->image)
            ) {
                Storage::disk('public')->delete($kendaraan->image);
            }
        } elseif ($hasNewFileUpload) {
            $newGalleryUrls = [];

            if ($directImagePath !== null) {
                $validated['image'] = $directImagePath;
                $newGalleryUrls[] = $directImageUrl;
                foreach ($storedNewItems as $item) {
                    $newGalleryUrls[] = $item['url'];
                }
            } else {
                $primaryIdx = ($coverNewIdx !== null && isset($storedNewItems[$coverNewIdx])) ? $coverNewIdx : 0;
                $validated['image'] = $storedNewItems[$primaryIdx]['path'];
                $newGalleryUrls[] = $storedNewItems[$primaryIdx]['url'];

                foreach ($storedNewItems as $idx => $item) {
                    if ($idx !== $primaryIdx) {
                        $newGalleryUrls[] = $item['url'];
                    }
                }
            }

            // Hapus URL preset lama (/images/cars/... atau unsplash) saat foto baru diunggah
            $keptNonPresetGallery = array_values(array_filter(
                $existingGallery,
                fn (string $url) => !$this->isPresetImageUrl($url)
            ));

            // Hapus file upload lama dari storage jika sudah tidak dipakai di galeri
            if (
                $kendaraan->image
                && str_starts_with($kendaraan->image, 'kendaraan/')
                && $kendaraan->image !== $validated['image']
                && !in_array('/storage/' . $kendaraan->image, $keptNonPresetGallery, true)
                && !in_array(asset('storage/' . $kendaraan->image), $keptNonPresetGallery, true)
                && Storage::disk('public')->exists($kendaraan->image)
            ) {
                Storage::disk('public')->delete($kendaraan->image);
            }

            $gallery = array_merge($newGalleryUrls, $newUrlGallery, $keptNonPresetGallery);
        } else {
            // Tidak ada file baru diunggah: pakai galeri yang dipertahankan + URL baru
            $gallery = array_merge($existingGallery, $newUrlGallery);

            if ($request->filled('image_url_input')) {
                $designated = trim($request->image_url_input);
                $validated['image'] = $this->normalizeImageValue($designated);
                if (!empty($validated['image'])) {
                    $coverGalleryUrl = str_starts_with($validated['image'], 'kendaraan/')
                        ? '/storage/' . $validated['image']
                        : (str_starts_with($validated['image'], 'images/') ? '/' . $validated['image'] : $validated['image']);
                    array_unshift($gallery, $coverGalleryUrl);
                }
            } elseif (!empty($gallery[0])) {
                $validated['image'] = $this->normalizeImageValue($gallery[0]);
            }
        }

        $currentFeatures = is_array($kendaraan->features) ? $kendaraan->features : [];

        $keyFeatures = [];
        if ($request->filled('key_features')) {
            $lines = preg_split('/\r\n|\r|\n/', (string)$request->key_features);
            foreach ($lines as $line) {
                $clean = trim(ltrim(trim($line), "-•* \t"));
                if (!empty($clean)) {
                    $keyFeatures[] = $clean;
                }
            }
        } elseif ($request->has('key_features')) {
            $keyFeatures = [];
        } else {
            $keyFeatures = $kendaraan->key_features ?? [];
        }

        $features = array_merge($currentFeatures, [
            'body_type'      => $request->body_type,
            'exterior_color' => $request->exterior_color,
            'interior_color' => $request->interior_color,
            'limited_to'     => $request->limited_to,
            'car_id_code'    => $request->car_id_code,
            'specs_origin'   => $request->specs_origin ?? 'EUROPE SPECS',
            'warranty'       => $request->warranty ?? 'Garansi CBU Resmi',
            'kilometer'      => $request->kilometer ?? '0 KM',
            'key_features'   => array_values(array_unique($keyFeatures)),
            'gallery'        => $this->deduplicateGalleryUrls($gallery),
        ]);
        $validated['features'] = $features;

        $kendaraan->update($validated);

        $redirectUrl = route('admin.kendaraan.index');
        if ($request->filled('return_brand')) {
            $redirectUrl = route('admin.kendaraan.index', ['brand' => $request->return_brand]);
        } elseif ($request->filled('brand')) {
            $redirectUrl = route('admin.kendaraan.index', ['brand' => $request->brand]);
        }

        return redirect($redirectUrl)->with('success', 'Data Supercar ' . $kendaraan->name . ' berhasil diperbarui!');
        }

    /**
     * AJAX endpoint untuk menukar/menyimpan urutan tampilan mobil (sort_order).
     */
    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'ordered_ids'   => 'required|array|min:1',
            'ordered_ids.*' => 'integer|exists:kendaraans,id',
        ]);

        $orderedIds = array_values(array_unique(array_map('intval', $validated['ordered_ids'])));

        DB::transaction(function () use ($orderedIds) {
            // Pastikan tidak ada sort_order duplikat/0 secara global sebelum penukaran slot
            $hasDuplicatesOrZero = Kendaraan::where('sort_order', '<=', 0)->exists()
                || Kendaraan::select('sort_order')->groupBy('sort_order')->havingRaw('COUNT(*) > 1')->exists();

            if ($hasDuplicatesOrZero) {
                $allIds = Kendaraan::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->pluck('id');
                foreach ($allIds as $pos => $cid) {
                    Kendaraan::where('id', $cid)->update(['sort_order' => $pos + 1]);
                }
            }

            // Ambil slot sort_order milik mobil-mobil yang sedang tampil (urut naik),
            // lalu distribusikan ulang persis mengikuti ordered_ids dari frontend
            $slots = Kendaraan::whereIn('id', $orderedIds)
                ->orderBy('sort_order', 'asc')
                ->orderBy('id', 'asc')
                ->pluck('sort_order')
                ->values();

            foreach ($orderedIds as $idx => $carId) {
                $slotValue = $slots[$idx] ?? ($idx + 1);
                Kendaraan::where('id', $carId)->update(['sort_order' => (int) $slotValue]);
            }
        });

        return response()->json([
            'status'  => 'ok',
            'message' => 'Urutan mobil berhasil diperbarui.',
        ]);
    }

    public function destroy(Kendaraan $kendaraan)
    {
        if ($kendaraan->image && Storage::disk('public')->exists($kendaraan->image)) {
            Storage::disk('public')->delete($kendaraan->image);
            }

        $kendaraan->delete();
        return back()->with('success', 'Data Kendaraan berhasil dihapus!');
        }
    /**
     * Bersihkan slot input gallery_files kosong (UPLOAD_ERR_NO_FILE / null)
     * dan tampilkan pesan diagnostik jelas jika PHP menolak upload.
     */
    private function sanitizeAndValidateGalleryUpload(Request $request)
    {
        $rawFiles = $request->files->get('gallery_files');

        if ($rawFiles === null) {
            return null;
        }

        if ($rawFiles instanceof SymfonyUploadedFile) {
            $rawFiles = [$rawFiles];
        }

        if (!is_array($rawFiles)) {
            $request->files->remove('gallery_files');
            return null;
        }

        $validFiles = [];
        $hadEmptySlots = false;
        $hasBase64Fallback = is_array($request->input('gallery_base64'))
            && count(array_filter($request->input('gallery_base64'), fn ($v) => is_string($v) && str_starts_with($v, 'data:image/'))) > 0;

        foreach ($rawFiles as $idx => $file) {
            if (!$file instanceof SymfonyUploadedFile) {
                $hadEmptySlots = true;
                continue;
            }

            // Abaikan slot kosong (misal input file multiple tanpa file dipilih)
            if ($file->getError() === UPLOAD_ERR_NO_FILE) {
                $hadEmptySlots = true;
                continue;
            }

            if (!$file->isValid()) {
                $errCode = $file->getError();
                $fileName = $file->getClientOriginalName() ?: ("file #" . ($idx + 1));
                $tmpDir = ini_get('upload_tmp_dir') ?: sys_get_temp_dir();

                // Jika gagal karena folder temp PHP (UPLOAD_ERR_NO_TMP_DIR / UPLOAD_ERR_CANT_WRITE)
                // dan browser sudah mengirim fallback gallery_base64[], biarkan fallback memprosesnya!
                if (in_array($errCode, [UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE], true) && $hasBase64Fallback) {
                    Log::warning('PHP upload_tmp_dir error terdeteksi — beralih otomatis ke fallback gallery_base64[]', [
                        'filename'       => $fileName,
                        'error_code'     => $errCode,
                        'upload_tmp_dir' => $tmpDir,
                    ]);
                    $hadEmptySlots = true;
                    continue;
                }

                Log::warning('Kendaraan gallery_files upload error', [
                    'index'               => $idx,
                    'filename'            => $fileName,
                    'error_code'          => $errCode,
                    'error_message'       => $file->getErrorMessage(),
                    'upload_tmp_dir'      => $tmpDir,
                    'upload_max_filesize' => ini_get('upload_max_filesize'),
                    'post_max_size'       => ini_get('post_max_size'),
                ]);

                $friendlyMessage = match ($errCode) {
                    UPLOAD_ERR_INI_SIZE   => "File \"{$fileName}\" melebihi batas upload_max_filesize PHP (saat ini " . ini_get('upload_max_filesize') . "). Naikkan upload_max_filesize di php.ini lalu restart server.",
                    UPLOAD_ERR_FORM_SIZE  => "File \"{$fileName}\" melebihi batas ukuran maksimum form.",
                    UPLOAD_ERR_PARTIAL    => "File \"{$fileName}\" hanya terunggah sebagian. Silakan unggah ulang.",
                    UPLOAD_ERR_NO_TMP_DIR => "Folder temporary upload PHP tidak ditemukan (upload_tmp_dir kosong/tidak valid).",
                    UPLOAD_ERR_CANT_WRITE => "PHP gagal menulis file sementara ke folder temp ({$tmpDir}). Periksa izin tulis folder temp.",
                    UPLOAD_ERR_EXTENSION  => "Upload file \"{$fileName}\" diblokir oleh ekstensi PHP.",
                    default               => "File \"{$fileName}\" gagal diunggah (kode error PHP: {$errCode} - {$file->getErrorMessage()}).",
                };

                return back()
                    ->withErrors(['gallery_files' => $friendlyMessage])
                    ->withInput($request->except(['gallery_files', 'image']));
            }

            $validFiles[] = $file;
        }

        // Hanya ubah $request->files jika ada slot kosong yang perlu dibuang
        if ($hadEmptySlots) {
            if (count($validFiles) === 0) {
                $request->files->remove('gallery_files');
            } else {
                $request->files->set('gallery_files', $validFiles);
            }
        }

        return null;
    }

    /**
     * Deduplikasi daftar URL galeri berdasarkan path kanonis agar foto utama tidak kembar.
     */
    private function deduplicateGalleryUrls(array $urls): array
    {
        $unique = [];
        $seen = [];
        foreach ($urls as $u) {
            if (!is_string($u)) {
                continue;
            }
            $u = trim($u);
            if ($u === '') {
                continue;
            }
            $key = Kendaraan::canonicalMediaKey($u);
            if ($key === '' || isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $unique[] = $u;
        }
        return $unique;
    }

    /**
     * Deteksi apakah URL foto berasal dari gambar preset katalog bawaan (seeder/unsplash).
     */
    private function isPresetImageUrl(string $url): bool
    {
        $lower = strtolower($url);
        return str_contains($lower, '/images/cars/')
            || str_starts_with($lower, 'images/cars/')
            || str_contains($lower, 'images.unsplash.com');
    }

    /**
     * Normalisasi nilai image URL/path/base64 menjadi path bersih yang konsisten di database.
     */
    private function normalizeImageValue(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        if (str_starts_with($value, 'data:image/')) {
            return $this->saveBase64ImageIfNeeded($value);
        }

        // Ubah URL lokal seperti http://127.0.0.1:8000/storage/... atau /storage/... menjadi path relatif storage
        if (preg_match('#(?:https?://[^/]+)?/storage/(.+)$#i', $value, $m)) {
            return ltrim($m[1], '/');
        }

        // Ubah URL lokal seperti http://127.0.0.1:8000/images/... atau /images/... menjadi path relatif public
        if (preg_match('#(?:https?://[^/]+)?/(images/.+)$#i', $value, $m)) {
            return ltrim($m[1], '/');
        }

        return $value;
    }

    /**
     * Simpan array gambar data-URI (data:image/...;base64,...) ke storage/app/public/kendaraan/gallery
     * sebagai fallback aman saat PHP upload_tmp_dir tidak tersedia di server lokal.
     */
    private function storeBase64GalleryImages(array $base64Items): array
    {
        $allowedExtMap = [
            'jpeg' => 'jpg',
            'jpg'  => 'jpg',
            'png'  => 'png',
            'webp' => 'webp',
            'avif' => 'avif',
            'gif'  => 'gif',
            'jfif' => 'jpg',
        ];

        $storedPaths = [];
        foreach ($base64Items as $dataUri) {
            if (!is_string($dataUri) || !str_starts_with($dataUri, 'data:image/')) {
                continue;
            }
            if (!preg_match('/^data:image\/([a-zA-Z0-9.+-]+);base64,(.+)$/s', $dataUri, $matches)) {
                continue;
            }

            $rawSubtype = strtolower(explode('+', $matches[1])[0]);
            if (!isset($allowedExtMap[$rawSubtype])) {
                continue;
            }

            $binary = base64_decode($matches[2], true);
            if ($binary === false || strlen($binary) === 0 || strlen($binary) > 10 * 1024 * 1024) {
                continue;
            }

            $ext = $allowedExtMap[$rawSubtype];
            $filename = 'kendaraan/gallery/' . uniqid('img_', true) . '.' . $ext;
            Storage::disk('public')->put($filename, $binary);
            $storedPaths[] = $filename;
        }

        return $storedPaths;
    }

    private function saveBase64ImageIfNeeded(?string $value): ?string
    {
        if (!$value || !str_starts_with($value, 'data:image/')) {
            return $value;
        }
        if (preg_match('/^data:image\/([a-zA-Z0-9.+-]+);base64,(.+)$/', $value, $matches)) {
            $rawExt = strtolower(explode('+', $matches[1])[0]);
            $ext = $rawExt === 'jpeg' ? 'jpg' : $rawExt;
            $binary = base64_decode($matches[2]);
            if ($binary !== false) {
                $path = 'kendaraan/' . uniqid('img_') . '.' . $ext;
                Storage::disk('public')->put($path, $binary);
                return $path;
            }
        }
        return null;
    }
}
