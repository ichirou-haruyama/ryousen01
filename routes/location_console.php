<?php

use App\Models\LocationSession;
use Illuminate\Support\Facades\Artisan;

// 期限切れの位置共有セッションとユーザーを削除
Artisan::command('location:prune', function () {
    $count = LocationSession::where('expires_at', '<', now())->count();

    LocationSession::where('expires_at', '<', now())->delete();

    $this->info("Pruned {$count} expired location sessions.");
})->purpose('Prune expired location sharing sessions (older than 12 hours)')
    ->hourly();

