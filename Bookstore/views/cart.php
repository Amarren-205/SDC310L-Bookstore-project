<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Shopping Cart - The Cornucopious Catalog</title> 
    <link rel="stylesheet" href="styles.css"> 
</head> 
<body> 
 
    <header> 
        <h1>The Cornucopious Catalog</h1> 
        <p>Your Shopping Cart</p> 
    </header> 
 
    <main> 
        <h2>Your Selected Books</h2> 
 
        <?php if (count($cartItems) > 0): ?> 
 
            <table> 
                <thead> 
                    <tr> 
                        <th>Book ID</th> 
                        <th>Title</th> 
                        <th>Quantity</th> 
                        <th>Unit Price</th> 
                        <th>Item Total</th> 
                        <th>Actions</th> 
                    </tr> 
                </thead> 
 
                <tbody> 
                    <?php foreach ($cartItems as $item): ?> 
                        <tr> 
                            <td><?php echo htmlspecialchars($item['BookID']); ?></td> 
                            <td><?php echo htmlspecialchars($item['Title']); ?></td> 
                            <td> 
                                <form action="index.php" method="POST" class="inline-form"> 
                                    <input type="hidden" name="action" value="update"> 
                                    <input type="hidden" name="book_id" 
                                           value="<?php echo (int)$item['BookID']; ?>"> 
 
                                    <input 
                                        type="number" 
                                        name="quantity" 
                                        min="0" 
                                        value="<?php echo (int)$item['Quantity']; ?>" 
                                        required 
                                    > 
 
                                    <button type="submit" class="cart-button"> 
                                        Update 
                                    </button> 
                                </form> 
                                <small>Enter 0 to remove this book.</small> 
                            </td> 
                            <td>$<?php echo number_format((float)$item['Price'], 2); ?></td> 
                            <td>$<?php echo number_format((float)$item['LineTotal'], 2); ?></td> 
                            <td> 
                                <form action="index.php" method="POST"> 
                                    <input type="hidden" name="action" value="remove"> 
                                    <input type="hidden" name="book_id" 
                                           value="<?php echo (int)$item['BookID']; ?>"> 
 
                                    <button type="submit" class="remove-button"> 
                                        Remove 
                                    </button> 
                                </form> 
                            </td> 
                        </tr> 
                    <?php endforeach; ?> 
                </tbody> 
            </table> 
 
            <section class="order-totals"> 
                <h2>Order Summary</h2> 
 
                <p> 
                    Subtotal: 
                    $<?php echo number_format($totals['subtotal'], 2); ?> 
                </p> 
 
                <p> 
                    Tax (5%): 
                    $<?php echo number_format($totals['tax'], 2); ?> 
                </p> 
 
                <p> 
                    Shipping and Handling (10%): 
                    $<?php echo number_format($totals['shipping'], 2); ?> 
                </p> 
 
                <h3> 
                    Order Total: 
                    $<?php echo number_format($totals['total'], 2); ?> 
                </h3> 
 
                <form action="index.php" method="POST" 
                      onsubmit="return confirm('Are you sure you want to complete checkout?');"> 
                    <input type="hidden" name="action" value="checkout"> 
                    <button type="submit" class="checkout-button"> 
                        Checkout 
                    </button> 
                </form> 
            </section> 
 
        <?php else: ?> 
 
            <p>Your shopping cart is currently empty.</p> 
 
        <?php endif; ?> 
 
        <p> 
            <a href="index.php" class="continue-link"> 
                Continue Shopping 
            </a> 
        </p> 
 
    </main> 
 
    <footer> 
        <p>&copy; <?php echo date("Y"); ?> The Cornucopious Catalog</p> 
    </footer> 
 
</body> 
</html> 