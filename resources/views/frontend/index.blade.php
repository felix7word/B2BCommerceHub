@extends('frontend.layout')

@section('title', '捕鼠器供应商 - 专业的灭鼠设备解决方案')
@section('meta_description', '专业的捕鼠器供应商，提供高品质的灭鼠设备和解决方案，为企业客户提供全方位的灭鼠服务')
@section('meta_keywords', '捕鼠器,灭鼠设备,灭鼠解决方案,B2B,企业灭鼠')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1>专业的捕鼠器供应商</h1>
            <p class="lead mt-4">提供高品质的灭鼠设备和解决方案，为企业客户提供全方位的灭鼠服务</p>
            <a href="{{ route('products') }}" class="btn btn-primary btn-lg mt-5">查看产品</a>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-10">
        <div class="container">
            <h2 class="text-center mb-6">产品分类</h2>
            <div class="row">
                @foreach($categories as $category)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <h3 class="card-title">{{ $category->name }}</h3>
                                <p class="card-text">{{ $category->description }}</p>
                                <a href="{{ route('products', $category->slug) }}" class="btn btn-primary">查看产品</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="py-10 bg-light">
        <div class="container">
            <h2 class="text-center mb-6">推荐产品</h2>
            <div class="row">
                @foreach($products as $product)
                    <div class="col-md-3 mb-4">
                        <div class="product-card">
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">¥{{ $product->price }}</p>
                                <a href="{{ route('product', $product->slug) }}" class="btn btn-primary">查看详情</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-10">
        <div class="container">
            <h2 class="text-center mb-6">关于我们</h2>
            <div class="row">
                <div class="col-md-6">
                    <p class="lead">我们是一家专业的捕鼠器供应商，致力于为企业客户提供高品质的灭鼠设备和解决方案。</p>
                    <p>多年来，我们一直专注于研发和生产高效、安全、环保的灭鼠产品，为食品加工、餐饮、仓储、物流等行业提供专业的灭鼠服务。</p>
                    <p>我们的产品经过严格的质量检测，符合国家相关标准，能够有效控制鼠患，保障企业的生产和运营安全。</p>
                </div>
                <div class="col-md-6">
                    <h3 class="mb-4">我们的优势</h3>
                    <ul class="list-group">
                        <li class="list-group-item">专业的研发团队</li>
                        <li class="list-group-item">高品质的产品</li>
                        <li class="list-group-item">完善的售后服务</li>
                        <li class="list-group-item"> competitive价格</li>
                        <li class="list-group-item">快速的交货周期</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-10 bg-light">
        <div class="container text-center">
            <h2>联系我们</h2>
            <p class="lead mb-4">如果您有任何问题或需求，欢迎随时联系我们</p>
            <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">联系我们</a>
        </div>
    </section>
@endsection