<?php

use VV\AnchorNavigation\Tests\TestCase;

uses(TestCase::class)->in(__DIR__);

function heading(int $level, string $text): array
{
    return [
        'type' => 'heading',
        'attrs' => ['level' => $level],
        'content' => [['type' => 'text', 'text' => $text]],
    ];
}
