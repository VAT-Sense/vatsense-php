<?php

declare(strict_types=1);

namespace Vatsense\Services;

use Vatsense\Client;
use Vatsense\Confirmations\ConfirmationResponse;
use Vatsense\Core\Exceptions\APIException;
use Vatsense\RequestOptions;

/**
 * Confirmation numbers: the signed record behind each answered check.
 *
 * @phpstan-import-type RequestOpts from \Vatsense\RequestOptions
 */
final class ConfirmationsService
{
    /**
     * @api
     */
    public ConfirmationsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ConfirmationsRawService($client);
    }

    /**
     * @api
     *
     * The full record behind one of your confirmation numbers, with its
     * signature and `intact`, which says whether the record still matches it.
     * A lookup is never counted. A live key finds live records and a test key
     * test ones; any other number is a 404.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $confirmationNumber,
        RequestOptions|array|null $requestOptions = null,
    ): ConfirmationResponse {
        return $this->raw->retrieve($confirmationNumber, $requestOptions)->parse();
    }
}
