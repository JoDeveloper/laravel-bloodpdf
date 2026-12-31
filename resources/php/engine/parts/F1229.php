<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1229 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = __loadI32($l0 + 3260);
$l2 = $t0;
$t1 = ($l2 === 4294967295);
if ($t1) { break 1; }
$t2 = F1430::run(($l0 + 2536) & 0xFFFFFFFF, $l1);
$t3 = $t2 & 1;
if ($t3) { break 2; }
} while (false);
do {
$t4 = __loadI32($l0 + 3264);
$l2 = $t4;
$t5 = ($l2 === 4294967295);
if ($t5) { break 1; }
$t6 = F1430::run(($l0 + 2632) & 0xFFFFFFFF, $l1);
$t7 = $t6 & 1;
if ($t7) { break 2; }
} while (false);
$t8 = F252::run(($l0 + 1880) & 0xFFFFFFFF, $l1);
$l2 = $t8;
$l3 = ($l0 + 2536) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l0 + 2632) & 0xFFFFFFFF, $l3, 96);
$t9 = __loadI32($l0 + 3260);
__storeI32($l0 + 3264, $t9);
__copy($__bloodpdfEngineM, $l3, $l1, 96);
__storeI32($l0 + 3260, $l2);
} while (false);
return $l2;
}
}
