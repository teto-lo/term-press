<?php

namespace Database\Seeders;

use App\Models\Ad;
use Illuminate\Database\Seeder;

class AdSeeder extends Seeder
{
    public function run(): void
    {
        // 既存データをクリア
        Ad::truncate();

        $ads = [
            // 目次上 (toc_top)
            [
                'name'      => '共通：目次上アドセンス',
                'position'  => 'toc_top',
                'code'      => '<div style="background:#f3f4f6; padding:15px; text-align:center; margin-bottom:20px;">通常：目次上（優先度1）</div>',
                'is_active' => true,
                'priority'  => 1,
            ],
            [
                'name'      => '期間限定：目次上特注',
                'position'  => 'toc_top',
                'code'      => '<div style="background:#fff5f5; border:1px solid #feb2b2; padding:15px; text-align:center; margin-bottom:20px;"><strong>【注目】特別キャンペーン広告（優先度10）</strong></div>',
                'is_active' => true,
                'priority'  => 10,
            ],
            // 記事下 (article_bottom)
            [
                'name'      => '共通：記事下アフィリエイト',
                'position'  => 'article_bottom',
                'code'      => '<div style="background:#2d3748; color:white; padding:20px; text-align:center; border-radius:8px;">記事下：おすすめ書籍プロモーション</div>',
                'is_active' => true,
                'priority'  => 1,
            ],
            // サイドバー (sidebar)
            [
                'name'      => 'サイドバー固定枠',
                'position'  => 'sidebar',
                'code'      => '<div style="border:1px solid #ccc; padding:10px; text-align:center;">サイドバー広告</div>',
                'is_active' => true,
                'priority'  => 1,
            ],
        ];

        foreach ($ads as $ad) {
            Ad::create($ad);
        }
    }
}
