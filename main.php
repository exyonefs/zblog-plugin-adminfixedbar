<?php
/**
 * AdminFixedBar —— 插件后台首页
 *
 * 作者：exyone（https://blog.exyon.ee/）
 *
 * 沿用官方后台页面骨架（divMain / divHeader / divMain2），样式为官方原生样式。
 */

require '../../../zb_system/function/c_system_base.php';
require '../../../zb_system/function/c_system_admin.php';

$zbp->Load();
$action = 'root';

if (!$zbp->CheckRights($action)) {
    $zbp->ShowError(6);
    die();
}
if (!$zbp->CheckPlugin('exyone_adminfixedbar')) {
    $zbp->ShowError(48);
    die();
}

$blogtitle = '后台固定导航（AdminFixedBar）';
require $blogpath . 'zb_system/admin/admin_header.php';
require $blogpath . 'zb_system/admin/admin_top.php';

$afb_info = array(
    array('name' => '插件版本', 'value' => exyone_adminfixedbar_asset_version()),
    array('name' => '功能', 'value' => '后台顶栏与左侧边栏固定在视口内，不随页面滚动滑出屏幕'),
    array('name' => '实现方式', 'value' => 'Filter_Plugin_Admin_Header 注入一个 JS，动态测量尺寸并钉住元素、补偿内容区占位'),
    array('name' => '兼容性', 'value' => '官方后台原生样式；与 AdminUI Plus 等后台美化插件可叠加使用'),
    array('name' => '作者', 'value' => 'exyone（https://blog.exyon.ee/）'),
);
?>
<div id="divMain">
  <div class="divHeader">后台固定导航（AdminFixedBar）</div>
  <div class="SubMenu">
  </div>
  <div id="divMain2">
    <p>启用本插件后，后台顶栏与左侧边栏将固定在屏幕内，滚动长页面时始终可见。刷新任意后台页面即可生效。</p>
    <form>
      <table class="tableFull tableBorder">
        <tr>
          <th>项目</th>
          <th>内容</th>
        </tr>
        <?php foreach ($afb_info as $afb_row) { ?>
        <tr>
          <td class="td20"><?php echo htmlspecialchars($afb_row['name'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($afb_row['value'], ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <?php } ?>
      </table>
    </form>
  </div>
</div>

<?php
require $blogpath . 'zb_system/admin/admin_footer.php';
RunTime();
?>
