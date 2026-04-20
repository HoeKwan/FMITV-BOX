# ⚠️ 该项目已停止维护，仅作备份使用 ⚠️
## ❗仅供备份与学习参考，请勿用于生产环境❗

# FMITV 项目说明

FMITV 是一个包含 **Laravel 后台管理系统** 与 **Android TV 客户端** 的影视播放项目。

- `Laravel`：Web 后台、用户体系、设备登录、API 数据接口。
- `FMITV_Box`：Android 端应用（TV/盒子），通过后台接口拉取配置与数据。

---

## 目录结构

```text
FMITV/
├─ Laravel/          # 后台（Laravel 8）
└─ FMITV_Box/        # Android 客户端（Gradle）
```

---

## 环境要求

### Laravel 后台

- PHP `^7.3|^8.0`（推荐 7.4+）
- Composer
- MySQL 5.7+ / 8.0+

### Android 客户端

- JDK 8（项目 `jvmTarget=1.8`）
- Android Studio（建议新版本）
- Android SDK（`compileSdk 34`）

---

## 一、安装与启动 Laravel 后台

以下命令在 `Laravel` 目录执行：

```bash
cd Laravel
```

### 1) 安装依赖

```bash
php composer install
```

### 2) 配置环境变量

项目当前已存在 `Laravel/.env`，请按你的服务器环境修改关键配置：

```env
APP_NAME=FMITV
APP_ENV=local
APP_DEBUG=true
APP_URL=http://your-domain-or-ip

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

CACHE_DRIVER=database
QUEUE_CONNECTION=database
SESSION_DRIVER=database
```

邮件功能如需启用，也请同步修改 `MAIL_*` 配置。

### 3) 生成应用密钥

```bash
php artisan key:generate
```

### 4) 初始化数据库（结构 + 基础数据）

先创建数据库（如 `fmitv`），然后执行：

```bash
php artisan migrate
php artisan db:seed
```

说明：
- 表结构来自 `database/schema/fmitv.mysql.schema.sql`（通过迁移脚本导入）。
- 基础数据来自 `database/seeders/sql/fmitv.base-data.mysql.sql`。

### 5) 默认管理员账号

首次 `db:seed` 会自动创建管理员（若不存在）：

- 用户名：`admin@fmitv.loc`
- 密码：`admin123456`

> 首次登录后请立即修改默认密码。

### 6) 启动后台

生产环境请使用 Nginx ，请将站点根目录指向：

- `Laravel/public`

并在站点 `server` 配置中加入以下规则：

```nginx
location / {
    try_files $uri $uri/ /index.php$is_args$query_string;
}
location ~ ^/(.*?)\.(m3u8|ts)$ {
    try_files $uri /proxy/$1.php$is_args$query_string;
}
```

---

## 二、编译 Android 客户端（FMITV_Box）

请使用AndroidStuido编译客户端APK

APK 一般在：
- `FMITV_Box/app/build/outputs/apk/debug/`
- `FMITV_Box/app/build/outputs/apk/release/`

---

## 三、客户端对接后台配置

当前 Android 客户端默认后端地址在：

- `FMITV_Box/app/src/main/java/cn/fmitv/tvbox/ui/activity/SplashActivity.java`

其中：

```java
public static final String mainUrl = "http://tv.fmitv.cn";
```

如果你使用自建后台，请将其修改为你的域名/IP（需可被设备访问），例如：

```java
public static final String mainUrl = "http://192.168.1.100:8000";
```

同时建议保证 Laravel 的 `APP_URL` 与实际部署地址一致。

---

## 四、开发建议

- 生产环境务必关闭 `APP_DEBUG`。
- 更换默认管理员密码。
- 定期备份 MySQL 数据库。
- 优先使用 HTTPS 部署（尤其对外网服务）。

