<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

abstract class PublishedContentController extends Controller
{
    protected string $model;

    protected string $section;

    protected string $label;

    protected string $textField;

    public function index()
    {
        $entries = $this->model::latest('id')->paginate(15);

        return view('admin.published-content.index', $this->viewData() + compact('entries'));
    }

    public function create()
    {
        $entry = new $this->model;

        return view('admin.published-content.form', $this->viewData() + compact('entry'));
    }

    public function edit(string $entry)
    {
        $entry = $this->model::findOrFail($entry);

        return view('admin.published-content.form', $this->viewData() + compact('entry'));
    }

    public function store(Request $request)
    {
        return $this->save($request, new $this->model);
    }

    public function update(Request $request, string $entry)
    {
        return $this->save($request, $this->model::findOrFail($entry));
    }

    public function destroy(Request $request, string $entry)
    {
        $request->validate(['confirmed' => ['required', 'accepted']]);

        DB::transaction(function () use ($entry) {
            $record = $this->model::query()->lockForUpdate()->findOrFail($entry);
            $record->delete();

            if ($record instanceof Project) {
                DB::afterCommit(fn () => Storage::disk('public')->delete($record->image_path));
            }
        });

        return redirect()->route("admin.{$this->section}.index")->with('success', 'Konten berhasil dihapus.');
    }

    private function save(Request $request, Model $entry)
    {
        $rules = [
            'name' => ['required', 'string', 'max:150'],
            $this->textField => ['required', 'string', 'max:10000'],
            'is_published' => ['required', 'boolean'],
        ];

        if ($entry instanceof Project) {
            $rules['image'] = [$entry->image_path ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        }

        if ($entry instanceof Testimonial) {
            $rules['rating'] = ['nullable', 'integer', 'between:1,' . Testimonial::MAX_RATING];
        }

        $data = $request->validate($rules);
        $newImage = $entry instanceof Project ? $request->file('image')?->store('projects', 'public') : null;
        if ($newImage === false) {
            throw ValidationException::withMessages(['image' => 'Foto gagal disimpan. Coba unggah kembali.']);
        }

        unset($data['image']);

        try {
            DB::transaction(function () use ($entry, $data, $newImage) {
                $record = $entry->exists ? $this->model::query()->lockForUpdate()->findOrFail($entry->id) : $entry;
                $oldImage = $record->image_path;

                if ($newImage) {
                    $data['image_path'] = $newImage;
                }

                $record->fill($data)->save();

                if ($newImage && $oldImage) {
                    DB::afterCommit(fn () => Storage::disk('public')->delete($oldImage));
                }
            });
        } catch (Throwable $exception) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;
        }

        return redirect()->route("admin.{$this->section}.index")->with('success', 'Konten berhasil disimpan.');
    }

    private function viewData(): array
    {
        return [
            'section' => $this->section,
            'label' => $this->label,
            'textField' => $this->textField,
            'hasPhoto' => $this->model === Project::class,
            'hasRating' => $this->model === Testimonial::class,
        ];
    }
}
