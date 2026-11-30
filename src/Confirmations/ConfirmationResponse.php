<?php

declare(strict_types=1);

namespace Vatsense\Confirmations;

use Vatsense\Core\Attributes\Required;
use Vatsense\Core\Concerns\SdkModel;
use Vatsense\Core\Contracts\BaseModel;

/**
 * @phpstan-type ConfirmationResponseShape = array{
 *   code: int,
 *   data: \Vatsense\Confirmations\Confirmation,
 *   success: bool,
 * }
 */
final class ConfirmationResponse implements BaseModel
{
    /** @use SdkModel<ConfirmationResponseShape> */
    use SdkModel;

    #[Required]
    public int $code;

    #[Required]
    public \Vatsense\Confirmations\Confirmation $data;

    #[Required]
    public bool $success;

    public function __construct()
    {
        $this->initialize();
    }
}
