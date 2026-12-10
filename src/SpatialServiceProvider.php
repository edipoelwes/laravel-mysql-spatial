<?php

namespace EdipoElwes\LaravelMysqlSpatial;

use Doctrine\DBAL\Types\Type as DoctrineType;
use EdipoElwes\LaravelMysqlSpatial\Connectors\ConnectionFactory;
use EdipoElwes\LaravelMysqlSpatial\Doctrine\Geometry;
use EdipoElwes\LaravelMysqlSpatial\Doctrine\GeometryCollection;
use EdipoElwes\LaravelMysqlSpatial\Doctrine\LineString;
use EdipoElwes\LaravelMysqlSpatial\Doctrine\MultiLineString;
use EdipoElwes\LaravelMysqlSpatial\Doctrine\MultiPoint;
use EdipoElwes\LaravelMysqlSpatial\Doctrine\MultiPolygon;
use EdipoElwes\LaravelMysqlSpatial\Doctrine\Point;
use EdipoElwes\LaravelMysqlSpatial\Doctrine\Polygon;
use Illuminate\Database\DatabaseManager;
use Illuminate\Database\DatabaseServiceProvider;

/**
 * Class DatabaseServiceProvider.
 */
class SpatialServiceProvider extends DatabaseServiceProvider
{
    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        // Register the framework's database services (db, db.connection, db.schema,
        // db.transactions, ...) and then swap in our connection factory, so every
        // service the current Laravel version expects stays available.
        parent::register();

        $this->app->singleton('db.factory', function ($app) {
            return new ConnectionFactory($app);
        });

        // Rebuild the manager so it picks up our factory even if it was already resolved.
        $this->app->singleton('db', function ($app) {
            return new DatabaseManager($app, $app['db.factory']);
        });

        if (class_exists(DoctrineType::class)) {
            // Prevent geometry type fields from throwing a 'type not found' error when changing them
            $geometries = [
                'geometry'           => Geometry::class,
                'point'              => Point::class,
                'linestring'         => LineString::class,
                'polygon'            => Polygon::class,
                'multipoint'         => MultiPoint::class,
                'multilinestring'    => MultiLineString::class,
                'multipolygon'       => MultiPolygon::class,
                'geometrycollection' => GeometryCollection::class,
            ];
            $typeNames = array_keys(DoctrineType::getTypesMap());
            foreach ($geometries as $type => $class) {
                if (!in_array($type, $typeNames)) {
                    DoctrineType::addType($type, $class);
                }
            }
        }
    }
}
