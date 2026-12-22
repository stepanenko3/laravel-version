<?php

namespace Stepanenko3\Version\Tests;

use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\Test;
use Stepanenko3\Version\Package\Exceptions\MethodNotFound;

class VersionTest extends TestCase
{
    #[Test]
    public function it_works_without_a_published_config(): void
    {
        // The defaults from the package (absorb mode, version 1.0.0, commit 100001).
        $this->assertSame('version 1.0.0 (commit 100001)', app('stepanenko3.version')->format('version'));
        $this->assertSame('v1.0.0-100001', app('stepanenko3.version')->format('compact'));
    }

    #[Test]
    public function the_version_command_shows_the_app_version(): void
    {
        $this->artisan('version')->expectsOutput('Shop version 1.0.0 (commit 100001)')->assertSuccessful();
        $this->artisan('version:show --format=compact --suppress-app-name')->expectsOutput('v1.0.0-100001')->assertSuccessful();
    }

    #[Test]
    public function it_has_a_blade_directive(): void
    {
        $this->assertSame(
            '<?php echo app(\'stepanenko3.version\')->format(\'compact\'); ?>',
            Blade::compileString('@version(\'compact\')'),
        );
        $this->assertSame('v1.0.0-100001', Blade::render('@version(\'compact\')'));
    }

    #[Test]
    public function unknown_methods_throw(): void
    {
        $this->expectException(MethodNotFound::class);

        app('stepanenko3.version')->noSuchFormat();
    }
}
