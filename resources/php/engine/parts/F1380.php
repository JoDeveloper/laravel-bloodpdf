<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1380 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = namespace\__loadI32($l2 + 1952);
$t1 = namespace\__loadI64((($l2 + 1960) & 0xFFFFFFFF));
$t2 = namespace\__loadI3216U($l2 + 3012);
$t3 = namespace\__loadI328U($l2 + 3049);
$t4 = namespace\__loadF64($l2 + 2960);
$l6 = (F1176::run($l1, $t0, $t1, $t2, $t3, $t4));
F1209::run(($l5 + 8) & 0xFFFFFFFF, $l2);
$l7 = (namespace\__loadF64($l2 + 2808));
$t7 = F117::run($l1, $l6, $l7);
$t8 = F118::run($l1, $l6, $l7);
$t9 = F1177::run($l1, $l6, $l2);
F1194::run($l0, $l3, ($l5 + 8) & 0xFFFFFFFF, $l6, 0.0, $t7, -$t8, $t9, $l4);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
