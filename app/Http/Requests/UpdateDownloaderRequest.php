<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateDownloaderRequest extends FormRequest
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
        $currentModelId = $this->route('downloader');
        return [
            "name"=>[
                "required",
                "string"
            ],
            "slug"=>[
                "required",
                "string",
                Rule::unique('downloaders', 'slug')->ignore($currentModelId, "id"),
            ],
            "file"=>[
                "nullable",
                "file",
                "mimes:png,jpg,webp,jpeg,pdf,doc,docx,xls,xlsx",
                "size:32000"
            ],
        ];
    }
}
