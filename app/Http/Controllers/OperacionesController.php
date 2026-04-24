<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionesController extends Controller
{
    //
    public function suma($num1,$num2){
        $operacion = $num1 + $num2;
        return "El resultado de la suma es ".$operacion;
    }
    public function resta($num1,$num2){
        $operacion = $num1 - $num2;
        return "El resultado de la resta es ". $operacion;
    }
    public function multiplicacion($num1,$num2){
        $operacion = $num1 * $num2;
        return "El resultado de la multiplicacion es ". $operacion;
    }
    public function division($num1,$num2){
        if($num2==0){
            return "No se puede dividir";
        }
        else{
            $operacion = $num1/$num2;
            return "El resultado de la division es " . $operacion;
        }
    }
    public function equivalentesEcuaciones($a,$b,$c){
        $discriminante = sqrt(pow($b,2) + 4*$a*$c);
        if($discriminante<0){
            return "El discriminante es cero, entonces no se puede hallar el valor de X";
        }
        else{
            $x = (-$b+$discriminante)/2*$a;
            $x2 = (-$b-$discriminante)/2*$a;
            echo "Valor de x1 =".$x." y valor de x2 =".$x2;
        }
    }
    public function areaCuadrado($lado){
        $area = $lado*$lado;
        return "El area del cuadrado con esta longitud de sus lados ".$lado."cm es= ".$area;
    }
    public function areaTriangulo($base,$altura){
        $areaTriangulo = ($base*$altura)/2;
        return "El area de un triangulo con su base =".$base." y su altura ".$altura." el resultado es= ".$areaTriangulo;
    }
    public function areaRectangulo($base,$altura){
        $areaRectangulo = $base*$altura;
        return "El area de un rectangulo con su base =".$base." y su altura ".$altura." el resultado es = ".$areaRectangulo;
    }
    public function areaParalelogramo($h,$base){
        $areaParalelogramo = $base*$h;
        return "El area de un paralelogramo con h = ".$h." y su base = ".$base.". El resultado es = ".$areaParalelogramo;
    }
    public function areaCirculo($radio){
        $areaCirculo = pi()*$radio*$radio;
        return "El area de un circulo con radio = ".$radio.". El resultado es = ".$areaCirculo;
    }
    public function areaTrapecio($a,$b,$h){
        $areaTrapecio=(($a+$b)*$h)/2;
        return "El area de un trapecio con valor de a = ".$a." y valor de b = ".$b." y valor de h = ".$h.". El resultado es =".$areaTrapecio;
    }

}
