<?php

namespace Stepanenko3\Version\Tests;

use Illuminate\Support\Facades\File;
use Orchestra\Testbench\TestCase as Orchestra;
use PragmaRX\Yaml\Package\ServiceProvider as YamlServiceProvider;
use Stepanenko3\Version\Package\ServiceProvider;
use Symfony\Component\Process\Process;

abstract class TestCase extends Orchestra
{
    /** A git repository that stands in for the application (base path and config/). */
    protected string $project;

    protected function setUp(): void
    {
        parent::setUp();

        // Testbench registers providers before defineEnvironment() (and reloads the config files when the
        // console kernel boots): register the package again, as an application would, with the project paths.
        $this->app->register(ServiceProvider::class, true);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->project);

        parent::tearDown();
    }

    protected function getPackageProviders($app): array
    {
        // pragmarx/yaml is auto-discovered in an application.
        return [YamlServiceProvider::class, ServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $this->project = sys_get_temp_dir() . '/version-' . uniqid();
        File::ensureDirectoryExists($this->project . '/config');

        $this->git('init -q -b master');
        $this->git('config user.email test@example.test');
        $this->git('config user.name Test');
        $this->git('config commit.gpgsign false');
        $this->git('config tag.gpgsign false');

        $this->beforeConfigIsLoaded();

        $app->useConfigPath($this->project . '/config');
        $app->setBasePath($this->project);
        $app['config']->set('app.name', 'Shop');
    }

    /** Runs before the package reads config/version.yml. */
    protected function beforeConfigIsLoaded(): void {}

    protected function git(string $arguments): string
    {
        $process = Process::fromShellCommandline('git ' . $arguments, $this->project);
        $process->mustRun();

        return trim($process->getOutput());
    }

    protected function commit(string $message = 'Commit'): string
    {
        File::put($this->project . '/file.txt', uniqid());
        $this->git('add file.txt');
        $this->git('commit -q -m ' . escapeshellarg($message));

        return $this->git('rev-parse HEAD');
    }
}
