<?php
interface Shape{
    public function calculateArea();
}

class Circle implements Shape{
    private $radius;
    
    public function __construct($radius){
        $this->radius = $radius;
    }
    
    public function calculateArea(){
        return $this->radius * $this->radius * pi();
    }
}

class Rectangle implements Shape{
    private $width;
    private $height;
    
    public function __construct($width, $height){
        $this->width = $width;
        $this->height = $height;
    }
    
    public function calculateArea(){
        return $this->width * $this->height;
    }
}

// Creating objects
$circle = new Circle(3);

$rectangle = new Rectangle(4, 5);

// Polymorphic behavior
echo "Circle area: " . $circle->calculateArea() . "<br>";
echo "Rectangle area: " . $rectangle->calculateArea() . "<br>";

// Function that works with any Shape
function printArea(Shape $shape){
    echo "Area: " . $shape->calculateArea() . "<br>";
}

printArea($circle);
printArea($rectangle);
?>