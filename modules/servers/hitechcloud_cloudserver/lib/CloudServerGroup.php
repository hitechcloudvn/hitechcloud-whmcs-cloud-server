<?php

declare(strict_types=1);

namespace HiTechCloud\Reseller\Group;

use HiTechCloud\Reseller\Action;
use HiTechCloud\Reseller\ActionResult;
use HiTechCloud\Reseller\ApiClient;
use HiTechCloud\Reseller\ServiceGroup;
use HiTechCloud\Reseller\ServiceMethods;

/**
 * Cloud Server 2026, Cloud Server AMD EPYC, Cloud VDS, Cloud Server OpenClaw, Cloud Hermes Agent,
 * Cloud Instances, vCloudStack. The same verb lives on different routes depending on the
 * platform behind the product (cloud VM API, Proxmox, Virtualizor, FibaCloud), so every action
 * lists each route family it can use and the first one the service offers wins.
 */
final class CloudServerGroup extends ServiceGroup
{
    private const VM = '/service/@id/vms/@vmid/';

    public function slug(): string
    {
        return 'cloudserver';
    }

    public function title(): array
    {
        return self::t('Cloud Server', 'Cloud Server');
    }

    public function categoryKeywords(): array
    {
        return ['cloud server', 'cloud vps', 'vps', 'vds', 'openclaw', 'hermes', 'cloud instance', 'vcloudstack', 'cloud service'];
    }

    public function actions(): array
    {
        $out = [];
        foreach ([
            'start' => [self::t('Bật máy', 'Start'), 'start', 'on'],
            'stop' => [self::t('Tắt máy (cưỡng bức)', 'Stop (force)'), 'stop', 'off'],
            'shutdown' => [self::t('Tắt máy an toàn', 'Shut down'), 'shutdown', 'shutdown'],
            'reboot' => [self::t('Khởi động lại', 'Reboot'), 'reboot', 'reboot'],
            'reset' => [self::t('Reset cứng', 'Hard reset'), 'reset', 'reset'],
        ] as $key => [$label, $pveVerb, $fibaVerb]) {
            $out[] = new Action($key, $label, [
                ['POST ' . self::VM . $key],
                ['POST /service/@id/htcpve/power'],
                ['POST /service/@id/htcvz/power'],
                ['POST /service/@id/fibacloud/power'],
            ], self::power($key, $pveVerb, $fibaVerb), true, in_array($key, ['stop', 'reset'], true));
        }
        $out[] = new Action('resetpwd', self::t('Đặt lại mật khẩu root', 'Reset root password'), [['POST ' . self::VM . 'resetpwd']],
            static function (ApiClient $api, int $id, array $in): ActionResult {
                $vm = self::vmId($api, $id, $in);
                $res = $api->post('/service/' . $id . '/vms/' . rawurlencode($vm) . '/resetpwd');
                $pw = $res['password'] ?? $res['root_password'] ?? null;

                return ActionResult::ok('password reset requested', is_string($pw) ? ['password' => $pw] : []);
            }, true, true);
        $out[] = new Action('rebuild', self::t('Cài lại hệ điều hành', 'Rebuild OS'), [['POST ' . self::VM . 'rebuild']],
            static function (ApiClient $api, int $id, array $in): ActionResult {
                $vm = self::vmId($api, $id, $in);
                $api->post('/service/' . $id . '/vms/' . rawurlencode($vm) . '/rebuild', ['template' => (string) $in['template']]);

                return ActionResult::ok('rebuild started');
            }, true, true, [Action::input('template', self::t('Mã template HĐH', 'OS template ID'))]);
        $out[] = new Action('console', self::t('Mở console', 'Open console'), [['GET ' . self::VM . 'console']],
            static function (ApiClient $api, int $id, array $in): ActionResult {
                $vm = self::vmId($api, $id, $in);
                $res = $api->get('/service/' . $id . '/vms/' . rawurlencode($vm) . '/console');
                $url = $res['console']['url'] ?? $res['url'] ?? null;
                if (!is_string($url) || !preg_match('#^https://#i', $url)) {
                    return ActionResult::fail('the platform did not return a console URL');
                }

                return ActionResult::ok('console ready', [], $url);
            });
        $out[] = new Action('rescue', self::t('Chế độ cứu hộ', 'Rescue mode'), [['POST ' . self::VM . 'rescue']],
            self::vmVerb('rescue'), true, true);
        $out[] = new Action('unrescue', self::t('Thoát cứu hộ', 'Leave rescue'), [['POST ' . self::VM . 'unrescue']],
            self::vmVerb('unrescue'));
        $out[] = new Action('snapshot', self::t('Tạo snapshot', 'Create snapshot'), [['POST /service/@id/htcpve/snapshots']],
            static function (ApiClient $api, int $id, array $in): ActionResult {
                $api->post('/service/' . $id . '/htcpve/snapshots', array_filter(['name' => (string) ($in['name'] ?? '')]));

                return ActionResult::ok('snapshot requested');
            }, true, false, [Action::input('name', self::t('Tên snapshot', 'Snapshot name'), 'text', false)]);
        $out[] = new Action('backup', self::t('Tạo bản sao lưu', 'Create backup'), [['POST /service/@id/htcpve/backups']],
            self::simple('POST', '/service/@id/htcpve/backups', [], 'backup requested'));
        $out[] = new Action('restart_app', self::t('Khởi động lại ứng dụng', 'Restart application'), [['POST /service/@id/openclawmanagement/restart']],
            self::simple('POST', '/service/@id/openclawmanagement/restart', [], 'restart requested'));

        return $out;
    }

