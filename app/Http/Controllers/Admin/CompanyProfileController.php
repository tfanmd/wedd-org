<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class CompanyProfileController extends Controller
{
    public function edit()
    {
        $profile = CompanyProfile::findOrNew(1);

        return view('admin.company-profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'introduction' => ['required', 'string', 'max:1000'],
            'description' => ['required', 'string', 'max:10000'],
            'service_area' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'whatsapp' => ['required', 'regex:/^628[0-9]{7,12}$/'],
            'email' => ['required', 'email', 'max:255'],
            'hero_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $profile = CompanyProfile::findOrNew(1);
        $profile->id = 1;

        $oldImage = $profile->hero_image;
        $newImage = null;

        unset($data['hero_image']);

        if ($request->hasFile('hero_image')) {
            $newImage = $request->file('hero_image')
                ->store('company', 'public');

            if ($newImage === false) {
                throw ValidationException::withMessages(['hero_image' => 'Foto gagal disimpan. Coba unggah kembali.']);
            }

            $data['hero_image'] = $newImage;
        }

        try {
            $profile->fill($data);
            $profile->save();
        } catch (Throwable $exception) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;
        }

        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.company-profile.edit')
            ->with('success', 'Profil dan kontak berhasil disimpan.');
    }
}
