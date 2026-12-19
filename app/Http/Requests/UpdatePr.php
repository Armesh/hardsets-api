<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Pr;
use App\Models\Exercise;

class UpdatePr extends FormRequest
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
            'exercise_id' => [
                'required',
                'integer',
                Rule::unique('prs')->whereIn('date', [\Request::input('date')])->whereIn('user_id', [\Request::input('user_id')])->ignore(\Route::current()->parameter('pr'))
            ],
            'user_id' => 'required|integer',
            'weight' => 'required',
            'reps' => 'required|integer|min:1',
            'video_url' => 'nullable|url',
            'date' => 'required|date',
        ];
    }


    public function messages()
    {
        $exr = Exercise::find(\Request::input('exercise_id'));
        return [
            'exercise_id.unique' => 'You already have a record for ' . $exr->name . ' on ' . \Request::input('date'),
        ];
    }
}
