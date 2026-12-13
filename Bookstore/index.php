<?php 
// Main entry point for The Cornucopious Catalog. 
 
require_once __DIR__ . '/controllers/BookController.php'; 
require_once __DIR__ . '/controllers/CartController.php'; 
 
// Handle submitted cart actions 
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
 
    $action = $_POST['action'] ?? ''; 
 
    if ($action === 'add') { 
        $bookID = (int)($_POST['book_id'] ?? 0); 
        $quantity = (int)($_POST['quantity'] ?? 1); 
 
        handleAddToCart($bookID, $quantity); 
 
        header("Location: index.php?page=cart"); 
        exit; 
    } 
 
    if ($action === 'update') { 
        $bookID = (int)($_POST['book_id'] ?? 0); 
        $quantity = (int)($_POST['quantity'] ?? 0); 
 
        handleUpdateCart($bookID, $quantity); 
 
        header("Location: index.php?page=cart"); 
        exit; 
    } 
 
    if ($action === 'remove') { 
        $bookID = (int)($_POST['book_id'] ?? 0); 
 
        handleRemoveFromCart($bookID); 
 
        header("Location: index.php?page=cart"); 
        exit; 
    } 
 
    if ($action === 'checkout') { 
        clearCart(); 
 
        $_SESSION['checkout_complete'] = true; 
 
        header("Location: index.php"); 
        exit; 
    } 
} 
 
// Decide which page to display 
$page = $_GET['page'] ?? 'catalog'; 
 
if ($page === 'cart') { 
 
    $cartItems = getCartDetails(); 
    $totals = getCartTotals($cartItems); 
 
    require_once __DIR__ . '/views/cart.php'; 
 
} else { 
 
    $books = showBookCatalog(); 
 
    $checkoutComplete = !empty($_SESSION['checkout_complete']); 
    unset($_SESSION['checkout_complete']); 
 
    require_once __DIR__ . '/views/catalog.php'; 
} 
?>