<?php
class CartController {
    private $conn;
    private $cart;

    public function __construct($db) {
        $this->conn = $db;
        $this->cart = new Cart($db);
    }

    public function read($user_id) {
        $this->cart->user_id = $user_id;
        $stmt = $this->cart->readByUser();
        $num = $stmt->rowCount();

        if ($num > 0) {
            $cart_arr = array();
            $cart_arr["records"] = array();
            $total = 0;

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);

                $item_total = $price * $quantity;
                $total += $item_total;

                $cart_item = array(
                    "id" => $id,
                    "product_id" => $product_id,
                    "name" => $name,
                    "price" => $price,
                    "original_price" => $original_price,
                    "image" => $image,
                    "quantity" => $quantity,
                    "item_total" => $item_total,
                    "created_at" => $created_at
                );

                array_push($cart_arr["records"], $cart_item);
            }

            $cart_arr["total"] = $total;

            return array(
                "status" => RESPONSE_SUCCESS,
                "data" => $cart_arr
            );
        } else {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "Cart is empty."
            );
        }
    }

    public function add($user_id, $product_id, $quantity = 1) {
        $this->cart->user_id = $user_id;
        $this->cart->product_id = $product_id;

        // Check if item already exists in cart
        if ($this->cart->exists()) {
            // Update quantity
            $this->cart->quantity += $quantity;
            
            if ($this->cart->update()) {
                return array(
                    "status" => RESPONSE_SUCCESS,
                    "message" => "Cart item quantity updated."
                );
            } else {
                return array(
                    "status" => RESPONSE_SERVER_ERROR,
                    "message" => "Unable to update cart."
                );
            }
        } else {
            // Add new item to cart
            $this->cart->quantity = $quantity;
            
            if ($this->cart->create()) {
                return array(
                    "status" => RESPONSE_CREATED,
                    "message" => "Product added to cart."
                );
            } else {
                return array(
                    "status" => RESPONSE_SERVER_ERROR,
                    "message" => "Unable to add product to cart."
                );
            }
        }
    }

    public function update($id, $quantity) {
        $this->cart->id = $id;
        $this->cart->quantity = $quantity;

        if ($this->cart->update()) {
            return array(
                "status" => RESPONSE_SUCCESS,
                "message" => "Cart item updated."
            );
        } else {
            return array(
                "status" => RESPONSE_SERVER_ERROR,
                "message" => "Unable to update cart item."
            );
        }
    }

    public function delete($id) {
        $this->cart->id = $id;

        if ($this->cart->delete()) {
            return array(
                "status" => RESPONSE_SUCCESS,
                "message" => "Cart item removed."
            );
        } else {
            return array(
                "status" => RESPONSE_SERVER_ERROR,
                "message" => "Unable to remove cart item."
            );
        }
    }

    public function clear($user_id) {
        $this->cart->user_id = $user_id;

        if ($this->cart->clearByUser()) {
            return array(
                "status" => RESPONSE_SUCCESS,
                "message" => "Cart cleared."
            );
        } else {
            return array(
                "status" => RESPONSE_SERVER_ERROR,
                "message" => "Unable to clear cart."
            );
        }
    }
}
?>