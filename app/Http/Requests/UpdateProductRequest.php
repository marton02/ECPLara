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
                "nullable"
            ],
            "name_eng"=>[
                "nullable"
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
            "unit_price"=>[
                "required",
                "numeric"
            ],
            "sqm_price"=>[
                "required",
                "numeric"
            ],
        ];
    }
}
