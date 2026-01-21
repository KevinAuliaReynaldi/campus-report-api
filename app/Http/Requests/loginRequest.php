<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Iluminate\Contracts\validation\validator;

class loginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/',
            'password' => 'required|string|min:8|max:50|reqex:[a-z][A-Z][0-9][@$!%*#?&]',
        ];
    }

    public function messages(): array 
    {
        return [
            'email.required' => 'Email is required',
            'email.regex' => 'Email must ',
            'email.email' => 'Email must be a valid email address',
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 8 characters',
            'password.max' => 'Password must be at most 50 characters',

        ];
    }

    public function attribute () : array
    {   
        return [
            'email' => 'Your email',
            'password' => 'Your password',
        ];
    }
}
