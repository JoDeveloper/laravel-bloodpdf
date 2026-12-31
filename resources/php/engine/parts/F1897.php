<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1897 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l3 & 0xFFFFFFFF);
$t0 = __loadI64($l0 + 8);
$l7 = $t0;
$l8 = $l7;
$t1 = __loadI32($l0);
$l9 = $t1;
$l10 = $l9;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l8 === 0);
if ($t2) { break 2; }
do {
$t3 = __loadI64((($l10 + 16) & 0xFFFFFFFF));
$l11 = $t3;
$t4 = __loadI64((($l10 + 8) & 0xFFFFFFFF));
$l12 = (int)(($l11 < -6917529027641081856));
$t5 = ((($l12) ? ((__shru64($l11, 56)) & 31) : $t4) !== $l3);
if ($t5) { break 1; }
$t6 = __loadI32($l10);
$t7 = F20::run(($l12) ? $l10 : $t6, $l1, $l6);
$t8 = ($t7 === 0);
if ($t8) { break 4; }
} while (false);
$l8 = __add64($l8, -1);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t9 = __loadI64($l0 + 16);
$l8 = $t9;
$t10 = __ltu64($l7, $l8);
if ($t10) { break 1; }
F68::run($l5, $l9, $l7, $l8, 24, 2202772263);
$t11 = __loadI32($l5);
$l9 = $t11;
$t12 = __loadI64($l5 + 8);
$l8 = $t12;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l9);
} while (false);
__storeI64($l0 + 8, __add64($l7, 1));
$l10 = ($l9 + (__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, $l3);
__storeI32($l10 + 4, 0);
__storeI32($l10, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
