<?php

declare(strict_types=1);

namespace Test\Fixtures\Discovery;

/**
 * A class under a discovery path whose parent does not exist (a dev-only package missing in production): autoloading
 * it throws, the discovery skips it. Not analysed by PHPStan.
 */
final class UnloadableDeclaration extends \Absent\Package\RevisionedParent {}
