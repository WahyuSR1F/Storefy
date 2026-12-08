<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', 'unique:items,code,'.$this->route('item')->id],
            'year' => ['nullable', 'integer', 'min:2020', 'max:2035'],
            'category_id' => ['sometimes', 'required', 'exists:categories,id'],
            'quantity' => ['sometimes', 'required', 'integer', 'min:1'],
            'unit' => ['nullable', 'string', 'max:20'],
            'condition' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'file', 'max:2048', 'mimes:jpeg,png,webp'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama barang wajib diisi',
            'name.max' => 'Nama barang maksimal 255 karakter',
            'code.unique' => 'Kode barang sudah digunakan',
            'category_id.required' => 'Kategori wajib dipilih',
            'category_id.exists' => 'Kategori tidak valid',
            'quantity.required' => 'Jumlah wajib diisi',
            'quantity.integer' => 'Jumlah harus berupa angka',
            'quantity.min' => 'Jumlah minimal 1',
            'photo.max' => 'Foto terlalu besar. Maksimal 2MB.',
            'photo.mimes' => 'Format foto harus JPEG, PNG, atau WebP',
        ];
    }
}
