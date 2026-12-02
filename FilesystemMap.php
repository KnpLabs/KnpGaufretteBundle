<?php

namespace Knp\Bundle\GaufretteBundle;

use Gaufrette\FilesystemInterface;
use Gaufrette\FilesystemMapInterface;

/**
 * Holds references to all declared filesystems
 * and allows to access them through their name.
 *
 * @template TKey of array-key = string
 *
 * @implements \IteratorAggregate<TKey, FilesystemInterface>
 */
class FilesystemMap implements \IteratorAggregate, FilesystemMapInterface
{
    /**
     * Instantiates a new filesystem map.
     *
     * @param array<TKey, FilesystemInterface> $maps
     */
    public function __construct(
        /**
         * Map of filesystems indexed by their name.
         */
        protected array $maps
    )
    {
    }

    /**
     * Retrieves a filesystem by its name.
     *
     * @param string $name name of a filesystem
     *
     * @throw \InvalidArgumentException if the filesystem does not exist
     */
    public function get($name): FilesystemInterface
    {
        if (!$this->has($name)) {
            throw new \InvalidArgumentException(sprintf('No filesystem is registered for name "%s"', $name));
        }

        return $this->maps[$name];
    }

    /**
     * @param string $name name of a filesystem
     *
     * @return bool
     */
    public function has($name): bool
    {
        return isset($this->maps[$name]);
    }

    /**
     * @return \ArrayIterator<TKey, FilesystemInterface>
     */
    public function getIterator(): \Traversable
    {
        return new \ArrayIterator($this->maps);
    }
}
