<?php

declare(strict_types=1);

namespace Vatsense\Services;

use Vatsense\Client;
use Vatsense\Confirmations\ConfirmationResponse;
use Vatsense\Core\Contracts\BaseResponse;
use Vatsense\Core\Exceptions\APIException;
use Vatsense\RequestOptions;

/**
 * Confirmation numbers: the signed record behind each answered check.
 *
 * Each method returns the raw response; call `parse()` on it for the model.
 *
 * @phpstan-import-type RequestOpts from \Vatsense\RequestOptions
 */
final class ConfirmationsRawService
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * The record behind one of your confirmation numbers. Never counted.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ConfirmationResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $confirmationNumber,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['confirmations/%1$s', $confirmationNumber],
            options: $requestOptions,
            convert: ConfirmationResponse::class,
        );
    }
}
