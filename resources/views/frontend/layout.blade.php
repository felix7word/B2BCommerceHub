<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', '捕鼠器B2B企业站')</title>
    <meta name="description" content="@yield('meta_description', '专业的捕鼠器供应商，提供高品质的灭鼠设备和解决方案')">
    <meta name="keywords" content="@yield('meta_keywords', '捕鼠器,灭鼠设备,灭鼠解决方案,B2B')">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #2c3e50;
        }
        .navbar-brand, .nav-link {
            color: #fff !important;
        }
        .hero-section {
            background-color: #3498db;
            color: #fff;
            padding: 100px 0;
        }
        .product-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .product-card img {
            height: 200px;
            object-fit: cover;
        }
        .footer {
            background-color: #2c3e50;
            color: #fff;
            padding: 30px 0;
        }
        .btn-primary {
            background-color: #3498db;
            border-color: #3498db;
        }
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">捕鼠器供应商</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">首页</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products') }}">产品中心</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">联系我们</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h3>关于我们</h3>
                    <p>专业的捕鼠器供应商，提供高品质的灭鼠设备和解决方案，为企业客户提供全方位的灭鼠服务。</p>
                </div>
                <div class="col-md-4">
                    <h3>联系方式</h3>
                    <p>电话: 400-123-4567</p>
                    <p>邮箱: info@mousetrap.com</p>
                    <p>地址: 北京市朝阳区建国路88号</p>
                </div>
                <div class="col-md-4">
                    <h3>快速链接</h3>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-white">首页</a></li>
                        <li><a href="{{ route('products') }}" class="text-white">产品中心</a></li>
                        <li><a href="{{ route('contact') }}" class="text-white">联系我们</a></li>
                    </ul>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-12 text-center">
                    <p>&copy; {{ date('Y') }} 捕鼠器供应商. 保留所有权利.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>