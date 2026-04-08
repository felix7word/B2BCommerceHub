@extends('frontend.layout')

@section('title', '{{ $product->name }} - 捕鼠器供应商')
@section('meta_description', '{{ $product->meta_description ?? $product->description }}')
@section('meta_keywords', '{{ $product->meta_keywords ?? '捕鼠器,灭鼠设备' }}')

@section('content')
    <section class="py-10">
        <div class="container">
            <div class="row">
                <!-- Product Image -->
                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
                </div>
                
                <!-- Product Details -->
                <div class="col-md-6">
                    <h2>{{ $product->name }}</h2>
                    <p class="text-muted">分类: {{ $product->category->name }}</p>
                    <p class="h4 mt-4">¥{{ $product->price }}</p>
                    <p class="mt-4">{{ $product->description }}</p>
                    
                    <!-- Product Features -->
                    @if($product->features)
                        <div class="mt-4">
                            <h3>产品特性</h3>
                            <ul class="list-group">
                                @foreach($product->features as $feature)
                                    <li class="list-group-item">{{ $feature }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <div class="mt-6">
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">联系我们</a>
                    </div>
                </div>
            </div>
            
            <!-- Related Products -->
            @if(count($relatedProducts) > 0)
                <div class="mt-10">
                    <h3>相关产品</h3>
                    <div class="row mt-4">
                        @foreach($relatedProducts as $relatedProduct)
                            <div class="col-md-3 mb-4">
                                <div class="product-card">
                                    <img src="{{ asset('storage/' . $relatedProduct->image) }}" class="card-img-top" alt="{{ $relatedProduct->name }}">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $relatedProduct->name }}</h5>
                                        <p class="card-text">¥{{ $relatedProduct->price }}</p>
                                        <a href="{{ route('product', $relatedProduct->slug) }}" class="btn btn-primary">查看详情</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection