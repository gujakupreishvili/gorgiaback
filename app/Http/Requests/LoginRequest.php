<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{



    public function rules(): array
    {
        return [

            'email' => 'required|email',
            'password' => 'required|min:3',
        ];
    }

    public function messages()
    {
      return [
        'email.required' => 'Email is required',
        'email.email' => 'Email must be a valid email address',
        'password.required' => 'Password is required',
        'password.min' => 'Password must be at least 3 characters',
      ];
    }
}
