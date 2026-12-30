<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Cloud Server for WHMCS: Cloud Server from HiTechCloud as a WHMCS product: order, renewal and customer controls"></p>

# HiTechCloud Cloud Server for WHMCS

**English** · [Tiếng Việt](README.vi.md)

WHMCS provisioning module `hitechcloud_cloudserver` for resellers of HiTechCloud. It sells Cloud VPS, Cloud Server, VMs and OpenClaw, and calls the public User API of [my.hitechcloud.vn](https://my.hitechcloud.vn) to order, renew, suspend and cancel each service. It needs the core addon [hitechcloud-whmcs-core](https://github.com/hitechcloudvn/hitechcloud-whmcs-core), which stores the credentials, imports products and runs the daily sync.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-whmcs-cloud-server-en.pptx), [PDF](docs/presentation/hitechcloud-whmcs-cloud-server-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What the WHMCS module does: Order on payment; Power and console; Rebuild and rescue; Renewal and upgrade; Suspend with power off; Admin service tab"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Customer pays → Module orders → Invoice settled → Server delivered"></p>

## Function mapping

| WHMCS function | What happens upstream |
|---|---|
| CreateAccount | `POST /order/{product}` (cycle from the service, configurable options mapped to upstream custom fields), then the invoice is paid from your credit. Idempotent: a retry after a failed payment pays the same invoice, never orders twice |
| SuspendAccount | Suspend can also power the service off upstream (setting "On suspend" = poweroff). |
| UnsuspendAccount | Reverses what suspend did (power on if it powered off) |
| TerminateAccount | `POST /service/{id}/cancel`: a cancellation request, at the end of the upstream period or immediately (setting "On terminate"). Reported as a request, not as a completed deletion |
| Renew | `POST /service/{id}/renew`, invoice paid from credit |
| ChangePackage | Only if the service offers the new product in `GET /service/{id}/upgrade`; otherwise refused with a clear error |
| TestConnection | `GET /details` with the server's token |
| Client area | Service details from the API (secrets never shown) and the actions below |
| Admin | Service tab: upstream ID (type an ID to link an existing upstream service), status, next due, order / invoice, notes. Buttons: "Sync from HiTechCloud" and every action below that needs no input (actions with input are in the client area) |

Single sign-on: the "Login to panel" button opens the VM console URL returned by the API.

## Service actions

An action is shown only when `GET /service/{id}/methods` lists its route for that service, so a
client never gets a button the upstream service cannot do.

| Key | Action | Who | Upstream route |
|---|---|---|---|
| `start` | Start | client + admin | `POST /service/@id/vms/@vmid/start` or `POST /service/@id/htcpve/power` or `POST /service/@id/htcvz/power` or `POST /service/@id/fibacloud/power` |
| `stop` | Stop (force) | client + admin | `POST /service/@id/vms/@vmid/stop` or `POST /service/@id/htcpve/power` or `POST /service/@id/htcvz/power` or `POST /service/@id/fibacloud/power` |
| `shutdown` | Shut down | client + admin | `POST /service/@id/vms/@vmid/shutdown` or `POST /service/@id/htcpve/power` or `POST /service/@id/htcvz/power` or `POST /service/@id/fibacloud/power` |
| `reboot` | Reboot | client + admin | `POST /service/@id/vms/@vmid/reboot` or `POST /service/@id/htcpve/power` or `POST /service/@id/htcvz/power` or `POST /service/@id/fibacloud/power` |
| `reset` | Hard reset | client + admin | `POST /service/@id/vms/@vmid/reset` or `POST /service/@id/htcpve/power` or `POST /service/@id/htcvz/power` or `POST /service/@id/fibacloud/power` |
| `resetpwd` | Reset root password | client + admin | `POST /service/@id/vms/@vmid/resetpwd` |
| `rebuild` | Rebuild OS | client + admin | `POST /service/@id/vms/@vmid/rebuild` |
| `console` | Open console | client + admin | `GET /service/@id/vms/@vmid/console` |
| `rescue` | Rescue mode | client + admin | `POST /service/@id/vms/@vmid/rescue` |
| `unrescue` | Leave rescue | client + admin | `POST /service/@id/vms/@vmid/unrescue` |
| `snapshot` | Create snapshot | client + admin | `POST /service/@id/htcpve/snapshots` |
| `backup` | Create backup | client + admin | `POST /service/@id/htcpve/backups` |
| `restart_app` | Restart application | client + admin | `POST /service/@id/openclawmanagement/restart` |

## Installation

1. Install and configure [hitechcloud-whmcs-core](https://github.com/hitechcloudvn/hitechcloud-whmcs-core) first.
2. Unzip `hitechcloud-whmcs-cloud-server-<version>.zip` into the WHMCS root (it contains `modules/servers/hitechcloud_cloudserver`).
3. Optional: System Settings → Servers → add a server of type **hitechcloud_cloudserver** with hostname
   `api.hitechcloud.vn` or `ote.hitechcloud.vn` and the token as password, to use another token
   than the one stored in the addon.
4. Addons → HiTechCloud Reseller → Import: choose products of this group (matched by:
   cloud server, cloud vps, vps, vds, openclaw, hermes, cloud instance, vcloudstack, cloud service) and module `hitechcloud_cloudserver`. Or create a product yourself, module `hitechcloud_cloudserver`, and
   pick the upstream product in "Upstream product ID".

## Product settings

| Setting | Meaning |
|---|---|
| Upstream product ID | HiTechCloud product ID (filled in by the import) |
| Billing cycle | `auto` = the WHMCS service cycle, or a fixed upstream cycle |
| On suspend | `local` or `poweroff` (only where the service supports it) |
| On terminate | `end` = end of upstream period, `immediate` |
| Auto-pay upstream | Pay upstream invoices from your credit |
| Option map | `WHMCS option name = upstream custom field ID`, one per line |
| Client actions | Let clients use the actions in the client area |

## Testing on OTE

Set the environment to `ote` in the addon (or use `ote.hitechcloud.vn` as server hostname). OTE
answers like production but simulates writes; nothing is provisioned or billed.

## Development

Tests need the core next to the module: `git clone https://github.com/hitechcloudvn/hitechcloud-whmcs-core core
&& composer install --working-dir=core`, then `core/modules/addons/hitechcloud/vendor/bin/phpunit`.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
