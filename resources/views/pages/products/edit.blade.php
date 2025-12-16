@extends('layouts.app')

@section('title', 'Edit Product')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/bootstrap-daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-timepicker/css/bootstrap-timepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-tagsinput/dist/bootstrap-tagsinput.css') }}">
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Advanced Forms</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="#">Forms</a></div>
                <div class="breadcrumb-item">Products</div>
            </div>
        </div>

        <div class="section-body">
            <h2 class="section-title">Products</h2>

            <div class="card">
                <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card-header">
                        <h4>Input Text</h4>
                    </div>

                    <div class="card-body">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   name="name"
                                   value="{{ old('name', $product->name) }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Price</label>
                            <input type="number"
                                   class="form-control @error('price') is-invalid @enderror"
                                   name="price"
                                   value="{{ old('price', $product->price) }}">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Stock</label>
                            <input type="number"
                                   class="form-control @error('stock') is-invalid @enderror"
                                   name="stock"
                                   value="{{ old('stock', $product->stock) }}">
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <div class="selectgroup w-100">
                                <label class="selectgroup-item">
                                    <input type="radio" name="category" value="food" class="selectgroup-input"
                                           {{ old('category', $product->category) == 'food' ? 'checked' : '' }}>
                                    <span class="selectgroup-button">Food</span>
                                </label>

                                <label class="selectgroup-item">
                                    <input type="radio" name="category" value="drink" class="selectgroup-input"
                                           {{ old('category', $product->category) == 'drink' ? 'checked' : '' }}>
                                    <span class="selectgroup-button">Drink</span>
                                </label>

                                <label class="selectgroup-item">
                                    <input type="radio" name="category" value="snack" class="selectgroup-input"
                                           {{ old('category', $product->category) == 'snack' ? 'checked' : '' }}>
                                    <span class="selectgroup-button">Snack</span>
                                </label>
                            </div>
                            @error('category')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Current Photo</label><br>
                            @if (!empty($product->image))
                                <img src="{{ asset('storage/products/'.$product->image) }}"
                                     alt="Product Image"
                                     width="120"
                                     class="img-thumbnail">
                            @else
                                <span class="badge badge-danger">No Image</span>
                            @endif
                        </div>

                        <div class="form-group">
                            <label>Change Photo (optional)</label>
                            <input type="file"
                                   class="form-control @error('image') is-invalid @enderror"
                                   name="image"
                                   accept=".png,.jpg,.jpeg">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer text-right">
                        <button class="btn btn-primary">Submit</button>
                        <a href="{{ route('product.index') }}" class="btn btn-secondary">Back</a>
                    </div>
                </form>
            </div>

        </div>
    </section>
</div>
@endsection

@push('scripts')
@endpush
