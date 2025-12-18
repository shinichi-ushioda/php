<?php
function text($a,$b)
{
    $value = $a + $b;
    return $value;
}

$total = text(2,3);
echo $total . '<br />';

function score($score1, $score2, $score3)
{
  $total = $score1 + $score2 + $score3; 
  if($total > 210){
   return $total . "点なので合格です";
  }else{
  return $total .  "点なので不合格です";  
  }
}
echo (score(80, 60, 90)) . '<br />';

function triangle($width, $height){
    $area = $width * $height * 1/2;
    return $area;
}
echo (triangle(4, 2)) . '<br />';

function square($width, $height){
    $area = $width * $height;
    return $area;
}
echo (square(5, 6)) . '<br />';

function trapezoid($topbase, $bottombase, $height){
    $area = ($topbase + $bottombase) * $height * 1/2;
    return $area;
}
echo (trapezoid(7, 4, 3));