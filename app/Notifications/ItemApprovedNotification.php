<?php

namespace App\Notifications;

use App\Models\Item;
use App\Notifications\Concerns\DeliversToDatabaseAndMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ItemApprovedNotification extends Notification
{
    use Queueable, DeliversToDatabaseAndMail;

    public function __construct(public Item $item)
    {
    }

    /**
     * Representasi email notifikasi.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $tipeLabel = $this->item->tipe === 'hilang' ? 'kehilangan' : 'penemuan';
        $actionUrl = route('items.show', $this->item);

        return (new MailMessage)
            ->subject("[Lost & Found UIN SSC] Laporan Anda Disetujui: {$this->item->judul}")
            ->view('emails.notification', [
                'tone'          => 'success',
                'badgeText'     => 'Laporan Terverifikasi',
                'heading'       => 'Laporan Anda Telah Disetujui & Tayang!',
                'recipientName' => $notifiable->name ?? 'Civitas Akademika',
                'bodyMessage'   => "Laporan {$tipeLabel} barang \"{$this->item->judul}\" telah diverifikasi oleh admin PUSTIKOM dan kini sudah tayang di portal publik Lost & Found Campus.",
                'details'       => [
                    'Judul Laporan' => $this->item->judul,
                    'Tipe Laporan'  => ucfirst($tipeLabel),
                    'Kategori'      => $this->item->category?->nama,
                    'Lokasi'        => $this->item->location?->nama,
                    'Titik Ambil'   => $this->item->pickupPoint?->nama,
                ],
                'actionUrl'     => $actionUrl,
                'actionText'    => 'Lihat Laporan di Portal',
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

        return [
            'type'       => 'item_approved',
            'title'      => 'Laporan Anda Disetujui! 🎉',
            'message'    => "Laporan {$tipeLabel} barang \"{$this->item->judul}\" telah diverifikasi oleh admin dan kini tayang di portal publik.",
            'item_id'    => $this->item->id,
            'item_title' => $this->item->judul,
            'url'        => route('items.show', $this->item),
            'icon'       => 'check_circle',
        ];
    }
}
