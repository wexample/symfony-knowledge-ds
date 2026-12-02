<?php

namespace Wexample\SymfonyKnowledgeDs\Service;

use Wexample\SymfonyDesignSystem\Service\RouteAccessService;
use Wexample\SymfonyHelpers\Attribute\WorkerSafe;
use Wexample\SymfonyKnowledge\Interface\KnowledgeRouteAccessInterface;

/**
 * A page is opened, for the knowledge, as a menu decides whether to draw its
 * entry (RouteAccessService): an entry leads only where the reader may go.
 */
#[WorkerSafe('Holds nothing: RouteAccessService keeps what it decided and resets it.')]
final readonly class DesignSystemKnowledgeRouteAccess implements KnowledgeRouteAccessInterface
{
    public function __construct(
        private RouteAccessService $routeAccess,
    ) {
    }

    public function canOpen(string $route): bool
    {
        return $this->routeAccess->canOpen($route);
    }
}
