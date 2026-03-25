<?php
class AuthController {
    private $conn;
    private $user;

    public function __construct($db) {
        $this->conn = $db;
        $this->user = new User($db);
    }

    public function register($data) {
        // Set user properties
        $this->user->name = $data['name'];
        $this->user->username = $data['username'];
        $this->user->email = $data['email'];
        $this->user->password = $data['password'];
        $this->user->phone = $data['phone'];
        $this->user->address = $data['address'];
        $this->user->is_admin = 0; // Default to regular user

        // Check if email already exists
        if ($this->user->emailExists()) {
            return array(
                "status" => RESPONSE_BAD_REQUEST,
                "message" => "Email already exists."
            );
        }

        // Create the user
        if ($this->user->create()) {
            return array(
                "status" => RESPONSE_CREATED,
                "message" => "User was created successfully.",
                "user_id" => $this->conn->lastInsertId()
            );
        } else {
            return array(
                "status" => RESPONSE_SERVER_ERROR,
                "message" => "Unable to create user."
            );
        }
    }

    public function login($email, $password) {
        $this->user->email = $email;

        // Check if email exists and password is correct
        if ($this->user->emailExists()) {
            // Verify password
            if (password_verify($password, $this->user->password)) {
                // Create token data
                $token_data = array(
                    "id" => $this->user->id,
                    "name" => $this->user->name,
                    "email" => $this->user->email,
                    "is_admin" => $this->user->is_admin
                );

                return array(
                    "status" => RESPONSE_SUCCESS,
                    "message" => "Login successful.",
                    "token" => base64_encode(json_encode($token_data)),
                    "user" => $token_data
                );
            } else {
                return array(
                    "status" => RESPONSE_UNAUTHORIZED,
                    "message" => "Invalid password."
                );
            }
        } else {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "Email not found."
            );
        }
    }

    public function adminLogin($email, $password) {
        $this->user->email = $email;

        // Check if email exists and password is correct
        if ($this->user->emailExists()) {
            // Verify password and check if user is admin
            if (password_verify($password, $this->user->password) && $this->user->is_admin) {
                // Create token data
                $token_data = array(
                    "id" => $this->user->id,
                    "name" => $this->user->name,
                    "email" => $this->user->email,
                    "is_admin" => $this->user->is_admin
                );

                return array(
                    "status" => RESPONSE_SUCCESS,
                    "message" => "Admin login successful.",
                    "token" => base64_encode(json_encode($token_data)),
                    "user" => $token_data
                );
            } else {
                return array(
                    "status" => RESPONSE_UNAUTHORIZED,
                    "message" => "Invalid admin credentials."
                );
            }
        } else {
            return array(
                "status" => RESPONSE_NOT_FOUND,
                "message" => "Admin email not found."
            );
        }
    }

    public function validateToken($token) {
        try {
            $token_data = json_decode(base64_decode($token), true);
            
            if ($token_data && isset($token_data['id'])) {
                $this->user->id = $token_data['id'];
                if ($this->user->getById()) {
                    return array(
                        "status" => RESPONSE_SUCCESS,
                        "message" => "Token is valid.",
                        "user" => array(
                            "id" => $this->user->id,
                            "name" => $this->user->name,
                            "email" => $this->user->email,
                            "username" => $this->user->username,
                            "phone" => $this->user->phone,
                            "address" => $this->user->address,
                            "is_admin" => $this->user->is_admin
                        )
                    );
                }
            }
            
            return array(
                "status" => RESPONSE_UNAUTHORIZED,
                "message" => "Invalid token."
            );
        } catch (Exception $e) {
            return array(
                "status" => RESPONSE_UNAUTHORIZED,
                "message" => "Invalid token format."
            );
        }
    }
}
?>