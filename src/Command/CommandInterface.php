<?php
namespace Blocks\Installator\Command;

interface CommandInterface
{
    public function execute(array $args): int;
}
