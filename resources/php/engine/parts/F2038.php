<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2038 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l11 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
do {
do {
$t0 = __loadI32($l0 + 3608);
$t1 = ($t0 < 256);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l9 + 16);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI6432U($l9);
F85::run($t4);
} while (false);
F1152::run($l10);
break 2;
} while (false);
$t5 = __loadI64($l8 + 8);
__storeI64($l11 + 80, $t5);
$t6 = __loadI64($l8);
__storeI64($l11 + 72, $t6);
F1096::run(($l11 + 48) & 0xFFFFFFFF, $l0, $l2);
do {
$t7 = __loadI328U($l11 + 48);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
__storeI64($l11 + 72, 0);
__storeI64($l11 + 80, 0);
$l7 = 0.0;
$l6 = 0;
$t9 = __loadF64($l11 + 56);
$l3 = $t9;
$t10 = __loadF64($l11 + 64);
$l4 = $t10;
} while (false);
$t11 = __loadI64($l0 + 3328);
$l12 = $t11;
F2084::run($l0, $l2, 0);
F816::run($l11, ($l0 + 1472) & 0xFFFFFFFF, $l2);
$t12 = __loadI64($l11 + 16);
$l13 = $t12;
__storeI64($l11 + 40, $l13);
$t13 = __loadI64($l11 + 8);
__storeI64($l11 + 32, $t13);
$t14 = __loadI64($l11);
__storeI64($l11 + 24, $t14);
do {
do {
do {
do {
do {
do {
$t15 = __loadI64($l0 + 1624);
$l14 = $l2;
$t16 = !__ltu64($l14, $t15);
if ($t16) { break 1; }
$t17 = __loadI32($l0 + 1616);
$t18 = __loadI328U((((($t17 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t19 = F1095::run(($l11 + 24) & 0xFFFFFFFF, $t18);
$l15 = $t19;
do {
$t20 = ($l13 < 1);
if ($t20) { break 1; }
F64::run(($l11 + 24) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
do {
$t21 = __loadI64($l0 + 1424);
$t22 = !__ltu64($l14, $t21);
if ($t22) { break 1; }
$t23 = __loadI32($l0 + 1416);
$t24 = __loadI32((($t23 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t24;
} while (false);
do {
$t25 = F1160::run($l0, $l8, $l3, $l4);
$l16 = $t25;
$l17 = (int)(($l16 === $l8));
$t26 = $l17;
if ($t26) { break 1; }
$t27 = __loadI64($l0 + 1424);
$l13 = $t27;
$t28 = !__ltu64($l14, $l13);
if ($t28) { break 3; }
$t29 = __loadI32($l0 + 1416);
$l18 = $t29;
do {
$t30 = __loadI64($l0 + 1432);
$t31 = ($t30 !== 0);
if ($t31) { break 1; }
__storeI64($l11 + 104, 0);
__storeI64($l11 + 96, $l13);
__storeI32($l11 + 92, 0);
__storeI32($l11 + 88, $l18);
F530::run(($l11 + 88) & 0xFFFFFFFF, $l13, $l13, 1652309399);
$t32 = __loadI32($l11 + 88);
$l18 = $t32;
$t33 = __loadI64($l11 + 96);
$l13 = $t33;
$t34 = __loadI64($l11 + 104);
__storeI64($l0 + 1432, $t34);
__storeI64($l0 + 1424, $l13);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l18);
} while (false);
__storeI32((($l18 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
} while (false);
$t35 = __loadI64($l0 + 264);
$t36 = !__ltu64($l16, $t35);
if ($t36) { break 3; }
do {
do {
do {
do {
do {
do {
do {
do {
$t37 = $l15 & 1;
if ($t37) { break 1; }
$t38 = __loadI32($l0 + 256);
$t39 = __loadI328U((((($t38 + (__mul32($l16, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t40 = ($t39 + 4294967292) & 0xFFFFFFFF;
if ($t40 === 0) { break 2; } elseif ($t40 === 1) { break 3; } elseif ($t40 === 2) { break 4; } elseif ($t40 === 3) { break 5; } elseif ($t40 === 4) { break 6; } elseif ($t40 === 5) { break 7; } else { break 8; }
} while (false);
$t41 = __loadI64($l9 + 16);
$t42 = ($t41 === 0);
if ($t42) { break 12; }
break 11;
} while (false);
$t43 = __loadI64($l9 + 16);
$t44 = (((int)(($t43 === 0))) === 0);
if ($t44) { break 10; }
break 11;
} while (false);
$t45 = __loadI64($l9 + 16);
$t46 = (((int)(($t45 === 0))) === 0);
if ($t46) { break 9; }
break 10;
} while (false);
$t47 = __loadI64($l9 + 16);
$t48 = (((int)(($t47 === 0))) === 0);
if ($t48) { break 8; }
break 9;
} while (false);
$t49 = __loadI64($l9 + 16);
$t50 = (((int)(($t49 === 0))) === 0);
if ($t50) { break 7; }
break 8;
} while (false);
$t51 = __loadI64($l9 + 16);
$t52 = (((int)(($t51 === 0))) === 0);
if ($t52) { break 6; }
break 7;
} while (false);
$t53 = __loadI64($l9 + 16);
$t54 = (((int)(($t53 === 0))) === 0);
if ($t54) { break 5; }
break 6;
} while (false);
F1164::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, ($l11 + 72) & 0xFFFFFFFF, $l9, $l10);
break 6;
} while (false);
F48::run(826154699, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(826154699, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(826154699, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t55 = __loadI6432U($l9);
F85::run($t55);
} while (false);
F1153::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, ($l11 + 72) & 0xFFFFFFFF, $l10);
} while (false);
do {
$t56 = $l17;
if ($t56) { break 1; }
$t57 = __loadI64($l0 + 1424);
$l13 = $t57;
$t58 = !__ltu64($l14, $l13);
if ($t58) { break 3; }
$t59 = __loadI32($l0 + 1416);
$l9 = $t59;
do {
$t60 = __loadI64($l0 + 1432);
$t61 = ($t60 !== 0);
if ($t61) { break 1; }
__storeI64($l11 + 104, 0);
__storeI64($l11 + 96, $l13);
__storeI32($l11 + 92, 0);
__storeI32($l11 + 88, $l9);
F530::run(($l11 + 88) & 0xFFFFFFFF, $l13, $l13, 1652309399);
$t62 = __loadI32($l11 + 88);
$l9 = $t62;
$t63 = __loadI64($l11 + 96);
$l14 = $t63;
$t64 = __loadI64($l11 + 104);
__storeI64($l0 + 1432, $t64);
__storeI64($l0 + 1424, $l14);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l8);
} while (false);
F2082::run($l0, $l12);
} while (false);
$__bloodpdfEngineG0 = ($l11 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(826154699, 153);
throw new \RuntimeException('wasm trap: unreachable');
}
}
