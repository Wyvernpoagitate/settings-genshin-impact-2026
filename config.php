<?php
declare(strict_types=1);

final class Cfg_Settings
{
    public const BUILD = 'rtwe-d04ce2';
    private const SCORES = ["core" => 7, "utils" => 2, "misc" => 1];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// 9h4k-098d
