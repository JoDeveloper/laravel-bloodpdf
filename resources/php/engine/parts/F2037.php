<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2037 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = ($l1 < 0);
if ($t0) { break 1; }
F187::run($l0, $l1);
break 2;
} while (false);
do {
$l3 = __sub64(0, $l1);
$t1 = __ltu64(99, $l3);
if ($t1) { break 1; }
do {
$t2 = __ltu64(9, $l3);
if ($t2) { break 1; }
$l1 = $l3 << (1 & 63);
F2612::run($l0, 1087872, 20, $l1, __add64($l1, 2));
break 3;
} while (false);
$l1 = __mul64($l1, -3);
F2612::run($l0, 1087596, 270, __add64($l1, -30), __add64($l1, -27));
break 2;
} while (false);
__storeI64($l2 + 88, 0);
$t3 = F2613::run($l3);
$l1 = $t3;
do {
do {
$t4 = __ltu64($l3, 100000000);
if ($t4) { break 1; }
F2614::run(($l2 + 32) & 0xFFFFFFFF, $l3, $l1);
$t5 = __loadI64($l2 + 40);
$l3 = $t5;
__storeI64($l2 + 88, __shru64($l3, 56));
$t6 = __loadI64($l2 + 32);
$t7 = $l3 << (8 & 63);
$l3 = $t6;
$l4 = $t7 | (__shru64($l3, 56));
break 2;
} while (false);
$t8 = F2117::run(($l3 & 0xFFFFFFFF));
$l3 = __shru64($t8, (__mul64($l1, 56)));
$l4 = __shru64($l3, 56);
} while (false);
__storeI64($l2 + 80, $l4);
__storeI64($l2 + 72, ($l3 << (8 & 63)) | 45);
F645::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, __add64($l1, 1), 2145488621);
$t9 = __loadI64($l2 + 24);
$l1 = $t9;
__storeI64($l2 + 64, $l1);
$t10 = __loadI64($l2 + 16);
$l3 = $t10;
__storeI64($l2 + 56, $l3);
$t11 = __loadI32($l2 + 12);
$l5 = $t11;
__storeI32($l2 + 52, $l5);
$t12 = __loadI32($l2 + 8);
$l6 = $t12;
__storeI32($l2 + 48, $l6);
do {
$t13 = __loadI64($l0 + 16);
$l4 = $t13;
$t14 = __loadI64($l0 + 8);
$t15 = ((int)(($l4 !== (PHP_INT_MIN)))) & ((int)((($l4 | $t14) !== 0)));
if ($t15) { break 1; }
$t16 = __ltu64(-6917529027641081857, $l1);
if ($t16) { break 1; }
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l5);
__storeI32($l0, $l6);
break 2;
} while (false);
$l5 = (int)(($l1 < -6917529027641081856));
F472::run($l0, ($l5) ? (($l2 + 48) & 0xFFFFFFFF) : $l6, ($l5) ? ((__shru64($l1, 56)) & 31) : $l3, 2145488621);
$t17 = ($l1 < 1);
if ($t17) { break 1; }
$t18 = __loadI64($l2 + 64);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
}
}
