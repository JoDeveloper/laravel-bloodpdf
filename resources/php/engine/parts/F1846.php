<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1846 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI32($l0);
$t1 = __loadI64($l0 + 16);
$l4 = $t1;
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? $l0 : $t0;
do {
do {
do {
do {
do {
do {
$t2 = __loadI64($l0 + 8);
$l4 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t2;
$t3 = ($l4 !== $l2);
if ($t3) { break 1; }
$l5 = 1;
$t4 = ($l2 === 0);
if ($t4) { break 2; }
$t5 = F20::run($l6, $l1, ($l2 & 0xFFFFFFFF));
$t6 = ($t5 === 0);
if ($t6) { break 2; }
} while (false);
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, 2);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, 301462);
do {
do {
do {
$t7 = F165::run($l0, ($l3 + 56) & 0xFFFFFFFF);
$t8 = $t7 & 1;
if ($t8) { break 1; }
$t9 = ($l4 === 0);
if ($t9) { break 2; }
$t10 = __loadI328S($l6);
$t11 = (__s32($t10) > __s32(4294967231));
if ($t11) { break 3; }
F46::run(522694334, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = !__ltu64(1, $l4);
if ($t12) { break 4; }
do {
$t13 = ($l4 === 2);
if ($t13) { break 1; }
$t14 = __loadI328S((($l6 + 2) & 0xFFFFFFFF));
$t15 = (__s32($t14) <= __s32(4294967231));
if ($t15) { break 6; }
} while (false);
$l4 = __add64($l4, -2);
$l6 = ($l6 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$l4 = 0;
} while (false);
__storeI64($l3 + 48, 0);
__storeI64($l3 + 40, 2);
$l5 = 0;
__storeI32($l3 + 36, 0);
__storeI32($l3 + 32, 301462);
__storeI64($l3 + 24, -5764607523034234880);
__storeI64($l3 + 16, $l2);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l1);
do {
$t16 = F165::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
$t18 = !__ltu64(1, $l2);
if ($t18) { break 5; }
do {
$t19 = ($l2 === 2);
if ($t19) { break 1; }
$t20 = __loadI328S((($l1 + 2) & 0xFFFFFFFF));
$t21 = (__s32($t20) <= __s32(4294967231));
if ($t21) { break 7; }
} while (false);
$l2 = __add64($l2, -2);
$l1 = ($l1 + 2) & 0xFFFFFFFF;
} while (false);
$t22 = ($l4 !== $l2);
if ($t22) { break 1; }
do {
$t23 = (((int)(($l4 === 0))) === 0);
if ($t23) { break 1; }
$l5 = 1;
break 2;
} while (false);
$t24 = F20::run($l6, $l1, ($l4 & 0xFFFFFFFF));
$l5 = (int)(($t24 === 0));
} while (false);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
} while (false);
F41::run(522694334, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(522694334, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(522694334, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(522694334, 28);
throw new \RuntimeException('wasm trap: unreachable');
}
}
