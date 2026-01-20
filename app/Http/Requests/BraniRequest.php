<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BraniRequest extends FormRequest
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
            "title" => "required|min:10|max:100",
            "author" => "required|min:2",
            "img" => "image"
        ];
    }
    public function messages(): array {
        return[
            "title.required"=> "Questa campo è obbligatorio",
            "title.min"=> "Questo campo deve contenere almeno 10 caratteri",
            "author.required"=> "Questo campo è obbligatorio",
            "author.min"=> "Questo campo deve contenere almeno 30 caratteri",
        ];
    }
}
