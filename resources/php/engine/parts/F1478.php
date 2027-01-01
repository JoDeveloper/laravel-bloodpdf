<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1478 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 1;
do {
$t0 = ($l2 >= 64);
if ($t0) { break 1; }
$l5 = 0;
do {
$t1 = __loadI64($l0 + 1424);
$l6 = $t1;
$l7 = $l1;
$t2 = !__ltu64($l7, $l6);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 1416);
$t4 = __loadI32((($t3 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t4;
} while (false);
do {
do {
do {
$t5 = __loadI64($l0 + 264);
$l8 = $t5;
$t6 = !__ltu64($l5, $l8);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 256);
$l9 = $t7;
$l5 = ($l9 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t8 = __loadI328U($l5 + 3108);
$t9 = ($t8 === 2);
if ($t9) { break 4; }
$l4 = 1;
$t10 = __loadI32($l5 + 3004);
$t11 = ($t10 > 1);
if ($t11) { break 4; }
$t12 = __loadI328U((($l5 + 2280) & 0xFFFFFFFF));
$t13 = $t12;
if ($t13) { break 4; }
F824::run(($l3 + 16) & 0xFFFFFFFF, $l0, $l1);
F825::run($l3, $l0, $l1);
$t14 = __loadI64($l3 + 16);
__storeI64($l3 + 32, $t14);
$t15 = __loadI64($l3);
__storeI64($l3 + 40, $t15);
$l5 = ($l3 + 32) & 0xFFFFFFFF;
$l10 = 2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l10 === 0);
if ($t16) { break 2; }
do {
do {
$t17 = __loadI328U($l5);
$t18 = ($t17 !== 1);
if ($t18) { break 1; }
$t19 = __loadI32((($l5 + 4) & 0xFFFFFFFF));
$l11 = $t19;
$t20 = !__ltu64($l11, $l8);
if ($t20) { break 2; }
$l4 = 1;
$t21 = F1711::run(($l9 + (__mul32($l11, 3128))) & 0xFFFFFFFF);
$t22 = $t21 & 1;
if ($t22) { break 8; }
} while (false);
$l10 = __add64($l10, -1);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(731330276, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 4294967295;
do {
$t23 = __loadI64($l0 + 1624);
$l12 = $t23;
$t24 = !__ltu64($l7, $l12);
if ($t24) { break 1; }
$t25 = __loadI32($l0 + 1616);
$t26 = __loadI32((((($t25 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l5 = $t26;
} while (false);
$l13 = ($l2 + 1) & 0xFFFFFFFF;
$l11 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t27 = ($l5 !== 4294967295);
if ($t27) { break 1; }
$l4 = 0;
break 6;
} while (false);
$l10 = $l5;
$t28 = !__ltu64($l10, $l12);
if ($t28) { break 3; }
do {
$t29 = __loadI32($l0 + 1616);
$l2 = ($t29 + (__mul32($l5, 28))) & 0xFFFFFFFF;
$t30 = __loadI328U((($l2 + 26) & 0xFFFFFFFF));
$t31 = ($t30 !== 1);
if ($t31) { break 1; }
$l4 = 0;
do {
$t32 = !__ltu64($l10, $l6);
if ($t32) { break 1; }
$t33 = __loadI32($l0 + 1416);
$t34 = __loadI32((($t33 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t34;
} while (false);
$t35 = ($l4 >= $l11);
if ($t35) { break 5; }
$l1 = ($l9 + (__mul32($l4, 3128))) & 0xFFFFFFFF;
$t36 = __loadI328U($l1 + 3035);
$t37 = ($t36 === 20);
if ($t37) { break 1; }
$l4 = 1;
$t38 = F1711::run($l1);
$t39 = $t38 & 1;
if ($t39) { break 6; }
$l4 = 1;
$t40 = F1478::run($l0, $l5, $l13);
$t41 = $t40 & 1;
if ($t41) { break 6; }
} while (false);
$t42 = __loadI32((($l2 + 8) & 0xFFFFFFFF));
$l5 = $t42;
continue 1;
}
} while (false);
F48::run(731330276, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(731330276, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(731330276, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l4;
}
}
