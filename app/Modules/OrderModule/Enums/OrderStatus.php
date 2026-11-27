<?php

namespace Modules\OrderModule\Enums;

enum OrderStatus: string
{
    case MenungguPembayaran = 'menunggu_pembayaran';
    case DiGudang = 'di_gudang';
    case DiJalan = 'di_jalan';
    case SudahSampai = 'sudah_sampai';

    public function next(): ?self
    {
        return match ($this) {
            self::MenungguPembayaran => self::DiGudang,
            self::DiGudang => self::DiJalan,
            self::DiJalan => self::SudahSampai,
            self::SudahSampai => null,
        };
    }

    public function canTransitionTo(self $status): bool
    {
        return $this->next() === $status;
    }
}
