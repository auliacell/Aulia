<?php

namespace App\Traits;

trait HasPermissions
{
    public static function getGroupedPermissions(): array
    {
        return [
            'Akun User' => [
                'add_user' => 'Tambah akun user',
                'edit_user' => 'Edit account user',
                'delete_user' => 'Hapus akun user',
                'delete_inactive_member' => 'Delete member tidak aktif',
                'set_special_price' => 'Set harga khusus',
            ],
            'Pengaturan Sistem' => [
                'change_min_price' => 'Ganti harga paling rendah untuk user sekali pakai',
                'change_scheduler' => 'Ganti client scheduler shutdown otomatis',
                'change_rounding' => 'Ganti aturan pembulatan',
                'change_admin_account' => 'Ganti akun admin client',
                'restart_shutdown_client' => 'Pengaturan Restart/Shutdown Klien',
                'manage_logs' => 'Kelola file log',
                'change_client_permissions' => 'Ubah permisi client',
                'change_display_status' => 'Ubah Display Status di Klien',
                'change_display_price' => 'Ubah Display Harga di Klien',
                'change_server_layout' => 'Change server layout',
                'history_management' => 'History management',
                'transaction' => 'Transaksi',
            ],
            'Setting Paket' => [
                'package_settings' => 'Setting paket',
            ],
        ];
    }

    public static function getAvailablePermissions(): array
    {
        return array_merge(...array_values(self::getGroupedPermissions()));
    }

    public static function getPermissionPresets(): array
    {
        return [
            'nil' => 'Nil',
            'admin_default' => 'Preset Admin',
            'kasir_default' => 'Preset Kasir',
            'full_access' => 'Full Access',
        ];
    }

    public static function getPermissionPresetMap(): array
    {
        $map = [];

        foreach (self::getPermissionPresets() as $key => $label) {
            $map[$key] = self::getPresetPermissions($key);
        }

        return $map;
    }

    public static function getPresetPermissions(string $preset): array
    {
        $all = array_keys(self::getAvailablePermissions());

        return match ($preset) {
            'nil' => [],
            'admin_default' => [
                'add_user',
                'edit_user',
                'delete_user',
                'set_special_price',
                'change_min_price',
                'change_rounding',
                'change_client_permissions',
                'change_display_status',
                'change_display_price',
                'history_management',
                'package_settings',
            ],
            'kasir_default' => [
                'transaction',
                'change_display_status',
                'change_display_price',
                'history_management',
            ],
            'full_access' => $all,
            default => [],
        };
    }

    public static function getDefaultPermissionsByRole($role)
    {
        $defaults = [
            'superadmin' => array_keys(self::getAvailablePermissions()),
            'owner' => array_keys(self::getAvailablePermissions()),
            'admin' => [
                'add_user',
                'edit_user',
                'delete_user',
                'set_special_price',
                'change_min_price',
                'change_rounding',
                'change_client_permissions',
                'change_display_status',
                'change_display_price',
                'history_management',
                'package_settings',
            ],
            'kasir' => [
                'transaction',
                'change_display_status',
                'change_display_price',
                'history_management',
            ],
        ];

        return $defaults[$role] ?? [];
    }

    public function hasPermission($permission)
    {
        if (in_array($this->role, ['superadmin', 'owner'], true)) {
            return true;
        }

        $permissions = $this->permissions ?? [];
        return in_array($permission, $permissions, true);
    }

    public function hasAnyPermission($permissions)
    {
        if (in_array($this->role, ['superadmin', 'owner'], true)) {
            return true;
        }

        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    public function getRoleLabel()
    {
        $roles = [
            'superadmin' => 'Superadmin',
            'owner' => 'Owner',
            'admin' => 'Admin',
            'kasir' => 'Kasir',
        ];

        return $roles[$this->role] ?? $this->role;
    }
}
