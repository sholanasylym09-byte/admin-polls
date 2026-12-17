<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LinkRequest extends FormRequest
{
    public function rules(): array
    {
        return ['name' => 'required|string|max:64', 'cap' => 'nullable|integer|min:1', 'expires_at' => 'nullable|date|after:'.now('Asia/Almaty')->format('Y-m-d H:i:s')];
    }
}
