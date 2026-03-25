<?php
class OrderController {
    private $conn;
    private $order;
    private $cart;

    public function __construct($db) {
        $this->conn = $db;
        $this->order = new Order($db);
        $this->cart = new Cart($db);
    }

    public function read($user_id) {
        $this->order->user_id = $user_id;
        $stmt = $this->order->readByUser();
        $num = $stmt->rowCount();

        if ($num > 0) {
            $orders_arr = array();
            $orders_arr["records"] = array();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);

                $order_item = array(
                    "id" => $id,
                    "total_amount" => $total_amount,
                    "status" => $status,
                    "payment_method" => $payment_method,
                    "payment_status" => $payment_status,
                    "shipping_address" => $shipping_address,
                    "tracking_number" => $tracking_number,
                    "created_at" => $created_at
                );

                array_push($orders_arr["records"], $order_item);
            }

            return array(
                "status" => RESPONSE_SUCCESS,
                "data" => $orders_arr
            );
        } else {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "No orders found."
            );
        }
    }

    public function readOne($id, $user_id = null) {
        $this->order->id = $id;

        if ($this->order->readOne()) {
            // Check if user is authorized to view this order
            if ($user_id && $this->order->user_id != $user_id) {
                return array(
                    "status" => RESPONSE_FORBIDDEN,
                    "message" => "Not authorized to view this order."
                );
            }

            $order_arr = array(
                "id" => $this->order->id,
                "user_id" => $this->order->user_id,
                "user_name" => $this->order->user_name,
                "email" => $this->order->email,
                "phone" => $this->order->phone,
                "total_amount" => $this->order->total_amount,
                "status" => $this->order->status,
                "payment_method" => $this->order->payment_method,
                "payment_status" => $this->order->payment_status,
                "shipping_address" => $this->order->shipping_address,
                "tracking_number" => $this->order->tracking_number,
                "created_at" => $this->order->created_at
            );

            // Get order items
            $query = "SELECT oi.*, p.name, p.image 
                      FROM order_items oi 
                      JOIN products p ON oi.product_id = p.id 
                      WHERE oi.order_id = ?";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $id);
            $stmt->execute();
            
            $order_items = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $order_items[] = array(
                    "product_id" => $product_id,
                    "name" => $name,
                    "image" => $image,
                    "quantity" => $quantity,
                    "price" => $price,
                    "item_total" => $price * $quantity
                );
            }
            
            $order_arr["items"] = $order_items;

            return array(
                "status" => RESPONSE_SUCCESS,
                "data" => $order_arr
            );
        } else {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "Order not found."
            );
        }
    }

    public function create($user_id, $data) {
        // Get cart items
        $this->cart->user_id = $user_id;
        $stmt = $this->cart->readByUser();
        $num = $stmt->rowCount();

        if ($num == 0) {
            return array(
                "status" => RESPONSE_BAD_REQUEST,
                "message" => "Cart is empty."
            );
        }

        // Calculate total amount
        $total_amount = 0;
        $cart_items = array();
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            $item_total = $price * $quantity;
            $total_amount += $item_total;
            
            $cart_items[] = array(
                "product_id" => $product_id,
                "quantity" => $quantity,
                "price" => $price
            );
        }

        // Add shipping cost
        $total_amount += 200; // NPR 200 shipping

        // Create order
        $this->order->user_id = $user_id;
        $this->order->total_amount = $total_amount;
        $this->order->status = "pending";
        $this->order->payment_method = $data['payment_method'];
        $this->order->payment_status = "pending";
        $this->order->shipping_address = $data['shipping_address'];

        if ($this->order->create()) {
            $order_id = $this->order->id;
            
            // Add order items
            $order_item_query = "INSERT INTO order_items 
                                SET order_id=:order_id, product_id=:product_id, 
                                quantity=:quantity, price=:price";
            
            foreach ($cart_items as $item) {
                $stmt = $this->conn->prepare($order_item_query);
                $stmt->bindParam(":order_id", $order_id);
                $stmt->bindParam(":product_id", $item['product_id']);
                $stmt->bindParam(":quantity", $item['quantity']);
                $stmt->bindParam(":price", $item['price']);
                $stmt->execute();
            }
            
            // Clear cart
            $this->cart->clearByUser();
            
            return array(
                "status" => RESPONSE_CREATED,
                "message" => "Order created successfully.",
                "order_id" => $order_id,
                "total_amount" => $total_amount
            );
        } else {
            return array(
                "status" => RESPONSE_SERVER_ERROR,
                "message" => "Unable to create order."
            );
        }
    }

    public function updateStatus($id, $status, $tracking_number = null) {
        $this->order->id = $id;
        $this->order->status = $status;
        $this->order->tracking_number = $tracking_number;

        if ($this->order->update()) {
            return array(
                "status" => RESPONSE_SUCCESS,
                "message" => "Order status updated."
            );
        } else {
            return array(
                "status" => RESPONSE_SERVER_ERROR,
                "message" => "Unable to update order status."
            );
        }
    }

    public function readAll() {
        $stmt = $this->order->readAll();
        $num = $stmt->rowCount();

        if ($num > 0) {
            $orders_arr = array();
            $orders_arr["records"] = array();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);

                $order_item = array(
                    "id" => $id,
                    "user_id" => $user_id,
                    "user_name" => $user_name,
                    "total_amount" => $total_amount,
                    "status" => $status,
                    "payment_method" => $payment_method,
                    "payment_status" => $payment_status,
                    "shipping_address" => $shipping_address,
                    "tracking_number" => $tracking_number,
                    "created_at" => $created_at
                );

                array_push($orders_arr["records"], $order_item);
            }

            return array(
                "status" => RESPONSE_SUCCESS,
                "data" => $orders_arr
            );
        } else {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "No orders found."
            );
        }
    }
}
?>