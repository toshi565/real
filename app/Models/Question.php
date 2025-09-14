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
     * ランダムに質問を取得（重複なし）
     * 
     * @param int $count 取得する質問数
     * @param array $excludeIds 除外する質問IDの配列
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getRandomQuestions(int $count = 10, array $excludeIds = [])
    {
        $query = self::active();

        if (!empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        // 利用可能な質問数をチェック
        $availableCount = $query->count();

        // 要求数が利用可能数を超える場合は、利用可能数に調整
        $actualCount = min($count, $availableCount);

        // 重複を完全に防ぐため、distinct()を使用
        return $query->distinct()->inRandomOrder()->limit($actualCount)->get();
    }

    /**
     * 重複なしでランダムに質問を取得（より安全な方法）
     * 
     * @param int $count 取得する質問数
     * @param array $excludeIds 除外する質問IDの配列
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getUniqueRandomQuestions(int $count = 10, array $excludeIds = [])
    {
        $query = self::active();

        if (!empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        // 利用可能な質問数をチェック
        $availableCount = $query->count();

        // 要求数が利用可能数を超える場合は、利用可能数に調整
        $actualCount = min($count, $availableCount);

        // すべてのIDを取得してからランダムに選択（重複を完全に防ぐ）
        $allIds = $query->pluck('id')->toArray();
        $selectedIds = array_slice(array_values(array_unique($allIds)), 0, $actualCount);

        // ランダムに並び替え
        shuffle($selectedIds);

        return self::whereIn('id', $selectedIds)->get();
    }

    /**
     * 利用可能な質問数を取得
     * 
     * @param array $excludeIds 除外する質問IDの配列
     * @return int
     */
    public static function getAvailableQuestionCount(array $excludeIds = []): int
    {
        $query = self::active();

        if (!empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        return $query->count();
    }

    /**
     * 固定質問を取得（10問目用）
     * 
     * @param string $content 固定質問の内容
     * @return \App\Models\Question|null
     */
    public static function getFixedQuestion(string $content)
    {
        return self::active()->where('content', $content)->first();
    }
}
