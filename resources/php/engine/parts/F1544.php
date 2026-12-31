<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1544 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI64($l0 + 8);
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
__storeI64($l0 + 8, 0);
$t2 = __loadI32($l0);
$l4 = $t2;
__storeI64($l0, 0);
$t3 = __loadI64($l0 + 16);
$l5 = $t3;
__storeI64($l0 + 16, 0);
$t4 = __loadI64($l1 + 16);
$l6 = $t4;
$t5 = __loadI64($l1 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l6, 56)) & 31) : $t5;
$l9 = ($l8 & 0xFFFFFFFF);
$t6 = __loadI32($l1);
$l10 = ($l7) ? $l1 : $t6;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l4 + (__mul32((($l6 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l3 === $l6);
if ($t7) { break 2; }
__copy($__bloodpdfEngineM, ($l2 + 16) & 0xFFFFFFFF, $l1, 80);
do {
$t8 = ($l5 !== 0);
if ($t8) { break 1; }
F998::run(($l2 + 16) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 96) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, 80);
do {
do {
$t9 = __loadI64($l2 + 112);
$l14 = $t9;
$t10 = __loadI64($l2 + 104);
$l7 = (int)(($l14 < -6917529027641081856));
$t11 = ((($l7) ? ((__shru64($l14, 56)) & 31) : $t10) !== $l8);
if ($t11) { break 1; }
$t12 = ($l8 === 0);
if ($t12) { break 2; }
$t13 = __loadI32($l2 + 96);
$t14 = F20::run(($l7) ? (($l2 + 96) & 0xFFFFFFFF) : $t13, $l10, $l9);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$l6 = __add64($l6, 1);
do {
$t16 = __ltu64($l13, $l12);
if ($t16) { break 1; }
F68::run($l2, $l11, $l13, $l12, 80, 1240453659);
$t17 = __loadI32($l2);
$l11 = $t17;
$t18 = __loadI64($l2 + 8);
$l12 = $t18;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l12);
__storeI32($l0, $l11);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + (__mul32((($l13 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, 80);
$l13 = __add64($l13, 1);
__storeI64($l0 + 8, $l13);
continue 4;
} while (false);
$l6 = __add64($l6, 1);
$l1 = ($l1 + 80) & 0xFFFFFFFF;
F1545::run(($l2 + 16) & 0xFFFFFFFF);
continue 1;
}
} while (false);
break;
}
$t19 = __loadI64(0 + 437080);
$l6 = $t19;
$l8 = $l6 & 4294967295;
__storeI64(0 + 437080, ((($l8 === 4294967295)) ? 4294967295 : (__add64($l8, 1))) | ($l6 & -4294967296));
F999::run($l4, ($l4) ? ((($l5 === 0)) ? $l3 : 0) : $l3, $l5);
__storeI6432(0 + 437080, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
}
}
