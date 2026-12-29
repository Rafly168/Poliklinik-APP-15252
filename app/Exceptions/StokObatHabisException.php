<?php

namespace App\Exceptions;

use RuntimeException;

// Dilempar saat obat yang diresepkan sudah habis, supaya transaksi dibatalkan
class StokObatHabisException extends RuntimeException
{
}
