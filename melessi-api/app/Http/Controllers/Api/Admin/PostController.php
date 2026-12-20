<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\Media;
use App\Support\Slug;
use Illuminate\Http\Request;

class PostController extends Controller
{
    private function rules(): array
    {
        return [
            'type' => 'required|in:paket,info',
            'title' => 'required|string|max:200',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'nullable|string|max:20000',
            'items_text' => 'nullable|string|max:3000', // satu baris = satu item
            'published_at' => 'nullable|date_format:Y-m-d',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ];
    }

    private function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
    }

    public function index()
    {
        return Post::orderByDesc('published_at')->orderByDesc('id')->get();
    }

    public function store(Request $request)
    {
        $v = $request->validate($this->rules());

        $post = Post::create([
            'type' => $v['type'],
            'title' => $v['title'],
            'slug' => Slug::unique(Post::class, $v['title']),
            'excerpt' => $v['excerpt'] ?? null,
            'body' => $v['body'] ?? null,
            'items' => $this->lines($v['items_text'] ?? ''),
            'is_published' => $request->has('is_published') ? $request->boolean('is_published') : true,
            'published_at' => $v['published_at'] ?? now()->toDateString(),
            'image_path' => $request->hasFile('image') ? Media::store($request->file('image'), 'posts') : null,
        ]);

        return response()->json($post, 201);
    }

    public function update(Request $request, Post $post)
    {
        $v = $request->validate($this->rules());

        $data = [
            'type' => $v['type'],
            'title' => $v['title'],
            'excerpt' => $v['excerpt'] ?? null,
            'body' => $v['body'] ?? null,
            'items' => $this->lines($v['items_text'] ?? ''),
            'is_published' => $request->boolean('is_published'),
            'published_at' => $v['published_at'] ?? $post->published_at,
        ];

        if ($post->title !== $v['title']) {
            $data['slug'] = Slug::unique(Post::class, $v['title'], $post->id);
        }

        if ($request->hasFile('image')) {
            Media::delete($post->image_path);
            $data['image_path'] = Media::store($request->file('image'), 'posts');
        } elseif ($request->boolean('remove_image')) {
            Media::delete($post->image_path);
            $data['image_path'] = null;
        }

        $post->update($data);

        return $post;
    }

    public function destroy(Post $post)
    {
        Media::delete($post->image_path);
        $post->delete();

        return response()->noContent();
    }
}
