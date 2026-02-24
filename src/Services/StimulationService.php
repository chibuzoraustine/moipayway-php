<?php

declare(strict_types=1);

namespace Moipayway\Services;

/**
 * StimulationService — 4 endpoints (sandbox/testing only)
 *   POST stimulation/collection
 *   POST stimulation/transfer
 *   POST stimulation/sva/credit
 *   POST stimulation/sva/debit
 */
class StimulationService extends BaseService
{
    /** Simulate a collection event. @param array<string, mixed> $params @return array<string, mixed> */
    public function collection(array $params): array
    {
        return $this->post('stimulation/collection', $params);
    }

    /** Simulate a transfer event. @param array<string, mixed> $params @return array<string, mixed> */
    public function transfer(array $params): array
    {
        return $this->post('stimulation/transfer', $params);
    }

    /** Simulate a static virtual account credit. @param array<string, mixed> $params @return array<string, mixed> */
    public function svaCredit(array $params): array
    {
        return $this->post('stimulation/sva/credit', $params);
    }

    /** Simulate a static virtual account debit. @param array<string, mixed> $params @return array<string, mixed> */
    public function svaDebit(array $params): array
    {
        return $this->post('stimulation/sva/debit', $params);
    }
}
