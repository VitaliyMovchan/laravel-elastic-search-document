<?php

namespace Elastic\Elasticsearch\Document\Manager\Contract;

use Elastic;

/**
 * @class BulkManager
 */
interface BulkManager
{
    /**
     * @param string $createRunUuid
     * @param string $index
     * @param Elastic\Elasticsearch\Document\Contract\Documents $documents
     * @return void
     */
    public function create(string $createRunUuid, string $index, Elastic\Elasticsearch\Document\Contract\Documents $documents): void;
}
