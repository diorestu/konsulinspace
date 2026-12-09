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
            'description' => 'nullable|string|max:1000',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'image_url_input' => 'nullable|url|max:500',
            'remove_image' => 'nullable|boolean',
            'link_url' => [
                'nullable',
                'string',
                'max:500',
                function ($attribute, $value, $fail) {
                    $trimmed = trim((string) $value);
                    if ($trimmed !== '' && !preg_match('/^(https?:\/\/|\/|#|tel:|mailto:)/i', $trimmed)) {
                        $fail('Link tujuan harus dimulai dengan https://, http://, /, #, tel:, atau mailto:.');
                    }
                },
            ],
            'cta_text' => 'nullable|string|max:100',
        ]);

        $popup = LandingPopup::first() ?? new LandingPopup();

        if ($request->boolean('remove_image') && !$request->hasFile('image_file') && empty($validated['image_url_input'])) {
            $this->deleteLocalImage($popup->image_path);
            $popup->image_path = null;
        } elseif ($request->hasFile('image_file')) {
            $this->deleteLocalImage($popup->image_path);
            $popup->image_path = $request->file('image_file')->store('popups', 'public');
        } elseif (!empty($validated['image_url_input'])) {
            $this->deleteLocalImage($popup->image_path);
            $popup->image_path = $validated['image_url_input'];
        }

        $popup->status = $validated['status'];
        $popup->badge_text = $validated['badge_text'] ?? null;
        $popup->title = $validated['title'] ?? null;
        $popup->description = $validated['description'] ?? null;
        $popup->link_url = !empty(trim((string) ($validated['link_url'] ?? ''))) ? trim($validated['link_url']) : null;
        $popup->cta_text = $validated['cta_text'] ?? null;
        $popup->save();

        return redirect()->route('admin.popup.edit')
            ->with('success', 'Konten & pengaturan Popup Landing Page berhasil diperbarui.');
    }

    private function deleteLocalImage(?string $imagePath): void
    {
        if (!empty($imagePath) && !str_starts_with($imagePath, 'http') && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}
