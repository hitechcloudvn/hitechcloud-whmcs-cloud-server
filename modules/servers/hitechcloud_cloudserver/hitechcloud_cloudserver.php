<?php

/**
 * HiTechCloud Cloud servers (Cloud VPS, Cloud Server, VMs, OpenClaw) — WHMCS provisioning module (hitechcloud_cloudserver).
 *
 * Resells HiTechCloud Cloud servers (Cloud VPS, Cloud Server, VMs, OpenClaw) through the User API. Requires the core addon
 * (modules/addons/hitechcloud, repository hitechcloud-whmcs-core): it holds the API client,
 * the encrypted token, logging, product import and the daily sync.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

const HITECHCLOUD_CLOUDSERVER_CORE_MISSING = 'HiTechCloud core addon is not installed: install hitechcloud-whmcs-core into modules/addons/hitechcloud first.';

function hitechcloud_cloudserver_core(): ?\HiTechCloud\Reseller\Whmcs\ServerModule
{
    static $module = null;
    if ($module === null) {
        $bootstrap = (defined('ROOTDIR') ? ROOTDIR : dirname(__DIR__, 3)) . '/modules/addons/hitechcloud/bootstrap.php';
        if (!is_file($bootstrap)) {
            return null;
        }
        require_once $bootstrap;
        require_once __DIR__ . '/lib/CloudServerGroup.php';
        $module = hitechcloud_reseller_server_module(new \HiTechCloud\Reseller\Group\CloudServerGroup());
    }

    return $module;
}

/** @return array<string, mixed> */
function hitechcloud_cloudserver_MetaData(): array
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->metaData() : ['DisplayName' => 'HiTechCloud Cloud servers (Cloud VPS, Cloud Server, VMs, OpenClaw) (core missing)', 'APIVersion' => '1.1', 'RequiresServer' => false];
}

/** @return array<string, array<string, mixed>> */
function hitechcloud_cloudserver_ConfigOptions(): array
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->configOptions() : ['Core' => ['Type' => 'text', 'Description' => HITECHCLOUD_CLOUDSERVER_CORE_MISSING]];
}

/**
 * @param array<string, mixed> $params
 * @return array<int|string, string>
 */
function hitechcloud_cloudserver_ProductLoader(array $params): array
{
    $m = hitechcloud_cloudserver_core();
    if ($m === null) {
        throw new \RuntimeException(HITECHCLOUD_CLOUDSERVER_CORE_MISSING);
    }

    return $m->productLoader($params);
}

/**
 * @param array<string, mixed> $params
 * @return array{success: bool, error?: string}
 */
function hitechcloud_cloudserver_TestConnection(array $params): array
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->testConnection($params) : ['success' => false, 'error' => HITECHCLOUD_CLOUDSERVER_CORE_MISSING];
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_CreateAccount(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->create($params) : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_SuspendAccount(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->suspend($params) : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_UnsuspendAccount(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->unsuspend($params) : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_TerminateAccount(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->terminate($params) : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_ChangePackage(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->changePackage($params) : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_Renew(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->renew($params) : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/**
 * @param array<string, mixed> $params
 * @return array<string, string>
 */
function hitechcloud_cloudserver_AdminServicesTabFields(array $params): array
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->adminServicesTabFields($params) : ['HiTechCloud' => HITECHCLOUD_CLOUDSERVER_CORE_MISSING];
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_AdminServicesTabFieldsSave(array $params): void
{
    $m = hitechcloud_cloudserver_core();
    if ($m !== null) {
        $m->adminServicesTabFieldsSave($params);
    }
}

/** @return array<string, string> */
function hitechcloud_cloudserver_AdminCustomButtonArray(): array
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->adminButtons() : [];
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_syncnow(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->syncNow($params) : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/**
 * @param array<string, mixed> $params
 * @return array<string, mixed>
 */
function hitechcloud_cloudserver_ClientArea(array $params): array
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->clientArea($params) : ['templatefile' => 'templates/clientarea', 'vars' => ['hc_error' => HITECHCLOUD_CLOUDSERVER_CORE_MISSING, 'hc_actions' => [], 'hc_sections' => [], 'hc_result' => null]];
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_action_start(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->runAction($params, 'start')->whmcs() : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_action_stop(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->runAction($params, 'stop')->whmcs() : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_action_shutdown(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->runAction($params, 'shutdown')->whmcs() : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_action_reboot(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->runAction($params, 'reboot')->whmcs() : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_action_reset(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->runAction($params, 'reset')->whmcs() : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_action_resetpwd(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->runAction($params, 'resetpwd')->whmcs() : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_action_rebuild(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->runAction($params, 'rebuild')->whmcs() : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_action_console(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->runAction($params, 'console')->whmcs() : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_action_rescue(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->runAction($params, 'rescue')->whmcs() : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_action_unrescue(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->runAction($params, 'unrescue')->whmcs() : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_action_snapshot(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->runAction($params, 'snapshot')->whmcs() : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_action_backup(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->runAction($params, 'backup')->whmcs() : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_cloudserver_action_restart_app(array $params): string
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->runAction($params, 'restart_app')->whmcs() : HITECHCLOUD_CLOUDSERVER_CORE_MISSING;
}

/**
 * @param array<string, mixed> $params
 * @return array<string, mixed>
 */
function hitechcloud_cloudserver_ServiceSingleSignOn(array $params): array
{
    $m = hitechcloud_cloudserver_core();

    return $m !== null ? $m->singleSignOn($params) : ['success' => false, 'errorMsg' => HITECHCLOUD_CLOUDSERVER_CORE_MISSING];
}

