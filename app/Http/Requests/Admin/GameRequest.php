<?php

namespace App\Http\Requests\Admin;

use App\Models\Game;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'developer_name' => ['required', 'string', 'max:100'],
            // Either a full http(s) URL, or a site-relative path such as /games/my-build/index.html
            'play_url' => ['nullable', 'string', 'max:500', 'regex:#^(https?://\S+|/(?!/)\S*)$#'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_url' => ['nullable', 'url:http,https', 'max:500'],
            'remove_cover' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in([Game::STATUS_DRAFT, Game::STATUS_PUBLISHED])],
        ];
    }

    public function messages(): array
    {
        return [
            'play_url.regex' => 'The play URL must start with http:// or https://, or be a path starting with a single "/".',
        ];
    }
}
