<?php

namespace App\Filament\Widgets;

use App\Models\Claim;
use App\Models\Item;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Laporan Menunggu Moderasi', Item::where('status_moderasi', 'menunggu')->count())
                ->description('Perlu verifikasi admin')
                ->descriptionIcon('heroicon-m-shield-exclamation')
                ->color('warning'),

            Stat::make('Barang Hilang Aktif', Item::tampil()->where('tipe', 'hilang')->where('status', 'hilang')->count())
                ->description('Tayang & menunggu ditemukan')
                ->descriptionIcon('heroicon-m-magnifying-glass')
                ->color('danger'),

            Stat::make('Barang Temuan Terbuka', Item::tampil()->where('tipe', 'temuan')->where('status', 'ditemukan')->count())
                ->description('Tayang & siap diklaim pemilik')
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color('info'),

            Stat::make('Klaim Menunggu Verifikasi', Claim::where('status', 'menunggu')->count())
                ->description('Perlu tindakan persetujuan')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Berhasil Dikembalikan', Item::where('status', 'dikembalikan')->count())
                ->description('Telah kembali ke pemilik')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
        ];
    }
}
