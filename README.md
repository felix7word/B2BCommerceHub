# 捕鼠器B2B企业站

一个基于 Laravel 框架开发的捕鼠器B2B企业站，用于展示产品和接收客户留言。

## 功能特性

- **响应式前端**：适配各种设备尺寸，提供良好的用户体验
- **产品管理**：支持产品分类、产品列表、产品详情展示
- **后台管理**：完整的后台管理系统，包括产品管理、分类管理、留言管理、浏览统计
- **SEO优化**：每个页面都有独立的meta标签，支持产品和分类的SEO设置
- **留言系统**：支持客户提交留言，后台可查看和导出留言
- **浏览统计**：记录网站浏览记录，提供数据统计
- **Docker支持**：提供Docker配置，方便部署和运行

## 技术栈

- **框架**：Laravel 10
- **前端**：Bootstrap 5
- **数据库**：MySQL
- **容器化**：Docker

## 快速开始

### 方法一：使用Docker（推荐）

1. 确保Docker已安装并运行
2. 在项目根目录执行：
   ```bash
   docker-compose up -d
   ```
3. 访问：http://localhost

### 方法二：本地运行

1. 确保PHP 8.1+和MySQL已安装
2. 执行：
   ```bash
   composer install
   ```
3. 配置`.env`文件中的数据库连接
4. 执行：
   ```bash
   php artisan migrate
   ```
5. 执行：
   ```bash
   php artisan serve
   ```
6. 访问：http://localhost:8000

## 后台管理

- **登录地址**：http://localhost/admin/login
- **默认账号**：admin@example.com
- **默认密码**：password

## 项目结构

```
├── app/             # 应用代码
│   ├── Http/        # 控制器和中间件
│   └── Models/      # 数据模型
├── resources/       # 视图和资源
│   └── views/       # 视图文件
│       ├── frontend/ # 前端视图
│       └── admin/    # 后台视图
├── database/        # 数据库迁移和种子
├── public/          # 公共文件
├── storage/         # 存储文件
├── docker-compose.yml # Docker配置
└── Dockerfile       # Dockerfile
```

## 注意事项

- 首次运行时，需要执行数据库迁移
- 上传的产品图片会存储在`storage/app/public/products`目录
- 后台默认账号仅供测试使用，生产环境请修改密码

## 许可证

MIT