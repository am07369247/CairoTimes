<?php

namespace App\Http\Requests\Article;

use App\Models\Article;
use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        // ->can('create', Article::class): Calls the create method on your registered ArticlePolicy
        return $this->user()->can('create', Article::class);
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'tags'        => ['nullable', 'array'],
            'tags.*'      => ['exists:tags,id'],
            'content'     => ['required', 'string', 'min:50'],
            'status'      => ['required', 'in:draft,published'],
        ];
    }
}
