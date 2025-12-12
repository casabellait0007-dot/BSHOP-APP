<?php
// app/helpers.php

if (!function_exists('get_permission_category')) {
    function get_permission_category($permissionName)
    {
        $categories = [
            'view' => 'View Operations',
            'create' => 'Create Operations',
            'update' => 'Update Operations',
            'delete' => 'Delete Operations',
            'manage' => 'Management Operations',
            'approve' => 'Approval Operations',
            'dashboard' => 'Dashboard Access',
            'settings' => 'Settings Management',
            'profile' => 'Profile Management',
            'product' => 'Product Operations',
            'category' => 'Category Operations',
            'brand' => 'Brand Operations',
            'order' => 'Order Operations',
            'user' => 'User Operations',
            'merchant' => 'Merchant Operations',
            'role' => 'Role Operations',
            'permission' => 'Permission Operations',
            'analytics' => 'Analytics Access',
        ];
        
        foreach ($categories as $key => $category) {
            if (str_contains(strtolower($permissionName), $key)) {
                return $category;
            }
        }
        
        return 'General Operations';
    }
}

if (!function_exists('get_permission_icon')) {
    function get_permission_icon($permissionName)
    {
        $icons = [
            'view' => 'eye',
            'create' => 'plus-circle',
            'update' => 'edit',
            'delete' => 'trash',
            'manage' => 'cog',
            'approve' => 'check-circle',
            'dashboard' => 'tachometer-alt',
            'settings' => 'sliders-h',
            'profile' => 'user',
            'product' => 'box',
            'category' => 'folder',
            'brand' => 'copyright',
            'order' => 'shopping-cart',
            'user' => 'users',
            'merchant' => 'store',
            'role' => 'user-tag',
            'permission' => 'key',
            'analytics' => 'chart-line',
        ];
        
        foreach ($icons as $key => $icon) {
            if (str_contains(strtolower($permissionName), $key)) {
                return $icon;
            }
        }
        
        return 'key';
    }
}