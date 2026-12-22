<?php

namespace Stepanenko3\Version\Package\Support;

class Constants
{
    public const MODE_INCREMENT = 'increment';

    public const MODE_ABSORB = 'absorb';

    public const VERSION_SOURCE_CONFIG = 'config';

    public const VERSION_CACHE_KEY = 'version';

    public const COMMIT_CACHE_KEY = 'commit';

    public const DEFAULT_FORMAT = 'full';

    public const VERSION_SOURCE_GIT_LOCAL = 'git-local';

    public const VERSION_SOURCE_GIT_REMOTE = 'git-remote';

    public const EVENT_VERSION_ABSORBED = 'stepanenko3:version:events:version-absorbed';

    public const EVENT_COMMIT_INCREMENTED = 'stepanenko3:version:events:commit-incremented';

    public const EVENT_MAJOR_INCREMENTED = 'stepanenko3:version:events:major-incremented';

    public const EVENT_MINOR_INCREMENTED = 'stepanenko3:version:events:minor-incremented';

    public const EVENT_PATCH_INCREMENTED = 'stepanenko3:version:events:patch-incremented';

    public const EVENT_TIMESTAMP_UPDATED = 'stepanenko3:version:events:timestamp-updated';
}
