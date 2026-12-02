<?php

namespace App\Http\Requests\Bookmark;

use App\Models\Bookmark;
use Illuminate\Foundation\Http\FormRequest;

class MoveBookmarkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('delete', Bookmark::class);
    }

    public function rules(): array
    {
        return [
            'bookmark_group_id' => ['nullable', 'integer','exists:bookmark_groups,id'],
        ];
    }
}
