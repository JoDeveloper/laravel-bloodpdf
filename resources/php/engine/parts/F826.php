<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F826 {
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
$l13 = 0;
$l14 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F59::run(($l4 + 8) & 0xFFFFFFFF, $l2);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, 11);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, 301450);
$t0 = __loadI64($l4 + 24);
$l5 = $t0;
__storeI64($l4 + 72, $l5);
$t1 = __loadI64($l4 + 16);
$l6 = $t1;
__storeI64($l4 + 64, $l6);
$t2 = __loadI32($l4 + 12);
__storeI32($l4 + 60, $t2);
$t3 = __loadI32($l4 + 8);
$l2 = $t3;
__storeI32($l4 + 56, $l2);
$l7 = (__shru64($l5, 56)) & 31;
do {
do {
do {
do {
do {
do {
$t4 = F165::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t5 = $t4 & 1;
if ($t5) { break 1; }
$l8 = (int)(($l5 < -6917529027641081856));
$l9 = ($l8) ? (($l4 + 56) & 0xFFFFFFFF) : $l2;
$l7 = ($l8) ? $l7 : $l6;
$t6 = ($l7 === 0);
if ($t6) { break 2; }
$t7 = __loadI328S($l9);
$t8 = (__s32($t7) > __s32(4294967231));
if ($t8) { break 3; }
F46::run(1328180666, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = (($l5 < -6917529027641081856)) ? $l7 : $l6;
$t9 = !__ltu64(10, $l6);
if ($t9) { break 3; }
do {
$t10 = ($l6 === 11);
if ($t10) { break 1; }
$t11 = __loadI328S(((((($l5 < -6917529027641081856)) ? (($l4 + 56) & 0xFFFFFFFF) : $l2) + 11) & 0xFFFFFFFF));
$t12 = (__s32($t11) <= __s32(4294967231));
if ($t12) { break 5; }
} while (false);
$l7 = __add64($l6, -11);
$l9 = (((($l5 < -6917529027641081856)) ? (($l4 + 56) & 0xFFFFFFFF) : $l2) + 11) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = 0;
} while (false);
$l10 = ($l0 + 8) & 0xFFFFFFFF;
$l11 = ($l7 & 0xFFFFFFFF);
$l2 = 96;
$t13 = __loadI64($l1 + 8);
$l12 = $t13;
$l6 = $l12;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t14 = ($l6 !== 0);
if ($t14) { break 1; }
$l6 = __add64($l12, 1);
$l2 = 4294967160;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = __add64($l6, -1);
$t15 = ($l6 === 0);
if ($t15) { break 7; }
$t16 = __loadI32($l1);
$l2 = ($l2 + 136) & 0xFFFFFFFF;
$l8 = ($t16 + $l2) & 0xFFFFFFFF;
$t17 = F1846::run(($l8 + 96) & 0xFFFFFFFF, $l9, $l7);
$t18 = (($t17 & 1) === 0);
if ($t18) { continue 1; }
break;
}
do {
$t19 = __loadI64($l4 + 72);
$t20 = ($t19 < 1);
if ($t20) { break 1; }
F61::run(($l4 + 56) & 0xFFFFFFFF);
} while (false);
F837::run($l10, $l8, $l3);
break 5;
} while (false);
do {
do {
$t21 = __loadI32($l1);
$l8 = ($t21 + $l2) & 0xFFFFFFFF;
$t22 = __loadI64((($l8 + 16) & 0xFFFFFFFF));
$l13 = $t22;
$t23 = __loadI64((($l8 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l13 < -6917529027641081856));
$t24 = ((($l14) ? ((__shru64($l13, 56)) & 31) : $t23) !== $l7);
if ($t24) { break 1; }
$t25 = ($l7 === 0);
if ($t25) { break 2; }
$t26 = __loadI32($l8);
$t27 = F20::run(($l14) ? $l8 : $t26, $l9, $l11);
$t28 = ($t27 === 0);
if ($t28) { break 4; }
} while (false);
$l6 = __add64($l6, -1);
$l2 = ($l2 + 136) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l2 = ($l8 + 4294967200) & 0xFFFFFFFF;
break 2;
} while (false);
$l2 = ($l8 + 4294967200) & 0xFFFFFFFF;
} while (false);
do {
$t29 = ($l5 < 1);
if ($t29) { break 1; }
F61::run(($l4 + 56) & 0xFFFFFFFF);
} while (false);
F837::run($l10, $l2, $l3);
} while (false);
$l2 = 1;
break 4;
} while (false);
$l2 = 0;
$t30 = __loadI64($l4 + 72);
$t31 = ($t30 < 1);
if ($t31) { break 3; }
F61::run(($l4 + 56) & 0xFFFFFFFF);
break 3;
} while (false);
F41::run(1328180666, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1328180666, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
