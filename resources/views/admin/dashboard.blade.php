@extends('admin.layout')

@section('title', '仪表盘 - 后台管理')
@section('page_title', '仪表盘')

@section('content')
    <div class="container-fluid">
        <!-- Stats Cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">产品数量</h5>
                        <p class="card-text h2">{{ $totalProducts }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">留言数量</h5>
                        <p class="card-text h2">{{ $totalMessages }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">未读留言</h5>
                        <p class="card-text h2">{{ $unreadMessages }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">页面浏览</h5>
                        <p class="card-text h2">{{ $totalPageViews }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Page Views -->
        <div class="card mt-4">
            <div class="card-header">
                <h5>最近浏览记录</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>页面</th>
                            <th>IP地址</th>
                            <th>时间</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPageViews as $view)
                            <tr>
                                <td>{{ $view->page }}</td>
                                <td>{{ $view->ip }}</td>
                                <td>{{ $view->created_at }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection