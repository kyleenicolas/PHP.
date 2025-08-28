<?php
class QuadraticEquation {
    private float $a;
    private float $b;
    private float $c;

    // Constructor
    public function __construct(float $a, float $b, float $c) {
        if ($a == 0) {
            throw new InvalidArgumentException("Coefficient 'a' cannot be zero for a quadratic equation.");
        }
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    // Getters
    public function getA(): float {
        return $this->a;
    }

    public function getB(): float {
        return $this->b;
    }

    public function getC(): float {
        return $this->c;
    }

    // Discriminant: b² - 4ac
    public function getDiscriminant(): float {
        return ($this->b ** 2) - (4 * $this->a * $this->c);
    }

    // Root 1: (-b + √(b² - 4ac)) / 2a
    public function getRoot1(): ?float {
        $d = $this->getDiscriminant();
        if ($d < 0) {
            return null; // No real root
        }
        return (-$this->b + sqrt($d)) / (2 * $this->a);
    }

    // Root 2: (-b - √(b² - 4ac)) / 2a
    public function getRoot2(): ?float {
        $d = $this->getDiscriminant();
        if ($d < 0) {
            return null; // No real root
        }
        return (-$this->b - sqrt($d)) / (2 * $this->a);
    }
}

// Example usage
try {
    $eq = new QuadraticEquation(1, -3, 2); // x² - 3x + 2 = 0

    echo "Equation: {$eq->getA()}x² + {$eq->getB()}x + {$eq->getC()} = 0<br>";
    echo "Discriminant: " . $eq->getDiscriminant() . "<br>";

    $r1 = $eq->getRoot1();
    $r2 = $eq->getRoot2();

    if ($r1 !== null && $r2 !== null) {
        echo "Root 1: $r1<br>";
        echo "Root 2: $r2<br>";
    } else {
        echo "No real roots (discriminant < 0)";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
