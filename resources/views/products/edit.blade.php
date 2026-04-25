<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h1 class="mb-4">Edit Product</h1>

@if ($errors->any())
<div class="alert alert-danger">
            
<ul class="mb-0">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form method="POST" action="{{ route('products.update', $product->id) }}">
@csrf
@method('PUT')

<div class="mb-3">

<label class="form-label">Name</label>
<input type="text" name="name" value="{{ $product->name }}" class="form-control">

</div>

<div class="mb-3">

<label class="form-label">Price</label>
<input type="text" name="price" value="{{ $product->price }}" class="form-control">

</div>

<div class="mb-3">

<label class="form-label">Quantity</label>
<input type="number" name="quantity" value="{{ $product->quantity }}" class="form-control">

</div>

<button type="submit" class="btn btn-primary">Update</button>
<a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>

</form>

</body>
</html>
