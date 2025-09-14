<?php

declare(strict_types=1);

use App\Models\Question;
use function Livewire\Volt\{state, mount};

// 状態管理
state([
    'questions' => [],
    'editingQuestion' => null,
    'newQuestion' => '',
    'showCreateForm' => false,
]);

// コンポーネントマウント時の処理
mount(function () {
    $this->loadQuestions();
});

// 質問一覧を読み込み
$loadQuestions = function () {
    $this->questions = Question::orderBy('created_at', 'desc')->get();
};

// 新しい質問を作成
$createQuestion = function () {
    $this->validate([
        'newQuestion' => 'required|string|max:500',
    ]);

    Question::create([
        'content' => $this->newQuestion,
        'is_active' => true,
    ]);

    $this->newQuestion = '';
    $this->showCreateForm = false;
    $this->loadQuestions();
};

// 質問を編集開始
$editQuestion = function (Question $question) {
    $this->editingQuestion = $question;
    $this->newQuestion = $question->content;
    $this->showCreateForm = true;

    // 編集フォームにスクロール
    $this->dispatch('scroll-to-form');
};

// 質問を更新
$updateQuestion = function () {
    $this->validate([
        'newQuestion' => 'required|string|max:500',
    ]);

    $this->editingQuestion->update([
        'content' => $this->newQuestion,
    ]);

    $this->editingQuestion = null;
    $this->newQuestion = '';
    $this->showCreateForm = false;
    $this->loadQuestions();
};

// 質問を削除
$deleteQuestion = function (Question $question) {
    $question->delete();
    $this->loadQuestions();
};

// 質問のアクティブ状態を切り替え
$toggleQuestionStatus = function (Question $question) {
    $question->update([
        'is_active' => !$question->is_active,
    ]);
    $this->loadQuestions();
};

// フォームをキャンセル
$cancelForm = function () {
    $this->editingQuestion = null;
    $this->newQuestion = '';
    $this->showCreateForm = false;
};

?>

<div class="min-h-screen bg-gradient-to-br from-indigo-400 via-purple-500 to-pink-500 p-4">
    <div class="max-w-6xl mx-auto">
        <!-- ヘッダー -->
        <div class="bg-white rounded-3xl shadow-2xl p-8 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-4xl font-bold text-gray-800 mb-2">質問管理</h1>
                    <p class="text-gray-600">診断で使用する質問を管理できます</p>
                </div>
                <button wire:click="$set('showCreateForm', true)"
                    class="bg-gradient-to-r from-green-500 to-blue-600 hover:from-green-600 hover:to-blue-700 text-white font-bold py-3 px-6 rounded-2xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <span class="text-xl mr-2">➕</span>
                    新しい質問を追加
                </button>
            </div>
        </div>

        <!-- 新規作成・編集フォーム -->
        @if ($showCreateForm)
            <div id="question-form" class="bg-white rounded-3xl shadow-2xl p-8 mb-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    {{ $editingQuestion ? '質問を編集' : '新しい質問を追加' }}
                </h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">質問内容</label>
                        <textarea wire:model="newQuestion" rows="3"
                            class="w-full px-4 py-3 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                            placeholder="質問内容を入力してください..."></textarea>
                        @error('newQuestion')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-4">
                        <button wire:click="{{ $editingQuestion ? 'updateQuestion' : 'createQuestion' }}"
                            class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-bold py-3 px-6 rounded-2xl transition-all duration-300 transform hover:scale-105 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed"
                            @if (empty($newQuestion)) disabled @endif>
                            <span class="text-xl mr-2">💾</span>
                            {{ $editingQuestion ? '更新' : '作成' }}
                        </button>
                        <button wire:click="cancelForm"
                            class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-2xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                            <span class="text-xl mr-2">❌</span>
                            キャンセル
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- 質問一覧 -->
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">質問一覧 ({{ $questions->count() }}件)</h2>

            @if ($questions->count() > 0)
                <div class="space-y-4">
                    @foreach ($questions as $question)
                        <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-2xl p-6 border border-gray-200">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $question->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $question->is_active ? 'アクティブ' : '非アクティブ' }}
                                        </span>
                                        <span class="text-sm text-gray-500">
                                            作成日: {{ $question->created_at->format('Y/m/d H:i') }}
                                        </span>
                                    </div>
                                    <p class="text-gray-800 text-lg leading-relaxed">{{ $question->content }}</p>
                                </div>

                                <div class="flex gap-2 ml-4">
                                    <button wire:click="editQuestion({{ $question->id }})"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-md"
                                        title="質問を編集">
                                        <span class="text-lg">✏️</span>
                                    </button>
                                    <button wire:click="toggleQuestionStatus({{ $question->id }})"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-md"
                                        title="{{ $question->is_active ? '非アクティブにする' : 'アクティブにする' }}">
                                        <span class="text-lg">{{ $question->is_active ? '⏸️' : '▶️' }}</span>
                                    </button>
                                    <button wire:click="deleteQuestion({{ $question->id }})"
                                        wire:confirm="この質問を削除しますか？"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-md"
                                        title="質問を削除">
                                        <span class="text-lg">🗑️</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-6xl mb-4">📝</div>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">質問がありません</h3>
                    <p class="text-gray-500">新しい質問を追加してください</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    // フォームにスクロールする機能
    document.addEventListener('livewire:init', () => {
        Livewire.on('scroll-to-form', () => {
            setTimeout(() => {
                const formElement = document.getElementById('question-form');
                if (formElement) {
                    formElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }, 100);
        });
    });
</script>
