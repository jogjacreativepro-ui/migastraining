<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case NotRequired = 'not_required';
    case Unpaid = 'unpaid';
    case Pending = 'pending';
    case Paid = 'paid';

    public function getLabel(): string
    {
        return match ($this) {
            self::NotRequired => 'Tanpa pembayaran',
            self::Unpaid => 'Belum dibayar',
            self::Pending => 'Menunggu konfirmasi',
            self::Paid => 'Lunas',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::NotRequired => 'gray',
            self::Unpaid => 'warning',
            self::Pending => 'info',
            self::Paid => 'success',
        };
    }
}
