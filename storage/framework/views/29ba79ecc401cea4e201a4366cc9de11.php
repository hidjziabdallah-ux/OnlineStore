<!DOCTYPE html>
<html>
<head>
    <title>Online Store</title>
</head>
<body>

    <h1>Our Products</h1>

    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div>
            <h3><?php echo e($product->name); ?></h3>
            <p><?php echo e($product->description); ?></p>
            <p>Price: <?php echo e($product->price); ?> TL</p>
            <p>Quantity: <?php echo e($product->quantity); ?></p>
        </div>
        <hr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p>No products found.</p>
    <?php endif; ?>

</body>
</html><?php /**PATH C:\Users\user\Desktop\OnlineStore\resources\views/products/index.blade.php ENDPATH**/ ?>