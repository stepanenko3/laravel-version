<?php

namespace Stepanenko3\Version\Tests;

use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use ReflectionProperty;
use Stepanenko3\Version\Package\Exceptions\GitTagNotFound;
use Stepanenko3\Version\Package\Support\Increment;
use Stepanenko3\Version\Package\Support\Timestamp;
use Stepanenko3\Version\Package\Version;
use Symfony\Component\Yaml\Yaml;

class AbsorbTest extends TestCase
{
    #[Test]
    public function version_commit_and_timestamp_are_absorbed_from_git(): void
    {
        $this->commit('First');
        $this->git('tag -a v2.3.4 -m "Release"');
        $hash = $this->commit('Second');
        // git describe gives v2.3.4-1-g<hash>: only the tag itself matches the pattern.
        $this->git('tag -a v2.3.5-beta.1+build.7 -m "Beta"');

        $this->artisan('version:absorb')->expectsOutput('Version was absorbed.')->assertSuccessful();

        $version = app('stepanenko3.version');
        $this->assertSame('version 2.3.5.beta.1+build.7 (commit ' . substr($hash, 0, 6) . ')', $version->format('full'));
        $this->assertSame(date('Y'), (string) $version->format('timestamp-year'));

        // Saved to the application config, not to the package stub.
        $saved = Yaml::parseFile($this->project . '/config/version.yml');
        $this->assertSame(2, $saved['current']['major']);
        $this->assertSame('beta.1', $saved['current']['prerelease']);
    }

    #[Test]
    public function without_tags_absorbing_fails_unless_errors_are_ignored(): void
    {
        $this->commit();

        $this->artisan('version:absorb --ignore-errors')->expectsOutput('Errors were ignored.')->assertSuccessful();

        $this->expectException(GitTagNotFound::class);
        $this->artisan('version:absorb')->run();
    }

    #[Test]
    public function in_absorb_mode_increments_are_refused(): void
    {
        $this->artisan('version:commit')->expectsOutput('Build is in git absorb mode, cannot be incremented');
        $this->assertFalse(File::exists($this->project . '/config/version.yml'));
    }

    #[Test]
    public function absorb_mode_includes_the_timestamp(): void
    {
        config(['version.mode' => 'increment', 'version.commit.mode' => 'increment']);

        // Only the timestamp is in absorb mode.
        $this->assertTrue(app('stepanenko3.version')->isInAbsorbMode());
    }

    #[Test]
    public function injected_helpers_are_used_for_what_they_are(): void
    {
        $increment = $this->createMock(Increment::class);
        $increment->expects($this->once())->method('incrementPatch')->willReturn(9);

        $version = new Version(null, null, $increment);

        $this->assertSame(9, $version->incrementPatch());
        // The timestamp helper was the given Increment object.
        $this->assertInstanceOf(Timestamp::class, (new ReflectionProperty($version, 'timestamp'))->getValue($version));
    }
}
