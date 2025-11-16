<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Note 모델 작성
 * HasFactory란? 
 * Laravel의 Eloquent ORM에서 제공하는 기능으로, 모델 팩토리를 쉽게 생성하고 사용할 수 있게 해주는 트레이트
 */
class Note extends Model
{
    use HasFactory;

    // 어떤 컬럼을 대량 할당(mass assignable)할 수 있는지 지정
    protected $fillable = [
        'title',
        'content'
    ];
}