<?php
class AdminModel
{
    public function createAdmin($conn, $adminName, $adminId, $employeeId, $email, $phone, $department, $password, $terms)
    {
        $sql = "INSERT INTO admins (admin_name, admin_id, employee_id, email, phone, department, password, terms, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssss",
            $adminName, $adminId, $employeeId, $email, $phone, $department, $password, $terms);
        return $stmt->execute();
    }

    public function readAllAdmins($conn)
    {
        $sql = "SELECT * FROM admins ORDER BY id DESC";
        $result = $conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function readAdminById($conn, $id)
    {
        $sql = "SELECT * FROM admins WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function readAdminByEmail($conn, $email)
    {
        $sql = "SELECT * FROM admins WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function searchAdmin($conn, $keyword)
    {
        $sql = "SELECT * FROM admins WHERE admin_name LIKE ? OR email LIKE ? OR admin_id LIKE ?";
        $stmt = $conn->prepare($sql);
        $like = "%" . $keyword . "%";
        $stmt->bind_param("sss", $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateAdmin($conn, $id, $adminName, $adminId, $employeeId, $email, $phone, $department, $terms)
    {
        $sql = "UPDATE admins SET admin_name=?, admin_id=?, employee_id=?, email=?, phone=?, department=?, terms=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi",
            $adminName, $adminId, $employeeId, $email, $phone, $department, $terms, $id);
        return $stmt->execute();
    }

    public function deleteAdmin($conn, $id)
    {
        $sql = "DELETE FROM admins WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function countAdmins($conn)
    {
        $sql = "SELECT COUNT(*) AS total FROM admins";
        $result = $conn->query($sql);
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }
        return 0;
    }

    public function verifyAdminLogin($conn, $email, $password)
    {
        $admin = $this->readAdminByEmail($conn, $email);
        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }
        return false;
    }
}
?>


