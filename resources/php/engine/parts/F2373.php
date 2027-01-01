<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2373 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l3 >= 256);
if ($t0) { break 1; }
$t1 = __loadI6416U($l0 + 100);
$l5 = $t1;
$t2 = __loadI6432U($l0 + 96);
$l6 = $t2;
$l7 = ($l1 + 216) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l5 === 0);
if ($t3) { break 2; }
do {
$t4 = __loadI64($l7);
$t5 = !__ltu64($l6, $t4);
if ($t5) { break 1; }
F2371::run($l4, $l1, $l6);
$t6 = __loadI64($l4 + 16);
$l8 = $t6;
__storeI64($l4 + 40, $l8);
$t7 = __loadI64($l4 + 8);
$l9 = $t7;
__storeI64($l4 + 32, $l9);
$t8 = __loadI32($l4 + 4);
__storeI32($l4 + 28, $t8);
$t9 = __loadI32($l4);
$l10 = $t9;
__storeI32($l4 + 24, $l10);
do {
$t10 = __loadI64($l2 + 16);
$l11 = $t10;
$t11 = __loadI64($l2 + 8);
$t12 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t11) === 0);
if ($t12) { break 1; }
$t13 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9) === 0);
if ($t13) { break 1; }
F2352::run($l2, 1093929, 1, 287036051);
$t14 = __loadI64($l4 + 40);
$l8 = $t14;
$t15 = __loadI64($l4 + 32);
$l9 = $t15;
$t16 = __loadI32($l4 + 24);
$l10 = $t16;
} while (false);
$l12 = (int)(($l8 < -6917529027641081856));
F472::run($l2, ($l12) ? (($l4 + 24) & 0xFFFFFFFF) : $l10, ($l12) ? ((__shru64($l8, 56)) & 31) : $l9, 287036051);
$t17 = __loadI64($l4 + 40);
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l5, -1);
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
$l7 = ($l3 + 1) & 0xFFFFFFFF;
$t19 = __loadI64($l0 + 40);
$l6 = $t19;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l6 === 0);
if ($t20) { break 2; }
$t21 = __loadI32($l0 + 32);
F2373::run(($t21 + $l10) & 0xFFFFFFFF, $l1, $l2, $l7);
$l6 = __add64($l6, -1);
$l10 = ($l10 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
