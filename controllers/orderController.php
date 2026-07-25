<?php
// controllers/orderController.php
// Controlador para gestionar la creación de pedidos en el e-commerce

function createOrder($userId, $cartItems, $totalAmount) {
    if (empty($cartItems)) {
        return [
            'status' => 'error',
            'message' => 'El carrito de compras está vacío.'
        ];
    }

    $order = [
        'order_id' => uniqid('ORD_'),
        'user_id' => $userId,
        'items' => $cartItems,
        'total' => $totalAmount,
        'status' => 'pending',
        'created_at' => date('Y-m-d H:i:s')
    ];

    return [
        'status' => 'success',
        'message' => 'Pedido registrado correctamente.',
        'order' => $order
    ];
}
?>
