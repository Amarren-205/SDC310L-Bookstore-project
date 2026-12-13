<?php 
require_once __DIR__ . '/controllers/BookController.php'; 
require_once __DIR__ . '/controllers/CartController.php'; 
require_once __DIR__ . '/models/Order.php'; 
 
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
} 
 
$errorMessage = ""; 
$checkoutComplete = false; 
 
// Handle submitted forms. 
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $action = $_POST['action'] ?? ''; 
 
    if ($action === 'add') { 
        $bookID = (int)($_POST['book_id'] ?? 0); 
        $quantity = (int)($_POST['quantity'] ?? 1); 
 
        handleAddToCart($bookID, $quantity); 
 
        header("Location: index.php"); 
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
        $customer = [ 
            'FirstName' => trim($_POST['first_name'] ?? ''), 
            'LastName' => trim($_POST['last_name'] ?? ''), 
            'Email' => trim($_POST['email'] ?? ''), 
            'Address' => trim($_POST['address'] ?? ''), 
            'City' => trim($_POST['city'] ?? ''), 
            'State' => trim($_POST['state'] ?? ''), 
            'ZipCode' => trim($_POST['zip_code'] ?? '') 
        ]; 
 
        $cartItems = getCartDetails(); 
        $totals = getCartTotals($cartItems); 
 
        foreach ($customer as $value) { 
            if ($value === '') { 
                $errorMessage = "Please complete every checkout field."; 
                break; 
            } 
        } 
 
        if (!$errorMessage && !filter_var($customer['Email'], FILTER_VALIDATE_EMAIL)) { 
            $errorMessage = "Please enter a valid email address."; 
        } 
 
        if (!$errorMessage) { 
            $result = processOrder($customer, $cartItems, $totals); 
 
            if (is_int($result)) { 
                clearCart(); 
                $_SESSION['completed_order_id'] = $result; 
 
                header("Location: index.php?order=complete"); 
                exit; 
            } else { 
                $errorMessage = $result; 
            } 
        } 
    } 
} 
 
// Display the order confirmation. 
if (isset($_GET['order']) && $_GET['order'] === 'complete') { 
    $orderID = $_SESSION['completed_order_id'] ?? null; 
    unset($_SESSION['completed_order_id']); 
    ?> 
    <!DOCTYPE html> 
    <html lang="en"> 
    <head> 
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title>Your Name - The Cornucopious Catalog</title> 
        <link rel="stylesheet" href="styles.css"> 
    </head> 
    <body> 
        <header> 
            <h1>The Cornucopious Catalog</h1> 
            <p>Your destination for books and literary adventures!</p> 
        </header> 
        <main> 
            <h2>Order Successfully Placed!</h2> 
            <p>Thank you for your purchase.</p> 
            <?php if ($orderID): ?> 
                <p>Your order number is: <?php echo htmlspecialchars((string)$orderID); ?></p> 
            <?php endif; ?> 
            <p><a href="index.php">Return to the Catalog</a></p> 
        </main> 
    </body> 
    </html> 
    <?php 
    exit; 
} 
 
// Display the requested page. 
$page = $_GET['page'] ?? 'catalog'; 
 
if ($page === 'checkout') { 
    $cartItems = getCartDetails(); 
    $totals = getCartTotals($cartItems); 
    require __DIR__ . '/views/checkout.php'; 
 
} elseif ($page === 'cart') { 
    $cartItems = getCartDetails(); 
    $totals = getCartTotals($cartItems); 
    require __DIR__ . '/views/cart.php'; 
 
} else { 
    $books = showBookCatalog(); 
    require __DIR__ . '/views/catalog.php'; 
} 
?> 