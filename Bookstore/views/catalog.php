<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>The Cornucopious Catalog</title> 
    <link rel="stylesheet" href="styles.css"> 
</head> 
<body> 
 
    <header> 
        <h1>The Cornucopious Catalog</h1> 
        <p>Your destination for books and literary adventures!</p> 
        <a href="index.php?page=cart">View Shopping Cart</a> 
    </header> 
 
    <main> 
        <h2>Our Book Collection</h2> 
        <p>Explore our selection of books below.</p> 
 
        <?php if ($checkoutComplete): ?> 
            <p class="success-message"> 
                Thank you! Your checkout is complete and your cart has been cleared. 
            </p> 
        <?php endif; ?> 
 
        <?php if (count($books) > 0): ?> 
 
            <table> 
                <thead> 
                    <tr> 
                        <th>Book ID</th> 
                        <th>Title</th> 
                        <th>Author</th> 
                        <th>Genre</th> 
                        <th>Description</th> 
                        <th>Price</th> 
                        <th>Stock</th> 
                        <th>Action</th> 
                    </tr> 
                </thead> 
 
                <tbody> 
                    <?php foreach ($books as $book): ?> 
                        <tr> 
                            <td><?php echo htmlspecialchars($book['BookID']); ?></td> 
                            <td><?php echo htmlspecialchars($book['Title']); ?></td> 
                            <td><?php echo htmlspecialchars($book['Author']); ?></td> 
                            <td><?php echo htmlspecialchars($book['Genre']); ?></td> 
                            <td><?php echo htmlspecialchars($book['Description'] ?? ''); ?></td> 
                            <td>$<?php echo number_format((float)$book['Price'], 2); ?></td> 
                            <td><?php echo htmlspecialchars($book['Stock']); ?></td> 
                            <td> 
                                <form action="index.php" method="POST"> 
                                    <input type="hidden" name="action" value="add"> 
                                    <input type="hidden" name="book_id" 
                                           value="<?php echo (int)$book['BookID']; ?>"> 
                                    <input type="hidden" name="quantity" value="1"> 
                                    <button type="submit" class="cart-button"> 
                                        Add to Cart 
                                    </button> 
                                </form> 
                            </td> 
                        </tr> 
                    <?php endforeach; ?> 
                </tbody> 
            </table> 
 
        <?php else: ?> 
 
            <p>No books are currently available.</p> 
 
        <?php endif; ?> 
 
    </main> 
 
    <footer> 
        <p>&copy; <?php echo date("Y"); ?> The Cornucopious Catalog</p> 
    </footer> 
 
</body> 
</html> 