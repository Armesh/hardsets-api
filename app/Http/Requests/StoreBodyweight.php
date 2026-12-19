<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBodyweight extends FormRequest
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
            'user_id' => [
                'required',
                Rule::unique('bodyweights')->whereIn('date', [\Request::input('date')])
            ],
            'value' => 'required',
            'bodyfat_percent' => 'nullable',
            'date' => 'required|date',
        ];
    }
    
    public function messages()
    {
        return [
            'user_id.unique' => 'You already have a bodyweight on ' . \Request::input('date'),
        ];
    }
}
