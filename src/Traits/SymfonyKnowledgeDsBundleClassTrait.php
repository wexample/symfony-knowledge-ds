<?php

namespace Wexample\SymfonyKnowledgeDs\Traits;

use Wexample\SymfonyHelpers\Traits\BundleClassTrait;
use Wexample\SymfonyKnowledgeDs\WexampleSymfonyKnowledgeDsBundle;

trait SymfonyKnowledgeDsBundleClassTrait
{
    use BundleClassTrait;

    public static function getBundleClassName(): string
    {
        return WexampleSymfonyKnowledgeDsBundle::class;
    }
}
