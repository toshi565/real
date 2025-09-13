<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questions = [
            'モニターを壊したことがある',
            '怒涛のエラーに悩まされた',
            'そっとPCを閉じたことがある',
            '夜、cursorに呼ばれたことがある（末期）',
            '講習の合間、「空が青いなあ」と空を見上げた',
            '涙を隠すためにずっと上を向いていた',
            'コードを書けない夢を見た',
            'スパルタキャンプに申し込んだ過去の自分を呪った',
            'スパルタキャンプに申し込んだ過去の自分を褒めたい',
            '平日課題が気になって仕事が手につかなかった',
            '読めない用語があったが分かったふりをした（後から痛い目）',
            '晩酌をする気が起きないほどスパルタキャンプにコミットした',
            '講座から帰ってくると廃人のようだと家族に笑われた',
            'それでもプログラミングが好きだ',
            'ここ最近、友達や家族よりAIと会話している',
            'このAIとは気が合うと思ってしまった',
            'git add . の文字を見ると、git commit -m と手が動く',
            '雨かと思ってワイパーを動かしたら泣いていた',
            '参加して本当に良かった',
            '一真さん、幸久さん、通さんに足を向けて寝れない',
            '大沢さん、いつもありがとうございます',
            '講座や課題が気になって夜しか眠れなかった（ぐっすり）',
            'コードが書かれた黒い画面に抵抗が無くなった',
            'Livewire\\Voltって必殺技みたいだ',
            'Laravelって新しくできたスーパーだっけ？とか知ったかぶりしない',
            'ララベルと発音して良いのか自信がなくて、小声で言ってた',
        ];

        foreach ($questions as $content) {
            Question::create([
                'content' => $content,
                'is_active' => true,
            ]);
        }
    }
}
