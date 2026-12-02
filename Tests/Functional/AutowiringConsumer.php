<?php

declare(strict_types=1);

namespace Knp\Bundle\GaufretteBundle\Tests\Functional;

use Gaufrette\FilesystemInterface;
use Symfony\Component\DependencyInjection\Attribute\Target;

final class AutowiringConsumer
{
    public function __construct(
        #[Target('fooFilesystem')] public FilesystemInterface $fooFilesystem,
        #[Target('productImagesFilesystem')] public FilesystemInterface $productImagesFilesystem,
    ) {
    }
}
