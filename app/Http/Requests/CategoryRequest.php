<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function rules(): array
    {
        return ['title' => ['required', 'string', 'min:3', 'max:255', Rule::unique('categories')->ignore($this->route('category')?->id)]];
    }
}
