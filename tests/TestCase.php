<?php

declare(strict_types=1);

namespace Tests;

use App\Bootstrap\Builder;
use DI\Container;
use Dotenv\Dotenv;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase as BaseTestCase;
use RuntimeException;
use Symfony\Contracts\Cache\CacheInterface;
use Webmozart\Assert\Assert;

class TestCase extends BaseTestCase
{
    /** Path to test files directory. */
    public const string TEST_FILES_PATH = __DIR__ . '/_files';

    protected Container $container;
    protected CacheInterface $cache;

    protected function setUp(): void
    {
        parent::setUp();

        putenv('COMPILE_CONTAINER=false');

        Dotenv::createUnsafeImmutable(__DIR__)->safeLoad();

        $this->container = Builder::createContainer(
            dirname(__DIR__) . '/config',
            $this->filePath('cache')
        );

        $this->container->set('cache_driver', 'array');

        $cache = $this->container->get(CacheInterface::class);
        Assert::isInstanceOf($cache, CacheInterface::class);

        $this->cache = $cache;
    }

    /** Get the file path to a test file. */
    protected function filePath(string $path): string
    {
        return sprintf('%s/%s', self::TEST_FILES_PATH, $path);
    }

    /** Get the contents of a test file. */
    protected function fileContents(string $path): string
    {
        $contents = file_get_contents($this->filePath($path));

        if ($contents === false) {
            throw new RuntimeException(sprintf('Unable to read test file: %s', $path));
        }

        return $contents;
    }

    /**
     * @template TClass of object
     *
     * @param class-string<TClass> $className
     * @param class-string $as
     *
     * @return TClass&MockObject
     */
    protected function mock(string $className, ?string $as = null): mixed
    {
        $mock = $this->createMock($className);

        $this->container->set($as ?? $className, $mock);

        return $mock;
    }
}