    public function overview(ApiClient $api, int $serviceId, ServiceMethods $methods): array
    {
        $data = parent::overview($api, $serviceId, $methods);
        if ($methods->has('GET', '/service/@id/vms')) {
            $res = $api->get('/service/' . $serviceId . '/vms');
            $data['vms'] = self::vmRows($res['vms'] ?? $res);
        } elseif ($methods->has('GET', '/service/@id/htcpve/status')) {
            $data['status'] = $api->get('/service/' . $serviceId . '/htcpve/status');
        } elseif ($methods->has('GET', '/service/@id/htcvz/status')) {
            $data['status'] = $api->get('/service/' . $serviceId . '/htcvz/status');
        }

        return $data;
    }

    public function suspendRemote(ApiClient $api, int $serviceId, ServiceMethods $methods): ?string
    {
        $stop = $this->action('stop');
        if ($stop === null || !$stop->availableOn($methods)) {
            return null;
        }
        $r = $stop->run($api, $serviceId, [], $methods);

        return $r->ok ? 'upstream server powered off' : null;
    }

    public function unsuspendRemote(ApiClient $api, int $serviceId, ServiceMethods $methods): ?string
    {
        $start = $this->action('start');
        if ($start === null || !$start->availableOn($methods)) {
            return null;
        }
        $r = $start->run($api, $serviceId, [], $methods);

        return $r->ok ? 'upstream server powered on' : null;
    }

    private static function power(string $vmVerb, string $pveVerb, string $fibaVerb): callable
    {
        return static function (ApiClient $api, int $id, array $in, ServiceMethods $m) use ($vmVerb, $pveVerb, $fibaVerb): ActionResult {
            if ($m->has('POST', self::VM . $vmVerb)) {
                $vm = self::vmId($api, $id, $in);
                $api->post('/service/' . $id . '/vms/' . rawurlencode($vm) . '/' . $vmVerb);
            } elseif ($m->has('POST', '/service/@id/htcpve/power')) {
                $api->post('/service/' . $id . '/htcpve/power', array_filter(['action' => $pveVerb, 'vmid' => $in['vmid'] ?? null]));
            } elseif ($m->has('POST', '/service/@id/htcvz/power')) {
                $api->post('/service/' . $id . '/htcvz/power', ['action' => $pveVerb]);
            } else {
                $api->post('/service/' . $id . '/fibacloud/power', ['action' => $fibaVerb]);
            }

            return ActionResult::ok($vmVerb . ' requested');
        };
    }

    private static function vmVerb(string $verb): callable
    {
        return static function (ApiClient $api, int $id, array $in) use ($verb): ActionResult {
            $vm = self::vmId($api, $id, $in);
            $api->post('/service/' . $id . '/vms/' . rawurlencode($vm) . '/' . $verb);

            return ActionResult::ok($verb . ' requested');
        };
    }

    /**
     * @param mixed $vms
     * @return list<array{id: string, label: string, status: string, ip: string}>
     */
    private static function vmRows($vms): array
    {
        $out = [];
        foreach (is_array($vms) ? $vms : [] as $key => $vm) {
            if (!is_array($vm)) {
                continue;
            }
            $ip = $vm['ip'] ?? ($vm['ips'][0]['ip'] ?? ($vm['ipv4'] ?? ''));
            $out[] = [
                'id' => (string) ($vm['id'] ?? $key),
                'label' => (string) ($vm['label'] ?? $vm['hostname'] ?? $vm['name'] ?? ''),
                'status' => (string) ($vm['status'] ?? $vm['state'] ?? ''),
                'ip' => is_scalar($ip) ? (string) $ip : '',
            ];
        }

        return $out;
    }
}
