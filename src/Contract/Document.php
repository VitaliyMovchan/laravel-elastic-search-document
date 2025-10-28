<?php

declare(strict_types=1);

namespace Elastic\Elasticsearch\Document\Contract;

/**
 * @class Document
 */
interface Document
{
    /**
     * @return string
     */
    public function id(): string;

    /**
     * @return array
     */
    public function document(): array;
}
