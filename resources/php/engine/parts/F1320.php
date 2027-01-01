<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1320 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l2 >= 33);
if ($t0) { break 1; }
F822::run(($l3 + 16) & 0xFFFFFFFF, $l0, $l1);
do {
do {
$t1 = __loadI64($l3 + 16);
$l4 = $t1;
$t2 = (($l4 & 255) !== 1);
if ($t2) { break 1; }
do {
$l4 = __shru64($l4, 32);
$t3 = __loadI64($l0 + 264);
$t4 = __ltu64($l4, $t3);
if ($t4) { break 1; }
F48::run(65219187, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = __loadI32($l0 + 256);
$t6 = __loadI328U((((($t5 + (__mul32((($l4 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t7 = (($t6 & 6) === 2);
if ($t7) { break 2; }
} while (false);
F823::run($l3, $l0, $l1);
do {
do {
do {
do {
$t8 = __loadI64($l3);
$l4 = $t8;
$t9 = (($l4 & 255) !== 1);
if ($t9) { break 1; }
$l4 = __shru64($l4, 32);
$t10 = __loadI64($l0 + 264);
$t11 = !__ltu64($l4, $t10);
if ($t11) { break 2; }
$t12 = __loadI32($l0 + 256);
$t13 = __loadI328U((((($t12 + (__mul32((($l4 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t14 = (($t13 & 6) === 2);
if ($t14) { break 5; }
} while (false);
$l5 = 4294967295;
do {
$t15 = __loadI64($l0 + 1624);
$l6 = $t15;
$t16 = !__ltu64($l1, $l6);
if ($t16) { break 1; }
$t17 = __loadI32($l0 + 1616);
$t18 = __loadI32((((($t17 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l5 = $t18;
} while (false);
$l7 = ($l2 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l5 === 4294967295);
if ($t19) { break 6; }
$l4 = $l5;
$t20 = !__ltu64($l4, $l6);
if ($t20) { break 3; }
do {
$t21 = __loadI32($l0 + 1616);
$l1 = ($t21 + (__mul32($l5, 28))) & 0xFFFFFFFF;
$t22 = __loadI328U((($l1 + 26) & 0xFFFFFFFF));
$t23 = ($t22 !== 1);
if ($t23) { break 1; }
$l2 = 0;
do {
$t24 = __loadI64($l0 + 1424);
$t25 = !__ltu64($l4, $t24);
if ($t25) { break 1; }
$t26 = __loadI32($l0 + 1416);
$t27 = __loadI32((($t26 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t27;
} while (false);
$t28 = __loadI64($l0 + 264);
$t29 = !__ltu64($l2, $t28);
if ($t29) { break 5; }
$t30 = __loadI32($l0 + 256);
$t31 = __loadI328U((((($t30 + (__mul32($l2, 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t32 = (($t31 & 6) === 2);
if ($t32) { break 6; }
$l2 = 1;
$t33 = F1320::run($l0, $l5, $l7);
$t34 = $t33 & 1;
if ($t34) { break 8; }
} while (false);
$t35 = __loadI32((($l1 + 8) & 0xFFFFFFFF));
$l5 = $t35;
continue 1;
}
} while (false);
F48::run(65219187, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(65219187, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(65219187, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 1;
break 2;
} while (false);
$l2 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l2;
}
}
