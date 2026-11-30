<?php

declare(strict_types=1);

namespace Vatsense\Confirmations;

use Vatsense\Core\Attributes\Optional;
use Vatsense\Core\Attributes\Required;
use Vatsense\Core\Concerns\SdkModel;
use Vatsense\Core\Contracts\BaseModel;

/**
 * The signed record behind a confirmation number.
 *
 * @phpstan-type ConfirmationShape = array{
 *   confirmationNumber: string,
 *   issuedAt?: string|null,
 *   accountId?: int|null,
 *   requestId?: string|null,
 *   test?: bool|null,
 *   kind?: string|null,
 *   number?: string|null,
 *   requesterNumber?: string|null,
 *   valid?: bool|null,
 *   companyName?: string|null,
 *   companyAddress?: string|null,
 *   consultationNumber?: string|null,
 *   source?: string|null,
 *   method?: string|null,
 *   register?: string|null,
 *   registerVersion?: string|null,
 *   sourceAnsweredAt?: string|null,
 *   servedFromCache?: bool|null,
 *   matchResult?: string|null,
 *   keyVersion?: int|null,
 *   format?: int|null,
 *   accountCommitment?: string|null,
 *   accountSalt?: string|null,
 *   companyDigest?: string|null,
 *   companySalt?: string|null,
 *   digest?: string|null,
 *   signature?: string|null,
 *   intact?: bool|null,
 * }
 */
final class Confirmation implements BaseModel
{
    /** @use SdkModel<ConfirmationShape> */
    use SdkModel;

    /**
     * The confirmation number, `VS-` (or `VS-TEST-` for a test key) and three groups of four.
     */
    #[Required('confirmation_number')]
    public string $confirmationNumber;

    /**
     * When the number was issued (UTC, ISO 8601 with microseconds).
     */
    #[Optional('issued_at', nullable: true)]
    public ?string $issuedAt;

    /**
     * Your account's id.
     */
    #[Optional('account_id', nullable: true)]
    public ?int $accountId;

    /**
     * The checking request's id, as its `X-Request-Id` header gave it.
     */
    #[Optional('request_id', nullable: true)]
    public ?string $requestId;

    /**
     * Whether a test key made the check.
     */
    #[Optional(nullable: true)]
    public ?bool $test;

    /**
     * `vat` or `eori`.
     */
    #[Optional(nullable: true)]
    public ?string $kind;

    /**
     * The number checked, with its country code.
     */
    #[Optional(nullable: true)]
    public ?string $number;

    /**
     * The requester VAT number sent with the check, if any.
     */
    #[Optional('requester_number', nullable: true)]
    public ?string $requesterNumber;

    /**
     * The answer: whether the number was valid.
     */
    #[Optional(nullable: true)]
    public ?bool $valid;

    /**
     * The company name as the answer gave it.
     */
    #[Optional('company_name', nullable: true)]
    public ?string $companyName;

    /**
     * The company address as the answer gave it.
     */
    #[Optional('company_address', nullable: true)]
    public ?string $companyAddress;

    /**
     * The official consultation number, when the check had one.
     */
    #[Optional('consultation_number', nullable: true)]
    public ?string $consultationNumber;

    /**
     * Which official service answered, such as `vies` or `gb`.
     */
    #[Optional(nullable: true)]
    public ?string $source;

    /**
     * How the source was reached, where recorded.
     */
    #[Optional(nullable: true)]
    public ?string $method;

    /**
     * The national register that answered, where one did.
     */
    #[Optional(nullable: true)]
    public ?string $register;

    /**
     * The date of the register's copy that answered, where one did.
     */
    #[Optional('register_version', nullable: true)]
    public ?string $registerVersion;

    /**
     * When the source gave the answer (UTC, ISO 8601 with microseconds).
     */
    #[Optional('source_answered_at', nullable: true)]
    public ?string $sourceAnsweredAt;

    /**
     * Whether the answer was served from a recent answer instead of a fresh call.
     */
    #[Optional('served_from_cache', nullable: true)]
    public ?bool $servedFromCache;

    /**
     * The overall company details match result, when the check sent `match_` details.
     */
    #[Optional('match_result', nullable: true)]
    public ?string $matchResult;

    /**
     * The version of the signing key.
     */
    #[Optional('key_version', nullable: true)]
    public ?int $keyVersion;

    /**
     * The record's format version.
     */
    #[Optional(nullable: true)]
    public ?int $format;

    /**
     * Format 2: the salted digest of the account link.
     */
    #[Optional('account_commitment', nullable: true)]
    public ?string $accountCommitment;

    /**
     * Format 2: the salt of the account link (base64).
     */
    #[Optional('account_salt', nullable: true)]
    public ?string $accountSalt;

    /**
     * Format 2: the salted digest of the company name and address.
     */
    #[Optional('company_digest', nullable: true)]
    public ?string $companyDigest;

    /**
     * Format 2: the salt of the company details (base64); null once they were removed.
     */
    #[Optional('company_salt', nullable: true)]
    public ?string $companySalt;

    /**
     * The SHA-256 of the signed record (hex).
     */
    #[Optional(nullable: true)]
    public ?string $digest;

    /**
     * The Ed25519 signature of the digest (base64).
     */
    #[Optional(nullable: true)]
    public ?string $signature;

    /**
     * Whether the stored record still matches its signature.
     */
    #[Optional(nullable: true)]
    public ?bool $intact;

    public function __construct()
    {
        $this->initialize();
    }
}
