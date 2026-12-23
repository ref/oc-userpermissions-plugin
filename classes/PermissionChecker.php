<?php namespace ANIKIN\UserPermissions\Classes;

/**
 * PermissionChecker
 *
 * Centralized permission checking logic
 *
 * @package ANIKIN\UserPermissions
 * @author Constantine Anikin, mail@anikin.pro, https://anikin.pro
 */
class PermissionChecker
{
    /**
     * checks if the permission is explicitly granted.
     *
     * a parent permission does not grant its children: `transactions` gives no access
     * to `transactions.rollback`, every code has to be granted on its own.
     *
     * @param array|null $permissions Permissions array
     * @param string $permission Permission to check
     * @return bool
     */
    public static function hasPermission(?array $permissions, string $permission): bool
    {
        if ( ! is_array($permissions) || empty($permissions)) {
            return false;
        }

        if (!self::isValidPermissionCode($permission)) {
            return false;
        }

        return isset($permissions[$permission]) && $permissions[$permission] === 1;
    }

    /**
     * validates a permission code format.
     *
     * @param string $permission
     * @return bool
     */
    protected static function isValidPermissionCode(string $permission): bool
    {
        return preg_match('/^[a-z0-9._-]+$/i', $permission) === 1;
    }
}
