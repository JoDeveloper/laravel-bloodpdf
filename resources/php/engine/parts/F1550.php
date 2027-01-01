<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1550 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
$l7 = 0.0;
$t0 = $l1 & 255;
if ($t0 === 0) { goto B5; } elseif ($t0 === 1) { goto B3; } elseif ($t0 === 2) { goto B5; } elseif ($t0 === 3) { goto B4; } else { goto B5; }
B5:
$t1 = F1922::run($l6, $l3 - $l5);
$l3 = $l2 + $t1;
$l1 = 0;
if ((($l5 >= (0.01)))) { goto B12; }
$l5 = 0.01;
goto B2;
B12:
$l3 = $l3 + ($l5 * (\floor((namespace\__fdiv((($l4 - $l3) + (0.005)), $l5)))));
$l1 = 1;
goto B2;
B4:
$t3 = F1922::run($l6, $l3 - $l5);
$l3 = $l2 + $t3;
$l1 = 0;
goto B2;
B3:
if (((((int)(($l5 >= (0.01)))) === 0))) { goto B28; }
if (((((int)(($l3 >= $l5))) === 0))) { goto B28; }
$l7 = \floor((namespace\__fdiv(($l3 + (0.001)), $l5)));
if (((((int)(($l7 >= (2.0)))) === 0))) { goto B28; }
$l1 = 1;
$l3 = $l5 + (namespace\__fdiv(($l3 - ($l5 * $l7)), ($l7 + (-1.0))));
$l7 = (($l3 < $l5)) ? $l5 : $l3;
$l3 = $l2 + ($l7 * (\floor((namespace\__fdiv((($l4 - $l2) + (0.005)), $l7)))));
$l5 = $l5 + $l3;
$l2 = $l4 + (0.01);
if (((((int)(($l5 <= $l2))) === 0))) { goto B27; }
$l3 = $l3 + ($l7 * ((\floor((namespace\__fdiv(($l2 - $l5), $l7)))) + (1.0)));
goto B27;
B28:
$t8 = F1922::run($l6, $l3 - $l5);
$l3 = $l2 + $t8;
$l1 = 0;
goto B2;
B27:
$l5 = $l7;
B2:
namespace\__storeI328($l0 + 16, $l1);
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeF64($l0, $l3);
}
}
