<?php
class ProductController {
    private $conn;
    private $product;

    public function __construct($db) {
        $this->conn = $db;
        $this->product = new Product($db);
    }

    public function read() {
        $stmt = $this->product->read();
        $num = $stmt->rowCount();

        if ($num > 0) {
            $products_arr = array();
            $products_arr["records"] = array();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);

                $product_item = array(
                    "id" => $id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "original_price" => $original_price,
                    "image" => $image,
                    "category_id" => $category_id,
                    "category_name" => $category_name,
                    "featured" => $featured,
                    "new" => $new,
                    "stock" => $stock,
                    "created_at" => $created_at
                );

                array_push($products_arr["records"], $product_item);
            }

            return array(
                "status" => RESPONSE_SUCCESS,
                "data" => $products_arr
            );
        } else {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "No products found."
            );
        }
    }

    public function readOne($id) {
        $this->product->id = $id;

        if ($this->product->readOne()) {
            $product_arr = array(
                "id" => $this->product->id,
                "name" => $this->product->name,
                "description" => $this->product->description,
                "price" => $this->product->price,
                "original_price" => $this->product->original_price,
                "image" => $this->product->image,
                "category_id" => $this->product->category_id,
                "category_name" => $this->product->category_name,
                "featured" => $this->product->featured,
                "new" => $this->product->new,
                "stock" => $this->product->stock,
                "created_at" => $this->product->created_at
            );

            return array(
                "status" => RESPONSE_SUCCESS,
                "data" => $product_arr
            );
        } else {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "Product not found."
            );
        }
    }

    public function readByCategory($category_id) {
        $stmt = $this->product->readByCategory($category_id);
        $num = $stmt->rowCount();

        if ($num > 0) {
            $products_arr = array();
            $products_arr["records"] = array();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);

                $product_item = array(
                    "id" => $id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "original_price" => $original_price,
                    "image" => $image,
                    "category_id" => $category_id,
                    "category_name" => $category_name,
                    "featured" => $featured,
                    "new" => $new,
                    "stock" => $stock,
                    "created_at" => $created_at
                );

                array_push($products_arr["records"], $product_item);
            }

            return array(
                "status" => RESPONSE_SUCCESS,
                "data" => $products_arr
            );
        } else {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "No products found in this category."
            );
        }
    }

    public function readFeatured() {
        $stmt = $this->product->readFeatured();
        $num = $stmt->rowCount();

        if ($num > 0) {
            $products_arr = array();
            $products_arr["records"] = array();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);

                $product_item = array(
                    "id" => $id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "original_price" => $original_price,
                    "image" => $image,
                    "category_id" => $category_id,
                    "category_name" => $category_name,
                    "featured" => $featured,
                    "new" => $new,
                    "stock" => $stock,
                    "created_at" => $created_at
                );

                array_push($products_arr["records"], $product_item);
            }

            return array(
                "status" => RESPONSE_SUCCESS,
                "data" => $products_arr
            );
        } else {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "No featured products found."
            );
        }
    }

    public function readNew() {
        $stmt = $this->product->readNew();
        $num = $stmt->rowCount();

        if ($num > 0) {
            $products_arr = array();
            $products_arr["records"] = array();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);

                $product_item = array(
                    "id" => $id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "original_price" => $original_price,
                    "image" => $image,
                    "category_id" => $category_id,
                    "category_name" => $category_name,
                    "featured" => $featured,
                    "new" => $new,
                    "stock" => $stock,
                    "created_at" => $created_at
                );

                array_push($products_arr["records"], $product_item);
            }

            return array(
                "status" => RESPONSE_SUCCESS,
                "data" => $products_arr
            );
        } else {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "No new products found."
            );
        }
    }

    public function create($data, $file) {
        // Set product properties
        $this->product->name = $data['name'];
        $this->product->description = $data['description'];
        $this->product->price = $data['price'];
        $this->product->original_price = isset($data['original_price']) ? $data['original_price'] : null;
        $this->product->category_id = $data['category_id'];
        $this->product->featured = isset($data['featured']) ? $data['featured'] : 0;
        $this->product->new = isset($data['new']) ? $data['new'] : 0;
        $this->product->stock = isset($data['stock']) ? $data['stock'] : 0;

        // Handle image upload
        if ($file && $file['error'] == UPLOAD_ERR_OK) {
            $target_dir = UPLOAD_PATH . "products/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $file_extension = pathinfo($file["name"], PATHINFO_EXTENSION);
            $file_name = "product_" . time() . "." . $file_extension;
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($file["tmp_name"], $target_file)) {
                $this->product->image = PRODUCT_IMAGE_PATH . $file_name;
            } else {
                return array(
                    "status" => RESPONSE_SERVER_ERROR,
                    "message" => "Failed to upload image."
                );
            }
        } else {
            $this->product->image = PRODUCT_IMAGE_PATH . "default.jpg";
        }

        // Create the product
        if ($this->product->create()) {
            return array(
                "status" => RESPONSE_CREATED,
                "message" => "Product was created successfully.",
                "product_id" => $this->conn->lastInsertId()
            );
        } else {
            return array(
                "status" => RESPONSE_SERVER_ERROR,
                "message" => "Unable to create product."
            );
        }
    }

    public function update($id, $data, $file = null) {
        $this->product->id = $id;

        // Check if product exists
        if (!$this->product->readOne()) {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "Product not found."
            );
        }

        // Set product properties
        $this->product->name = $data['name'];
        $this->product->description = $data['description'];
        $this->product->price = $data['price'];
        $this->product->original_price = isset($data['original_price']) ? $data['original_price'] : null;
        $this->product->category_id = $data['category_id'];
        $this->product->featured = isset($data['featured']) ? $data['featured'] : 0;
        $this->product->new = isset($data['new']) ? $data['new'] : 0;
        $this->product->stock = isset($data['stock']) ? $data['stock'] : 0;

        // Handle image upload if a new file is provided
        if ($file && $file['error'] == UPLOAD_ERR_OK) {
            $target_dir = UPLOAD_PATH . "products/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            // Delete old image if it exists and is not the default
            if ($this->product->image && $this->product->image !== PRODUCT_IMAGE_PATH . "default.jpg") {
                $old_image = UPLOAD_PATH . str_replace(PRODUCT_IMAGE_PATH, '', $this->product->image);
                if (file_exists($old_image)) {
                    unlink($old_image);
                }
            }

            $file_extension = pathinfo($file["name"], PATHINFO_EXTENSION);
            $file_name = "product_" . time() . "." . $file_extension;
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($file["tmp_name"], $target_file)) {
                $this->product->image = PRODUCT_IMAGE_PATH . $file_name;
            } else {
                return array(
                    "status" => RESPONSE_SERVER_ERROR,
                    "message" => "Failed to upload image."
                );
            }
        }

        // Update the product
        if ($this->product->update()) {
            return array(
                "status" => RESPONSE_SUCCESS,
                "message" => "Product was updated successfully."
            );
        } else {
            return array(
                "status" => RESPONSE_SERVER_ERROR,
                "message" => "Unable to update product."
            );
        }
    }

    public function delete($id) {
        $this->product->id = $id;

        // Check if product exists
        if ($this->product->readOne()) {
            // Delete the image file if it exists and is not the default
            if ($this->product->image && $this->product->image !== PRODUCT_IMAGE_PATH . "default.jpg") {
                $image_path = UPLOAD_PATH . str_replace(PRODUCT_IMAGE_PATH, '', $this->product->image);
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }

            // Delete the product
            if ($this->product->delete()) {
                return array(
                    "status" => RESPONSE_SUCCESS,
                    "message" => "Product was deleted successfully."
                );
            } else {
                return array(
                    "status" => RESPONSE_SERVER_ERROR,
                    "message" => "Unable to delete product."
                );
            }
        } else {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "Product not found."
            );
        }
    }

    public function search($keywords) {
        $stmt = $this->product->search($keywords);
        $num = $stmt->rowCount();

        if ($num > 0) {
            $products_arr = array();
            $products_arr["records"] = array();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);

                $product_item = array(
                    "id" => $id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "original_price" => $original_price,
                    "image" => $image,
                    "category_id" => $category_id,
                    "category_name" => $category_name,
                    "featured" => $featured,
                    "new" => $new,
                    "stock" => $stock,
                    "created_at" => $created_at
                );

                array_push($products_arr["records"], $product_item);
            }

            return array(
                "status" => RESPONSE_SUCCESS,
                "data" => $products_arr
            );
        } else {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "No products found matching your search."
            );
        }
    }
}
?>