<?php

declare(strict_types=1);

use App\Models\Question;
use function Livewire\Volt\{state, mount};

// 状態管理
state([
    'questions' => [],
    'currentQuestionIndex' => 0,
    'answers' => [],
    'isCompleted' => false,
    'result' => '',
    'usedQuestionIds' => [], // 使用済み質問IDを追跡
]);

// コンポーネントマウント時の処理
mount(function () {
    $this->initializeQuestions();
    $this->answers = array_fill(0, 5, null);
});

// 質問を初期化（重複なしで5問選択、5問目は固定）
$initializeQuestions = function () {
    // 1-4問目をランダムで選択（重複なし）
    $randomQuestions = Question::getRandomQuestions(4, $this->usedQuestionIds);

    // 5問目を固定質問で取得
    $fixedQuestion = Question::getFixedQuestion('スパルタキャンプに参加して良かった');

    // 質問を結合（5問目は固定）
    $this->questions = $randomQuestions->push($fixedQuestion);

    // 選択された質問のIDを記録（固定質問のIDも含める）
    $this->usedQuestionIds = array_merge($this->usedQuestionIds, $this->questions->pluck('id')->toArray());
};

// 回答を記録
$answerQuestion = function (bool $answer) {
    $this->answers[$this->currentQuestionIndex] = $answer;

    if ($this->currentQuestionIndex < 4) {
        $this->currentQuestionIndex++;
    } else {
        $this->completeDiagnosis();
    }
};

// 診断完了処理
$completeDiagnosis = function () {
    $this->isCompleted = true;
    $this->result = $this->calculateResult();
};

// 結果計算
$calculateResult = function () {
    $yesCount = array_sum($this->answers);

    return match (true) {
        $yesCount >= 4 => 'プロ級です！',
        $yesCount >= 3 => '立派なプログラマーです',
        $yesCount >= 2 => 'プログラマーの仲間入り',
        $yesCount >= 1 => '入口に立ったね',
        default => '一般人レベルです',
    };
};

// 診断をリセット
$resetDiagnosis = function () {
    $this->initializeQuestions();
    $this->currentQuestionIndex = 0;
    $this->answers = array_fill(0, 5, null);
    $this->isCompleted = false;
    $this->result = '';
};

?>

<div
    class="min-h-screen bg-gradient-to-br from-blue-400 via-purple-500 to-pink-500 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-2xl w-full">
        @if (!$isCompleted)
            <!-- 診断画面 -->
            <div class="text-center">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">プログラマー診断</h1>
                <p class="text-gray-600 mb-8">あなたはプログラマーになれたかチェックしてみよう！</p>

                <!-- 進捗バー -->
                <div class="mb-8">
                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                        <span>質問 {{ $currentQuestionIndex + 1 }} / 5</span>
                        <span>{{ round((($currentQuestionIndex + 1) / 5) * 100) }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-3 rounded-full transition-all duration-500"
                            style="width: {{ (($currentQuestionIndex + 1) / 5) * 100 }}%"></div>
                    </div>
                </div>

                <!-- 質問 -->
                @if (count($questions) > 0)
                    <div class="mb-8">
                        <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-6 mb-6">
                            <p class="text-xl text-gray-800 leading-relaxed">
                                {{ $questions[$currentQuestionIndex]->content }}
                            </p>
                        </div>

                        <!-- 回答ボタン -->
                        <div class="flex gap-4 justify-center">
                            <button wire:click="answerQuestion(true)"
                                class="bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-8 rounded-2xl text-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                                <span class="text-2xl mr-2">👍</span>
                                YES
                            </button>
                            <button wire:click="answerQuestion(false)"
                                class="bg-red-500 hover:bg-red-600 text-white font-bold py-4 px-8 rounded-2xl text-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                                <span class="text-2xl mr-2">👎</span>
                                NO
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        @else
            <!-- 結果画面 -->
            <div class="text-center">
                <h1 class="text-4xl font-bold text-gray-800 mb-8">診断結果</h1>

                <div class="bg-gradient-to-r from-yellow-100 to-orange-100 rounded-3xl p-8 mb-8">
                    <div class="text-6xl mb-4">
                        @if ($result === 'プロ級です！')
                            🏆
                        @elseif ($result === '立派なプログラマーです')
                            🥇
                        @elseif ($result === 'プログラマーの仲間入り')
                            🥈
                        @elseif ($result === '入口に立ったね')
                            🥉
                        @else
                            😊
                        @endif
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">{{ $result }}</h2>
                    <p class="text-gray-600 text-lg">
                        YES: {{ array_sum($answers) }}問 / NO: {{ 5 - array_sum($answers) }}問
                    </p>
                </div>

                <button wire:click="resetDiagnosis"
                    class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-bold py-4 px-8 rounded-2xl text-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <span class="text-xl mr-2">🔄</span>
                    もう一度診断する
                </button>
            </div>
        @endif
    </div>
</div>
