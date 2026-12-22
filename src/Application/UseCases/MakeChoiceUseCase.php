<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Domain\Repositories\ProgressRepositoryInterface;
use App\Domain\Repositories\QuestRepositoryInterface;
use Exception;

class MakeChoiceUseCase
{
    public function __construct(
        private QuestRepositoryInterface $questRepo,
        private ProgressRepositoryInterface $progressRepo
    ) {}

    public function execute(int $playerId, int $questId, int $transitionId): array
    {
        $transition = $this->questRepo->getTransitionById($transitionId);

        if (!$transition) {
            throw new Exception("Такого перехода не существует.");
        }

        $expectedNodeId = $transition->getFromNodeId();
        $newNodeId = $transition->getToNodeId();

        $this->progressRepo->runInTransaction(function () use (
            $playerId,
            $questId,
            $expectedNodeId,
            $newNodeId
        ): void {
            $progress = $this->progressRepo->getProgressForUpdate($playerId, $questId);

            if (!$progress) {
                throw new Exception("Прогресс не найден. Сначала начните квест.");
            }

            if ($progress->getCurrentNodeId() !== $expectedNodeId) {
                throw new Exception("Нельзя совершить этот переход из текущего узла.");
            }

            $updated = $this->progressRepo->updateCurrentNodeIfMatches(
                $progress->getId(),
                $expectedNodeId,
                $newNodeId
            );

            if (!$updated) {
                throw new Exception('Конфликт обновления прогресса. Повторите ход.');
            }
        });

        $nextNode = $this->questRepo->getNodeById($newNodeId);

        return [
            'message' => 'Выбор сделан',
            'node' => $nextNode
        ];
    }
}