<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Logging;

use Doctrine\DBAL\Driver as DriverInterface;
use Doctrine\DBAL\Driver\Middleware\AbstractDriverMiddleware;
use Psr\Log\LoggerInterface;
use SensitiveParameter;

final class Driver extends AbstractDriverMiddleware
{
<<<<<<< HEAD
    private LoggerInterface $logger;

    /** @internal This driver can be only instantiated by its middleware. */
    public function __construct(DriverInterface $driver, LoggerInterface $logger)
    {
        parent::__construct($driver);

        $this->logger = $logger;
=======
    /** @internal This driver can be only instantiated by its middleware. */
    public function __construct(DriverInterface $driver, private readonly LoggerInterface $logger)
    {
        parent::__construct($driver);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /**
     * {@inheritDoc}
     */
    public function connect(
        #[SensitiveParameter]
<<<<<<< HEAD
        array $params
    ) {
=======
        array $params,
    ): Connection {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        $this->logger->info('Connecting with parameters {params}', ['params' => $this->maskPassword($params)]);

        return new Connection(
            parent::connect($params),
            $this->logger,
        );
    }

    /**
     * @param array<string,mixed> $params Connection parameters
     *
     * @return array<string,mixed>
     */
    private function maskPassword(
        #[SensitiveParameter]
<<<<<<< HEAD
        array $params
=======
        array $params,
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    ): array {
        if (isset($params['password'])) {
            $params['password'] = '<redacted>';
        }

<<<<<<< HEAD
        if (isset($params['url'])) {
            $params['url'] = '<redacted>';
        }

=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        return $params;
    }
}
