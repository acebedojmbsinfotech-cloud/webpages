<!DOCTYPE html>
<html>
<head>
<title>Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h1 class="mb-4">Product List</h1>

<!-- Search-->
<form method="GET" action="{{ route('products.index') }}" class="d-flex mb-3">    
<input type="text" name="search" value="{{ $search }}" class="form-control me-2" placeholder="Search by name">
<button type="submit" class="btn btn-primary">Search</button> 
</form>

<!-- Add -->
<a href="{{ route('products.create') }}" class="btn btn-success mb-3">Add Product</a>

<!-- Product -->
<table class="table table-bordered table-striped">
<thead class="table-dark">

<tr>

<th>Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Actions</th>

</tr>
        
</thead>
<tbody>
        
@foreach($products as $product)

<tr>

<td>{{ $product->name }}</td>
<td>{{ $product->price }}</td>
<td>{{ $product->quantity }}</td>

<td>

<a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
<form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">

@csrf
@method('DELETE')

<button type="submit" class="btn btn-sm btn-danger">Delete</button>
</form>
</td>
</tr>
    
@endforeach
</tbody>
</table>    
</body> 
</html>
