<?php

declare(strict_types=1);

namespace Elastic\Elasticsearch\Document\Repository\Contract;

use Elastic;

/**
 * @class BulkRepository
 */
interface BulkRepository
{
    /**
     * @param string $index
     * @param Elastic\Elasticsearch\Document\Contract\Documents $documents
     * @return self
     */
    public function create(string $index, Elastic\Elasticsearch\Document\Contract\Documents $documents): self;
}
