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
     * 
     * @param int $count 取得する質問数
     * @param array $excludeIds 除外する質問IDの配列
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getRandomQuestions(int $count = 5, array $excludeIds = [])
    {
        $query = self::active();

        if (!empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        return $query->inRandomOrder()->limit($count)->get();
    }

    /**
     * 固定質問を取得（5問目用）
     * 
     * @param string $content 固定質問の内容
     * @return \App\Models\Question|null
     */
    public static function getFixedQuestion(string $content)
    {
        return self::active()->where('content', $content)->first();
    }
}
