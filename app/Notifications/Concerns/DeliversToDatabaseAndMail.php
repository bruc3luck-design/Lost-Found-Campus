<?php

namespace App\Notifications\Concerns;

use App\Models\User;

trait DeliversToDatabaseAndMail
{
    /**
     * Tentukan channel pengiriman notifikasi (selalu ke database web,
     * serta ke email jika pengguna memiliki email aktif dan mengaktifkan notifikasi email).
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if ($notifiable instanceof User) {
            if ($notifiable->wantsEmailNotifications()) {
                $channels[] = 'mail';
            }
        } elseif (filled($notifiable->email ?? null)) {
            $channels[] = 'mail';
        }

        return $channels;
    }
}
