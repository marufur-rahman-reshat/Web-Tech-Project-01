<?php
class CustomerModel
{
    public function createCustomer($conn, $name, $email, $phone, $dob, $gender, $address, $username, $password, $city, $eventtype, $guests, $budget, $interests, $terms)
    {
        $interestString = implode(", ", $interests);
        $sql = "INSERT INTO customers (name, email, phone, dob, gender, address, username, password, city, eventtype, guests, budget, interests, terms, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssisss",
            $name, $email, $phone, $dob, $gender, $address, $username, $password,
            $city, $eventtype, $guests, $budget, $interestString, $terms);
        return $stmt->execute();
    }

    public function readAllCustomers($conn)
    {
        $sql = "SELECT * FROM customers ORDER BY id DESC";
        $result = $conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function readCustomerById($conn, $id)
    {
        $sql = "SELECT * FROM customers WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function readCustomerByEmail($conn, $email)
    {
        $sql = "SELECT * FROM customers WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function searchCustomer($conn, $keyword)
    {
        $sql = "SELECT * FROM customers WHERE name LIKE ? OR email LIKE ? OR username LIKE ?";
        $stmt = $conn->prepare($sql);
        $like = "%" . $keyword . "%";
        $stmt->bind_param("sss", $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateCustomer($conn, $id, $name, $email, $phone, $dob, $gender, $address, $username, $city, $eventtype, $guests, $budget, $interests, $terms)
    {
        $interestString = implode(", ", $interests);
        $sql = "UPDATE customers SET name=?, email=?, phone=?, dob=?, gender=?, address=?, username=?, city=?, eventtype=?, guests=?, budget=?, interests=?, terms=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssisssi",
            $name, $email, $phone, $dob, $gender, $address, $username, $city,
            $eventtype, $guests, $budget, $interestString, $terms, $id);
        return $stmt->execute();
    }

    public function deleteCustomer($conn, $id)
    {
        $sql = "DELETE FROM customers WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function countCustomers($conn)
    {
        $sql = "SELECT COUNT(*) AS total FROM customers";
        $result = $conn->query($sql);
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }
        return 0;
    }

    public function verifyCustomerLogin($conn, $email, $password)
    {
        $customer = $this->readCustomerByEmail($conn, $email);
        if ($customer && password_verify($password, $customer['password'])) {
            return $customer;
        }
        return false;
    }
}
?>



