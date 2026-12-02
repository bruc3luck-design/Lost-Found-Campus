<?php

namespace App\Notifications;

use App\Models\Item;
use App\Notifications\Concerns\DeliversToDatabaseAndMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ItemRejectedNotification extends Notification
{
    use Queueable, DeliversToDatabaseAndMail;

    public function __construct(public Item $item, public ?string $alasan = null)
    {
    }

    /**
     * Representasi email notifikasi.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $tipeLabel = $this->item->tipe === 'hilang' ? 'kehilangan' : 'penemuan';
        $actionUrl = route('my.items');

        return (new MailMessage)
            ->subject("[Lost & Found UIN SSC] Laporan Anda Ditolak: {$this->item->judul}")
            ->view('emails.notification', [
                'tone'          => 'danger',
                'badgeText'     => 'Laporan Ditolak',
                'heading'       => 'Laporan Anda Belum Dapat Diterbitkan',
                'recipientName' => $notifiable->name ?? 'Civitas Akademika',
                'bodyMessage'   => "Mohon maaf, laporan {$tipeLabel} barang \"{$this->item->judul}\" belum dapat diterbitkan oleh admin. Anda dapat meninjau alasan penolakan dan memperbarui laporan Anda melalui menu Riwayat Saya.",
                'details'       => [
                    'Judul Laporan' => $this->item->judul,
                    'Tipe Laporan'  => ucfirst($tipeLabel),
                    'Kategori'      => $this->item->category?->nama,
                    'Lokasi'        => $this->item->location?->nama,
                ],
                'note'          => $this->alasan,
                'actionUrl'     => $actionUrl,
                'actionText'    => 'Periksa Laporan Saya',
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $tipeLabel = $this->item->tipe === 'hilang' ? 'kehilangan' : 'penemuan';
        $catatan   = filled($this->alasan) ? " Alasan: {$this->alasan}" : '';

        return [
            'type'       => 'item_rejected',
            'title'      => 'Laporan Anda Ditolak ⚠️',
            'message'    => "Laporan {$tipeLabel} barang \"{$this->item->judul}\" tidak dapat diterbitkan oleh admin.{$catatan}",
            'item_id'    => $this->item->id,
            'item_title' => $this->item->judul,
            'url'        => route('my.items'),
            'icon'       => 'x_circle',
        ];
    }
}
