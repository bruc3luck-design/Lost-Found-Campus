<?php

namespace App\Notifications;

use App\Models\Item;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewItemPendingModerationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Item $item,
        public bool $isResubmission = false
    ) {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $tipeLabel   = $this->item->tipe === 'hilang' ? 'kehilangan' : 'penemuan';
        $pelaporName = $this->item->user?->name ?? 'Mahasiswa';

        return [
            'type'       => 'item_pending_moderation',
            'title'      => $this->isResubmission
                ? 'Laporan Diperbarui Menunggu Moderasi'
                : 'Laporan Baru Menunggu Moderasi',
            'message'    => "Laporan {$tipeLabel} barang \"{$this->item->judul}\" oleh {$pelaporName} menunggu verifikasi dan persetujuan admin.",
            'item_id'    => $this->item->id,
            'item_title' => $this->item->judul,
            'url'        => url('/admin/items?tableFilters[status_moderasi][value]=menunggu'),
            'icon'       => 'shield_exclamation',
        ];
    }
}
