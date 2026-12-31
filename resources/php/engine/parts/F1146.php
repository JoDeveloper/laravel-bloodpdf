<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1146 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = ($l6 < 32);
if ($t0) { break 1; }
$t1 = F186::run($l6);
$t2 = $t1 & 1;
if ($t2) { break 1; }
$t3 = F1147::run($l0, $l1, $l6);
$t4 = $t3 & 1;
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 24);
$t6 = __loadI64($l0 + 32);
$l8 = $t6;
$l9 = (($l8 === 0)) ? 437376 : $t5;
$l0 = (($l7 + 40) & 0xFFFFFFFF) | 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l3 === 0);
if ($t7) { break 2; }
F1148::run($l7, $l2);
do {
do {
$t8 = __loadI64($l7 + 8);
$l10 = $t8;
$t9 = __loadI64($l7);
$l11 = $t9;
$t10 = !__ltu64($l11, $l10);
if ($t10) { break 1; }
do {
$t11 = F1149::run($l2, $l11, $l10);
$l12 = $t11 & 255;
$t12 = ($l12 === 0);
if ($t12) { break 1; }
__storeI64($l0, 0);
__storeI64($l0 + 8, 0);
__storeI32($l0 + 16, 0);
__storeI32($l7 + 40, 309776);
$t13 = F1150::run($l9, $l8, ($l7 + 40) & 0xFFFFFFFF, 0, 0, $l12, $l4, $l5, $l6, 100.0);
$l10 = $t13;
$t14 = (($l10 & 255) !== 1);
if ($t14) { break 2; }
$l1 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
break 6;
} while (false);
$t15 = F1150::run($l9, $l8, $l2, $l11, $l10, 0, $l4, $l5, $l6, 100.0);
$l10 = $t15;
$t16 = (($l10 & 255) === 1);
if ($t16) { break 2; }
} while (false);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l1 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l7 + 20, 0);
__storeI32($l7 + 16, 309776);
__storeI64($l7 + 28, 0);
__storeI32($l7 + 36, 0);
$t17 = F1150::run($l9, $l8, ($l7 + 16) & 0xFFFFFFFF, 0, 0, 0, $l4, $l5, $l6, 100.0);
$l3 = $t17;
$t18 = (($l3 & 255) !== 1);
if ($t18) { break 1; }
$l1 = ((__shru64($l3, 32)) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
return $l1;
}
}
