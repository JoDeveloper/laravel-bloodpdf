<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1719 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = (namespace\__loadI328U((($l0 + 3037) & 0xFFFFFFFF)));
$l6 = (namespace\__loadF64($l3));
$l7 = (namespace\__loadF64($l3 + 16));
$l8 = (namespace\__loadF64($l4));
$l9 = (namespace\__loadF64($l4 + 16));
$t5 = F1187::run($l5, $l1, $l6, $l7, $l8, $l9);
$l2 = (F1120::run($l0, $t5, $l2, $l6, $l7, $l8, $l9));
return (F1037::run($l0, ($l5) ? (((($l2 + $l6) + $l7) + $l8) + $l9) : $l2, $l3, $l4));
}
}
