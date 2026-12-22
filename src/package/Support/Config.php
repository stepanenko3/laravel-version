<?php

namespace Stepanenko3\Version\Package\Support;

use Illuminate\Support\Collection;
use PragmaRX\Yaml\Package\Yaml;

class Config
{
    /**
     * The config loader.
     *
     * @var Yaml
     */
    protected $yaml;

    /**
     * The config file stub.
     *
     * @var string
     */
    protected $configFileStub;

    /**
     * The config file.
     *
     * @var string
     */
    protected $configFile;

    /**
     * Cache constructor.
     *
     * @param null|Yaml $yaml
     */
    public function __construct(Yaml $yaml)
    {
        $this->yaml = $yaml;
    }

    /**
     * Get config value.
     *
     * @param null|mixed $default
     * @param mixed $string
     *
     * @return \Illuminate\Config\Repository|mixed
     */
    public function get($string, $default = null)
    {
        return config("version.{$string}", $default);
    }

    /**
     * Get config root.
     *
     * @return \Illuminate\Config\Repository|mixed
     *
     * @internal param $string
     */
    public function getRoot()
    {
        return collect(config('version'))->toArray();
    }

    /**
     * Checkf it has a config value.
     *
     * @param null|mixed $default
     * @param mixed $string
     *
     * @return \Illuminate\Config\Repository|mixed
     */
    public function has($string)
    {
        return config()->has("version.{$string}");
    }

    /**
     * Set the config file stub.
     *
     * @return string
     */
    public function getConfigFileStub()
    {
        return $this->configFileStub;
    }

    /**
     * Set the config file stub.
     *
     * @param string $configFileStub
     */
    public function setConfigFileStub($configFileStub): void
    {
        $this->configFileStub = $configFileStub;
    }

    /**
     * Load package YAML configuration.
     *
     * @param null $config
     *
     * @return Collection
     */
    public function loadConfig($config = null)
    {
        if (null !== $config) {
            $this->setConfigFile($config);
        }

        // Read the package defaults while the application has no config/version.yml.
        // The file to write stays the application's (it was set to the package stub, in vendor/).
        return $this->loadToLaravelConfig($this->getConfigFile());
    }

    public function getConfigFile($file = null)
    {
        $file = $file ?: $this->configFile;

        return file_exists($file) ? $file : $this->getConfigFileStub();
    }

    /**
     * Update the config file.
     *
     * @param mixed $config
     */
    public function update($config): void
    {
        config(['version' => $config]);

        $this->yaml->saveAsYaml($config, $this->configFile, 6, 2);
    }

    /**
     * Set the current config file.
     *
     * @param mixed $file
     *
     * @return mixed
     */
    public function setConfigFile($file)
    {
        return $this->configFile = $file;
    }

    /**
     * Load YAML file to Laravel config.
     *
     * @param mixed $path
     *
     * @return mixed
     */
    protected function loadToLaravelConfig($path)
    {
        // pragmarx/yaml keeps values that are already in the config: start empty, so loading
        // another file (loadConfig($path)) replaces the version config.
        config(['version' => []]);

        return $this->yaml->loadToConfig($path, 'version');
    }
}
