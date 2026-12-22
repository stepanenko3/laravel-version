<?php

namespace Stepanenko3\Version\Package;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider as IlluminateServiceProvider;
use Stepanenko3\Version\Package\Console\Commands\Absorb;
use Stepanenko3\Version\Package\Console\Commands\Commit;
use Stepanenko3\Version\Package\Console\Commands\Major;
use Stepanenko3\Version\Package\Console\Commands\Minor;
use Stepanenko3\Version\Package\Console\Commands\Patch;
use Stepanenko3\Version\Package\Console\Commands\Show;
use Stepanenko3\Version\Package\Console\Commands\Timestamp;
use Stepanenko3\Version\Package\Console\Commands\Version as VersionCommand;
use Stepanenko3\Version\Package\Support\Config;
use Stepanenko3\Version\Package\Support\Constants;
use PragmaRX\Yaml\Package\Yaml;

class ServiceProvider extends IlluminateServiceProvider
{
    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = false;

    /**
     * The package config.
     *
     * @var Config
     */
    protected $config;

    /**
     * Console commands to be instantiated.
     *
     * @var array
     */
    protected $commandList = [
        'stepanenko3.version.command' => VersionCommand::class,

        'stepanenko3.version.commit.command' => Commit::class,

        'stepanenko3.version.show.command' => Show::class,

        'stepanenko3.version.major.command' => Major::class,

        'stepanenko3.version.minor.command' => Minor::class,

        'stepanenko3.version.patch.command' => Patch::class,

        'stepanenko3.version.absorb.command' => Absorb::class,

        'stepanenko3.version.absorb.timestamp' => Timestamp::class,
    ];

    /**
     * Boot Service Provider.
     */
    public function boot(): void
    {
        $this->publishConfiguration();

        $this->registerBlade();
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->registerService();

        $this->loadConfig();

        $this->registerCommands();
    }

    /**
     * Get the config file path.
     *
     * @return string
     */
    protected function getConfigFile()
    {
        return config_path('version.yml');
    }

    /**
     * Get the original config file.
     *
     * @return string
     */
    protected function getConfigFileStub()
    {
        return __DIR__ . '/../config/version.yml';
    }

    /**
     * Load config.
     */
    protected function loadConfig(): void
    {
        $this->config = new Config(new Yaml());

        // Without a published config/version.yml the package defaults are used.
        $this->config->setConfigFileStub($this->getConfigFileStub());
        $this->config->setConfigFile($this->getConfigFile());

        $this->config->loadConfig();
    }

    /**
     * Configure config path.
     */
    protected function publishConfiguration(): void
    {
        $this->publishes([
            $this->getConfigFileStub() => $this->getConfigFile(),
        ]);
    }

    /**
     * Register Blade directives.
     */
    protected function registerBlade(): void
    {
        Blade::directive(
            $this->config->get('blade-directive', 'version'),
            fn ($format = Constants::DEFAULT_FORMAT) => "<?php echo app('stepanenko3.version')->format({$format}); ?>"
        );
    }

    /**
     * Register command.
     *
     * @param $commandClass string
     * @param mixed $name
     */
    protected function registerCommand($name, $commandClass): void
    {
        $this->app->singleton($name, fn () => new $commandClass());

        $this->commands($name);
    }

    /**
     * Register Artisan commands.
     */
    protected function registerCommands(): void
    {
        collect($this->commandList)->each(function ($commandClass, $key): void {
            $this->registerCommand($key, $commandClass);
        });
    }

    /**
     * Register service service.
     */
    protected function registerService(): void
    {
        $this->app->singleton('stepanenko3.version', function () {
            $version = new Version($this->config);

            $version->setConfigFileStub($this->getConfigFileStub());

            return $version;
        });
    }
}
