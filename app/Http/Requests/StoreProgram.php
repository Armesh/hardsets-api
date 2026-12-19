<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\AlphaNumSpaces;
use App\Rules\NoHtmlScript;

class StoreProgram extends FormRequest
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
            'name' => ['required', new AlphaNumSpaces],
            'notes' => ['nullable', new NoHtmlScript],
            'user_id' => 'required|integer',
        ];
    }
}
