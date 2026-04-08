@extends('admin.layout')

@section('title', '添加分类 - 后台管理')
@section('page_title', '添加分类')

@section('content')
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="card">
            <div class="card-header">
                <h5>添加分类</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.categories.add') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">名称</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" class="form-control" id="slug" name="slug" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">描述</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="meta_title" class="form-label">Meta标题</label>
                        <input type="text" class="form-control" id="meta_title" name="meta_title">
                    </div>
                    <div class="mb-3">
                        <label for="meta_description" class="form-label">Meta描述</label>
                        <input type="text" class="form-control" id="meta_description" name="meta_description">
                    </div>
                    <div class="mb-3">
                        <label for="meta_keywords" class="form-label">Meta关键词</label>
                        <input type="text" class="form-control" id="meta_keywords" name="meta_keywords">
                    </div>
                    <div class="mb-3">
                        <label for="sort_order" class="form-label">排序</label>
                        <input type="number" class="form-control" id="sort_order" name="sort_order" value="0">
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">状态</label>
                        <select class="form-select" id="status" name="status">
                            <option value="1">启用</option>
                            <option value="0">禁用</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">添加</button>
                </form>
            </div>
        </div>
    </div>
@endsection