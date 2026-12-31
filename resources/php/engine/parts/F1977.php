<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1977 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
$t2 = __loadI32($l1);
$l7 = ($l4) ? $l1 : $t2;
$t3 = __loadI64($l0 + 456);
$l8 = $t3;
$t4 = __loadI32($l0 + 448);
$l4 = ((((((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t4) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t5 = __loadI32($l0 + 312);
$l9 = $t5;
$t6 = __loadI32($l0 + 424);
$l10 = $t6;
$t7 = __loadI64($l0 + 432);
$l11 = $t7;
$t8 = __loadI32($l0 + 400);
$l12 = $t8;
$t9 = __loadI64($l0 + 408);
$l13 = $t9;
$t10 = __loadI32($l0 + 304);
$l14 = $t10;
$l3 = $l8;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l3 < 2);
if ($t11) { break 7; }
do {
$l15 = __add64($l3, -1);
$t12 = !__ltu64($l15, $l8);
if ($t12) { break 1; }
$t13 = __loadI32($l4);
$l1 = $t13;
$t14 = ($l1 >= $l9);
if ($t14) { break 3; }
$t15 = __loadI3216U((($l14 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 24);
$l16 = $t15;
$l17 = $l16;
$t16 = !__ltu64($l17, $l13);
if ($t16) { break 4; }
do {
do {
$l1 = ($l12 + (__mul32($l16, 24))) & 0xFFFFFFFF;
$t17 = __loadI64($l1 + 16);
$l18 = $t17;
$t18 = __loadI64($l1 + 8);
$l19 = (int)(($l18 < -6917529027641081856));
$l18 = ($l19) ? ((__shru64($l18, 56)) & 31) : $t18;
$t19 = ($l18 === 0);
if ($t19) { break 1; }
$t20 = __loadI32($l1);
$l1 = ($l19) ? $l1 : $t20;
$t21 = __loadI328S($l1);
$t22 = (__s32($t21) <= __s32(4294967231));
if ($t22) { break 8; }
$t23 = ($l18 !== $l5);
if ($t23) { break 2; }
$t24 = F20::run($l1, $l7, $l6);
$t25 = $t24;
if ($t25) { break 2; }
break 9;
} while (false);
$t26 = ($l5 === 0);
if ($t26) { break 8; }
} while (false);
$t27 = !__ltu64($l17, $l11);
if ($t27) { break 5; }
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l3 = $l15;
$t28 = __loadI32((($l10 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t29 = (($t28 & $l2) === 0);
if ($t29) { continue 2; }
break 8;
} while (false);
break;
}
F41::run(1229261856, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1229261856, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1229261856, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1229261856, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1229261856, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l8 < $l3);
if ($t30) { break 2; }
F1978::run($l0);
$t31 = __loadI64($l0 + 456);
$l8 = $t31;
continue 1;
}
} while (false);
}
}
