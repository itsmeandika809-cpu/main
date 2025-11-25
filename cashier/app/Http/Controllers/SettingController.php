<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::orderBy('group')->orderBy('key')->get()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        try {
            $validated = $request->validate([
                'settings' => ['required', 'array'],
                'qris_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            ]);

                // Handle QRIS image upload and normalize/resample to fixed square size
                if ($request->hasFile('qris_image')) {
                    $file = $request->file('qris_image');
                    $ext = strtolower($file->getClientOriginalExtension());

                    // Ensure target directory exists
                    $targetDir = public_path('images/qris');
                    if (!file_exists($targetDir)) {
                        mkdir($targetDir, 0755, true);
                    }

                    // Create image resource from uploaded file depending on type
                    $tmpPath = $file->getRealPath();
                    $src = null;
                    try {
                        if (in_array($ext, ['jpg', 'jpeg'])) {
                            $src = imagecreatefromjpeg($tmpPath);
                        } elseif ($ext === 'png') {
                            $src = imagecreatefrompng($tmpPath);
                        } elseif ($ext === 'webp' && function_exists('imagecreatefromwebp')) {
                            $src = imagecreatefromwebp($tmpPath);
                        } elseif ($ext === 'gif') {
                            $src = imagecreatefromgif($tmpPath);
                        } else {
                            // unsupported format - fallback to trying GD's imagecreatefromstring
                            $data = file_get_contents($tmpPath);
                            $src = imagecreatefromstring($data);
                        }
                    } catch (\Throwable $e) {
                        $src = null;
                    }

                    if ($src) {
                        // Target square size (pixels)
                        $targetSize = 500;

                        $width = imagesx($src);
                        $height = imagesy($src);

                        // Calculate crop to center square
                        if ($width > $height) {
                            $srcX = intval(($width - $height) / 2);
                            $srcY = 0;
                            $srcSize = $height;
                        } else {
                            $srcX = 0;
                            $srcY = intval(($height - $width) / 2);
                            $srcSize = $width;
                        }

                        $dst = imagecreatetruecolor($targetSize, $targetSize);

                        // Preserve transparency for png/webp/gif
                        if (in_array($ext, ['png', 'webp', 'gif'])) {
                            imagecolortransparent($dst, imagecolorallocatealpha($dst, 0, 0, 0, 127));
                            imagealphablending($dst, false);
                            imagesavealpha($dst, true);
                        }

                        imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $targetSize, $targetSize, $srcSize, $srcSize);

                        // Save as PNG for consistency
                        $filename = 'qris_' . time() . '.png';
                        $savePath = $targetDir . DIRECTORY_SEPARATOR . $filename;
                        imagepng($dst, $savePath, 8);

                        imagedestroy($src);
                        imagedestroy($dst);

                        // Delete old QRIS image if exists
                        $oldQris = Setting::where('key', 'qris_code')->first();
                        if ($oldQris && $oldQris->value && file_exists(public_path($oldQris->value))) {
                            @unlink(public_path($oldQris->value));
                        }

                        // Update QRIS setting with new image path
                        Setting::updateOrCreate(
                            ['key' => 'qris_code'],
                            ['value' => 'images/qris/' . $filename]
                        );
                    } else {
                        // Fallback: move original file if GD couldn't process it
                        $filename = 'qris_' . time() . '.' . $file->getClientOriginalExtension();
                        $file->move($targetDir, $filename);

                        $oldQris = Setting::where('key', 'qris_code')->first();
                        if ($oldQris && $oldQris->value && file_exists(public_path($oldQris->value))) {
                            @unlink(public_path($oldQris->value));
                        }

                        Setting::updateOrCreate(
                            ['key' => 'qris_code'],
                            ['value' => 'images/qris/' . $filename]
                        );
                    }
                }

            foreach ($validated['settings'] as $key => $value) {
                $setting = Setting::where('key', $key)->first();
                if ($setting && $setting->type !== 'image') {
                    $setting->update(['value' => $value]);
                }
            }

            return redirect()->route('admin.settings.index')
                ->with('success', 'Pengaturan berhasil diperbarui.');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function create()
    {
        return view('admin.settings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'unique:settings,key'],
            'value' => ['nullable', 'string'],
            'type' => ['required', 'in:text,number,boolean,json'],
            'group' => ['required', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        Setting::create($validated);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil ditambahkan.');
    }

    public function destroy(Setting $setting)
    {
        $setting->delete();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil dihapus.');
    }
}
