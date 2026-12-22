<?php

/**
 * Pest bootstrap: binds {@see TestCase} to every test in this directory.
 */

use Siteinel\Guard\Tests\TestCase;

uses(TestCase::class)->in(__DIR__);
