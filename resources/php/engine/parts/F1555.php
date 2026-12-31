<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1555 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F64::run(($l4 + 120) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t0 = __loadI64($l4 + 128);
$l5 = $t0;
$t1 = !__ltu64((__add64($l5, -3)), -2);
if ($t1) { break 1; }
$t2 = __loadI32($l4 + 120);
$t3 = __loadI64($l4 + 136);
F69::run($t2, $l5, $t3);
break 2;
} while (false);
__storeI64($l4 + 112, 0);
__storeI32($l4 + 100, 0);
__storeI32($l4 + 96, 302843);
__storeI64($l4 + 104, 1);
$t4 = __loadI32($l4 + 120);
$l1 = $t4;
$t5 = F76::run($l1, ($l4 + 96) & 0xFFFFFFFF);
$l6 = $t5;
do {
do {
do {
do {
do {
$t6 = ($l5 !== 2);
if ($t6) { break 1; }
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, 1);
__storeI32($l4 + 76, 0);
__storeI32($l4 + 72, 302843);
do {
$l7 = ($l1 + (__mul32((($l6 ^ 4294967295) & 1), 24))) & 0xFFFFFFFF;
$t7 = F76::run($l7, ($l4 + 72) & 0xFFFFFFFF);
$t8 = $t7 & 1;
if ($t8) { break 1; }
$t9 = __loadI64($l4 + 136);
F69::run($l1, 2, $t9);
break 7;
} while (false);
$t10 = __loadI64($l7 + 16);
$l8 = $t10;
$t11 = __loadI64($l7 + 8);
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t11;
$l9 = __add64($l8, -1);
$t12 = __ltu64($l8, $l9);
if ($t12) { break 2; }
F78::run(($l4 + 24) & 0xFFFFFFFF, $l7, 0, $l9);
$t13 = __loadI64($l4 + 40);
$l8 = $t13;
__storeI64($l4 + 64, $l8);
$t14 = __loadI64($l4 + 32);
__storeI64($l4 + 56, $t14);
$t15 = __loadI64($l4 + 24);
__storeI64($l4 + 48, $t15);
F77::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t16 = __loadI64($l4 + 16);
$l10 = $t16;
$t17 = __loadI64($l4 + 8);
$l9 = $t17;
do {
$t18 = ($l8 < 1);
if ($t18) { break 1; }
F61::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t19 = ($l9 !== 1);
if ($t19) { break 1; }
do {
$l11 = \unpack('e', \pack('q', $l10))[1];
$t20 = ($l11 < (0.0));
if ($t20) { break 1; }
$t21 = (((int)(($l11 > (100.0)))) === 0);
if ($t21) { break 5; }
} while (false);
$t22 = __loadI64($l4 + 136);
F69::run($l1, 2, $t22);
break 7;
} while (false);
$t23 = __loadI64($l4 + 136);
F69::run($l1, 2, $t23);
break 6;
} while (false);
$l11 = -1.0;
$t24 = $l6 & 1;
if ($t24) { break 4; }
break 3;
} while (false);
F38::run(340640127, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = __fdiv($l11, (100.0));
} while (false);
do {
$t25 = !__ltu64(($l6 & 1), $l5);
if ($t25) { break 1; }
$t26 = F1556::run(($l1 + (__mul32(($l6 & 1), 24))) & 0xFFFFFFFF, $l2, $l3);
$l8 = $t26;
$t27 = __loadI64($l4 + 136);
F69::run($l1, $l5, $t27);
$l1 = 0;
$t28 = (($l8 & 255) !== 1);
if ($t28) { break 4; }
__storeF64($l0 + 16, $l11);
__storeI6432($l0 + 8, __shru64($l8, 8));
$l1 = 1;
break 4;
} while (false);
F41::run(340640127, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = __loadI64($l4 + 136);
F69::run($l1, $l5, $t29);
} while (false);
$l1 = 0;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 144) & 0xFFFFFFFF;
}
}
