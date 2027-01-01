<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F527 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
do {
$t0 = __loadI328U($l1 + 12);
$l3 = $t0;
$t1 = ($l3 === 1);
if ($t1) { break 1; }
do {
$t2 = __loadI328U($l2 + 12);
$l4 = $t2;
$t3 = ($l4 === 1);
if ($t3) { break 1; }
$t4 = __loadF64($l1);
$l5 = $t4;
$t5 = ($l5 <= (0.0));
if ($t5) { break 1; }
$t6 = ($l3 === 0);
if ($t6) { break 1; }
$t7 = __loadF64($l2);
$l6 = $t7;
$t8 = ($l6 <= (0.0));
if ($t8) { break 2; }
$t9 = ($l4 === 0);
if ($t9) { break 2; }
$t10 = F1771::run($l1, $l2);
$t11 = $t10 & 1;
if ($t11) { break 2; }
$t12 = F1772::run($l6, $l4);
$t13 = F1772::run($l5, $l3);
$l1 = ((__s32($t12) > __s32($t13))) ? $l2 : $l1;
break 2;
} while (false);
$l1 = $l2;
} while (false);
$t14 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t14);
$t15 = __loadI64($l1);
__storeI64($l0, $t15);
}
}
