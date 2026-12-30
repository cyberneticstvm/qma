<?php

namespace App\Services;

final class SiteSeo
{
    public static function indexable(): bool
    {
        return (bool) config('qma.indexable');
    }

    public static function url(string $route, array $parameters = []): string
    {
        return self::absolute(route($route, $parameters, absolute: false));
    }

    public static function canonical(array $query = []): string
    {
        $route = request()->route();
        $path = array_intersect_key($route->parameters(), array_flip($route->parameterNames()));

        return self::url($route->getName(), $path + $query);
    }

    public static function absolute(string $path): string
    {
        return rtrim(config('app.url'), '/').$path;
    }
}
