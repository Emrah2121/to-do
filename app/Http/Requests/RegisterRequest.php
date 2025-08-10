<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ];
    }
      public function messages()
    {
        return [
            'name.required' => 'Ad sahəsi mütləqdir.',
            'name.string' => 'Ad yalnız mətn olmalıdır.',

            'email.required' => 'Email sahəsi boş ola bilməz.',
            'email.email' => 'Email düzgün formatda olmalıdır.',
            'email.unique' => 'Bu email artıq istifadə olunur.',

            'password.required' => 'Şifrə daxil edilməlidir.',
            'password.string' => 'Şifrə yalnız mətn olmalıdır.',
            'password.min' => 'Şifrə ən azı :min simvol uzunluğunda olmalıdır.',
            'password.confirmed' => 'Şifrə və təsdiqi uyğun deyil.',
        ];
    }
}
