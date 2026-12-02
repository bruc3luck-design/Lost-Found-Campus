<?php

namespace App\Notifications;

use App\Models\Claim;
use App\Notifications\Concerns\DeliversToDatabaseAndMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewClaimReceivedNotification extends Notification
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
        $tipeLabel = $item->tipe === 'hilang' ? 'barang hilang' : 'barang temuan';
        $claimerName = $this->claim->claimer?->name ?? 'Civitas Akademika';
        $actionUrl = route('claims.incoming', $item->id);

        return (new MailMessage)
            ->subject("[Lost & Found UIN SSC] Klaim Baru Masuk: {$item->judul}")
            ->view('emails.notification', [
                'tone'          => 'warning',
                'badgeText'     => 'Klaim Masuk Baru',
                'heading'       => 'Ada Pengajuan Klaim Baru untuk Laporan Anda',
                'recipientName' => $notifiable->name ?? 'Civitas Akademika',
                'bodyMessage'   => "{$claimerName} baru saja mengajukan klaim untuk {$tipeLabel} \"{$item->judul}\". Silakan tinjau bukti yang dilampirkan untuk menyetujui atau menolak klaim tersebut.",
                'details'       => [
                    'Nama Barang'   => $item->judul,
                    'Tipe Laporan'  => ucfirst($tipeLabel),
                    'Pengaju Klaim' => $claimerName,
                    'NIM / NIP'     => $this->claim->claimer?->username,
                ],
                'note'          => str($this->claim->bukti)->limit(220)->toString(),
                'actionUrl'     => $actionUrl,
                'actionText'    => 'Tinjau Klaim Masuk',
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
        $tipeLabel = $item->tipe === 'hilang' ? 'barang hilang' : 'barang temuan';

        return [
            'type'         => 'claim_received',
            'title'        => 'Klaim Masuk Baru',
            'message'      => "{$this->claim->claimer->name} mengajukan klaim untuk {$tipeLabel}: \"{$item->judul}\".",
            'claim_id'     => $this->claim->id,
            'item_id'      => $item->id,
            'item_title'   => $item->judul,
            'claimer_name' => $this->claim->claimer->name,
            'url'          => route('claims.incoming', $item->id),
            'icon'         => 'claim_in',
        ];
    }
}
