<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBodystat extends FormRequest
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
            'chest' => 'numeric|nullable',
            'arms' => 'numeric|nullable',
            'forearms' => 'numeric|nullable',
            'neck' => 'numeric|nullable',
            'thighs' => 'numeric|nullable',
            'calves' => 'numeric|nullable',
            'height' => 'numeric|nullable',
            'wrist' => 'numeric|nullable',
            'ankle' => 'numeric|nullable',
        ];
    }
}