<?php 

namespace App\Services;

use App\Models\Note;
use App\Repositories\NoteRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NoteService
{
    protected NoteRepository $noteRepository;

    public function __construct(NoteRepository $noteRepository)
    {
        $this->noteRepository = $noteRepository;
    }

    /**
     * 메모 목록 페이지네이션 조회
     *
     * @param int $perPage 페이지당 항목 수
     * @return LengthAwarePaginator
     */
    public function listNotes(int $perPage = 10) : LengthAwarePaginator
    {
        return $this->noteRepository->paginate($perPage);
    }

    /**
     * 메모 단건 조회
     * 라우트 모델 바인딩으로 인해 Note $note를 그대로 반환
     * @param int $id
     * @return Note
     */
    public function getNote(Note $note) : Note
    {
        return $note;
    }

    /**
     * 메모 생성
     * @param array $data
     * @return Note
     */
    public function createNote(array $data) : Note
    {
        return $this->noteRepository->create($data);
    }

    /**
     * 메모 수정
     * @param Note $note
     * @param array $data
     */
    public function updateNote(Note $note, array $data) : Note
    {
        return $this->noteRepository->update($note, $data);
    }

    /**
     * 메모 삭제
     * @param Note $note
     */
    public function deleteNote(Note $note) : void
    {
        $this->noteRepository->delete($note);
    }
}