<?php

namespace App\Notifications;

use App\Models\Claim;
use App\Notifications\Concerns\DeliversToDatabaseAndMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ClaimRejectedNotification extends Notification
{
    use Queueable, DeliversToDatabaseAndMail;

    public function __construct(public Claim $claim, public ?string $reason = null)
    {
    }

    /**
     * Representasi email notifikasi.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $item = $this->claim->item;
        $tipeLabel = $item->tipe === 'hilang' ? 'Barang Hilang' : 'Barang Temuan';
        $actionUrl = route('my.history', ['tab' => 'klaim']);

        return (new MailMessage)
            ->subject("[Lost & Found UIN SSC] Pembaruan Status Klaim: {$item->judul}")
            ->view('emails.notification', [
                'tone'          => 'danger',
                'badgeText'     => 'Klaim Ditolak',
                'heading'       => 'Pengajuan Klaim Belum Disetujui',
                'recipientName' => $notifiable->name ?? 'Civitas Akademika',
                'bodyMessage'   => "Mohon maaf, pengajuan klaim Anda untuk barang \"{$item->judul}\" belum dapat disetujui. Silakan periksa detail atau catatan verifikasi pada halaman riwayat klaim Anda.",
                'details'       => [
                    'Nama Barang'  => $item->judul,
                    'Tipe Laporan' => $tipeLabel,
                    'Lokasi'       => $item->location?->nama,
                ],
                'note'          => $this->reason ?: $this->claim->catatan,
                'actionUrl'     => $actionUrl,
                'actionText'    => 'Lihat Riwayat Klaim',
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $item = $this->claim->item;
        $reasonText = $this->reason ? " Catatan: {$this->reason}" : '';

        return [
            'type'       => 'claim_rejected',
            'title'      => 'Klaim Ditolak',
            'message'    => "Pengajuan klaim Anda untuk \"{$item->judul}\" belum disetujui.{$reasonText}",
            'claim_id'   => $this->claim->id,
            'item_id'    => $item->id,
            'item_title' => $item->judul,
            'url'        => route('my.history', ['tab' => 'klaim']),
            'icon'       => 'x_circle',
        ];
    }
}
