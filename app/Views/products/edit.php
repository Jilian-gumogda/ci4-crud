<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2 class="mb-4">Edit Product</h2>

<!-- ERROR DISPLAY -->
<?php if (isset($validation) && $validation->getErrors()): ?>
    <div class="alert alert-danger">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>

<form action="<?= site_url('products/update/' . $product['id']) ?>" method="post">

    <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control"
               value="<?= esc($old['name'] ?? $product['name']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" class="form-control"
               value="<?= esc($old['price'] ?? $product['price']) ?>" required>
    </div>

    <button type="submit" class="btn btn-warning">Update</button>
    <a href="<?= site_url('products') ?>" class="btn btn-secondary">Back</a>

</form>

</body>
</html>