<?php

namespace Wexample\SymfonyKnowledgeDs\Controller\Pages;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Wexample\SymfonyKnowledge\Class\KnowledgeEntry;
use Wexample\SymfonyKnowledge\Service\KnowledgeService;
use Wexample\SymfonyKnowledgeDs\Traits\SymfonyKnowledgeDsBundleClassTrait;
use Wexample\SymfonyLoader\Controller\AbstractPagesController;

/**
 * The knowledge base, one screen made to be held in the dock beside any
 * page: what explains the page the reader is on first — its route handed
 * over (`?route=`) —, then all of it, by group, searched as it is typed.
 */
#[IsGranted('IS_AUTHENTICATED')]
#[Route(path: 'knowledge/', name: 'knowledge_')]
final class KnowledgeController extends AbstractPagesController
{
    use SymfonyKnowledgeDsBundleClassTrait;

    public const string ROUTE_INDEX = 'knowledge_index';

    /** The page the reader is on, by its route: what explains it comes first. */
    public const string QUERY_ROUTE = 'route';

    #[Route(path: '', name: 'index')]
    public function index(Request $request, KnowledgeService $knowledge): Response
    {
        $groups = $knowledge->byGroup();
        $toArray = static fn (KnowledgeEntry $entry): array => $entry->toArray();

        return $this->renderPage('index', [
            'knowledge_here' => array_map($toArray, $knowledge->forRoute((string) $request->query->get(self::QUERY_ROUTE, ''))),
            'knowledge_groups' => array_map(static fn (array $entries): array => array_map($toArray, $entries), $groups),
            // A group named by the part of the address it gathers, or the
            // directory its files stand in.
            'knowledge_group_labels' => array_combine(
                array_keys($groups),
                array_map(static fn (string $group): string => ucfirst(str_replace(['-', '_'], ' ', $group)), array_keys($groups)),
            ),
        ]);
    }
}
