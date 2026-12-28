<?php

use Bale\Api\Tests\TestCase;
use Tests\Concerns\RefreshTestDatabaseSafely;

uses(TestCase::class)
    ->use(RefreshTestDatabaseSafely::class)
    ->in('Feature', 'Unit');
