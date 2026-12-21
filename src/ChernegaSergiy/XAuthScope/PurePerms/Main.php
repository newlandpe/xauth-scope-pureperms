<?php

/*
 *
 * __  __    _         _   _       ____
 * \ \/ /   / \  _   _| |_| |__   / ___|  ___ ___  _ __   ___
 *  \  /   / _ \| | | | __| '_ \  \___ \ / __/ _ \| '_ \ / _ \
 *  /  \  / ___ \ |_| | |_| | | |  ___) | (_| (_) | |_) |  __/
 * /_/\_\/_/   \_\__,_|\__|_| |_| |____/ \___\___/| .__/ \___|
 *                                                |_|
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
 *
 */

declare(strict_types=1);

namespace ChernegaSergiy\XAuthScope\PurePerms;

use _64FF00\PurePerms\PurePerms;
use ChernegaSergiy\XAuth\Presentation\Scope\ScopePlugin;
use ChernegaSergiy\XAuth\Domain\Event\FetchScopesEvent;

use function array_unique;
use function array_values;

final class Main extends ScopePlugin {

    private PurePerms $purePerms;

    protected function onScopeEnable(): bool {
        $purePerms = $this->getServer()->getPluginManager()->getPlugin("PurePerms");
        if (!$purePerms instanceof PurePerms) {
            $this->getLogger()->error("PurePerms plugin not found or incompatible; disabling XAuthPurePerms.");
            $this->getServer()->getPluginManager()->disablePlugin($this);
            return false;
        }

        $this->purePerms = $purePerms;
        return true;
    }

    protected function getDefaultScopes(): array {
        return [
            "ranks" => "ranks",
            "rank" => "rank",
            "permissions" => "permissions",
        ];
    }

    protected function resolveScopes(FetchScopesEvent $event): void {
        $iPlayer = $event->getPlayer() ?? $this->getServer()->getOfflinePlayer($event->getUsername());
        if ($iPlayer === null) {
            return;
        }

        $wantRanks = $this->scopes->isRequested($event, "ranks");
        $wantRank = $this->scopes->isRequested($event, "rank");

        if ($wantRanks || $wantRank) {
            $userDataMgr = $this->purePerms->getUserDataMgr();
            $group = $userDataMgr->getGroup($iPlayer);
            if ($group !== null) {
                if ($wantRanks) {
                    $expDate = $userDataMgr->getExpDate($iPlayer);
                    $this->scopes->set($event, "ranks", [
                        "group" => $group->getName(),
                        "alias" => $group->getAlias(),
                        "expires_at" => $expDate > 0 ? $expDate : null,
                    ]);
                }

                if ($wantRank) {
                    $this->scopes->set($event, "rank", $group->getName());
                }
            }
        }

        if ($this->scopes->isRequested($event, "permissions")) {
            $this->scopes->set($event, "permissions", array_values(array_unique($this->purePerms->getPermissions($iPlayer))));
        }
    }
}
