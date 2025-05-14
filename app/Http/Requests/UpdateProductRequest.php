<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::user() != null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name_hun"=>[
                "nullable",
                "required_with:visible_hun",
            ],
            "name_eng"=>[
                "nullable",
                "required_with:visible_eng",
            ],
            "thumbnail"=>[
                "nullable",
                "file",
                "mimes:png,jpg,webp,jpeg"
            ],
            "visible_hun"=>[
                "nullable"
            ],
            "visible_eng"=>[
                "nullable"
            ],
            "on_sale"=>[
                "nullable"
            ],
            "discontinued"=>[
                "nullable"
            ],
            "stock"=>[
                "required",
                "string",
                "in:Készleten,A készlet erejéig,Nem elérhető,Rendelésre"
            ],
            "unit_price_hun"=>[
                "nullable",
                "required_with:visible_hun",
                "numeric"
            ],
            "sqm_price_hun"=>[
                "nullable",
                "required_with:visible_hun",
                "numeric"
            ],
            "unit_price_eng"=>[
                "nullable",
                "required_with:visible_eng",
                "numeric"
            ],
            "sqm_price_eng"=>[
                "nullable",
                "required_with:visible_eng",
                "numeric"
            ],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name_eng.required_with' => 'Az angol megnevezés megadása kötelező, amennyiben megjelenik az angol nyelvű oldalon.',
            'name_hun.required_with' => 'A magyar megnevezés megadása kötelező, amennyiben megjelenik a magyar nyelvű oldalon.',

            'unit_price_hun.required_with' => 'A csomagár forintban történő megadása kötelező, amennyiben megjelenik a magyar nyelvű oldalon.',
            'sqm_price_hun.required_with' => 'A négyzetméterenkénti ár forintban történő megadása kötelező, amennyiben megjelenik a magyar nyelvű oldalon.',

            'unit_price_eng.required_with' => 'A csomagár fontban (£) történő megadása kötelező, amennyiben megjelenik az angol nyelvű oldalon.',
            'sqm_price_eng.required_with' => 'A négyzetméterenkénti ár fontban (£) történő megadása kötelező, amennyiben megjelenik az angol nyelvű oldalon.',
        ];
    }
}
