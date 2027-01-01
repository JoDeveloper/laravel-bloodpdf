<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2103 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI64($l1 + 176);
$t1 = __ltu64($l2, $t0);
if ($t1) { break 1; }
$l4 = 0;
$l1 = 0;
$l5 = 1097374;
$l2 = 0;
break 2;
} while (false);
do {
do {
$t2 = __loadI64($l1 + 224);
$t3 = __loadI32($l1 + 168);
$t4 = __loadI32((($t3 + (__mul32((($l2 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF));
$l5 = $t4;
$t5 = !__ltu64($l5, $t2);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 216);
$l1 = ($t6 + (__mul32($l5, 24))) & 0xFFFFFFFF;
$t7 = __loadI64($l1);
__storeI64($l3 + 8, $t7);
$t8 = __loadI64($l1 + 8);
__storeI64($l3 + 16, $t8);
$t9 = __loadI64($l1 + 16);
$l2 = $t9;
__storeI64($l3 + 24, $l2);
do {
$t10 = ($l2 > 0);
if ($t10) { break 1; }
$t11 = ($l2 !== -5764607523034234880);
if ($t11) { break 3; }
} while (false);
F73::run(($l3 + 8) & 0xFFFFFFFF);
$t12 = __loadI64($l3 + 24);
$l2 = $t12;
break 2;
} while (false);
$l2 = 0;
__storeI64($l3 + 12, 0);
__storeI32($l3 + 8, 1097374);
__storeI64($l3 + 20, 0);
__storeI32($l3 + 28, 0);
} while (false);
$t13 = __loadI64($l3 + 16);
$l4 = $t13;
$t14 = __loadI32($l3 + 12);
$l1 = $t14;
$t15 = __loadI32($l3 + 8);
$l5 = $t15;
} while (false);
__storeI32($l0, $l5);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
