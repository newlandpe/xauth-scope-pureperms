<?php

/*
 *
 * This program is free software: you can redistribute and/or modify
 * it under the terms of the CSSM Unlimited License v2.0.
 *
 * This license permits unlimited use, modification, and distribution
 * for any purpose while maintaining authorship attribution.
 *
 * The software is provided "as is" without warranty of any kind.
 *
 * @author Serhii Cherneha
 * @link https://chernega.eu.org/
 *
 */

declare(strict_types=1);

namespace ChernegaSergiy\XAuthScope\PurePerms;

use pocketmine\utils\Config;

use function is_bool;
use function is_string;

final class ScopeConfig {

    public function __construct(
        public readonly bool $ranksEnabled,
        public readonly string $ranksScope,
        public readonly bool $rankEnabled,
        public readonly string $rankScope,
        public readonly bool $permissionsEnabled,
        public readonly string $permissionsScope,
    ) {}

    public static function fromConfig(Config $config): self {
        return new self(
            ranksEnabled: self::readBool($config, "scopes.ranks.enabled", true),
            ranksScope: self::readString($config, "scopes.ranks.name", "ranks"),
            rankEnabled: self::readBool($config, "scopes.rank.enabled", true),
            rankScope: self::readString($config, "scopes.rank.name", "rank"),
            permissionsEnabled: self::readBool($config, "scopes.permissions.enabled", true),
            permissionsScope: self::readString($config, "scopes.permissions.name", "permissions"),
        );
    }

    private static function readBool(Config $config, string $path, bool $default): bool {
        $value = $config->getNested($path, $default);
        return is_bool($value) ? $value : $default;
    }

    private static function readString(Config $config, string $path, string $default): string {
        $value = $config->getNested($path, $default);
        return is_string($value) && $value !== "" ? $value : $default;
    }
}
