<?php

namespace Siteinel\Guard\Capabilities;

/**
 * Static capability metadata for the Modulus Capability Registry (readable without booting).
 *
 * @phpstan-type CapabilityList list<string>
 * @phpstan-type DriverMap array<string, list<string>>
 */
class ModuleCapabilityDescriptor
{
    /**
     * Composer package name this descriptor belongs to.
     */
    public static function packageName(): string
    {
        return 'siteinel/guard';
    }

    /**
     * Optional UI display label (e.g. modulus-ui → "Modulus").
     */
    public static function label(): ?string
    {
        return 'Siteinel';
    }

    /**
     * Optional short description for operator UI / inspect.
     */
    public static function description(): ?string
    {
        return 'Keeps AI bots out: checks the user agent, IP address and behavior of every visit.';
    }

    /**
     * Capabilities this module provides (tokens for peers to require).
     *
     * @return CapabilityList
     */
    public static function provides(): array
    {
        return ['site.protection', 'site.protection.driver:siteinel'];
    }

    /**
     * Capabilities this module requires from other enabled modules.
     *
     * @return CapabilityList
     */
    public static function requires(): array
    {
        return [];
    }

    /**
     * Domain / lifecycle event class names this module dispatches or listens for.
     *
     * @return CapabilityList
     */
    public static function events(): array
    {
        return [];
    }

    /**
     * Optional peer / companion package names (not hard Composer requires).
     *
     * @return CapabilityList
     */
    public static function peers(): array
    {
        return ['siteinel/guard-ui'];
    }

    /**
     * Interface FQCNs this module documents binding (bindings still happen in the provider).
     *
     * @return CapabilityList
     */
    public static function binds(): array
    {
        return [];
    }

    /**
     * Explicit driver map (optional). Tokens in provides with `family:name` are also indexed.
     *
     * @return DriverMap
     */
    public static function drivers(): array
    {
        return ['site.protection.driver' => ['siteinel']];
    }

    /**
     * Full descriptor payload for the Capability Registry.
     *
     * @return array{
     *     package: string,
     *     label: string|null,
     *     description: string|null,
     *     provides: CapabilityList,
     *     requires: CapabilityList,
     *     events: CapabilityList,
     *     peers: CapabilityList,
     *     binds: CapabilityList,
     *     drivers: DriverMap
     * }
     */
    public static function toArray(): array
    {
        return [
            'package' => static::packageName(),
            'label' => static::label(),
            'description' => static::description(),
            'provides' => static::provides(),
            'requires' => static::requires(),
            'events' => static::events(),
            'peers' => static::peers(),
            'binds' => static::binds(),
            'drivers' => static::drivers(),
        ];
    }
}
