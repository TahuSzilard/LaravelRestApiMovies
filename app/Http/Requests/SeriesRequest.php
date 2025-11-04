<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SeriesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->method() == 'PATCH') {
            return [
                'title' => 'nullable|string|min:3|max:255',
                'creator_id' => 'nullable|numeric',
                'release_date' => 'nullable|string|min:2',
                'description' => 'nullable|string|min:10',
                'image' => 'nullable|string|min:2',
                'type_id' => 'nullable|numeric',
                'seasons' => 'nullable|numeric|min:1',
                'episodes' => 'nullable|numeric|min:1',
                'created_at' => 'nullable|string',
                'updated_at' => 'nullable|string',
            ];
        }

        return [
            'title' => 'required|string|min:3|max:255',
            'creator_id' => 'required|numeric',
            'release_date' => 'required|string|min:2',
            'description' => 'required|string|min:10',
            'image' => 'required|string|min:2',
            'type_id' => 'required|numeric',
            'seasons' => 'required|numeric|min:1',
            'episodes' => 'required|numeric|min:1',
            'created_at' => 'string',
            'updated_at' => 'string',
        ];
    }
}
