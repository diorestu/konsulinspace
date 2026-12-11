<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPopup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LandingPopupController extends Controller
{
    /**
     * Show the form to configure the landing page popup.
     */
    public function edit()
    {
        $popup = LandingPopup::first() ?? new LandingPopup([
            'status' => 'inactive',
        ]);

        return view('admin.popup.edit', compact('popup'));
    }

    /**
     * Update the landing page popup configuration.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,inactive',
            'badge_text' => 'nullable|string|max:100',
            'title' => 'nullable|string|max:200',
            'description' => 'nullable|string|max:10000',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'image_url_input' => 'nullable|url|max:500',
            'remove_image' => 'nullable|boolean',
            'link_url' => [
                'nullable',
                'string',
                'max:500',
                function ($attribute, $value, $fail) {
                    $trimmed = trim((string) $value);
                    if ($trimmed !== '' && ! preg_match('/^(https?:\/\/|\/|#|tel:|mailto:)/i', $trimmed)) {
                        $fail('Link tujuan harus dimulai dengan https://, http://, /, #, tel:, atau mailto:.');
                    }
                },
            ],
            'cta_text' => 'nullable|string|max:100',
        ], [
            'image_file.uploaded' => 'File gambar gagal diunggah. Pastikan ukuran file tidak melebihi batas upload server (maks. 2 MB per file jika tanpa kompresi) atau pilih file gambar lain.',
            'image_file.image' => 'File yang diunggah harus berupa gambar yang valid.',
            'image_file.mimes' => 'Format gambar harus berupa JPG, JPEG, PNG, WebP, atau GIF.',
            'image_file.max' => 'Ukuran file gambar maksimal 5 MB.',
        ]);

        $popup = LandingPopup::first() ?? new LandingPopup;

        if ($request->hasFile('image_file')) {
            $storedPath = $request->file('image_file')->store('popups', 'public');
            if ($storedPath === false) {
                return back()->withInput()->withErrors([
                    'image_file' => 'Gagal menyimpan gambar popup ke penyimpanan server.',
                ]);
            }
            $this->deleteLocalImage($popup->image_path);
            $popup->image_path = $storedPath;
        } elseif ($request->boolean('remove_image')) {
            $this->deleteLocalImage($popup->image_path);
            $popup->image_path = null;
        } elseif (! empty($validated['image_url_input'])) {
            $this->deleteLocalImage($popup->image_path);
            $popup->image_path = $validated['image_url_input'];
        }

        $popup->status = $validated['status'];
        $popup->badge_text = $validated['badge_text'] ?? null;
        $popup->title = $validated['title'] ?? null;
        $popup->description = LandingPopup::sanitizeRichHtml($validated['description'] ?? null);
        $popup->link_url = ! empty(trim((string) ($validated['link_url'] ?? ''))) ? trim($validated['link_url']) : null;
        $popup->cta_text = $validated['cta_text'] ?? null;
        $popup->save();

        return redirect()->route('admin.popup.edit')
            ->with('success', 'Konten & pengaturan Popup Landing Page berhasil diperbarui.');
    }

    private function deleteLocalImage(?string $imagePath): void
    {
        if (! empty($imagePath) && ! str_starts_with($imagePath, 'http') && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}
