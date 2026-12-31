<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1963 {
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
$l12 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l2 === 2);
if ($t0) { break 1; }
$l5 = ($l1 + 72) & 0xFFFFFFFF;
$l6 = 0;
$l7 = __sub64($l2, (((int)(($l2 !== 0)))));
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l7 === $l6);
if ($t1) { break 2; }
$t2 = F1961::run($l0, ($l5 + 4294967256) & 0xFFFFFFFF, $l5, $l3);
$l11 = $t2;
do {
$t3 = __ltu64($l6, $l10);
if ($t3) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l8, $l6, $l10, 4, 2336118749);
$t4 = __loadI32($l4 + 8);
$l8 = $t4;
$t5 = __loadI64($l4 + 16);
$l10 = $t5;
} while (false);
__storeI32((($l8 + $l9) & 0xFFFFFFFF), $l11);
$l6 = __add64($l6, 1);
$l5 = ($l5 + 40) & 0xFFFFFFFF;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l4 + 216, 0);
__storeI64($l4 + 208, 0);
__storeI64($l4 + 200, 0);
__storeI64($l4 + 192, 0);
__storeI64($l4 + 184, 0);
__storeI64($l4 + 176, 45);
__storeI32($l4 + 172, 0);
__storeI32($l4 + 168, 272956);
$l9 = (int)(($l2 === 0));
$l7 = __sub64((($l9) ? $l2 : 1), $l2);
F89::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
$l6 = 0;
$l5 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l7 === $l6);
if ($t6) { break 2; }
do {
$t7 = ($l6 === 0);
if ($t7) { break 1; }
F88::run(($l4 + 192) & 0xFFFFFFFF, 32);
} while (false);
$t8 = __loadI6432U($l5);
F93::run(($l4 + 192) & 0xFFFFFFFF, $t8);
__storeI64($l4 + 160, 0);
__storeI64($l4 + 152, 4);
__storeI32($l4 + 148, 0);
__storeI32($l4 + 144, 273414);
$l6 = __add64($l6, -1);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
F89::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
continue 1;
}
} while (false);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 128, 11);
__storeI32($l4 + 124, 0);
__storeI32($l4 + 120, 273126);
$l7 = (__ltu64(2, $l2)) ? $l2 : 2;
$l5 = ($l1 + 40) & 0xFFFFFFFF;
F89::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
$l6 = 2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l7 === $l6);
if ($t9) { break 2; }
do {
$t10 = __ltu64((__add64($l6, -1)), 2);
if ($t10) { break 1; }
F88::run(($l4 + 192) & 0xFFFFFFFF, 32);
} while (false);
$t11 = __loadF64($l5);
$l12 = $t11;
F220::run(($l4 + 192) & 0xFFFFFFFF, (($l12 < (0.0))) ? (0.0) : ((($l12 > (1.0))) ? (1.0) : $l12), 1000000.0, 1000000, 100000, 0);
$l6 = __add64($l6, 1);
$l5 = ($l5 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l4 + 112, 0);
__storeI64($l4 + 104, 11);
__storeI32($l4 + 100, 0);
__storeI32($l4 + 96, 273162);
F89::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
do {
$t12 = ($l10 === 0);
if ($t12) { break 1; }
F70::run($l8);
} while (false);
$l10 = __sub64((($l9) ? $l2 : 1), $l2);
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l10 === $l6);
if ($t13) { break 2; }
do {
$t14 = ($l6 === 0);
if ($t14) { break 1; }
F88::run(($l4 + 192) & 0xFFFFFFFF, 32);
} while (false);
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, 3);
__storeI32($l4 + 76, 0);
__storeI32($l4 + 72, 301282);
$l6 = __add64($l6, -1);
F89::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
continue 1;
}
} while (false);
__storeI64($l4 + 64, 0);
__storeI64($l4 + 56, 4);
__storeI32($l4 + 52, 0);
__storeI32($l4 + 48, 278348);
F89::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t15 = __loadI64($l4 + 216);
$l10 = $t15;
$t16 = __loadI64($l4 + 200);
$l6 = $t16;
$t17 = __loadI32($l4 + 192);
$l5 = $t17;
$t18 = __loadI64($l4 + 208);
__storeI64($l4 + 40, $t18);
__storeI32($l4 + 24, $l5);
__storeI64($l4 + 32, ($l5) ? ((__ltu64($l10, $l6)) ? $l10 : $l6) : $l6);
$t19 = F95::run($l0, ($l4 + 24) & 0xFFFFFFFF);
$l5 = $t19;
break 2;
} while (false);
$t20 = F1961::run($l0, ($l1 + 32) & 0xFFFFFFFF, ($l1 + 72) & 0xFFFFFFFF, $l3);
$l5 = $t20;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
return $l5;
}
}
