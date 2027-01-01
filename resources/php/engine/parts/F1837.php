<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1837 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l12 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
$t0 = __loadI64($l0 + 8);
$l13 = $t0;
$t1 = !__ltu64($l13, $l5);
if ($t1) { break 1; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !__ltu64($l13, $l5);
if ($t2) { break 2; }
F1835::run(($l12 + 32) & 0xFFFFFFFF, __sub64($l13, $l8), $l9, $l10, $l11);
F1836::run($l0, ($l12 + 32) & 0xFFFFFFFF);
F909::run($l1, 0);
$t3 = __loadI64($l0 + 8);
$l13 = $t3;
continue 1;
}
} while (false);
$l5 = 65536;
do {
do {
do {
$l11 = (__ltu64($l6, $l7)) ? $l7 : $l6;
$t4 = __ltu64((__divu64(65536, $l13)), $l11);
if ($t4) { break 1; }
$t5 = ($l11 === 0);
if ($t5) { break 2; }
$l5 = __mul64($l13, $l11);
} while (false);
$t6 = F270::run($l5, 1, 3895699521);
$l11 = $t6;
__storeI64($l12 + 24, $l5);
__storeI64($l12 + 16, $l5);
__storeI32($l12 + 12, 0);
__storeI6432($l12 + 8, $l11);
break 2;
} while (false);
__storeI64($l12 + 24, 0);
__storeI64($l12 + 16, 0);
__storeI64($l12 + 8, 0);
} while (false);
$l0 = ($l3 + 16) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l4 === 0);
if ($t7) { break 2; }
$t8 = __loadI64((($l0 + 8) & 0xFFFFFFFF));
$t9 = __loadI64((($l0 + 4294967288) & 0xFFFFFFFF));
$t10 = __loadI64((($l0 + 16) & 0xFFFFFFFF));
$t11 = __loadI64($l0);
F1838::run(($l12 + 8) & 0xFFFFFFFF, $l13, $t8, $t9, $t10, $t11);
$l4 = __add64($l4, -1);
$l0 = ($l0 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t12 = __loadI64($l2 + 16);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = __loadI6432U($l2);
F85::run($t14);
} while (false);
$t15 = __loadI64($l12 + 24);
__storeI64($l2 + 16, $t15);
$t16 = __loadI64($l12 + 16);
__storeI64($l2 + 8, $t16);
$t17 = __loadI64($l12 + 8);
__storeI64($l2, $t17);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 96) & 0xFFFFFFFF;
return $l13;
}
}
