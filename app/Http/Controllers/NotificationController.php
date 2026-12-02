<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class NotificationController extends Controller
{
    /**
     * Tampilkan seluruh daftar riwayat notifikasi pengguna beserta pengaturan notifikasi email.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Ambil notifikasi berpaginasi
        $notifications = $user->notifications()->paginate(15);
        $unreadCount = $user->unreadNotifications()->count();

        return view('notifications.index', compact('notifications', 'unreadCount', 'user'));
    }

    /**
     * Simpan alamat email penerima dan preferensi notifikasi email pengguna.
     */
    public function updateEmailSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email'                       => ['nullable', 'email:rfc', 'max:255'],
            'email_notifications_enabled' => ['nullable', 'boolean'],
        ], [
            'email.email' => 'Format alamat email tidak valid. Contoh: nama@gmail.com',
            'email.max'   => 'Alamat email maksimal 255 karakter.',
        ]);

        $email = filled($validated['email'] ?? null) ? trim((string) $validated['email']) : null;
        $enabled = $request->boolean('email_notifications_enabled');

        if ($enabled && blank($email)) {
            return redirect()
                ->route('notifications.index')
                ->withInput()
                ->withErrors([
                    'email' => 'Masukkan alamat email aktif terlebih dahulu untuk mengaktifkan notifikasi email.',
                ]);
        }

        $request->user()->update([
            'email'                       => $email,
            'email_notifications_enabled' => $enabled,
        ]);

        $statusMsg = ($enabled && filled($email))
            ? "Pengaturan notifikasi email disimpan. Notifikasi akan dikirim ke {$email}."
            : 'Pengaturan notifikasi email berhasil diperbarui.';

        return redirect()
            ->route('notifications.index')
            ->with('success', $statusMsg);
    }

    /**
     * Kirim email uji coba langsung ke alamat email pengguna yang tersimpan.
     */
    public function sendTestEmail(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (blank($user->email) || ! filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            return redirect()
                ->route('notifications.index')
                ->with('error', 'Simpan alamat email yang valid terlebih dahulu sebelum mengirim email uji coba.');
        }

        $defaultMailer = (string) config('mail.default', 'log');
        $targetMailer = $defaultMailer === 'failover' ? 'smtp' : $defaultMailer;

        if ($targetMailer === 'smtp' && (blank(config('mail.mailers.smtp.username')) || blank(config('mail.mailers.smtp.password')))) {
            return redirect()
                ->route('notifications.index')
                ->with('error', 'Konfigurasi Gmail SMTP di file .env (MAIL_USERNAME dan MAIL_PASSWORD / App Password) belum diisi.');
        }

        try {
            Mail::mailer($targetMailer)->send('emails.notification', [
                'tone'          => 'success',
                'badgeText'     => 'Uji Coba Koneksi',
                'heading'       => 'Notifikasi Email Berhasil Terhubung!',
                'recipientName' => $user->name,
                'bodyMessage'   => 'Halo! Ini adalah email uji coba dari sistem Lost & Found Campus UIN Siber Syekh Nurjati Cirebon. Apabila Anda menerima pesan ini, artinya notifikasi laporan dan klaim akan masuk langsung ke kotak masuk email Anda.',
                'details'       => [
                    'Penerima'  => $user->name,
                    'NIM / NIP' => $user->username,
                    'Email'     => $user->email,
                    'Waktu Tes' => now()->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
                ],
                'actionUrl'     => route('notifications.index'),
                'actionText'    => 'Buka Halaman Notifikasi',
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                    ->subject('[Lost & Found UIN SSC] Uji Coba Notifikasi Email');
            });

            return redirect()
                ->route('notifications.index')
                ->with('success', "Email uji coba berhasil dikirim ke {$user->email}. Silakan periksa kotak masuk atau folder Spam Anda.");
        } catch (Throwable $e) {
            Log::error('Gagal mengirim email uji coba: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'email'   => $user->email,
            ]);

            return redirect()
                ->route('notifications.index')
                ->with('error', 'Gagal mengirim email uji coba melalui SMTP: ' . $e->getMessage());
        }
    }

    /**
     * Tandai satu notifikasi sebagai dibaca dan arahkan ke tujuan (jika ada).
     */
    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();

        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        $itemId = $notification->data['item_id'] ?? null;
        if ($itemId && ! Item::where('id', $itemId)->exists()) {
            return redirect()
                ->route('notifications.index')
                ->with('error', 'Laporan barang terkait notifikasi ini telah dihapus.');
        }

        $targetUrl = $notification->data['url'] ?? null;

        if ($targetUrl) {
            return redirect()->to($targetUrl);
        }

        return redirect()->back();
    }

    /**
     * Tandai semua notifikasi yang belum dibaca sebagai dibaca.
     */
    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }
}
