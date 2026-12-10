<?php

use EdipoElwes\LaravelMysqlSpatial\MysqlConnection;
use EdipoElwes\LaravelMysqlSpatial\Schema\Blueprint;
use EdipoElwes\LaravelMysqlSpatial\Schema\Grammars\MySqlGrammar;

class MySqlGrammarTest extends BaseTestCase
{
    public function testAddingGeometry()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->geometry('foo');
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` GEOMETRY not null', $statements[0]);
    }

    public function testAddingPoint()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->point('foo');
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` POINT not null', $statements[0]);
    }

    public function testAddingLinestring()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->linestring('foo');
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` LINESTRING not null', $statements[0]);
    }

    public function testAddingPolygon()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->polygon('foo');
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` POLYGON not null', $statements[0]);
    }

    public function testAddingMultipoint()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->multipoint('foo');
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` MULTIPOINT not null', $statements[0]);
    }

    public function testAddingMultiLinestring()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->multilinestring('foo');
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` MULTILINESTRING not null', $statements[0]);
    }

    public function testAddingMultiPolygon()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->multipolygon('foo');
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` MULTIPOLYGON not null', $statements[0]);
    }

    public function testAddingGeometryCollection()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->geometrycollection('foo');
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` GEOMETRYCOLLECTION not null', $statements[0]);
    }

    public function testAddingGeometryWithSrid()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->geometry('foo', 4326);
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` GEOMETRY not null srid 4326', $statements[0]);
    }

    public function testAddingPointWithSrid()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->point('foo', 4326);
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` POINT not null srid 4326', $statements[0]);
    }

    public function testAddingLinestringWithSrid()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->linestring('foo', 4326);
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` LINESTRING not null srid 4326', $statements[0]);
    }

    public function testAddingPolygonWithSrid()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->polygon('foo', 4326);
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` POLYGON not null srid 4326', $statements[0]);
    }

    public function testAddingMultipointWithSrid()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->multipoint('foo', 4326);
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` MULTIPOINT not null srid 4326', $statements[0]);
    }

    public function testAddingMultiLinestringWithSrid()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->multilinestring('foo', 4326);
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` MULTILINESTRING not null srid 4326', $statements[0]);
    }

    public function testAddingMultiPolygonWithSrid()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->multipolygon('foo', 4326);
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` MULTIPOLYGON not null srid 4326', $statements[0]);
    }

    public function testAddingGeometryCollectionWithSrid()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->geometrycollection('foo', 4326);
        $statements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` GEOMETRYCOLLECTION not null srid 4326', $statements[0]);
    }

    public function testAddRemoveSpatialIndex()
    {
        $connection = $this->getConnection();
        $blueprint = $this->newBlueprint('test', $connection);
        $blueprint->point('foo');
        $blueprint->spatialIndex('foo');
        $addStatements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $this->assertEquals(2, count($addStatements));
        $this->assertEquals('alter table `test` add spatial `test_foo_spatial`(`foo`)', $addStatements[1]);

        $blueprint->dropSpatialIndex(['foo']);
        $blueprint->dropSpatialIndex('test_foo_spatial');
        $dropStatements = $blueprint->toSql($connection, $this->getGrammar($connection));

        $expectedSql = 'alter table `test` drop index `test_foo_spatial`';
        // The statements generated by the first toSql() call may be kept or dropped
        // depending on the Laravel version, so only the drop commands are asserted.
        $drops = array_values(array_filter($dropStatements, function ($sql) use ($expectedSql) {
            return $sql === $expectedSql;
        }));
        $this->assertCount(2, $drops);
    }

    /**
     * @return Connection
     */
    protected $grammar;

    protected function getConnection()
    {
        $connection = Mockery::mock(MysqlConnection::class)->shouldIgnoreMissing();
        $connection->shouldReceive('getTablePrefix')->andReturn('');
        $connection->shouldReceive('isMaria')->andReturn(false);
        $connection->shouldReceive('getSchemaGrammar')->andReturnUsing(function () use ($connection) {
            return $this->getGrammar($connection);
        });

        return $connection;
    }

    protected function getGrammar($connection = null)
    {
        $connection = $connection ?: $this->getConnection();

        return $this->grammar ?: $this->grammar = new MySqlGrammar($connection);
    }
}
