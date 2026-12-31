<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F983 {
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
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 40, $l4);
__storeI32($l5 + 28, $l2);
__storeI64($l5 + 32, $l3);
$l2 = (int)(($l4 < -6917529027641081856));
$l6 = ($l2) ? ((__shru64($l4, 56)) & 31) : $l3;
$l7 = ($l6 & 0xFFFFFFFF);
__storeI32($l5 + 24, $l1);
$l8 = ($l2) ? (($l5 + 24) & 0xFFFFFFFF) : $l1;
$t0 = __loadI64($l0 + 3056);
$l9 = $t0;
$l3 = $l9;
$t1 = __loadI32($l0 + 3048);
$l10 = $t1;
$l1 = $l10;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l3 === 0);
if ($t2) { break 2; }
do {
do {
$t3 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l11 = $t3;
$t4 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
$t5 = ((($l2) ? ((__shru64($l11, 56)) & 31) : $t4) !== $l6);
if ($t5) { break 1; }
$t6 = ($l6 === 0);
if ($t6) { break 2; }
$t7 = __loadI32($l1);
$t8 = F20::run(($l2) ? $l1 : $t7, $l8, $l7);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
} while (false);
$l3 = __add64($l3, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t10 = ($l4 < 1);
if ($t10) { break 2; }
F61::run(($l5 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t11 = __loadI64($l0 + 3064);
$l3 = $t11;
$t12 = __ltu64($l9, $l3);
if ($t12) { break 1; }
F68::run(($l5 + 8) & 0xFFFFFFFF, $l10, $l9, $l3, 24, 1564028253);
$t13 = __loadI32($l5 + 8);
$l10 = $t13;
$t14 = __loadI64($l5 + 16);
$l3 = $t14;
__storeI64($l0 + 3048, 0);
__storeI64($l0 + 3064, $l3);
__storeI32($l0 + 3048, $l10);
} while (false);
__storeI64($l0 + 3056, __add64($l9, 1));
$l1 = ($l10 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t15 = __loadI64($l5 + 40);
__storeI64($l1 + 16, $t15);
$t16 = __loadI64($l5 + 32);
__storeI64($l1 + 8, $t16);
$t17 = __loadI64($l5 + 24);
__storeI64($l1, $t17);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
