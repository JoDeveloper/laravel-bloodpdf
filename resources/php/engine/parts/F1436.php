<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1436 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
if (((((int)(((F1039::run($l1)) <= (0.014443844)))) === 0))) { goto B8; }
F1040::run($l0, $l1);
return;
B8:
$l2 = (namespace\__loadI328U($l1 + 2));
$l3 = (namespace\__loadI328U($l1 + 1));
$l4 = (($l2 > $l3)) ? $l2 : $l3;
$l5 = (namespace\__loadI328U($l1));
$l4 = (($l4 > $l5)) ? $l4 : $l5;
if (($l4)) { goto B15; }
namespace\__storeI32($l0, (namespace\__loadI32($l1)));
return;
B15:
$l6 = 0.0;
$l7 = namespace\__fdiv(((float)$l4), (255.0));
$l7 = namespace\__fdiv(($l7 + (-0.33)), $l7);
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B31; }
$l6 = $l7;
if ((($l7 != (0.0)))) { goto B31; }
$l6 = 0.0;
B31:
$l7 = (namespace\f372(\floor((($l6 * ((float)$l5)) + (0.5))), 0.0, 255.0));
$l8 = (namespace\f372(\floor((($l6 * ((float)$l3)) + (0.5))), 0.0, 255.0));
$l6 = (namespace\f372(\floor((($l6 * ((float)$l2)) + (0.5))), 0.0, 255.0));
namespace\__storeI328($l0 + 3, (namespace\__loadI328U($l1 + 3)));
namespace\__storeI328($l0, (($l7 != $l7)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l7, (0.0))), (255.0))))));
namespace\__storeI328($l0 + 1, (($l8 != $l8)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l8, (0.0))), (255.0))))));
namespace\__storeI328($l0 + 2, (($l6 != $l6)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l6, (0.0))), (255.0))))));
}
}
