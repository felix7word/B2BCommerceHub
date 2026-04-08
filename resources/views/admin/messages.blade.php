@extends('admin.layout')

@section('title', '留言管理 - 后台管理')
@section('page_title', '留言管理')

@section('content')
    <div class="container-fluid">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>留言列表</h5>
                <a href="{{ route('admin.messages.export') }}" class="btn btn-primary">导出留言</a>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>姓名</th>
                            <th>邮箱</th>
                            <th>公司</th>
                            <th>电话</th>
                            <th>留言</th>
                            <th>状态</th>
                            <th>时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $message)
                            <tr>
                                <td>{{ $message->id }}</td>
                                <td>{{ $message->name }}</td>
                                <td>{{ $message->email }}</td>
                                <td>{{ $message->company }}</td>
                                <td>{{ $message->phone }}</td>
                                <td>{{ substr($message->message, 0, 50) }}...</td>
                                <td>{{ $message->read ? '已读' : '未读' }}</td>
                                <td>{{ $message->created_at }}</td>
                                <td>
                                    @if(!$message->read)
                                        <a href="{{ route('admin.messages.mark-read', $message->id) }}" class="btn btn-sm btn-primary">标记已读</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection