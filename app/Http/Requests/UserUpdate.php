<?php

namespace App\Http\Requests;

use App\Rules\ValidEmail;
use App\Rules\ValidPhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserUpdate extends FormRequest
{
    public function authorize()
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $userId = Auth::id();

        return [
            'name' => 'required|string|min:2|max:100',
            'parent_name' => 'sometimes|nullable|string|min:2|max:150',
            'username' => [
                'sometimes',
                'nullable',
                'alpha_dash',
                'min:3',
                'max:100',
                Rule::unique('users', 'username')->ignore($userId),
            ],
            'email' => [
                'required',
                'max:100',
                new ValidEmail(),
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'phone' => ['sometimes', 'nullable', new ValidPhone()],
            'phone2' => ['sometimes', 'nullable', new ValidPhone()],
            'gender' => 'sometimes|nullable|in:Male,Female,Prefer not to say',
            'dob' => 'sometimes|nullable|date|before_or_equal:today',
            'address' => 'sometimes|nullable|string|max:255',
            'nal_id' => 'sometimes|nullable|integer',
            'state_id' => 'sometimes|nullable|integer',
            'bg_id' => 'sometimes|nullable|integer',
            'photo' => 'sometimes|nullable|image|mimes:jpeg,gif,png,jpg,webp|max:2048',
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'Full Name',
            'nal_id' => 'Nationality',
            'state_id' => 'State',
            'lga_id' => 'LGA',
            'bg_id' => 'Blood Group',
            'phone' => 'Mobile Number',
            'phone2' => 'Alternate Phone',
            'dob' => 'Date of Birth',
        ];
    }
}
