<?php
class Student {
    private string $name;
    private array $courses = [];
    public const COURSE_FEE = 1450;

    public function __construct(string $name) {
        $this->setName($name);
    }

    // Set student name
    public function setName(string $name): void {
        if (trim($name) === "") {
            throw new InvalidArgumentException("Name cannot be empty.");
        }
        $this->name = $name;
    }

    // Get student name
    public function getName(): string {
        return $this->name;
    }

    // Add a course (avoid duplicates)
    public function addCourse(string $course): void {
        if (!in_array($course, $this->courses, true)) {
            $this->courses[] = $course;
        }
    }

    // Remove a course
    public function removeCourse(string $course): void {
        $index = array_search($course, $this->courses, true);
        if ($index !== false) {
            unset($this->courses[$index]);
            $this->courses = array_values($this->courses); // reindex array
        }
    }

    // Get list of courses
    public function getCourses(): array {
        return $this->courses;
    }

    // Get total fee
    public function getTotalFee(): int {
        return count($this->courses) * self::COURSE_FEE;
    }

    // Display student info
    public function displayInfo(): void {
        echo "Student: " . $this->name . "<br>";
        echo "Courses: " . (empty($this->courses) ? "None" : implode(", ", $this->courses)) . "<br>";
        echo "Total Fee: PHP " . number_format($this->getTotalFee(), 2) . "<br>";
    }
}

// Example usage
try {
    $student = new Student("John Doe");
    $student->addCourse("Math");
    $student->addCourse("Science");
    $student->addCourse("English");
    $student->addCourse("Math"); // Won't be duplicated

    $student->removeCourse("Science");

    $student->displayInfo();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
