<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    /** 
     * 노트 테이블 생성
     * blueprint $table : 테이블 스키마 정의 객체
     * tatle->id() : 표준적인 id PK 컬럼 생성 헬퍼
     * $table->timestamps() : created_at, updated_at 타임스탬프 컬럼 생성 헬퍼
     */
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->string('title');  // 제목 
            $table->text('content');  // 내용
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');  // 롤백 시 notes 테이블 삭제
    }
};
