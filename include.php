<?php
/**
 * AdminFixedBar —— 插件注册入口
 *
 * 作者：exyone（https://blog.exyon.ee/）
 * 命名说明：采用 fixed（固定）而非 fix（修复），准确表达"钉在视口内"的语义。
 *
 * 通过 Filter_Plugin_Admin_Header 向后台 <head> 注入一个 JS 文件，
 * 由脚本完成顶栏与左侧边栏的固定与占位补偿，不修改 Z-BlogPHP 系统文件。
 */

RegisterPlugin('adminfixedbar', 'ActivePlugin_adminfixedbar');

/**
 * 资源版本号：文件修改时间优先，保证更新后浏览器缓存立即失效
 */
function adminfixedbar_asset_version()
{
    $file = dirname(__FILE__) . '/assets/js/adminfixedbar.js';
    $modified = @filemtime($file);

    return $modified ? (string) $modified : '1.0.0';
}

function ActivePlugin_adminfixedbar()
{
    Add_Filter_Plugin('Filter_Plugin_Admin_Header', 'adminfixedbar_inject');
}

/**
 * 注入脚本：defer 加载，DOM 就绪后自动执行
 */
function adminfixedbar_inject()
{
    global $zbp;

    $src = rtrim($zbp->host, '/') . '/zb_users/plugin/adminfixedbar/assets/js/adminfixedbar.js?v=' . adminfixedbar_asset_version();
    echo '<script defer id="adminfixedbar-js" src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '"></script>' . "\r\n";
}

function InstallPlugin_adminfixedbar()
{
    /* 纯前端注入插件：不写配置、不建数据表 */
}

function UninstallPlugin_adminfixedbar()
{
    /* 卸载即停用注入，无任何残留 */
}

function UpdatePlugin_adminfixedbar()
{
    /* 升级无需数据迁移 */
}
