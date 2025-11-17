<?php

namespace App\Repositories;

use App\Models\Note;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NoteRepository
{
    /**
     * 메모 목록 페이지네이션 조회
     *
     * @param int $perPage 페이지당 항목 수
     * @return LengthAwarePaginator
     */
    public function paginate(int $perPage = 10) : LengthAwarePaginator
    {
        return Note::orderBy('id')->paginate($perPage);
    }

    /**
     * 메모 생성
     * @param array $data
     * @return Note
     */
    public function create(array $data) : Note
    {
        return Note::create($data);
    }

    /**
     * 메모 업데이트
     * @param Note $note
     * @param array $data
     */
    public function update(Note $note, array $data) : Note
    {
        $note->update($data);
        return $note;
    }

    /**
     * 메모 삭제
     * @param Note $note
     */
    public function delete(Note $note) : void
    {
        $note->delete();
    }
}