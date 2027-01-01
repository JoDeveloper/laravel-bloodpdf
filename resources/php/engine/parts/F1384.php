<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1384 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l7 = 0.0;
$l8 = 0.0;
$l5 = 1;
$l6 = (namespace\__loadF64($l0 + 16));
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B4; }
$l5 = 0;
if (((((int)(($l6 > (0.0)))) === 0))) { goto B4; }
$l7 = (namespace\__loadF64($l0 + 24));
if (((((int)(($l7 > (0.0)))) === 0))) { goto B4; }
$l8 = (namespace\__loadF64($l0));
if (((((int)(($l3 > $l8))) === 0))) { goto B4; }
if (((((int)(($l1 < ($l6 + $l8)))) === 0))) { goto B4; }
$l6 = (namespace\__loadF64($l0 + 8));
$l5 = ((int)(($l4 > $l6))) & ((int)(($l2 < ($l7 + $l6))));
B4:
return $l5;
}
}
