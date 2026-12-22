<?php

namespace Stepanenko3\Version\Tests;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Stepanenko3\Version\Package\Support\Constants;
use Symfony\Component\Yaml\Yaml;

class IncrementTest extends TestCase
{
    #[Test]
    public function major_minor_and_patch_are_incremented_and_saved_to_the_application_config(): void
    {
        Event::fake();
        $stub = File::get(__DIR__ . '/../src/config/version.yml');

        $this->artisan('version:patch')->expectsOutput('New patch: 1')->assertSuccessful();
        $this->artisan('version:minor')->expectsOutput('New minor version: 1')->assertSuccessful();
        $this->artisan('version:patch')->assertSuccessful();
        $this->assertSame('version 1.1.1', app('stepanenko3.version')->format('version-only'));

        $this->artisan('version:major')->expectsOutput('New major version: 2')->assertSuccessful();
        $this->assertSame('version 2.0.0', app('stepanenko3.version')->format('version-only'));

        $saved = Yaml::parseFile($this->project . '/config/version.yml');
        $this->assertSame([2, 0, 0], [$saved['current']['major'], $saved['current']['minor'], $saved['current']['patch']]);
        $this->assertSame($stub, File::get(__DIR__ . '/../src/config/version.yml'), 'the package stub is not changed');

        Event::assertDispatched(Constants::EVENT_PATCH_INCREMENTED);
        Event::assertDispatched(Constants::EVENT_MAJOR_INCREMENTED);
    }

    #[Test]
    public function the_commit_is_incremented_as_hex(): void
    {
        $this->artisan('version:commit')->expectsOutput('New commit: 100002')->assertSuccessful();
        $this->artisan('version:commit --increment-by=15')->expectsOutput('New commit: 100011')->assertSuccessful();
    }

    #[Test]
    public function the_timestamp_is_saved(): void
    {
        $this->travelTo('2026-12-22 10:20:30');

        $this->artisan('version:timestamp')->assertSuccessful();

        $this->assertSame('2026-12-22 10:20:30', app('stepanenko3.version')->format('timestamp-datetime'));
    }

    #[Test]
    public function nothing_is_in_absorb_mode(): void
    {
        $version = app('stepanenko3.version');

        $this->assertFalse($version->isInAbsorbMode());
        $this->artisan('version:absorb')->expectsOutput('Not in absorb mode, please edit your config file.');
    }

    protected function beforeConfigIsLoaded(): void
    {
        // A published config in increment mode.
        $config = Yaml::parseFile(__DIR__ . '/../src/config/version.yml');
        $config['mode'] = 'increment';
        $config['commit']['mode'] = 'increment';
        $config['current']['timestamp']['mode'] = 'increment';
        File::put($this->project . '/config/version.yml', Yaml::dump($config, 6, 2));
    }
}
