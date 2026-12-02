<?php

namespace App\Notifications;

use App\Models\Item;
use App\Notifications\Concerns\DeliversToDatabaseAndMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewItemPendingModerationNotification extends Notification
{
    use Queueable, DeliversToDatabaseAndMail;

    public function __construct(
        public Item $item,
        public bool $isResubmission = false
    ) {
    }

    /**
     * Representasi email notifikasi untuk Admin.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $tipeLabel   = $this->item->tipe === 'hilang' ? 'kehilangan' : 'penemuan';
        $pelaporName = $this->item->user?->name ?? 'Mahasiswa';
        $actionUrl   = url('/admin/items?tableFilters[status_moderasi][value]=menunggu');
        $heading     = $this->isResubmission
            ? 'Laporan Diperbarui Menunggu Moderasi Admin'
            : 'Laporan Baru Menunggu Moderasi Admin';

        return (new MailMessage)
            ->subject("[Admin Lost & Found] {$heading}: {$this->item->judul}")
            ->view('emails.notification', [
                'tone'          => 'warning',
                'badgeText'     => 'Moderasi Admin',
                'heading'       => $heading,
                'recipientName' => $notifiable->name ?? 'Administrator',
                'bodyMessage'   => "Laporan {$tipeLabel} barang \"{$this->item->judul}\" oleh {$pelaporName} memerlukan verifikasi dan persetujuan admin sebelum ditayangkan ke portal publik.",
                'details'       => [
                    'Judul Laporan' => $this->item->judul,
                    'Tipe Laporan'  => ucfirst($tipeLabel),
                    'Pelapor'       => $pelaporName,
                    'NIM / NIP'     => $this->item->user?->username,
                    'Kategori'      => $this->item->category?->nama,
                    'Lokasi'        => $this->item->location?->nama,
                ],
                'actionUrl'     => $actionUrl,
                'actionText'    => 'Buka Panel Moderasi Admin',
            ]);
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
