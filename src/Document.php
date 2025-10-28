<?php

declare(strict_types=1);

namespace Elastic\Elasticsearch\Document;

use Elastic;

/**
 * @final
 * @class Document
 * @implements Elastic\Elasticsearch\Document\Contract\Document
 */
final class Document implements Elastic\Elasticsearch\Document\Contract\Document
{
    /**
     * @var string
     */
    private string $id;

    /**
     * @var array
     */
    private array $document;

    /**
     * @param string $id
     * @param array $document
     */
    public function __construct(string $id, array $document)
    {
        $this->id = $id;
        $this->document = $document;
    }

    public function id(): string
    {
        return $this->id;
    }

    /**
     * @return array
     */
    public function document(): array
    {
        return $this->document;
    }
}
