<?php

declare(strict_types=1);

namespace Storix\Modules\Story;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Story module registrar.
 */
final class StoryModule
{
    /**
     * Registers all story module services.
     */
    public function register(): void
    {
        ( new PostType() )->register();
        ( new ProductSearch() )->register();
    }
}