<?php

namespace Wexample\SymfonyKnowledgeDs;

use Wexample\SymfonyHelpers\Class\AbstractBundle;
use Wexample\SymfonyHelpers\Helper\BundleHelper;
use Wexample\SymfonyHelpers\Interface\LoaderBundleInterface;

/**
 * The knowledge base read by people (symfony-knowledge): a screen made to be
 * held in the dock, what explains the page open first, then all of it by
 * group, searched as it is typed. And the design system's rules on who may
 * open a page, for the knowledge to lead only where the reader may go.
 *
 * Registered after symfony-knowledge: its rules replace the default ones.
 */
class WexampleSymfonyKnowledgeDsBundle extends AbstractBundle implements LoaderBundleInterface
{
    public static function getLoaderFrontPaths(): array
    {
        return [
            BundleHelper::getBundleCssAlias(static::class) => __DIR__.'/../assets/',
        ];
    }
}
