<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function index()
    {
        return Setting::payload();
    }

    /** Simpan teks/angka/JSON. Hanya key yang dikirim yang diubah. */
    public function update(Request $request)
    {
        $rules = [
            'shipping_discounts.*.min_purchase' => 'required|integer|min:0',
            'shipping_discounts.*.discount' => 'required|integer|min:0',
            'class_info.*' => 'nullable|string|max:500',
        ];

        foreach (Setting::schema() as $key => [$type]) {
            $rules[$key] = match ($type) {
                'int' => 'sometimes|nullable|integer|min:0',
                'float' => 'sometimes|nullable|numeric',
                'json' => 'sometimes|nullable|array',
                default => 'sometimes|nullable|string|max:3000',
            };
        }

        $request->validate($rules);

        foreach (array_keys(Setting::schema()) as $key) {
            if (!$request->has($key)) {
                continue;
            }

            $value = $request->input($key);

            if ($key === 'class_info') {
                $value = array_values(array_filter(array_map('trim', (array) $value)));
            }

            Setting::write($key, $value);
        }

        return Setting::payload();
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'key' => ['required', Rule::in(Setting::IMAGE_KEYS)],
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $key = $request->input('key');
        Media::delete(Setting::where('key', $key)->value('value'));
        Setting::write($key, Media::store($request->file('image'), 'site'));

        return Setting::payload();
    }

    public function deleteImage(string $key)
    {
        abort_unless(in_array($key, Setting::IMAGE_KEYS, true), 404);

        Media::delete(Setting::where('key', $key)->value('value'));
        Setting::write($key, null);

        return Setting::payload();
    }
}
