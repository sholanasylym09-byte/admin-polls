<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitRequest extends FormRequest
{
    public function rules(): array
    {
        return ['answers' => 'nullable|array', 'nonce' => 'required|string|size:40|alpha_num'];
    }
}
