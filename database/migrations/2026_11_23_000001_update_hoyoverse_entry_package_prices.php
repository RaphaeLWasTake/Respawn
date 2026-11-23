<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->updateEntryPackagePrices(15000, 16000);
    }

    public function down(): void
    {
        $this->updateEntryPackagePrices(16000, 15000);
    }

    private function updateEntryPackagePrices(int $from, int $to): void
    {
        foreach ([
            ['genshin-impact', '60 Genesis Crystal'],
            ['honkai-star-rail', '60 Oneiric Shard'],
        ] as [$slug, $packageName]) {
            $gameId = DB::table('games')->where('slug', $slug)->value('id');

            if ($gameId) {
                DB::table('game_packages')
                    ->where('game_id', $gameId)
                    ->where('name', $packageName)
                    ->where('price', $from)
                    ->update(['price' => $to, 'updated_at' => now()]);
            }
        }
    }
};
