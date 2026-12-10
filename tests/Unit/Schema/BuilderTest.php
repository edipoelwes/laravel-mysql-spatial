<?php

namespace Schema;

use BaseTestCase;
use EdipoElwes\LaravelMysqlSpatial\MysqlConnection;
use EdipoElwes\LaravelMysqlSpatial\Schema\Blueprint;
use EdipoElwes\LaravelMysqlSpatial\Schema\Builder;
use Mockery;

class BuilderTest extends BaseTestCase
{
    public function testReturnsCorrectBlueprint()
    {
        $connection = Mockery::mock(MysqlConnection::class);
        $connection->shouldReceive('getSchemaGrammar')->atLeast()->once()
            ->andReturn(Mockery::mock(\Illuminate\Database\Schema\Grammars\Grammar::class));

        $mock = Mockery::mock(Builder::class, [$connection]);
        $mock->makePartial()->shouldAllowMockingProtectedMethods();
        $blueprint = $mock->createBlueprint('test', function () {
        });

        $this->assertInstanceOf(Blueprint::class, $blueprint);
    }
}
