<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Driver\Mysqli\Initializer;

use Doctrine\DBAL\Driver\Mysqli\Initializer;
use mysqli;
use SensitiveParameter;

final class Secure implements Initializer
{
<<<<<<< HEAD
    private string $key;
    private string $cert;
    private string $ca;
    private string $capath;
    private string $cipher;

    public function __construct(
        #[SensitiveParameter]
        string $key,
        string $cert,
        string $ca,
        string $capath,
        string $cipher
    ) {
        $this->key    = $key;
        $this->cert   = $cert;
        $this->ca     = $ca;
        $this->capath = $capath;
        $this->cipher = $cipher;
=======
    public function __construct(
        #[SensitiveParameter]
        private readonly string $key,
        private readonly string $cert,
        private readonly string $ca,
        private readonly string $capath,
        private readonly string $cipher,
    ) {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function initialize(mysqli $connection): void
    {
        $connection->ssl_set($this->key, $this->cert, $this->ca, $this->capath, $this->cipher);
    }
}
