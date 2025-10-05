<?php

header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "if0_38429229_customers_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

function sendResponse($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

$requestMethod = $_SERVER['REQUEST_METHOD'];
$path = isset($_SERVER['PATH_INFO']) ? explode('/', trim($_SERVER['PATH_INFO'], '/')) : [];
$resource = $path[0] ?? null;
$Index = $_GET['Index'] ?? ($path[1] ?? null);

if ($resource !== 'customers_1000__1_') {
    sendResponse(["error" => "Invalid resource."], 404);
}

// GET /customers_1000__1_
if ($requestMethod === 'GET' && !$Index) {
    $sql = "SELECT * FROM customers_1000__1_";
    $result = $conn->query($sql);

    $customers_1000__1_ = [];
    while ($row = $result->fetch_assoc()) {
        $customers_1000__1_[] = $row;
    }
    sendResponse($customers_1000__1_);
}

// POST /customers_1000__1_
if ($requestMethod === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['First Name'], $input['Last Name'], $input['Company'], $input['City'], $input['Country'], $input['Phone 1'], $input['Email'])) {
        sendResponse(["error" => "Missing required fields."], 400);
    }

    $fname = $conn->real_escape_string($input['First Name']);
    $lname = $conn->real_escape_string($input['Last Name']);
    $company = $conn->real_escape_string($input['Company']);
    $city = $conn->real_escape_string($input['City']);
    $country = $conn->real_escape_string($input['Country']);
    $phone = $conn->real_escape_string($input['Phone 1']);
    $email = $conn->real_escape_string($input['Email']);

    // Use backticks for column names with spaces
    $sql = "INSERT INTO customers_1000__1_ (`First Name`, `Last Name`, `Company`, `City`, `Country`, `Phone 1`, `Email`) 
            VALUES ('$fname', '$lname', '$company', '$city', '$country', '$phone', '$email')";

    if ($conn->query($sql)) {
        $Index = $conn->insert_id;

        // Fetch Subscription Date
        $sql = "SELECT `Subscription Date` FROM customers_1000__1_ WHERE `Index` = $Index";
        $result = $conn->query($sql);
        $subscriptionDate = $result->fetch_assoc()['Subscription Date'];

        sendResponse([
            "Index" => $Index,
            "First Name" => $fname,
            "Last Name" => $lname,
            "Company" => $company,
            "City" => $city,
            "Country" => $country,
            "Phone 1" => $phone,
            "Email" => $email,
            "Subscription Date" => $subscriptionDate
        ], 201);
    } else {
        sendResponse(["error" => "Failed to add customer: " . $conn->error], 500);
    }
}

// GET /customers_1000__1_/{Index}
if ($requestMethod === 'GET' && $Index) {
    $Index = (int)$Index;
    $sql = "SELECT * FROM customers_1000__1_ WHERE `Index` = $Index";
    $result = $conn->query($sql);

    if ($result->num_rows === 0) {
        sendResponse(["error" => "Customer not found."], 404);
    }

    sendResponse($result->fetch_assoc());
}

// PUT /customers_1000__1_/{Index}
if ($requestMethod === 'PUT' && $Index) {
    $Index = (int)$Index;
    $input = json_decode(file_get_contents('php://input'), true);

    // Check if customer exists
    $sql = "SELECT * FROM customers_1000__1_ WHERE `Index` = $Index";
    $result = $conn->query($sql);
    if ($result->num_rows === 0) {
        sendResponse(["error" => "Customer not found."], 404);
    }

    // Sanitize input fields (keep existing data if field is not provided)
    $customer = $result->fetch_assoc(); // Fetch existing customer data

    $fname = isset($input['First Name']) ? $conn->real_escape_string($input['First Name']) : $customer['First Name'];
    $lname = isset($input['Last Name']) ? $conn->real_escape_string($input['Last Name']) : $customer['Last Name'];
    $company = isset($input['Company']) ? $conn->real_escape_string($input['Company']) : $customer['Company'];
    $city = isset($input['City']) ? $conn->real_escape_string($input['City']) : $customer['City'];
    $country = isset($input['Country']) ? $conn->real_escape_string($input['Country']) : $customer['Country'];
    $phone = isset($input['Phone 1']) ? $conn->real_escape_string($input['Phone 1']) : $customer['Phone 1'];
    $email = isset($input['Email']) ? $conn->real_escape_string($input['Email']) : $customer['Email'];

    // Update only changed fields
    $updates = [];
    if ($fname !== $customer['First Name']) $updates[] = "`First Name` = '$fname'";
    if ($lname !== $customer['Last Name']) $updates[] = "`Last Name` = '$lname'";
    if ($company !== $customer['Company']) $updates[] = "`Company` = '$company'";
    if ($city !== $customer['City']) $updates[] = "`City` = '$city'";
    if ($country !== $customer['Country']) $updates[] = "`Country` = '$country'";
    if ($phone !== $customer['Phone 1']) $updates[] = "`Phone 1` = '$phone'";
    if ($email !== $customer['Email']) $updates[] = "`Email` = '$email'";

    if (empty($updates)) {
        sendResponse(["message" => "No changes detected."], 200);
    }

    // Build and execute update query
    $sql = "UPDATE customers_1000__1_ SET " . implode(', ', $updates) . " WHERE `Index` = $Index";
    if ($conn->query($sql)) {
        // Fetch updated data
        $sql = "SELECT * FROM customers_1000__1_ WHERE `Index` = $Index";
        $updatedResult = $conn->query($sql);
        sendResponse([
            "message" => "Customer updated successfully.",
            "updated_data" => $updatedResult->fetch_assoc()
        ]);
    } else {
        sendResponse(["error" => "Failed to update customer: " . $conn->error], 500);
    }
}

// DELETE /customers_1000__1_/{Index}
if ($requestMethod === 'DELETE' && $Index) {
    $Index = (int)$Index;

    $sql = "SELECT * FROM customers_1000__1_ WHERE `Index` = $Index";
    $result = $conn->query($sql);
    if ($result->num_rows === 0) {
        sendResponse(["error" => "Customer not found."], 404);
    }

    $sql = "DELETE FROM customers_1000__1_ WHERE `Index` = $Index";
    if ($conn->query($sql)) {
        sendResponse(["message" => "Customer deleted successfully."]);
    } else {
        sendResponse(["error" => "Failed to delete customer: " . $conn->error], 500);
    }
}

// Default response for unsupported methods
sendResponse(["error" => "Unsupported method."], 405);

$conn->close();
?>