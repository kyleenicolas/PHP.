<?php
class Rectangle {
    private float $width;
    private float $height;

    // Constructor with default values
    public function __construct(float $width = 1, float $height = 1) {
        $this->setWidth($width);
        $this->setHeight($height);
    }

    // Setter for width (with validation)
    public function setWidth(float $width): void {
        if ($width <= 0) {
            throw new InvalidArgumentException("Width must be positive.");
        }
        $this->width = $width;
    }

    // Setter for height (with validation)
    public function setHeight(float $height): void {
        if ($height <= 0) {
            throw new InvalidArgumentException("Height must be positive.");
        }
        $this->height = $height;
    }

    // Getter for width
    public function getWidth(): float {
        return $this->width;
    }

    // Getter for height
    public function getHeight(): float {
        return $this->height;
    }

    // Method to calculate area
    public function getArea(): float {
        return $this->width * $this->height;
    }

    // Method to calculate perimeter
    public function getPerimeter(): float {
        return 2 * ($this->width + $this->height);
    }
}

// Example usage
try {
    $rect = new Rectangle(5, 10);
    echo "Width: " . $rect->getWidth() . "<br>";
    echo "Height: " . $rect->getHeight() . "<br>";
    echo "Area: " . $rect->getArea() . "<br>";
    echo "Perimeter: " . $rect->getPerimeter();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
