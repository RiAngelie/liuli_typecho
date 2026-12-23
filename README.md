# 琉璃 · Liuli

琉璃（Liuli）是一款为 Typecho 打造的玻璃拟态（Glassmorphism）博客主题：半透明磨砂玻璃卡片、柔和光斑背景、青绿与暖橙点缀，日间通透、夜间沉静。由 **Angelie** 设计与开发。

---

### 特性
- 玻璃拟态界面：`.glass` 磨砂卡片、环境光斑、高光描边、圆角与柔和投影
- 移动端自适应
- 日间 / 夜间模式（`html.dark` + `prefers-color-scheme`，可手动切换并记忆）
- 多种配色方案（`miku` / `sakura` / `amber` / `iris` / `forest`）
- 评论验证码（算术 / CF Turnstile）
- PJAX 无刷新
- 正文媒体 LazyLoad
- 自动文章目录（宽屏左侧时间轴目录栏、窄屏顶部折叠目录，支持阅读进度、滚动高亮与 PJAX）
- 代码高亮
- LaTeX 解析
- 评论邮件通知
- 邮件备份文章
- 数十个预留链接槽位
- 预设独立页面：关于（个人名片）、时间轴归档、画廊、友链

### 安装
1. 将本主题放入 Typecho 的 `usr/themes/` 目录，建议文件夹命名为 `liuli`。
2. 登录 Typecho 后台 → 外观 → 启用 **琉璃**。
3. 进入“外观 → 设置外观”按需配置头像、社交链接、Banner、水印等功能。

### 注意事项
1. 主题使用本地 `assets/css/tailwind.css`，不依赖外部 CDN。
2. 修改模板或样式后，如需重新编译 Tailwind，可执行 `npm install` 后 `npm run build:css`。
3. 评论区头像使用主题内置的 Gravatar 输出；如启用了第三方头像插件（例如 avatarUpload），其 `gravatar` 钩子照常生效，主题已屏蔽该插件在 PHP 8 下的 Deprecated 提示。

### 致谢
- **Typecho** — 轻量博客程序
