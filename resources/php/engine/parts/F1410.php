<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1410 {
public static function run($l0) {
$l1 = 0.0;
$l2 = 0.0;
$l0 = (F22::run($l0 + (3.141592653589793), 6.283185307179586));
if (((((int)(($l0 < (0.0)))) === 0))) { goto B2; }
$l0 = $l0 + (6.283185307179586);
if ((($l0 != (6.283185307179586)))) { goto B2; }
$l0 = 0.0;
B2:
$l0 = $l0 + (-3.141592653589793);
if (((((int)(($l0 > (1.5707963267948966)))) === 0))) { goto B13; }
$l0 = (3.141592653589793) - $l0;
goto B12;
B13:
if (((((int)(($l0 < (-1.5707963267948966)))) === 0))) { goto B12; }
$l0 = (-3.141592653589793) - $l0;
B12:
$l1 = $l0 * $l0;
$l2 = $l0 * $l1;
$t5 = $l0 + (namespace\__fdiv($l2, (-6.0)));
$l0 = $l1 * $l2;
$t6 = $t5 + (namespace\__fdiv($l0, (120.0)));
$l0 = $l1 * $l0;
$t7 = $t6 + (namespace\__fdiv($l0, (-5040.0)));
$l0 = $l1 * $l0;
return ($t7 + (namespace\__fdiv($l0, (362880.0)))) + (namespace\__fdiv(($l1 * $l0), (-39916800.0)));
}
}
