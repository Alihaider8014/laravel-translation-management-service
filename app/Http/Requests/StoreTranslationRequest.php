<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTranslationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'key'    => 'required|string|max:191',
            'locale' => 'required|string|max:10',
            'value'  => 'required|string',
            'tags'   => 'nullable|array',
            'tags.*' => 'string|max:50',
        ];
    }
}
