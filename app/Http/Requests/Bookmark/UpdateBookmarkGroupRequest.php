<?php

namespace App\Http\Requests\Bookmark;

use App\Models\BookmarkGroup;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookmarkGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', BookmarkGroup::class);
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
