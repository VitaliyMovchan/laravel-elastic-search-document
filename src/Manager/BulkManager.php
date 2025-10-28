<?php

declare(strict_types=1);

namespace Elastic\Elasticsearch\Document\Manager;

use Elastic;
use Exception;
use Illuminate;
use Retry;

/**
 * @final
 * @readonly
 * @class BulkManager
 * @implements Elastic\Elasticsearch\Document\Manager\Contract\BulkManager
 *
 * @private BulkRepository $bulkRepository
 * @private RetryStrategy $retryStrategy
 */
final readonly class BulkManager implements Elastic\Elasticsearch\Document\Manager\Contract\BulkManager
{
    /**
     * @param Elastic\Elasticsearch\Document\Repository\Contract\BulkRepository $bulkRepository
     * @param Retry\Service\Contract\Service $retryService
     */
    public function __construct(
        private Elastic\Elasticsearch\Document\Repository\Contract\BulkRepository $bulkRepository,
        private Retry\Service\Contract\Service $retryService,
    ) {
    }

    /**
     * @throws Exception
     */
    public function create(
        string $createRunUuid,
        string $index,
        Elastic\Elasticsearch\Document\Contract\Documents $documents
    ): void {
        traceInSpan(
            "create-index-documents",
            function () use ($createRunUuid, $index, $documents) {
                $success = $this->retryService->try(
                    name: $createRunUuid,
                    callback: function () use ($index, $documents) {
                        $this->bulkRepository->create($index, $documents);
                    },
                    options: collect()
                    // test purposes
                    // options: collect(['limit' => 3])
                );

                if ($success === false) {
                    Illuminate\Support\Facades\Log::error('The documents was not created', [
                        'index' => $index,
                        'documents' => $documents->map(
                            fn(Elastic\Elasticsearch\Document\Contract\Document $document) => $document->document()
                        )->toArray(),
                    ]);
                }
            }
        );
    }
}
