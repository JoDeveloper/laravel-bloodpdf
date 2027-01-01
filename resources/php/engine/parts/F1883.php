<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1883 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l3 = 0.0;
$l2 = 0.0;
if ((($l0 <= (0.0)))) { goto B4; }
if (((((int)(($l1 > (0.0)))) === 0))) { goto B7; }
if ((($l0 >= $l1))) { goto B3; }
$l2 = (namespace\__fdiv($l0, $l1)) + (-1.0);
$s0 = $l0 + ($l1 * (($l2 * ($l2 * $l2)) + (1.0)));
return $s0;
B7:
if ((($l1 < (0.0)))) { goto B16; }
$s0 = $l0;
return $s0;
B16:
if ((($l0 >= (-$l1)))) { goto B3; }
$l2 = 0.0;
$l3 = (-1.0) - (namespace\__fdiv($l0, $l1));
$l0 = $l0 + ($l1 * (($l3 * ($l3 * $l3)) + (1.0)));
if (((((int)(($l0 >= (0.0)))) === 0))) { goto B4; }
$l2 = $l0;
if ((($l0 != (0.0)))) { goto B4; }
$l2 = 0.0;
B4:
$s0 = $l2;
return $s0;
B3:
return $l0 + $l1;
}
}
