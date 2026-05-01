<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h1 class="mb-4">Products</h1>

<!-- SEARCH -->
<form method="get" action="<?= site_url('products') ?>" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" value="<?= esc($search ?? '') ?>" class="form-control" placeholder="Search product...">
        <button class="btn btn-secondary">Search</button>
    </div>
</form>

<!-- ADD BUTTON -->
<a href="<?= site_url('products/create') ?>" class="btn btn-primary mb-3">Add Product</a>

<!-- TABLE -->
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th width="150">Actions</th>
        </tr>
    </thead>
    <tbody>

        <?php if (!empty($products)): ?>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['name'] ?></td>
                <td><?= $p['price'] ?></td>
                <td>
                    <a href="<?= site_url('products/edit/'.$p['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="<?= site_url('products/delete/'.$p['id']) ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this product?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="text-center">No products found.</td>
            </tr>
        <?php endif; ?>

    </tbody>
</table>

<!-- PAGINATION (SAFE VERSION) -->
<?php if (isset($pager)): ?>
<div class="d-flex justify-content-center">
    <?= $pager->links() ?>
</div>
<?php endif; ?>

</body>
</html>