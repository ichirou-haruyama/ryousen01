<x-layouts::auth.simple :title="__('一時的な位置情報共有')">
    <div class="max-w-3xl mx-auto py-10 space-y-8">
        <div class="space-y-3">
            <h1 class="text-3xl font-semibold tracking-tight">
                一時的な位置情報共有
            </h1>
            <p class="text-neutral-600 dark:text-neutral-300">
                ログインなしで、12時間だけ有効な位置情報共有セッションを作成できます。
                作成から12時間後には、セッションとユーザー情報は自動的に削除されます。
            </p>
        </div>

        <div class="grid gap-8 md:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)] items-start">
            <div class="space-y-4">
                <h2 class="text-lg font-medium">
                    共有を開始する
                </h2>

                <form wire:submit.prevent="startSharing" class="space-y-4">
                    <flux:field>
                        <flux:label>あなたの名前</flux:label>
                        <flux:input
                            wire:model="name"
                            type="text"
                            placeholder="例）山田 太郎"
                            autocomplete="off"
                        />
                        <flux:error name="name" />
                    </flux:field>

                    <flux:button type="submit" variant="primary" class="w-full">
                        共有セッションを作成
                    </flux:button>
                </form>

                @if ($shareUrl)
                    <div class="mt-6 space-y-2">
                        <p class="text-sm font-semibold">
                            共有用URL
                        </p>
                        <flux:input type="text" readonly value="{{ $shareUrl }}" class="w-full" />
                        <p class="text-xs text-neutral-500">
                            このURLを一緒に共有したいメンバーに送ってください。
                            同じセッション内でお互いの位置情報が共有されます。
                        </p>
                    </div>
                @endif
            </div>

            <div class="space-y-4">
                <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 space-y-3 bg-neutral-50/60 dark:bg-neutral-900/40">
                    <h3 class="text-sm font-semibold text-neutral-800 dark:text-neutral-200">
                        このアプリについて
                    </h3>
                    <ul class="text-sm space-y-1.5 text-neutral-700 dark:text-neutral-300">
                        <li>・ログイン不要で、すぐに位置情報共有を開始できます。</li>
                        <li>・セッションとユーザー情報は作成から<strong>12時間後に自動削除</strong>されます。</li>
                        <li>・管理者だけがログインして設定・管理を行えます。</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-layouts::auth.simple>

