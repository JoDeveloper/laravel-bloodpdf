<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1377 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = namespace\__loadI32($l2 + 1976);
$t1 = namespace\__loadI64((($l2 + 1984) & 0xFFFFFFFF));
$t2 = namespace\__loadI3216U($l2 + 3036);
$t3 = namespace\__loadI328U($l2 + 3073);
$t4 = namespace\__loadF64($l2 + 2984);
$l6 = (F1239::run($l1, $t0, $t1, $t2, $t3, $t4));
F1272::run(($l5 + 8) & 0xFFFFFFFF, $l2);
$l7 = (namespace\__loadF64($l2 + 2832));
$t7 = F110::run($l1, $l6, $l7);
$t8 = F111::run($l1, $l6, $l7);
$t9 = F1240::run($l1, $l6, $l2);
F1257::run($l0, $l3, ($l5 + 8) & 0xFFFFFFFF, $l6, 0.0, $t7, -$t8, $t9, $l4);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
