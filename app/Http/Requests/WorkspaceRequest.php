<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WorkspaceRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'slug' => ['required'],
            'description' => ['nullable'],
            'image' => ['nullable'],
            'background' => ['nullable'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
