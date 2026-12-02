<?php

namespace App\Http\Requests\Bookmark;

use App\Models\Bookmark;
use App\Models\BookmarkGroup;
use Illuminate\Foundation\Http\FormRequest;

class ToggleBookmarkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Bookmark::class);
    }

    public function rules(): array
    {
        return [
            'bookmark_group_id' => ['nullable', 'integer', 'exists:bookmark_groups,id'],
        ];
    }
}
