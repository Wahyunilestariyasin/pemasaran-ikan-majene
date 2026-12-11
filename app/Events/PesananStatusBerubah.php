<?php

namespace App\Events;

class PesananStatusBerubah
{
    public function __construct(
        public readonly int $pesananId,
        public readonly ?string $statusLama,
        public readonly string $statusBaru,
        public readonly ?int $aktorId,
        public readonly ?string $keterangan = null,
    ) {}
}
