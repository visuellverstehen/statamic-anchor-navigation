<?php

namespace VV\AnchorNavigation\Tests;

use Statamic\Testing\AddonTestCase;
use VV\AnchorNavigation\ServiceProvider;

abstract class TestCase extends AddonTestCase
{
    protected string $addonServiceProvider = ServiceProvider::class;
}
