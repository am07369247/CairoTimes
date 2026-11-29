<?php

namespace App\Actions;

use Illuminate\Support\Str;

class GenerateUniqueSlug
{
    // class-string: Tells the analyzer that $modelClass must be an existing class name string (such as Category::class), not just any random string like "admin".

    // <\Illuminate\Database\Eloquent\Model>: Restricts that class name to subclasses of Laravel's Model, so calling where(...) on $modelClass::where(...) is type-checked as valid Eloquent query builder usage
    
    /**
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $modelClass
     */
    public function execute(string $modelClass, string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $count = 1;

        while ($modelClass::where('slug', $slug)->exists()) {
            $slug = $base . '-' . ++$count;
        }

        return $slug;
    }
}
