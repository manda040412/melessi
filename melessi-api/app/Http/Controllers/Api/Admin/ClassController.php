<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\BakingClass;
use App\Support\Media;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    private function rules(): array
    {
        return [
            'title' => 'required|string|max:150',
            'class_date' => 'required|date_format:Y-m-d',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'price' => 'required|integer|min:0',
            'status' => 'required|in:open,full,closed',
            'description' => 'nullable|string|max:3000',
            'includes_text' => 'nullable|string|max:3000', // satu baris = satu item
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ];
    }

    /** "a\nb\n\nc" => ['a','b','c'] */
    private function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
    }

    public function index()
    {
        return BakingClass::orderByDesc('class_date')->orderBy('start_time')->get();
    }

    public function store(Request $request)
    {
        $v = $request->validate($this->rules());

        $class = BakingClass::create([
            'title' => $v['title'],
            'class_date' => $v['class_date'],
            'start_time' => $v['start_time'],
            'end_time' => $v['end_time'],
            'price' => $v['price'],
            'status' => $v['status'],
            'description' => $v['description'] ?? null,
            'includes' => $this->lines($v['includes_text'] ?? ''),
            'image_path' => $request->hasFile('image') ? Media::store($request->file('image'), 'classes') : null,
        ]);

        return response()->json($class, 201);
    }

    public function update(Request $request, BakingClass $class)
    {
        $v = $request->validate($this->rules());

        $data = [
            'title' => $v['title'],
            'class_date' => $v['class_date'],
            'start_time' => $v['start_time'],
            'end_time' => $v['end_time'],
            'price' => $v['price'],
            'status' => $v['status'],
            'description' => $v['description'] ?? null,
            'includes' => $this->lines($v['includes_text'] ?? ''),
        ];

        if ($request->hasFile('image')) {
            Media::delete($class->image_path);
            $data['image_path'] = Media::store($request->file('image'), 'classes');
        } elseif ($request->boolean('remove_image')) {
            Media::delete($class->image_path);
            $data['image_path'] = null;
        }

        $class->update($data);

        return $class;
    }

    public function destroy(BakingClass $class)
    {
        Media::delete($class->image_path);
        $class->delete();

        return response()->noContent();
    }
}
