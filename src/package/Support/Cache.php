<?php

namespace Stepanenko3\Version\Package\Support;

use Illuminate\Support\Facades\Cache as IlluminateCache;

class Cache
{
    protected $config;

    /**
     * Cache constructor.
     *
     * @param null|Config $config
     */
    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    /**
     * Add something to the cache.
     *
     * @param int $minutes
     * @param mixed $key
     * @param mixed $value
     */
    public function put($key, $value, $minutes = 10): void
    {
        IlluminateCache::put(
            $key,
            $value,
            $this->config->get('cache.time', $minutes)
        );
    }

    /**
     * Retrieve something from cache.
     *
     * @param mixed $key
     *
     * @return null|mixed
     */
    public function get($key)
    {
        return $this->config->get('cache.enabled')
            ? IlluminateCache::get($key)
            : null;
    }

    /**
     * Make the cache key.
     *
     * @param mixed $string
     *
     * @return string
     */
    public function key($string)
    {
        return $this->config->get('cache.key') . '-' . $string;
    }

    /**
     * Get the current object instance.
     */
    public function flush(): void
    {
        IlluminateCache::forget($this->key(Constants::COMMIT_CACHE_KEY));

        IlluminateCache::forget($this->key(Constants::VERSION_CACHE_KEY));
    }
}
