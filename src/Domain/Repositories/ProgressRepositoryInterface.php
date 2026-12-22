<?php

declare(strict_types=1);

namespace App\Domain\Repositories;

use App\Domain\Entities\PlayerProgress;

interface ProgressRepositoryInterface
{
    public function getProgressByPlayerAndQuest(int $playerId, int $questId): ?PlayerProgress;

    public function getProgressForUpdate(int $playerId, int $questId): ?PlayerProgress;

    public function createProgress(int $playerId, int $questId, int $startNodeId): void;

    public function updateCurrentNodeIfMatches(int $progressId, int $expectedNodeId, int $newNodeId): bool;

    public function runInTransaction(callable $callback): mixed;
}