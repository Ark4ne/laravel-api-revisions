<?php

declare(strict_types=1);

namespace Test\Fixtures\Discovery;

/**
 * A class under a discovery path extending and implementing nothing: it cannot implement `Revisioned`, so the
 * discovery never autoloads it. Loaded by no other test.
 */
final class Standalone {}
