<?php
$conn = mysqli_connect('localhost', 'root', '', 'wpl');
$action = $_POST['action'];
if ($action == 'create') {
    // Insert code (Create)
    $product_name = $_POST['product_name'];
    $product_category = $_POST['product_category'];
    $product_price = $_POST['product_price'];
    $product_quantity = $_POST['product_quantity'];

    $query = "INSERT INTO products(product_name, product_category, product_price, product_quantity) 
              VALUES('$product_name', '$product_category', '$product_price', '$product_quantity')";
    if (mysqli_query($conn, $query)) {
        $response['msg'] = "Data inserted successfully";
        $response['code'] = "201";
        echo json_encode($response);
    } else {
        $response['msg'] = "Something went wrong";
        $response['code'] = "500";
        echo json_encode($response);
    }
} elseif ($action == 'read') {
    $query = "SELECT * FROM products";
    $result = mysqli_query($conn, $query);
    $products = mysqli_fetch_all($result, MYSQLI_ASSOC);
    echo json_encode($products);
} elseif ($action == 'update') {
    // Update code (update product)
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_category = $_POST['product_category'];
    $product_price = $_POST['product_price'];
    $product_quantity = $_POST['product_quantity'];
    $query = "UPDATE products 
              SET product_name = '$product_name', product_category = '$product_category', 
                  product_price = '$product_price', product_quantity = '$product_quantity' 
              WHERE id = '$product_id'";
    if (mysqli_query($conn, $query)) {
        $response['msg'] = "Product updated successfully";
        $response['code'] = "200";
        echo json_encode($response);
    } else {
        $response['msg'] = "Something went wrong while updating";
        $response['code'] = "500";
        echo json_encode($response);
    }
} elseif ($action == 'delete') {
    $product_id = $_POST['product_id'];
    $delete_query = "DELETE FROM products WHERE id = '$product_id'";

    if (mysqli_query($conn, $delete_query)) {
        $response['msg'] = "Product deleted successfully";
        $response['code'] = "200";
        echo json_encode($response);
    } else {
        $response['msg'] = "Something went wrong while deleting";
        $response['code'] = "500";
        echo json_encode($response);
    }

} else {
    $response['msg'] = "Invalid action";
    $response['code'] = "400";
    echo json_encode($response);
}
?>
