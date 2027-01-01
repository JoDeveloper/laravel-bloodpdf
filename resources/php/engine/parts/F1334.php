<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1334 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI32($l2 + 1952);
$t1 = __loadI64((($l2 + 1960) & 0xFFFFFFFF));
$t2 = __loadI3216U($l2 + 3012);
$t3 = __loadI328U($l2 + 3049);
$t4 = __loadF64($l2 + 2960);
$t5 = F1126::run($l1, $t0, $t1, $t2, $t3, $t4);
$l6 = $t5;
F1159::run(($l5 + 8) & 0xFFFFFFFF, $l2);
$t6 = __loadF64($l2 + 2808);
$l7 = $t6;
$t7 = F117::run($l1, $l6, $l7);
$t8 = F118::run($l1, $l6, $l7);
$t9 = F1127::run($l1, $l6, $l2);
F1144::run($l0, $l3, ($l5 + 8) & 0xFFFFFFFF, $l6, 0.0, $t7, -$t8, $t9, $l4);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
