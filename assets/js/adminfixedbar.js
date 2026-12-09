/**
 * AdminFixedBar —— 后台顶栏与左侧边栏固定
 *
 * 作者：exyone（https://blog.exyon.ee/）
 * 命名说明：采用 fixed（固定）而非 fix（修复），准确表达"钉在视口内"的语义。
 *
 * 原理：官方后台的 .header 是 position:relative（随文档滚动滑出屏幕），
 * .left 是 position:absolute。本脚本注入一段样式并通过 JS 实时测量
 * 顶栏高度 / 侧栏宽度，把两者钉在视口内，同时给 .main 补偿占位，
 * 使内容区不被遮挡。
 *
 * 兼容性：不依赖特定主题尺寸（全部动态测量），官方后台与 AdminUI Plus 均可使用。
 * 行为不变承诺：只在元素存在时生效；离开页面无任何残留（纯前端注入）。
 */
(function () {
  'use strict';

  if (window.__ADMINFIXEDBAR__) {
    return;
  }
  window.__ADMINFIXEDBAR__ = true;

  var STYLE_ID = 'adminfixedbar-style';

  /**
   * 注入的固定布局样式。
   * - html.afb-active          ：顶栏固定总开关
   * - html.afb-left-fixed      ：侧栏可见时才固定（由 JS 依据 display 实时判定）
   * - --afb-header-h/--afb-gap ：JS 测量的顶栏高度与下边距，用于内容区补偿
   * - --afb-left-w             ：JS 测量的侧栏宽度
   * 选择器带 html 前缀抬高优先级，避免被主题样式表覆盖顺序影响。
   */
  var CSS = [
    'html.afb-active .header {',
    '  position: fixed;',
    '  top: 0;',
    '  left: 0;',
    '  right: 0;',
    '  margin-bottom: 0;',
    '  z-index: 9999;',
    '}',
    'html.afb-active.afb-left-fixed .left {',
    '  position: fixed;',
    '  top: var(--afb-header-h);',
    '  bottom: 0;',
    '  left: 0;',
    '  width: var(--afb-left-w);',
    '  margin: 0;',
    '  overflow-y: auto;',
    '  overflow-x: hidden;',
    '  z-index: 9998;',
    '}',
    'html.afb-active.afb-left-fixed .left #leftmenu {',
    '  padding-bottom: 20px;', /* 长菜单滚动到底不被视口下缘截断 */
    '}',
    'html.afb-active .main {',
    '  padding-top: calc(var(--afb-header-h) + var(--afb-gap));',
    '}'
  ].join('\n');

  function injectStyle() {
    if (document.getElementById(STYLE_ID)) {
      return;
    }
    var style = document.createElement('style');
    style.id = STYLE_ID;
    style.textContent = CSS;
    document.head.appendChild(style);
  }

  /** 测量并写入尺寸变量；侧栏隐藏（display:none）时不做固定 */
  function applyFixed() {
    var header = document.querySelector('.header');
    var left = document.querySelector('.left');
    if (!header) {
      return;
    }

    var root = document.documentElement;
    var headerHeight = header.offsetHeight;
    var headerGap = parseFloat(getComputedStyle(header).marginBottom) || 0;
    var leftVisible = !!(left && getComputedStyle(left).display !== 'none');
    var leftWidth = leftVisible ? Math.round(left.getBoundingClientRect().width) : 0;

    root.style.setProperty('--afb-header-h', headerHeight + 'px');
    root.style.setProperty('--afb-gap', headerGap + 'px');
    root.style.setProperty('--afb-left-w', leftWidth + 'px');
    root.classList.add('afb-active');
    root.classList.toggle('afb-left-fixed', leftVisible);
  }

  function boot() {
    if (!document.querySelector('.header')) {
      return;
    }
    injectStyle();
    applyFixed();

    // 窗口尺寸、资源加载、字体就绪都可能改变顶栏/侧栏尺寸，逐一重新测量
    window.addEventListener('resize', applyFixed);
    window.addEventListener('load', applyFixed);
    if (document.fonts && document.fonts.ready && document.fonts.ready.then) {
      document.fonts.ready.then(applyFixed);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
