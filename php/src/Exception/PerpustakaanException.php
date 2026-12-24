<?php

declare(strict_types=1);

namespace Perpustakaan\Exception;

use RuntimeException;

/**
 * Induk seluruh exception domain perpustakaan.
 * PHP tidak mengenal checked exception; semua exception setara unchecked di Java,
 * sehingga dokumentasi @throws pada PHPDoc menjadi sangat penting.
 */
abstract class PerpustakaanException extends RuntimeException {}
