<?php

use PHPUnit\Framework\TestCase;

abstract class BaseTestCase extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
    }

    /**
     * Build a spatial Blueprint, whatever the constructor of the installed Laravel version is
     * (Laravel 12+ takes the connection as first argument).
     */
    protected function newBlueprint($table, $connection = null)
    {
        $first = (new ReflectionClass(\Illuminate\Database\Schema\Blueprint::class))
            ->getConstructor()->getParameters()[0]->getName();

        if ($first === 'connection') {
            return new \EdipoElwes\LaravelMysqlSpatial\Schema\Blueprint($connection ?: $this->getConnection(), $table);
        }

        return new \EdipoElwes\LaravelMysqlSpatial\Schema\Blueprint($table);
    }

    protected function assertException($exceptionName, $exceptionMessage = '', $exceptionCode = 0)
    {
        if (method_exists(parent::class, 'expectException')) {
            parent::expectException($exceptionName);
            parent::expectExceptionMessage($exceptionMessage);
            parent::expectExceptionCode($exceptionCode);
        } else {
            $this->setExpectedException($exceptionName, $exceptionMessage, $exceptionCode);
        }
    }
}
