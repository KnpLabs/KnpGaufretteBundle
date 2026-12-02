<?php

declare(strict_types=1);

namespace Knp\Bundle\GaufretteBundle\Tests\Functional;

use Gaufrette\FilesystemInterface;
use Knp\Bundle\GaufretteBundle\DependencyInjection\KnpGaufretteExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class FilesystemAutowiringTest extends TestCase
{
    /**
     * @group legacy
     */
    public function testAutowiresByConstructorArgumentName(): void
    {
        $container = $this->createContainer(['product_images']);
        $container->register('consumer', ProductImageConsumer::class)->setAutowired(true)->setPublic(true);
        $container->compile();

        $this->assertSame(
            $container->get('knp_gaufrette.filesystem_map')->get('product_images'),
            $container->get('consumer')->getFilesystem()
        );
    }

    public function testRejectsAmbiguousAutowiringAliases(): void
    {
        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('Filesystems "gaufrette.product_images_filesystem" and "gaufrette.product-images_filesystem" share the autowiring alias');

        $this->createContainer(['product_images', 'product-images'])->compile();
    }

    private function createContainer(array $names): ContainerBuilder
    {
        $container = new ContainerBuilder();
        $container->registerExtension(new KnpGaufretteExtension());
        $container->loadFromExtension('knp_gaufrette', [
            'adapters' => ['memory' => ['in_memory' => []]],
            'filesystems' => array_fill_keys($names, ['adapter' => 'memory']),
        ]);

        return $container;
    }
}

final class ProductImageConsumer
{
    private $filesystem;

    public function __construct(FilesystemInterface $productImagesFilesystem)
    {
        $this->filesystem = $productImagesFilesystem;
    }

    public function getFilesystem(): FilesystemInterface
    {
        return $this->filesystem;
    }
}
