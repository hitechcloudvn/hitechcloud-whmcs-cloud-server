# HiTechCloud Máy chủ đám mây (Cloud VPS, Cloud Server, VM, OpenClaw) cho WHMCS

[English](README.md)

Module cấp phát WHMCS `hitechcloud_cloudserver`: bán lại dịch vụ **Máy chủ đám mây (Cloud VPS, Cloud Server, VM, OpenClaw)** của HiTechCloud qua User API
công khai của my.hitechcloud.vn. Cần addon lõi
[hitechcloud-whmcs-core](https://github.com/hitechcloudvn/hitechcloud-whmcs-core) (giữ thông tin đăng nhập, HTTP client dùng SDK
PHP chính thức, nhập sản phẩm và đồng bộ hằng ngày).

## Ánh xạ hàm

| Hàm WHMCS | Việc xảy ra ở upstream |
|---|---|
| CreateAccount | `POST /order/{product}` (chu kỳ theo dịch vụ, configurable option ánh xạ sang custom field upstream), rồi trả hoá đơn bằng số dư. Chạy lại an toàn: nếu lần trước thanh toán lỗi thì chỉ trả lại đúng hoá đơn đó, không đặt đơn thứ hai |
| SuspendAccount | Tạm ngưng có thể tắt máy upstream (thiết lập "On suspend" = poweroff). |
| UnsuspendAccount | Đảo lại việc tạm ngưng đã làm (bật máy nếu đã tắt) |
| TerminateAccount | `POST /service/{id}/cancel`: gửi yêu cầu huỷ, cuối kỳ upstream hoặc ngay (thiết lập "On terminate"). Báo là đã gửi yêu cầu, không báo là đã xoá xong |
| Renew | `POST /service/{id}/renew`, trả hoá đơn bằng số dư |
| ChangePackage | Chỉ khi dịch vụ có sản phẩm mới trong `GET /service/{id}/upgrade`; nếu không thì báo lỗi rõ ràng |
| TestConnection | `GET /details` bằng token của server |
| Trang khách | Thông tin dịch vụ từ API (không hiển thị bí mật) và các thao tác bên dưới |
| Quản trị | Tab dịch vụ: mã upstream (gõ mã để liên kết dịch vụ upstream có sẵn), trạng thái, ngày hết hạn, đơn / hoá đơn, ghi chú. Nút: "Sync from HiTechCloud" và mọi thao tác bên dưới không cần nhập liệu (thao tác cần nhập liệu nằm ở trang khách) |

Đăng nhập một lần: nút "Login to panel" mở URL console VM do API trả về.



## Thao tác dịch vụ

Thao tác chỉ hiện khi `GET /service/{id}/methods` của dịch vụ đó có route tương ứng, nên khách
không thấy nút mà dịch vụ upstream không làm được.

| Khoá | Thao tác | Ai dùng | Route upstream |
|---|---|---|---|
| `start` | Bật máy | khách + quản trị | `POST /service/@id/vms/@vmid/start` or `POST /service/@id/htcpve/power` or `POST /service/@id/htcvz/power` or `POST /service/@id/fibacloud/power` |
| `stop` | Tắt máy (cưỡng bức) | khách + quản trị | `POST /service/@id/vms/@vmid/stop` or `POST /service/@id/htcpve/power` or `POST /service/@id/htcvz/power` or `POST /service/@id/fibacloud/power` |
| `shutdown` | Tắt máy an toàn | khách + quản trị | `POST /service/@id/vms/@vmid/shutdown` or `POST /service/@id/htcpve/power` or `POST /service/@id/htcvz/power` or `POST /service/@id/fibacloud/power` |
| `reboot` | Khởi động lại | khách + quản trị | `POST /service/@id/vms/@vmid/reboot` or `POST /service/@id/htcpve/power` or `POST /service/@id/htcvz/power` or `POST /service/@id/fibacloud/power` |
| `reset` | Reset cứng | khách + quản trị | `POST /service/@id/vms/@vmid/reset` or `POST /service/@id/htcpve/power` or `POST /service/@id/htcvz/power` or `POST /service/@id/fibacloud/power` |
| `resetpwd` | Đặt lại mật khẩu root | khách + quản trị | `POST /service/@id/vms/@vmid/resetpwd` |
| `rebuild` | Cài lại hệ điều hành | khách + quản trị | `POST /service/@id/vms/@vmid/rebuild` |
| `console` | Mở console | khách + quản trị | `GET /service/@id/vms/@vmid/console` |
| `rescue` | Chế độ cứu hộ | khách + quản trị | `POST /service/@id/vms/@vmid/rescue` |
| `unrescue` | Thoát cứu hộ | khách + quản trị | `POST /service/@id/vms/@vmid/unrescue` |
| `snapshot` | Tạo snapshot | khách + quản trị | `POST /service/@id/htcpve/snapshots` |
| `backup` | Tạo bản sao lưu | khách + quản trị | `POST /service/@id/htcpve/backups` |
| `restart_app` | Khởi động lại ứng dụng | khách + quản trị | `POST /service/@id/openclawmanagement/restart` |

## Cài đặt

1. Cài và cấu hình [hitechcloud-whmcs-core](https://github.com/hitechcloudvn/hitechcloud-whmcs-core) trước.
2. Giải nén `hitechcloud-whmcs-cloud-server-<version>.zip` vào thư mục gốc WHMCS (gói chứa `modules/servers/hitechcloud_cloudserver`).
3. Tuỳ chọn: System Settings → Servers → thêm server loại **hitechcloud_cloudserver**, hostname
   `api.hitechcloud.vn` hoặc `ote.hitechcloud.vn`, mật khẩu là token, nếu muốn dùng token khác
   token lưu trong addon.
4. Addons → HiTechCloud Reseller → Import: chọn sản phẩm của nhóm này (nhận theo từ khoá:
   cloud server, cloud vps, vps, vds, openclaw, hermes, cloud instance, vcloudstack, cloud service) và module `hitechcloud_cloudserver`. Hoặc tự tạo sản phẩm với module `hitechcloud_cloudserver` và chọn sản
   phẩm upstream ở "Upstream product ID".

## Thiết lập sản phẩm

| Thiết lập | Ý nghĩa |
|---|---|
| Upstream product ID | Mã sản phẩm HiTechCloud (import tự điền) |
| Billing cycle | `auto` = theo chu kỳ dịch vụ WHMCS, hoặc cố định một chu kỳ upstream |
| On suspend | `local` hoặc `poweroff` (chỉ khi dịch vụ hỗ trợ) |
| On terminate | `end` = cuối kỳ upstream, `immediate` = ngay |
| Auto-pay upstream | Trả hoá đơn upstream bằng số dư |
| Option map | `tên option WHMCS = mã custom field upstream`, mỗi dòng một cặp |
| Client actions | Cho khách dùng các thao tác ở trang khách |

## Thử trên OTE

Đặt môi trường `ote` trong addon (hoặc hostname server `ote.hitechcloud.vn`). OTE trả lời như
production nhưng mô phỏng thao tác ghi, không cấp phát và không tính tiền.

## Phát triển

Test cần core đặt cạnh module: `git clone https://github.com/hitechcloudvn/hitechcloud-whmcs-core core && composer
install --working-dir=core`, rồi chạy `core/modules/addons/hitechcloud/vendor/bin/phpunit`.

## Giấy phép

MIT, xem [LICENSE](LICENSE).
