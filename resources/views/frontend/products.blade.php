@extends('frontend.layout')

@section('title', '产品中心 - 捕鼠器供应商')
@section('meta_description', '专业的捕鼠器产品中心，提供多种类型的灭鼠设备和解决方案')
@section('meta_keywords', '捕鼠器产品,灭鼠设备,产品中心,B2B')

@section('content')
    <section class="py-10">
        <div class="container">
            <h2 class="text-center mb-6">产品中心</h2>
            
            <!-- Categories Filter -->
            <div class="mb-6">
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ route('products') }}" class="btn {{ empty($categorySlug) ? 'btn-primary' : 'btn-outline-primary' }}">全部产品</a>
                    @foreach($categories as $category)
                        <a href="{{ route('products', $category->slug) }}" class="btn {{ $categorySlug == $category->slug ? 'btn-primary' : 'btn-outline-primary' }}">{{ $category->name }}</a>
                    @endforeach
                </div>
            </div>
            
            <!-- Products Grid -->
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
            
            <!-- Pagination -->
            <div class="mt-6">
                {{ $products->links() }}
            </div>
        </div>
    </section>
@endsection