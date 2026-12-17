<?php

namespace App\Http\Controllers;

use Spatie\Tags\Tag;
use App\Models\Post;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function show($tag)
    {
        $tagModel = Tag::findFromString($tag)
            ?? Tag::where('slug->en', $tag)->first();

        if (!$tagModel) {
            abort(404, 'Tag not found');
        }

        $posts = Post::with('category')
                    ->withAnyTags([$tagModel->name])
                    ->published()
                    ->latest()
                    ->paginate(12);

        return view('tags.show', ['tag' => $tagModel, 'posts' => $posts]);
    }
}
