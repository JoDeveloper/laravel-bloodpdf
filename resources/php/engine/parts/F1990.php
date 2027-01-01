<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1990 {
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
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l1 + 1472) & 0xFFFFFFFF;
$l6 = 0;
$l7 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l3 !== $l6);
if ($t0) { break 1; }
$l6 = $l3;
break 3;
} while (false);
$t1 = __loadI32($l7);
$l8 = $t1;
$t2 = (__s32($l8) < __s32(4294967295));
if ($t2) { break 2; }
do {
$t3 = __loadI64($l1 + 1624);
$t4 = !__ltu64($l8, $t3);
if ($t4) { break 1; }
do {
do {
$t5 = __loadI32($l1 + 1616);
$t6 = __loadI328U((((($t5 + (__mul32($l8, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t7 = ($t6 + 4294967294) & 0xFFFFFFFF;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 2; } else { break 5; }
} while (false);
F474::run(($l4 + 24) & 0xFFFFFFFF, $l5, $l8);
$t8 = __loadI64($l4 + 40);
$l9 = $t8;
__storeI64($l4 + 88, $l9);
$t9 = __loadI64($l4 + 32);
__storeI64($l4 + 80, $t9);
$t10 = __loadI64($l4 + 24);
__storeI64($l4 + 72, $t10);
$t11 = F1177::run(($l4 + 72) & 0xFFFFFFFF);
$l8 = $t11;
do {
$t12 = ($l9 < 1);
if ($t12) { break 1; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
$t13 = (($l8 & 1) === 0);
if ($t13) { break 5; }
break 2;
} while (false);
$t14 = (($l8 & 1) === 0);
if ($t14) { break 4; }
} while (false);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 2;
} while (false);
break;
}
F48::run(485256191, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ((((((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t15 = !__ltu64($l6, $l3);
if ($t15) { break 1; }
$t16 = __loadI32($l7);
$l8 = $t16;
$t17 = (__s32($l8) < __s32(4294967295));
if ($t17) { break 1; }
$t18 = __loadI64($l1 + 1624);
$t19 = !__ltu64($l8, $t18);
if ($t19) { break 2; }
do {
$t20 = __loadI32($l1 + 1616);
$t21 = __loadI328U((((($t20 + (__mul32($l8, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t22 = ($t21 + 4294967294) & 0xFFFFFFFF;
if ($t22 === 0) { break 1; } elseif ($t22 === 1) { break 4; } else { break 2; }
} while (false);
F474::run($l4, $l5, $l8);
$t23 = __loadI64($l4 + 16);
$l9 = $t23;
__storeI64($l4 + 64, $l9);
$t24 = __loadI64($l4 + 8);
__storeI64($l4 + 56, $t24);
$t25 = __loadI64($l4);
__storeI64($l4 + 48, $t25);
$t26 = F1177::run(($l4 + 48) & 0xFFFFFFFF);
$l8 = $t26;
do {
$t27 = ($l9 < 1);
if ($t27) { break 1; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
$t28 = (($l8 & 1) === 0);
if ($t28) { break 2; }
break 4;
} while (false);
$t29 = $l8 & 1;
if ($t29) { break 3; }
} while (false);
__storeI64($l0 + 8, $l3);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
return;
} while (false);
F48::run(485256191, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = __add64($l3, -1);
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
}
}
