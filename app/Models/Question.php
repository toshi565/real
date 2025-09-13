<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    /**
     * フィルアブル属性
     */
    protected $fillable = [
        'content',
        'is_active',
    ];

    /**
     * キャスト属性
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * アクティブな質問を取得するスコープ
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * ランダムに質問を取得
     */
    public static function getRandomQuestions(int $count = 5)
    {
        return self::active()->inRandomOrder()->limit($count)->get();
    }
}
