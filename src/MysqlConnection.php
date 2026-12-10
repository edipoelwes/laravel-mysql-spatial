<?php

namespace EdipoElwes\LaravelMysqlSpatial;

use Doctrine\DBAL\Types\Type as DoctrineType;
use EdipoElwes\LaravelMysqlSpatial\Schema\Builder;
use EdipoElwes\LaravelMysqlSpatial\Schema\Grammars\MySqlGrammar;
use Illuminate\Database\MySqlConnection as IlluminateMySqlConnection;

class MysqlConnection extends IlluminateMySqlConnection
{
    public function __construct($pdo, $database = '', $tablePrefix = '', array $config = [])
    {
        parent::__construct($pdo, $database, $tablePrefix, $config);

        // Laravel 11+ no longer ships Doctrine DBAL integration (getDoctrineConnection was removed).
        if (class_exists(DoctrineType::class) && method_exists($this, 'getDoctrineConnection')) {
            // Prevent geometry type fields from throwing a 'type not found' error when changing them
            $geometries = [
                'geometry',
                'point',
                'linestring',
                'polygon',
                'multipoint',
                'multilinestring',
                'multipolygon',
                'geometrycollection',
                'geomcollection',
            ];
            $dbPlatform = $this->getDoctrineConnection()->getDatabasePlatform();
            foreach ($geometries as $type) {
                $dbPlatform->registerDoctrineTypeMapping($type, 'string');
            }
        }
    }

    /**
     * Get the default schema grammar instance.
     *
     * @return \Illuminate\Database\Grammar
     */
    protected function getDefaultSchemaGrammar()
    {
        $grammar = new MySqlGrammar($this);

        // Laravel 12+ grammars read the table prefix from the connection;
        // older versions require it to be set on the grammar itself.
        return method_exists($this, 'withTablePrefix') ? $this->withTablePrefix($grammar) : $grammar;
    }

    /**
     * Get a schema builder instance for the connection.
     *
     * @return \Illuminate\Database\Schema\MySqlBuilder
     */
    public function getSchemaBuilder()
    {
        if (is_null($this->schemaGrammar)) {
            $this->useDefaultSchemaGrammar();
        }

        return new Builder($this);
    }
}
