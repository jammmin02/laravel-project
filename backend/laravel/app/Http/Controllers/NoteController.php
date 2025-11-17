<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Http\Requests\NoteStoreRequest;
use App\Http\Requests\NoteUpdateRequest;

class NoteController extends Controller
{
    /**
     * GET / api/notes
     */
    public function index()
    {
        /**
         * 모든 메모 목록 조회
         * orderBy('컬럼명', '정렬방식(asc|desc)') -> get() 메서드 사용
         * -> 목록 조회용 액션
         */
        $notes = Note::orderBy('id', 'desc')->get();

        return response() -> json([
            'success' => true,
            'data' => $notes,     
        ]);
    }

    /**
     * POST / api/notes
     */
    public function store(NoteStoreRequest $request)
    {
        // FormRequest에서 검증이 끝났으므로 validated()로 검증된 데이터만 가져옴
        $validated = $request->validated();

        // create()는 $fillable 속성에 정의된 필드만 대량 할당 가능
        $note = Note::create($validated);

        return response() -> json([
            'success' => true,
            'data' => $note,
        ], 201); // 201 Created
    }

    /**
     * GET / api/notes/{note}
     */
    public function show(Note $note)
    {
        // 라우트 모델 바인딩으로 $note 인스턴스가 자동으로 주입됨
        return response() -> json([
            'success' => true,
            'data' => $note,
        ]);
    }

    /**
     * PUT / api/notes/{note}
     */
    public function update(NoteUpdateRequest $request, Note $note)
    {
        $validated = $request->validated();

        $note->update($validated);

        return response() -> json([
            'success' => true,
            'data' => $note,
        ]);
    }

    /**
     * DELETE / api/notes/{note}
     */
    public function destroy(Note $note)
    {
        $note->delete();

        return response() -> json([
            'success' => true, 
        ], 204); // 내용 없는 성공 응답
    }
}