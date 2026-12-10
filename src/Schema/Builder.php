<?php

namespace EdipoElwes\LaravelMysqlSpatial\Schema;

use Closure;
use Illuminate\Database\Schema\Blueprint as IlluminateBlueprint;
use Illuminate\Database\Schema\MySqlBuilder;

class Builder extends MySqlBuilder
{
    /**
     * Create a new command set with a Closure.
     *
     * @param string  $table
     * @param Closure $callback
     *
     * @return Blueprint
     */
    protected function createBlueprint($table, ?Closure $callback = null)
    {
        // Laravel 12+ blueprints take the connection as first constructor argument.
        if ((new \ReflectionClass(IlluminateBlueprint::class))->getConstructor()->getParameters()[0]->getName() === 'connection') {
            return new Blueprint($this->connection, $table, $callback);
        }

        return new Blueprint($table, $callback);
    }
}
