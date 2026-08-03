<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGalleryImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'image_file' => ['nullable', 'required_without:image_url', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_url' => ['nullable', 'required_without:image_file', 'url', 'max:2048'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'image_file' => 'gambar',
            'image_url' => 'URL gambar',
            'alt_text' => 'teks alternatif',
        ];
    }
}
