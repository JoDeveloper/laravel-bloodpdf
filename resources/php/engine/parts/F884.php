<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F884 {
public static function run($l0, $l1, $l2, $l3) {
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l3 = (namespace\f353($l3, 0.0, 1.0));
$t1 = namespace\__loadI328U($l1 + 3);
$l4 = namespace\__fdiv(((float)$t1), (255.0));
$t2 = namespace\__loadI328U($l2 + 3);
$l5 = namespace\__fdiv(((float)$t2), (255.0));
$l6 = $l4 + ($l3 * ($l5 - $l4));
$l7 = (namespace\f353(($l6 * (255.0)) + (0.5), 0.0, 255.0));
if (((((int)(($l6 <= (1.0E-6)))) === 0))) { goto B16; }
namespace\__storeI32($l0, 0);
return;
B16:
$l8 = (namespace\__loadI328U($l1 + 2));
$l9 = (namespace\__loadI328U($l2 + 2));
$l10 = (namespace\__loadI328U($l1 + 1));
$l11 = (namespace\__loadI328U($l2 + 1));
$t9 = namespace\__loadI328U($l1);
$l12 = $l4 * ((float)$t9);
$t10 = namespace\__loadI328U($l2);
$l12 = (namespace\f353((namespace\__fdiv(($l12 + ($l3 * (($l5 * ((float)$t10)) - $l12))), $l6)) + (0.5), 0.0, 255.0));
$l13 = $l4 * ((float)$l10);
$l13 = (namespace\f353((namespace\__fdiv(($l13 + ($l3 * (($l5 * ((float)$l11)) - $l13))), $l6)) + (0.5), 0.0, 255.0));
$l4 = $l4 * ((float)$l8);
$l4 = (namespace\f353((namespace\__fdiv(($l4 + ($l3 * (($l5 * ((float)$l9)) - $l4))), $l6)) + (0.5), 0.0, 255.0));
$l3 = \floor($l7);
namespace\__storeI328($l0 + 3, (($l3 != $l3)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l3, (0.0))), (255.0))))));
$l3 = \floor($l12);
namespace\__storeI328($l0, (($l3 != $l3)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l3, (0.0))), (255.0))))));
$l3 = \floor($l13);
namespace\__storeI328($l0 + 1, (($l3 != $l3)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l3, (0.0))), (255.0))))));
$l3 = \floor($l4);
namespace\__storeI328($l0 + 2, (($l3 != $l3)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l3, (0.0))), (255.0))))));
}
}
