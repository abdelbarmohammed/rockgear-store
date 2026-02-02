<?php
// Start building HTML content
$content = "";

// Add opening table HTML
$content .= '<div class="container">';
$content .= '<h2>Product List</h2>';
$content .= '<table class="table table-striped">';
$content .= '<thead>';
$content .= '<tr>';
$content .= '<th>ID</th>';
$content .= '<th>Name</th>';
$content .= '<th>Brand</th>';
$content .= '<th>Price</th>';
$content .= '<th>Stock</th>';
$content .= '</tr>';
$content .= '</thead>';
$content .= '<tbody>';

// Loop through each product
foreach ($data as $producto) {
    $content .= '<tr>';
    $content .= '<td>' . $producto['id_producto'] . '</td>';
    $content .= '<td>' . $producto['nombre'] . '</td>';
    $content .= '<td>' . $producto['marca'] . '</td>';
    $content .= '<td>$' . $producto['precio'] . '</td>';
    $content .= '<td>' . $producto['stock'] . '</td>';
    $content .= '</tr>';
}

// Close the table
$content .= '</tbody>';
$content .= '</table>';
$content .= '</div>';
?>