<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NoteStoreRequest extends FormRequest
{
    /**
     * authorize : 사용자가 이 요청을 수행할 권한이 있는지 여부를 결정
     */
    public function authorize(): bool
    {
        return true;    
    }

    /**
     * rules : 요청에 적용할 유효성 검사 규칙을 정의
     * 지금은 로그인 기능을 사용하지 않으므로 true로 설정
     *
     * @return array<string,            \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ];
    }

    /**
     * messages : 각 유효성 검사 규칙에 대한 사용자 정의 오류 메시지를 제공
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => '제목은 필수 항목입니다.',
            'title.string' => '제목은 문자열이어야 합니다.',
            'title.max' => '제목은 최대 255자까지 허용됩니다.',
            'content.required' => '내용은 필수 항목입니다.',
        ];
    }

    /**
     * 필드 이름 별칭 설정
     */
    public function attributes(): array
    {
        return [
            'title' => '메모 제목',
            'content' => '메모 내용',
        ];
    }
}   