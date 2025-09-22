@extends('frontend.layouts.app')

@section('content')
    <div class="py-4">
        <div class="container">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-center">Income category list</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>name</th>
                                <th>slug</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $index => $category)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $category->in_cate_name }}</td>
                                    <td>{{ $category->in_cate_slug }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
