<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1189 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
$l8 = (namespace\__loadI64($l0 + 4968));
$l9 = 0;
if ((((namespace\__loadI328U($l0 + 5034)) !== 1))) { goto B4; }
$t3 = namespace\__loadF64($l0 + 4904);
$l9 = ((int)(($l8 !== 0))) | ((int)(($t3 > (0.0))));
B4:
$t4 = namespace\__loadI328U($l0 + 5036);
F848::run($l0, $l1, $t4, $l8, $l9);
$l9 = (F1194::run($l0, $l2, $l9, $l3, $l4, $l5, $l6, $l7));
namespace\__storeI328($l0 + 5038, 1);
return $l9;
}
}
