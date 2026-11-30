<?php

declare(strict_types=1);

namespace Vatsense\Batches\BatchResultsResponse;

use Vatsense\Core\Attributes\Optional;
use Vatsense\Core\Attributes\Required;
use Vatsense\Core\Concerns\SdkModel;
use Vatsense\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   results: array<int,mixed>,
 *   hasMore: bool,
 *   object?: string|null,
 *   nextAfter?: int|null,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * The checked rows, in row order.
     *
     * @var list<\Vatsense\Batches\BatchResult> $results
     */
    #[Required(list: \Vatsense\Batches\BatchResult::class)]
    public array $results;

    /**
     * Always `list`.
     */
    #[Optional(nullable: true)]
    public ?string $object;

    #[Required('has_more')]
    public bool $hasMore;

    /**
     * Pass as `after` for the next page while `hasMore` is true.
     */
    #[Optional('next_after', nullable: true)]
    public ?int $nextAfter;

    public function __construct()
    {
        $this->initialize();
    }
}
