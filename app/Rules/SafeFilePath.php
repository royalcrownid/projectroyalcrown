<?php

namespace App\Rules;

use App\Support\SafePath;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SafeFilePath implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        if (! is_string($value)) {
            $fail('The :attribute must be a valid file path or URL.');

            return;
        }

        if (SafePath::isRemote($value)) {
            return;
        }

        if (! SafePath::isSafeRelative($value)) {
            $fail('The :attribute contains an invalid file path.');
        }
    }
}
