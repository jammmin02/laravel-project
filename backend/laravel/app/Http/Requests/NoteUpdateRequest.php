<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NoteUpdateRequest extends FormRequest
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
     * sometimes|required : 필드가 존재할 경우에만 유효성 검사 적용
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 부분 업데이트를 허용하기 위해 'sometimes' 규칙 사용
            'title' => ['sometimes' , 'required' , 'string', 'max:255'],
            'content' => ['sometimes', 'required', 'string'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => '제목은 필수 항목입니다.',
            'content.required' => '내용은 필수 항목입니다.',
        ];
    }
}