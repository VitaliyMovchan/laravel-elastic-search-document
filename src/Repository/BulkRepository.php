<?php

declare(strict_types=1);

namespace Elastico\Document\Repository;

use Elastic;
use Exception;

/**
 * @final
 * @readonly
 * @class BulkRepository
 */
final readonly class BulkRepository implements Elastic\Elasticsearch\Document\Repository\Contract\BulkRepository
{
    /**
     * @param Elastic\Elasticsearch\ClientInterface $client
     */
    public function __construct(private Elastic\Elasticsearch\ClientInterface $client)
    {
    }

    /**
     * @param string $index
     * @param Elastic\Elasticsearch\Document\Contract\Documents $documents
     * @return BulkRepository
     * @throws Elastic\Elasticsearch\Exception\ClientResponseException
     * @throws Elastic\Elasticsearch\Exception\ServerResponseException
     * @throws Exception
     */
    public function create(string $index, Elastic\Elasticsearch\Document\Contract\Documents $documents): self
    {
        $parameters = [
            'body' => [],
        ];

        /** @var Elastic\Elasticsearch\Document\Contract\Document $document */
        foreach ($documents as $document) {
            $action = [
                'create' => [
                    '_index' => $index,
                ],
            ];

            if ($document->id()) {
                $action['create']['_id'] = $document->id();
            }

            $parameters['body'][] = $action;
            $parameters['body'][] = $document->document();
        }

        $rawResult = $this->client->bulk($parameters)->asArray();

        if ($rawResult['errors'] ?? false) {
            $this->client->getLogger()->error('Create documents', [
                    'index' => $index,
                    'errors' => $rawResult['errors'],
            ]);

            throw new Exception('Create documents error.');
        }

        return $this;
    }
}
