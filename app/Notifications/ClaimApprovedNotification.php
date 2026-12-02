<?php

namespace App\Notifications;

use App\Models\Claim;
use App\Notifications\Concerns\DeliversToDatabaseAndMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ClaimApprovedNotification extends Notification
{
    use Queueable, DeliversToDatabaseAndMail;

    public function __construct(public Claim $claim)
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
            ->subject("[Lost & Found UIN SSC] Klaim Anda Disetujui: {$item->judul}")
            ->view('emails.notification', [
                'tone'          => 'success',
                'badgeText'     => 'Klaim Disetujui',
                'heading'       => 'Klaim Anda Telah Disetujui!',
                'recipientName' => $notifiable->name ?? 'Civitas Akademika',
                'bodyMessage'   => "Selamat! Pengajuan klaim Anda untuk barang \"{$item->judul}\" telah disetujui. Kontak WhatsApp pelapor kini dapat Anda lihat di halaman riwayat untuk koordinasi serah terima barang.",
                'details'       => [
                    'Nama Barang'   => $item->judul,
                    'Tipe Laporan'  => $tipeLabel,
                    'Lokasi'        => $item->location?->nama,
                    'Titik Ambil'   => $item->pickupPoint?->nama,
                    'Pelapor'       => $item->user?->name,
                ],
                'note'          => $this->claim->catatan,
                'actionUrl'     => $actionUrl,
                'actionText'    => 'Lihat Detail & Kontak Pelapor',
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

        return [
            'type'       => 'claim_approved',
            'title'      => 'Klaim Anda Disetujui! 🎉',
            'message'    => "Klaim Anda untuk barang \"{$item->judul}\" telah disetujui. Kontak WhatsApp pelapor kini dapat Anda hubungi untuk koordinasi serah terima.",
            'claim_id'   => $this->claim->id,
            'item_id'    => $item->id,
            'item_title' => $item->judul,
            'url'        => route('my.history', ['tab' => 'klaim']),
            'icon'       => 'check_circle',
        ];
    }
}
