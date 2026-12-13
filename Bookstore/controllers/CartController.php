<?php 
// Cart Controller 
// Handles shopping cart operations and calculations. 
 
require_once __DIR__ . '/../models/Cart.php'; 
require_once __DIR__ . '/../models/Book.php'; 
 
// Add a book to the shopping cart 
function handleAddToCart($bookID, $quantity = 1) { 
    $book = getBookById($bookID); 
 
    if (!$book || $quantity <= 0) { 
        return false; 
    } 
 
    addToCart($bookID, $quantity); 
    return true; 
} 
 
// Remove a book from the shopping cart 
function handleRemoveFromCart($bookID) { 
    removeFromCart($bookID); 
} 
 
// Update a book's quantity 
function handleUpdateCart($bookID, $quantity) { 
    updateCartQuantity($bookID, $quantity); 
} 
 
// Retrieve cart items with their book information 
function getCartDetails() { 
    $cart = getCart(); 
    $items = []; 
 
    foreach ($cart as $bookID => $quantity) { 
        $book = getBookById($bookID); 
 
        if ($book) { 
            $book['Quantity'] = $quantity; 
            $book['LineTotal'] = (float)$book['Price'] * $quantity; 
            $items[] = $book; 
        } 
    } 
 
    return $items; 
} 
 
// Calculate the cart totals 
function getCartTotals($items) { 
    $subtotal = 0; 
 
    foreach ($items as $item) { 
        $subtotal += $item['LineTotal']; 
    } 
 
    $tax = $subtotal * 0.05; 
    $shipping = $subtotal * 0.10; 
    $total = $subtotal + $tax + $shipping; 
 
    return [ 
        'subtotal' => $subtotal, 
        'tax' => $tax, 
        'shipping' => $shipping, 
        'total' => $total 
    ]; 
} 
?> 