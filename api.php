<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurant_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . $conn->connect_error]));
}

// Get the action from request
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Helper function to get POST data
function getPost($key, $default = '') {
    return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
}

// Admin Login
if ($action === 'login') {
    $username = getPost('username');
    $password = getPost('password');
    
    // Simple authentication (in production, use password_hash() and password_verify())
    if ($username === 'admin' && $password === 'admin123') {
        echo json_encode([
            'success' => true, 
            'admin' => ['Username' => 'admin', 'Role' => 'Administrator']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
    }
}

// CUSTOMER MANAGEMENT
elseif ($action === 'get_customers') {
    $result = $conn->query("SELECT * FROM Customer ORDER BY Customer_ID DESC");
    $customers = [];
    while($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
    echo json_encode(['success' => true, 'customers' => $customers]);
}

elseif ($action === 'add_customer') {
    $name = getPost('customerName');
    $phone = getPost('customerPhone');
    $email = getPost('customerEmail');
    
    if (empty($name) || empty($phone)) {
        echo json_encode(['success' => false, 'message' => 'Name and phone are required']);
        exit;
    }
    
    $stmt = $conn->prepare("INSERT INTO Customer (Name, Phone, Email) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $phone, $email);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Customer added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
}

elseif ($action === 'delete_customer') {
    $customerId = getPost('customerId');
    $stmt = $conn->prepare("DELETE FROM Customer WHERE Customer_ID = ?");
    $stmt->bind_param("i", $customerId);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Customer deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
}

// MENU MANAGEMENT
elseif ($action === 'get_menu') {
    $result = $conn->query("SELECT * FROM Menu ORDER BY Menu_ID DESC");
    $menu = [];
    while($row = $result->fetch_assoc()) {
        $menu[] = $row;
    }
    echo json_encode(['success' => true, 'menu' => $menu]);
}

elseif ($action === 'add_menu_item') {
    $name = getPost('itemName');
    $category = getPost('itemCategory');
    $price = getPost('itemPrice');
    $description = getPost('itemDescription');
    $available = getPost('itemStatus') === 'Available' ? 1 : 0;
    
    if (empty($name) || empty($category) || empty($price)) {
        echo json_encode(['success' => false, 'message' => 'Name, category and price are required']);
        exit;
    }
    
    $stmt = $conn->prepare("INSERT INTO Menu (Item_Name, Category, Price, Description, Available) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsi", $name, $category, $price, $description, $available);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Menu item added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
}

elseif ($action === 'delete_menu_item') {
    $menuId = getPost('menuId');
    $stmt = $conn->prepare("DELETE FROM Menu WHERE Menu_ID = ?");
    $stmt->bind_param("i", $menuId);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Menu item deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
}

// EMPLOYEE MANAGEMENT
elseif ($action === 'get_employees') {
    $result = $conn->query("SELECT * FROM Employee ORDER BY Employee_ID DESC");
    $employees = [];
    while($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }
    echo json_encode(['success' => true, 'employees' => $employees]);
}

elseif ($action === 'add_employee') {
    $name = getPost('employeeName');
    $role = getPost('employeeRole');
    $salary = getPost('employeeSalary');
    $contact = getPost('employeeContact');
    $email = getPost('employeeEmail');
    
    if (empty($name) || empty($role) || empty($salary) || empty($contact)) {
        echo json_encode(['success' => false, 'message' => 'All fields except email are required']);
        exit;
    }
    
    $stmt = $conn->prepare("INSERT INTO Employee (Name, Role, Salary, Contact, Email) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $name, $role, $salary, $contact, $email);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Employee added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
}

elseif ($action === 'delete_employee') {
    $employeeId = getPost('employeeId');
    $stmt = $conn->prepare("DELETE FROM Employee WHERE Employee_ID = ?");
    $stmt->bind_param("i", $employeeId);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Employee deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
}

// RESERVATION MANAGEMENT
elseif ($action === 'get_reservations') {
    $result = $conn->query("SELECT r.*, c.Name as CustomerName FROM Reservation r LEFT JOIN Customer c ON r.Customer_ID = c.Customer_ID ORDER BY r.Date DESC, r.Time DESC");
    $reservations = [];
    while($row = $result->fetch_assoc()) {
        $reservations[] = $row;
    }
    echo json_encode(['success' => true, 'reservations' => $reservations]);
}

elseif ($action === 'add_reservation') {
    $customerId = getPost('customerId');
    $date = getPost('reservationDate');
    $time = getPost('reservationTime');
    $tableNo = getPost('tableNo');
    $guests = getPost('guests');
    $notes = getPost('notes');
    
    if (empty($customerId) || empty($date) || empty($time)) {
        echo json_encode(['success' => false, 'message' => 'Customer, date and time are required']);
        exit;
    }
    
    $stmt = $conn->prepare("INSERT INTO Reservation (Customer_ID, Date, Time, Table_No, Guests, Notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issiis", $customerId, $date, $time, $tableNo, $guests, $notes);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Reservation added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
}

elseif ($action === 'update_reservation_status') {
    $reservationId = getPost('reservationId');
    $status = getPost('status');
    
    $stmt = $conn->prepare("UPDATE Reservation SET Status = ? WHERE Reservation_ID = ?");
    $stmt->bind_param("si", $status, $reservationId);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Reservation status updated']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
}

// ORDER MANAGEMENT
elseif ($action === 'get_orders') {
    $result = $conn->query("SELECT o.*, c.Name as CustomerName, e.Name as EmployeeName FROM `Order` o LEFT JOIN Customer c ON o.Customer_ID = c.Customer_ID LEFT JOIN Employee e ON o.Employee_ID = e.Employee_ID ORDER BY o.Order_Date DESC");
    $orders = [];
    while($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    echo json_encode(['success' => true, 'orders' => $orders]);
}

elseif ($action === 'add_order') {
    $customerId = getPost('customerId');
    $employeeId = getPost('employeeId');
    $notes = getPost('notes');
    
    if (empty($customerId)) {
        echo json_encode(['success' => false, 'message' => 'Customer is required']);
        exit;
    }
    
    $stmt = $conn->prepare("INSERT INTO `Order` (Customer_ID, Employee_ID, Notes) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $customerId, $employeeId, $notes);
    
    if ($stmt->execute()) {
        $orderId = $stmt->insert_id;
        echo json_encode(['success' => true, 'message' => 'Order created successfully', 'orderId' => $orderId]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
}

elseif ($action === 'update_order_status') {
    $orderId = getPost('orderId');
    $status = getPost('status');
    
    $stmt = $conn->prepare("UPDATE `Order` SET Status = ? WHERE Order_ID = ?");
    $stmt->bind_param("si", $status, $orderId);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Order status updated']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
}

// BILLING MANAGEMENT
elseif ($action === 'get_bills') {
    $result = $conn->query("SELECT b.*, o.Order_ID, c.Name as CustomerName FROM Bill b JOIN `Order` o ON b.Order_ID = o.Order_ID JOIN Customer c ON o.Customer_ID = c.Customer_ID ORDER BY b.Created_At DESC");
    $bills = [];
    while($row = $result->fetch_assoc()) {
        $bills[] = $row;
    }
    echo json_encode(['success' => true, 'bills' => $bills]);
}

elseif ($action === 'add_bill') {
    $orderId = getPost('orderId');
    $amount = getPost('amount');
    $tax = getPost('tax', 0);
    $discount = getPost('discount', 0);
    $total = getPost('total');
    $paymentMethod = getPost('paymentMethod');
    
    if (empty($orderId) || empty($amount) || empty($total)) {
        echo json_encode(['success' => false, 'message' => 'Order ID, amount and total are required']);
        exit;
    }
    
    $stmt = $conn->prepare("INSERT INTO Bill (Order_ID, Amount, Tax, Discount, Total, Payment_Method) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("idddds", $orderId, $amount, $tax, $discount, $total, $paymentMethod);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Bill created successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
}

// DASHBOARD DATA
elseif ($action === 'get_dashboard_data') {
    // Total customers
    $result = $conn->query("SELECT COUNT(*) as total FROM Customer");
    $totalCustomers = $result->fetch_assoc()['total'];
    
    // Total orders
    $result = $conn->query("SELECT COUNT(*) as total FROM `Order`");
    $totalOrders = $result->fetch_assoc()['total'];
    
    // Pending orders
    $result = $conn->query("SELECT COUNT(*) as total FROM `Order` WHERE Status = 'Pending'");
    $pendingOrders = $result->fetch_assoc()['total'];
    
    // Today's reservations
    $result = $conn->query("SELECT COUNT(*) as total FROM Reservation WHERE Date = CURDATE()");
    $todayReservations = $result->fetch_assoc()['total'];
    
    // Today's revenue
    $result = $conn->query("SELECT SUM(Total) as total FROM Bill WHERE DATE(Created_At) = CURDATE() AND Payment_Status = 'Paid'");
    $todayRevenue = $result->fetch_assoc()['total'] ?? 0;
    
    echo json_encode([
        'success' => true,
        'totalCustomers' => $totalCustomers,
        'totalOrders' => $totalOrders,
        'pendingOrders' => $pendingOrders,
        'todayReservations' => $todayReservations,
        'todayRevenue' => $todayRevenue
    ]);
}

else {
    echo json_encode(['success' => false, 'message' => 'Invalid action: ' . $action]);
}

$conn->close();
?>