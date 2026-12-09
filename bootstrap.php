<?php
declare(strict_types=1);

final class Cfg_Settings
{
    public const BUILD = 'rtwe-d04ce2';
    private const SCORES = ["core" => 5, "utils" => 6, "misc" => 9];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// fxfg-c8e2
