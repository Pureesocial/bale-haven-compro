<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['name', 'email', 'password', 'role', 'permissions', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    public const PERMISSIONS = [
        'leads.view' => 'Melihat prospek',
        'leads.edit' => 'Mengubah status, kategori & catatan prospek',
        'leads.delete' => 'Menghapus prospek',
        'leads.export' => 'Export prospek ke Excel',
        'units.manage' => 'Mengelola tipe unit, harga & foto',
        'content.manage' => 'Mengedit konten situs (teks & gambar)',
        'users.manage' => 'Mengelola pengguna, peran & izin',
        'traffic.view' => 'Melihat statistik traffic website',
    ];

    public const ROLES = [
        'super_admin' => ['label' => 'Master (akses penuh)', 'permissions' => ['leads.view', 'leads.edit', 'leads.delete', 'leads.export',         'units.manage', 'content.manage', 'users.manage', 'traffic.view']],
        'manager' => ['label' => 'Manager', 'permissions' => ['leads.view', 'leads.edit', 'leads.delete', 'leads.export', 'units.manage', 'content.manage', 'traffic.view']],
        'sales' => ['label' => 'Sales', 'permissions' => ['leads.view', 'leads.edit']],
        'viewer' => ['label' => 'Viewer', 'permissions' => ['leads.view']],
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'permissions' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function hasPermission(string $permission): bool
    {
        return $this->is_active && ($this->isSuperAdmin() || in_array($permission, $this->permissions ?? [], true));
    }
}
