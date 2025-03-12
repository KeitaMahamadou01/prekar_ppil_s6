<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Driver;

use Exception as BaseException;
use Throwable;

/**
<<<<<<< HEAD
 * Base implementation of the {@see Exception} interface.
 *
 * @internal
=======
 * Abstract base implementation of the {@see DriverException} interface.
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
 */
abstract class AbstractException extends BaseException implements Exception
{
    /**
<<<<<<< HEAD
     * The SQLSTATE of the driver.
     */
    private ?string $sqlState = null;

    /**
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
     * @param string         $message  The driver error message.
     * @param string|null    $sqlState The SQLSTATE the driver is in at the time the error occurred, if any.
     * @param int            $code     The driver specific error code if any.
     * @param Throwable|null $previous The previous throwable used for the exception chaining.
     */
<<<<<<< HEAD
    public function __construct($message, $sqlState = null, $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);

        $this->sqlState = $sqlState;
    }

    /**
     * {@inheritDoc}
     */
    public function getSQLState()
=======
    public function __construct(
        string $message,
        private readonly ?string $sqlState = null,
        int $code = 0,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function getSQLState(): ?string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->sqlState;
    }
}
