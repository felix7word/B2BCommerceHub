@extends('frontend.layout')

@section('title', '联系我们 - 捕鼠器供应商')
@section('meta_description', '联系我们获取更多关于捕鼠器产品和解决方案的信息')
@section('meta_keywords', '联系我们,联系方式,留言板,B2B')

@section('content')
    <section class="py-10">
        <div class="container">
            <h2 class="text-center mb-6">联系我们</h2>
            
            <div class="row">
                <!-- Contact Form -->
                <div class="col-md-6">
                    <h3>发送留言</h3>
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('contact.send') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">姓名</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">邮箱</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="company" class="form-label">公司</label>
                            <input type="text" class="form-control" id="company" name="company">
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">电话</label>
                            <input type="text" class="form-control" id="phone" name="phone">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">留言</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">发送留言</button>
                    </form>
                </div>
                
                <!-- Contact Information -->
                <div class="col-md-6">
                    <h3>联系方式</h3>
                    <div class="mb-4">
                        <h4>公司信息</h4>
                        <p>公司名称: 捕鼠器供应商有限公司</p>
                        <p>地址: 北京市朝阳区建国路88号</p>
                        <p>电话: 400-123-4567</p>
                        <p>邮箱: info@mousetrap.com</p>
                        <p>营业时间: 周一至周五 9:00-18:00</p>
                    </div>
                    <div class="mb-4">
                        <h4>服务范围</h4>
                        <p>我们为以下行业提供专业的灭鼠解决方案：</p>
                        <ul class="list-group">
                            <li class="list-group-item">食品加工行业</li>
                            <li class="list-group-item">餐饮行业</li>
                            <li class="list-group-item">仓储物流行业</li>
                            <li class="list-group-item">酒店行业</li>
                            <li class="list-group-item">医院行业</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection