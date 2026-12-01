<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTemplateDetailsRequest extends FormRequest
{
    /**
     * Maximum number of benefit lines stored for one template.
     */
    private const MAX_BENEFIT_ITEMS = 20;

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
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'benefits' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * Split the one-benefit-per-line text into a clean list, or null when empty.
     *
     * @return list<string>|null
     */
    public function benefitItems(): ?array
    {
        $lines = preg_split('/\R/', (string) $this->input('benefits', '')) ?: [];

        $items = array_values(array_unique(array_filter(
            array_map(fn (string $line): string => trim($line), $lines),
            fn (string $line): bool => $line !== '',
        )));

        $items = array_slice($items, 0, self::MAX_BENEFIT_ITEMS);

        return $items === [] ? null : $items;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
            'benefits.max' => 'Daftar benefit terlalu panjang (maksimal 2000 karakter).',
        ];
    }
}
