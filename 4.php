<?php
// Database.php
class Database {
    private string $host = "localhost";
    private string $db_name = "school";
    private string $username = "root";
    private string $password = "";
    protected PDO $conn;

    public function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4", 
                $this->username, 
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            exit("Connection failed: " . $e->getMessage());
        }
    }

    // Generic CREATE
    public function create(string $sql, array $params = []): bool {
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    // Generic READ
    public function read(string $sql, array $params = []): array {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Generic UPDATE/DELETE
    public function execute(string $sql, array $params = []): bool {
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }
}

// Student.php
class Student extends Database {
    private string $table = "students";

    public function addStudent(string $name, string $course): bool {
        $sql = "INSERT INTO {$this->table} (name, course) VALUES (:name, :course)";
        return $this->create($sql, [':name' => $name, ':course' => $course]);
    }

    public function getStudents(): array {
        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";
        return $this->read($sql);
    }
}

// Attendance.php
class Attendance extends Database {
    private string $table = "attendance";

    public function markAttendance(int $student_id, string $status): bool {
        $sql = "INSERT INTO {$this->table} (student_id, status) VALUES (:student_id, :status)";
        return $this->create($sql, [':student_id' => $student_id, ':status' => $status]);
    }

    public function getAttendance(): array {
        $sql = "SELECT a.id, a.student_id, s.name, a.status, a.created_at 
                FROM {$this->table} a
                JOIN students s ON a.student_id = s.id
                ORDER BY a.id DESC";
        return $this->read($sql);
    }
}

// Main Script
$studentObj = new Student();
$attendanceObj = new Attendance();

// Add student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addStudent'])) {
    $studentObj->addStudent(trim($_POST['name']), trim($_POST['course']));
}

// Mark attendance
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['markAttendance'])) {
    $attendanceObj->markAttendance((int) $_POST['student_id'], $_POST['status']);
}

$students = $studentObj->getStudents();
$attendance = $attendanceObj->getAttendance();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student & Attendance CRUD</title>
</head>
<body>
    <h2>Add Student</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Student Name" required>
        <input type="text" name="course" placeholder="Course" required>
        <button type="submit" name="addStudent">Add Student</button>
    </form>

    <h2>Students List</h2>
    <ul>
        <?php foreach ($students as $s): ?>
            <li><?= htmlspecialchars($s['id']) ?> - 
                <?= htmlspecialchars($s['name']) ?> 
                (<?= htmlspecialchars($s['course']) ?>)</li>
        <?php endforeach; ?>
    </ul>

    <h2>Mark Attendance</h2>
    <form method="post">
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php foreach ($students as $s): ?>
                <option value="<?= htmlspecialchars($s['id']) ?>">
                    <?= htmlspecialchars($s['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="status" required>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
        </select>
        <button type="submit" name="markAttendance">Mark</button>
    </form>

    <h2>Attendance Records</h2>
    <ul>
        <?php foreach ($attendance as $a): ?>
            <li>
                <?= htmlspecialchars($a['name']) ?> - 
                <?= htmlspecialchars($a['status']) ?> 
                (<?= htmlspecialchars($a['created_at'] ?? '') ?>)
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
