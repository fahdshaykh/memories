<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBlogRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $blogId = $this->route('blog')->id;

        return [
            'title'            => 'required|string|max:255',
            'slug'             => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9\-]+$/',
                Rule::unique('blogs', 'slug')->ignore($blogId),
            ],
            'excerpt'          => 'nullable|string|max:500',
            'content'          => 'required|string',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'image_alt'        => 'nullable|string|max:255',
            'author_name'      => 'nullable|string|max:120',
            'status'           => ['required', Rule::in(['draft', 'published', 'scheduled'])],
            'published_at'     => 'nullable|date|required_if:status,scheduled',
            'tags'             => 'nullable|string|max:500',
            'focus_keyword'    => 'nullable|string|max:120',
            'meta_title'       => 'nullable|string|max:100',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords'    => 'nullable|string|max:255',
            'canonical_url'    => 'nullable|url|max:255',
            'meta_robots'      => ['nullable', Rule::in(['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'])],
            'og_title'         => 'nullable|string|max:120',
            'og_description'   => 'nullable|string|max:255',
            'og_image'         => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'notify_subscribers' => 'nullable|boolean',
        ];
    }
}
