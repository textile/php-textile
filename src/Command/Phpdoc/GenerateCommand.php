<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Command\Phpdoc;

use Netcarver\Textile\Website\Phpdoc\GeneratePagesAction;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Generate command.
 *
 * Generates Textile document tree from PHPDoc structure file.
 */
final class GenerateCommand extends Command
{
    public function __construct(
        private readonly GeneratePagesAction $generatePagesAction,
        ?string $name = null
    ) {
        parent::__construct($name);
    }

    /**
     * {@inheritdoc}
     */
    protected function configure(): void
    {
        $this
            ->setName('phpdoc:generate')
            ->setDescription('Generates API documentation')
            ->setHelp(<<<EOF
Reads specified PHPDoc structure.xml file, and generates Textile formatted
API documentation from it to the specified output directory. If the output
directory contains any existing files, they will be removed.
EOF
            );
    }

    /**
     * {@inheritdoc}
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->generatePagesAction->execute(
            \dirname(__DIR__, 3) . '/build/phpdoc/structure.xml',
            \dirname(__DIR__, 3) . '/source/docs/api'
        );

        return Command::SUCCESS;
    }
}
