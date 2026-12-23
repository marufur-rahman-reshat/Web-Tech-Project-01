<?php
class ManagerModel
{
    public function createManager($conn, $name, $email, $phone, $dob, $gender, $address, $username, $password, $qualification, $experience, $skills, $terms)
    {
        $skillString = implode(", ", $skills);
        $sql = "INSERT INTO managers (name, email, phone, dob, gender, address, username, password, qualification, experience, skills, terms, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssssi",
            $name, $email, $phone, $dob, $gender, $address, $username, $password,
            $qualification, $experience, $skillString, $terms);
        return $stmt->execute();
    }

    public function readManagerByUsername($conn, $username)
    {
        $sql = "SELECT * FROM managers WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function readAllManagers($conn)
    {
        $sql = "SELECT * FROM managers ORDER BY id DESC";
        $result = $conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function readManagerById($conn, $id)
    {
        $sql = "SELECT * FROM managers WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function readManagerByEmail($conn, $email)
    {
        $sql = "SELECT * FROM managers WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function searchManager($conn, $keyword)
    {
        $sql = "SELECT * FROM managers WHERE name LIKE ? OR email LIKE ? OR username LIKE ?";
        $stmt = $conn->prepare($sql);
        $like = "%" . $keyword . "%";
        $stmt->bind_param("sss", $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateManager($conn, $id, $name, $email, $phone, $dob, $gender, $address, $username, $qualification, $experience, $skills, $terms)
    {
        $skillString = implode(", ", $skills);
        $sql = "UPDATE managers SET name=?, email=?, phone=?, dob=?, gender=?, address=?, username=?, qualification=?, experience=?, skills=?, terms=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssii",
            $name, $email, $phone, $dob, $gender, $address, $username, $qualification,
            $experience, $skillString, $terms, $id);
        return $stmt->execute();
    }

    public function deleteManager($conn, $id)
    {
        $sql = "DELETE FROM managers WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function countManagers($conn)
    {
        $sql = "SELECT COUNT(*) AS total FROM managers";
        $result = $conn->query($sql);
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }
        return 0;
    }

    public function verifyManagerLogin($conn, $email, $password)
    {
        $manager = $this->readManagerByEmail($conn, $email);
        if ($manager && password_verify($password, $manager['password'])) {
            return $manager;
        }
        return false;
    }
}
?>
