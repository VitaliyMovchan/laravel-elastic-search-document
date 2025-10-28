<?php

declare(strict_types=1);

namespace Elastic\Elasticsearch\Document;

use Elastic;
use Illuminate;

/**
 * @template TKey of array-key
 * @template TValue of Elastic\Elasticsearch\Document\Document
 *
 * @template-extends Illuminate\Support\Collection<<TKey, TValue>
 */
class Documents extends Illuminate\Support\Collection implements Elastic\Elasticsearch\Document\Contract\Documents
{
    /**
     * @param string $id
     * @param array $documents
     * @return self
     */
    public function documents(string $id, array $documents): self
    {
        $documents = collect($documents)
            ->map(function (array $document) use ($id) {
                return new Elastic\Elasticsearch\Document\Document(collect($document)->get($id, ''), $document);
            });

        return new self($documents);
    }
}
