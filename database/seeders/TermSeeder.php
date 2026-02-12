<?php

// database/seeders/TermSeeder.php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Term;
use Illuminate\Database\Seeder;

class TermSeeder extends Seeder
{
    public function run(): void
    {
        $aiCat = Category::where('slug', 'ai-ml')->first();
        $bizCat = Category::where('slug', 'business')->first();

        $terms = [
            [
                'category_id' => $aiCat->id,
                'title' => 'LLM（大規模言語モデル）',
                'slug' => 'llm',
                'body' => '大量のテキストデータを学習し、人間のように自然な文章を生成するAIモデルのことです。',
                'short_description' => '自然な文章を生成するAIの基礎技術。',
                'example' => 'GPT-4やClaude 3などが代表的なLLMです。',
                'meta_description' => 'LLM（大規模言語モデル）の意味や具体例を初心者向けに分かりやすく解説します。',
                'custom_ad_code' => '<div class="p-4 bg-orange-50 border-orange-400 border text-center">【PR】最新AIツールを試してみる</div>',
                'is_published' => true,
            ],
            [
                'category_id' => $aiCat->id,
                'title' => 'プロンプト',
                'slug' => 'prompt',
                'body' => 'AIに対する「命令文」や「指示」のことを指します。',
                'short_description' => 'AIへの指示出しの言葉。',
                'example' => '「メールの返信案を書いて」というのも立派なプロンプトです。',
                'meta_description' => 'AI用語「プロンプト」とは？効果的な書き方のコツを解説。',
                'custom_ad_code' => null,
                'is_published' => true,
            ],
            [
                'category_id' => $bizCat->id,
                'title' => '検証中の用語（非公開データ）',
                'slug' => 'draft-term',
                'body' => 'これはまだ下書き状態の用語解説です。',
                'short_description' => '下書きです。',
                'example' => '例文なし。',
                'meta_description' => '下書きです。',
                'custom_ad_code' => null,
                'is_published' => false, // 404になるかチェック用
            ],
        ];

        foreach ($terms as $term) {
            Term::create($term);
        }
    }
}
