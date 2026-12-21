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

use _64FF00\PurePerms\PurePerms;
use ChernegaSergiy\XAuth\Domain\Event\FetchScopesEvent;
use pocketmine\event\Listener;
use pocketmine\Server;

use function array_unique;
use function array_values;

final class ScopeListener implements Listener {

    public function __construct(
        private readonly ScopeConfig $config,
        private readonly PurePerms $purePerms,
        private readonly Server $server,
    ) {}

    public function onFetchScopes(FetchScopesEvent $event): void {
        $wantRanks = $this->config->ranksEnabled && $event->hasRequestedScope($this->config->ranksScope);
        $wantRank = $this->config->rankEnabled && $event->hasRequestedScope($this->config->rankScope);
        $wantPermissions = $this->config->permissionsEnabled && $event->hasRequestedScope($this->config->permissionsScope);

        if (!$wantRanks && !$wantRank && !$wantPermissions) {
            return;
        }

        $iPlayer = $event->getPlayer() ?? $this->server->getOfflinePlayer($event->getUsername());
        if ($iPlayer === null) {
            return;
        }

        if ($wantRanks || $wantRank) {
            $userDataMgr = $this->purePerms->getUserDataMgr();
            $group = $userDataMgr->getGroup($iPlayer);
            if ($group !== null) {
                if ($wantRanks) {
                    $expDate = $userDataMgr->getExpDate($iPlayer);
                    $event->setScopeValue($this->config->ranksScope, [
                        "group" => $group->getName(),
                        "alias" => $group->getAlias(),
                        "expires_at" => $expDate > 0 ? $expDate : null,
                    ]);
                }

                if ($wantRank) {
                    $event->setScopeValue($this->config->rankScope, $group->getName());
                }
            }
        }

        if ($wantPermissions) {
            $event->setScopeValue(
                $this->config->permissionsScope,
                array_values(array_unique($this->purePerms->getPermissions($iPlayer))),
            );
        }
    }
}
