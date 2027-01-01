<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1713 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1714::run(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = __loadI328U($l2 + 16);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI32($l2 + 41);
__storeI32($l2 + 8, $t2);
$t3 = __loadI32($l2 + 44);
__storeI32($l2 + 11, $t3);
$l3 = ($l1 + 112) & 0xFFFFFFFF;
$t4 = __loadF64($l2 + 24);
$l4 = $t4;
$t5 = __loadF64($l2 + 32);
$l5 = $t5;
$t6 = __loadI328U($l2 + 40);
$l6 = $t6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F1708::run($l1);
do {
do {
$t7 = __loadI64($l1 + 168);
$l7 = $t7;
$t8 = __loadI64($l1 + 128);
$l8 = $t8;
$t9 = __loadI64($l1 + 120);
$l9 = (int)(($l8 < -6917529027641081856));
$t10 = !__ltu64($l7, (($l9) ? ((__shru64($l8, 56)) & 31) : $t9));
if ($t10) { break 1; }
do {
$t11 = __loadI32($l3);
$t12 = __loadI328U((((($l9) ? $l3 : $t11) + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t12;
$t13 = ($l9 === 47);
if ($t13) { break 1; }
$t14 = ($l9 !== 42);
if ($t14) { break 2; }
} while (false);
__storeI64($l1 + 168, __add64($l7, 1));
F1714::run(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
$t15 = __loadI328U($l2 + 16);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
$t17 = __loadI328U($l2 + 40);
$l10 = $t17;
$t18 = __loadF64($l2 + 24);
$l11 = $t18;
do {
$t19 = ($l9 === 42);
if ($t19) { break 1; }
do {
$t20 = (($l10 & 1) === 0);
if ($t20) { break 1; }
$t21 = ($l11 == (0.0));
if ($t21) { break 1; }
$l6 = $l6 & 1;
$l5 = __fdiv($l5, $l11);
$l4 = __fdiv($l4, $l11);
continue 6;
} while (false);
__storeI328($l0, 0);
break 7;
} while (false);
$t22 = (($l6 & 1) === 0);
if ($t22) { break 3; }
$l6 = $l10 & 1;
$t23 = __loadF64($l2 + 32);
$l5 = $l4 * $t23;
$l4 = $l4 * $l11;
continue 4;
} while (false);
__storeI328($l0, 0);
break 5;
} while (false);
__storeI328($l0 + 24, $l6);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l4);
__storeI328($l0, 1);
$t24 = __loadI32($l2 + 8);
__storeI32($l0 + 25, $t24);
$t25 = __loadI32($l2 + 11);
__storeI32($l0 + 28, $t25);
break 4;
} while (false);
do {
$t26 = (($l10 & 1) === 0);
if ($t26) { break 1; }
$l5 = $l5 * $l11;
$l4 = $l4 * $l11;
$l6 = 0;
continue 2;
} while (false);
break;
}
__storeI328($l0, 0);
break 2;
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
