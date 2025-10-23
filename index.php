<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

class TrafficLight {
    public $color;
    
    public function __construct() {
        $this->color = 'красный';
    }
    
    public function work() {
        if ($this->color == 'красный') {
            $this->color = 'зеленый';
        } else if ($this->color == 'зеленый') {
            $this->color = 'желтый';
        } else if ($this->color == 'желтый') {
            $this->color = 'красный';
        }
    }
    
    public function getColor() {
        return $this->color;
    }
    
    public function display() {
        $colorCode = '';
        $symbol = ''; 
        
        switch ($this->color) {
            case 'красный':
                $colorCode = "рэдд";
                $symbol = '🔴';
                break;
            case 'желтый':
                $colorCode = "елоу";
                $symbol = '🟡';
                break;
            case 'зеленый':
                $colorCode = "грин"; 
                $symbol = '🟢';
                break;
        }
        
        return "" . $colorCode . " " . $symbol;
    }
}


$trafficLight = new TrafficLight();

// Начальный цвет в одной строке
echo "Начальный цвет светофора: " . $trafficLight->display() . "<br><br>";

// Смена цветов
for ($i = 0; $i < 4; $i++) {
    $trafficLight->work();
    echo "Смена цвета... Сейчас горит: " . $trafficLight->display() . "<br>";
}

?>
</body>
</html>