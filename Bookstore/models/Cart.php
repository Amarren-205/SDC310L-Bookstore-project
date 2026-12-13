<?php 
// Cart Model 
// Handles shopping cart operations using PHP sessions. 
 
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
} 
 
// Initialize the cart if it does not exist 
if (!isset($_SESSION['cart'])) { 
    $_SESSION['cart'] = []; 
} 
 
// Add a book to the cart 
function addToCart($bookID, $quantity = 1) { 
    $bookID = (int)$bookID; 
    $quantity = (int)$quantity; 
 
    if ($bookID <= 0 || $quantity <= 0) { 
        return; 
    } 
 
    if (!isset($_SESSION['cart'][$bookID])) { 
        $_SESSION['cart'][$bookID] = 0; 
    } 
 
    $_SESSION['cart'][$bookID] += $quantity; 
} 
 
// Remove a book from the cart 
function removeFromCart($bookID) { 
    $bookID = (int)$bookID; 
 
    unset($_SESSION['cart'][$bookID]); 
} 
 
// Update the quantity of a book 
function updateCartQuantity($bookID, $quantity) { 
    $bookID = (int)$bookID; 
    $quantity = (int)$quantity; 
 
    if ($bookID <= 0) { 
        return; 
    } 
 
    if ($quantity <= 0) { 
        removeFromCart($bookID); 
    } else { 
        $_SESSION['cart'][$bookID] = $quantity; 
    } 
} 
 
// Retrieve the cart contents 
function getCart() { 
    return $_SESSION['cart']; 
} 
 
// Clear the entire cart 
function clearCart() { 
    $_SESSION['cart'] = []; 
} 
?> 