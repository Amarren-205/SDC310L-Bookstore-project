<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Checkout - The Cornucopious Catalog</title> 
    <link rel="stylesheet" href="styles.css"> 
</head> 
<body> 
 
<header> 
    <h1>The Cornucopious Catalog</h1> 
    <p>Your destination for books and literary adventures!</p> 
</header> 
 
<main> 
    <h2>Checkout</h2> 
 
    <?php if (!empty($errorMessage)): ?> 
        <p class="error"> 
            <?php echo htmlspecialchars($errorMessage); ?> 
        </p> 
    <?php endif; ?> 
 
    <?php if (empty($cartItems)): ?> 
        <p>Your cart is empty. Please add books before checking out.</p> 
        <a href="index.php">Return to Catalog</a> 
    <?php else: ?> 
 
        <h3>Order Summary</h3> 
 
        <table> 
            <tr> 
                <th>Book</th> 
                <th>Quantity</th> 
                <th>Price</th> 
                <th>Item Total</th> 
            </tr> 
 
            <?php foreach ($cartItems as $item): ?> 
                <tr> 
                    <td><?php echo htmlspecialchars($item['Title']); ?></td> 
                    <td><?php echo (int)$item['Quantity']; ?></td> 
                    <td>$<?php echo number_format($item['Price'], 2); ?></td> 
                    <td>$<?php echo number_format($item['LineTotal'], 2); ?></td> 
                </tr> 
            <?php endforeach; ?> 
        </table> 
 
        <h3>Order Totals</h3> 
        <p>Subtotal: $<?php echo number_format($totals['subtotal'], 2); ?></p> 
        <p>Tax (5%): $<?php echo number_format($totals['tax'], 2); ?></p> 
        <p>Shipping (10%): $<?php echo number_format($totals['shipping'], 2); ?></p> 
        <h3>Total: $<?php echo number_format($totals['total'], 2); ?></h3> 
 
        <h3>Shipping Information</h3> 
 
        <form method="POST" action="index.php?page=checkout"> 
            <input type="hidden" name="action" value="checkout"> 
 
            <label for="first_name">First Name:</label> 
            <input type="text" id="first_name" name="first_name" required> 
 
            <label for="last_name">Last Name:</label> 
            <input type="text" id="last_name" name="last_name" required> 
 
            <label for="email">Email:</label> 
            <input type="email" id="email" name="email" required> 
 
            <label for="address">Street Address:</label> 
            <input type="text" id="address" name="address" required> 
 
            <label for="city">City:</label> 
            <input type="text" id="city" name="city" required> 
 
            <label for="state">State:</label> 
            <input type="text" id="state" name="state" required> 
 
            <label for="zip_code">ZIP Code:</label> 
            <input type="text" id="zip_code" name="zip_code" required> 
 
            <button type="submit">Place Order</button> 
        </form> 
 
        <p><a href="index.php?page=cart">Return to Cart</a></p> 
 
    <?php endif; ?> 
</main> 
 
</body> 
</html> 