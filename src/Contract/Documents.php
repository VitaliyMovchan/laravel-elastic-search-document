<?php

declare(strict_types=1);

namespace Elastic\Elasticsearch\Document\Contract;

/**
 * @class Documents
 */
interface Documents
{
    /**
     * @param string $id
     * @param array $documents
     * @return self
     */
    public function documents(string $id, array $documents): self;
}
