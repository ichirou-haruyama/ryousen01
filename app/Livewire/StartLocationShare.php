<?php

namespace App\Livewire;

use App\Models\LocationSession;
use App\Models\LocationUser;
use Illuminate\Support\Str;
use Livewire\Component;

class StartLocationShare extends Component
{
    public string $name = '';

    public ?string $shareUrl = null;

    public function startSharing(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $token = Str::random(32);

        $session = LocationSession::create([
            'token' => $token,
            // 利用開始から12時間後に期限切れ
            'expires_at' => now()->addHours(12),
        ]);

        $user = LocationUser::create([
            'location_session_id' => $session->id,
            'name' => $this->name,
        ]);

        $this->shareUrl = route('share.session', [
            'token' => $session->token,
            'u' => $user->id,
        ]);
    }

    public function render()
    {
        return view('livewire.start-location-share');
    }
}

