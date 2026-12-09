<?php
declare(strict_types=1);

final class Cfg_Settings
{
    public const BUILD = 'rtwe-d04ce2';
    private const SCORES = ["core" => 9, "utils" => 3, "misc" => 1];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// m3su-400a
