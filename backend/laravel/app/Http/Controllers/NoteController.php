<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Http\Requests\NoteStoreRequest;
use App\Http\Requests\NoteUpdateRequest;
use App\Services\NoteService;
use Illuminate\Foundation\Mix;
use Illuminate\Http\JsonResponse;

class NoteController extends Controller
{
    public function __construct(
        private NoteService $noteService,
    ) {
    }

    /**
     * 공통 성공 응답 헬퍼
     * @param mixed $data
     * @param string|null $message
     * @return JsonResponse
     */
    private function success(
        mixed $data = null,
        int $status = 200,
        ?string $message = null,
        array $meta = []
    ) : JsonResponse {
        $payload = [
            'success' => true,
            'data' => $data,
        ];

        if ($message !== null) {
            $payload['message'] = $message;
        }

        if (! empty($meta)) {
            $payload['meta'] = $meta;
        }

        return response()->json($payload, $status);
    }

    /**
     * GET /api/notes
     * 페이지네이션 목록 조회
     * @return JsonResponse
     */
    public function index() : JsonResponse
    {
        // page, per_page 쿼리 파라미터는 나중에 처리
        $perPage = 10;
        
        $paginator = $this->noteService->listNotes($perPage);
        
        return $this->success(
            data: $paginator->items(),
            status: 200,
            message: null,
            meta: [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ]
        );
    }

    /**
     * POST /api/notes
     * 메모 생성
     * @param NoteStoreRequest $request
     * @return JsonResponse
     */
    public function store(NoteStoreRequest $request) : JsonResponse
    {
        $validated = $request->validated();
        
        $note = $this->noteService->createNote($validated);

        return $this->success(
            data: $note,
            status: 201,
        );
    }

    /**
     * GET /api/notes/{note}
     * 메모 단건 조회
     * @param Note $note
     * @return JsonResponse
     */
    public function show(Note $note) : JsonResponse
    {
        $note = $this->noteService->getNote($note);
    
        return $this->success(
            data: $note
        );
    }

    /**
     * PUT /api/notes/{note}
     * 메모 수정
     * @param NoteUpdateRequest $request
     * @param Note $note
     * @return JsonResponse
     */
    public function update(NoteUpdateRequest $request, Note $note) : JsonResponse
    {
        $validated = $request->validated();

        $note = $this->noteService->updateNote($note, $validated);

        return $this->success(
            data: $note
        );
    }
    
    /**
     * DELETE /api/notes/{note}
     * 메모 삭제
     * @param Note $note
     * @return JsonResponse
     */
    public function destroy(Note $note) : JsonResponse
    {
        $this->noteService->deleteNote($note);

        return $this->success(
            data: null,
            status: 200,
            message: '메모가 삭제되었습니다.'
        );
    }   
}