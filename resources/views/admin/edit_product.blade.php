@extends('admin.layout')

@section('title', '编辑产品 - 后台管理')
@section('page_title', '编辑产品')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5>编辑产品</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.products.edit', $product->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">名称</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" class="form-control" id="slug" name="slug" value="{{ $product->slug }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">分类</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">价格</label>
                        <input type="number" class="form-control" id="price" name="price" step="0.01" value="{{ $product->price }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">图片</label>
                        <input type="file" class="form-control" id="image" name="image">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="mt-2" width="100" alt="{{ $product->name }}">
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">描述</label>
                        <textarea class="form-control" id="description" name="description" rows="5" required>{{ $product->description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="features" class="form-label">特性（每行一个）</label>
                        <textarea class="form-control" id="features" name="features" rows="3" placeholder="每行一个特性">@if($product->features){{ implode("\n", $product->features) }}@endif</textarea>
                        <small class="form-text text-muted">请每行输入一个特性，系统会自动转换为数组</small>
                    </div>
                    <div class="mb-3">
                        <label for="meta_title" class="form-label">Meta标题</label>
                        <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ $product->meta_title }}">
                    </div>
                    <div class="mb-3">
                        <label for="meta_description" class="form-label">Meta描述</label>
                        <input type="text" class="form-control" id="meta_description" name="meta_description" value="{{ $product->meta_description }}">
                    </div>
                    <div class="mb-3">
                        <label for="meta_keywords" class="form-label">Meta关键词</label>
                        <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" value="{{ $product->meta_keywords }}">
                    </div>
                    <div class="mb-3">
                        <label for="sort_order" class="form-label">排序</label>
                        <input type="number" class="form-control" id="sort_order" name="sort_order" value="{{ $product->sort_order }}">
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">状态</label>
                        <select class="form-select" id="status" name="status">
                            <option value="1" {{ $product->status ? 'selected' : '' }}>启用</option>
                            <option value="0" {{ !$product->status ? 'selected' : '' }}>禁用</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">保存</button>
                </form>
            </div>
        </div>
    </div>
@endsection