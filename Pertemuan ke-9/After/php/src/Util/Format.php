<?php

declare(strict_types=1);

namespace Perpustakaan\Util;

use Perpustakaan\Model\Peminjaman;

final class Format
{
    public static function keJson(Peminjaman $p): string
    {
        $data = [
            'anggota' => [
                'nomorAnggota' => $p->getAnggota()->getNomorAnggota(),
                'nama' => $p->getAnggota()->getNama(),
            ],
            'buku' => [
                'nomorInduk' => $p->getBuku()->getNomorInduk(),
                'judul' => $p->getBuku()->getJudul(),
                'penulis' => $p->getBuku()->getPenulis(),
                'jumlahEksemplar' => $p->getBuku()->getJumlahEksemplar(),
            ],
            'tanggalPinjam' => $p->getTanggalPinjam()->toDateString(),
            'tanggalJatuhTempo' => $p->getTanggalJatuhTempo()->toDateString(),
            'tanggalKembali' => $p->getTanggalKembali()?->toDateString(),
        ];

        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
