@extends('admin.layout')

@section('title', '浏览统计 - 后台管理')
@section('page_title', '浏览统计')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5>浏览记录</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>页面</th>
                            <th>IP地址</th>
                            <th>用户代理</th>
                            <th>来源</th>
                            <th>时间</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pageViews as $view)
                            <tr>
                                <td>{{ $view->id }}</td>
                                <td>{{ $view->page }}</td>
                                <td>{{ $view->ip }}</td>
                                <td>{{ $view->user_agent }}</td>
                                <td>{{ $view->referer }}</td>
                                <td>{{ $view->created_at }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $pageViews->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection