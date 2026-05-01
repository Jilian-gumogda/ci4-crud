<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2 class="mb-4">Add Product</h2>

<!-- ERROR DISPLAY -->
<?php if (isset($validation) && $validation->getErrors()): ?>
    <div class="alert alert-danger">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>

<form action="<?= site_url('products/store') ?>" method="post">

    <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control"
               value="<?= esc($old['name'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" class="form-control"
               value="<?= esc($old['price'] ?? '') ?>" required>
    </div>

    <button type="submit" class="btn btn-success">Save</button>
    <a href="<?= site_url('products') ?>" class="btn btn-secondary">Back</a>

</form>

</body>
</html>