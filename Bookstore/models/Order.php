<?php 
require_once __DIR__ . '/database.php'; 
 
function processOrder($customer, $cartItems, $totals) { 
    global $conn; 
 
    if (empty($cartItems)) { 
        return "Your cart is empty."; 
    } 
 
    $conn->begin_transaction(); 
 
    try { 
        // Verify that enough stock is available for every book. 
        foreach ($cartItems as $item) { 
            $bookID = (int)$item['BookID']; 
            $quantity = (int)$item['Quantity']; 
 
            $stockQuery = $conn->prepare( 
                "SELECT Stock FROM Books WHERE BookID = ? FOR UPDATE" 
            ); 
            $stockQuery->bind_param("i", $bookID); 
            $stockQuery->execute(); 
            $stockResult = $stockQuery->get_result(); 
            $book = $stockResult->fetch_assoc(); 
            $stockQuery->close(); 
 
            if (!$book || $quantity < 1 || $book['Stock'] < $quantity) { 
                throw new Exception( 
                    "There is not enough stock available for " . 
                    htmlspecialchars($item['Title']) . ". Please update your cart." 
                ); 
            } 
        } 
 
        // Save the customer. 
        $customerQuery = $conn->prepare( 
            "INSERT INTO Customers 
            (FirstName, LastName, Email, Address, City, State, ZipCode) 
            VALUES (?, ?, ?, ?, ?, ?, ?)" 
        ); 
 
        $customerQuery->bind_param( 
            "sssssss", 
            $customer['FirstName'], 
            $customer['LastName'], 
            $customer['Email'], 
            $customer['Address'], 
            $customer['City'], 
            $customer['State'], 
            $customer['ZipCode'] 
        ); 
 
        $customerQuery->execute(); 
        $customerID = $conn->insert_id; 
        $customerQuery->close(); 
 
        // Save the order. 
        $orderDate = date("Y-m-d H:i:s"); 
        $orderStatus = "Pending"; 
 
        $orderQuery = $conn->prepare( 
            "INSERT INTO Orders 
            (CustomerID, OrderDate, Subtotal, Tax, Shipping, Total, OrderStatus) 
            VALUES (?, ?, ?, ?, ?, ?, ?)" 
        ); 
 
        $orderQuery->bind_param( 
            "isdddds", 
            $customerID, 
            $orderDate, 
            $totals['subtotal'], 
            $totals['tax'], 
            $totals['shipping'], 
            $totals['total'], 
            $orderStatus 
        ); 
 
        $orderQuery->execute(); 
        $orderID = $conn->insert_id; 
        $orderQuery->close(); 
 
        // Save each item and subtract its quantity from inventory. 
        foreach ($cartItems as $item) { 
            $bookID = (int)$item['BookID']; 
            $quantity = (int)$item['Quantity']; 
            $price = (float)$item['Price']; 
 
            $itemQuery = $conn->prepare( 
                "INSERT INTO Order_Items (OrderID, BookID, Quantity, Price) 
                 VALUES (?, ?, ?, ?)" 
            ); 
 
            $itemQuery->bind_param( 
                "iiid", 
                $orderID, 
                $bookID, 
                $quantity, 
                $price 
            ); 
 
            $itemQuery->execute(); 
            $itemQuery->close(); 
 
            $stockUpdate = $conn->prepare( 
                "UPDATE Books SET Stock = Stock - ? WHERE BookID = ?" 
            ); 
 
            $stockUpdate->bind_param("ii", $quantity, $bookID); 
            $stockUpdate->execute(); 
            $stockUpdate->close(); 
        } 
 
        $conn->commit(); 
 
        return $orderID; 
 
    } catch (Exception $e) { 
        $conn->rollback(); 
        return $e->getMessage(); 
    } 
} 
?>