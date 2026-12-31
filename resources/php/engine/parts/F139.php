<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F139 {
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
$l11 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
do {
do {
$t0 = __loadI32($l0 + 3256);
$t1 = ($t0 < 128);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l9 + 16);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI6432U($l9);
F70::run($t4);
} while (false);
F1500::run($l10);
break 2;
} while (false);
$t5 = __loadI64($l8 + 8);
__storeI64($l11 + 88, $t5);
$t6 = __loadI64($l8);
__storeI64($l11 + 80, $t6);
F1502::run(($l11 + 56) & 0xFFFFFFFF, $l0, $l2);
do {
$t7 = __loadI328U($l11 + 56);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
$t9 = __loadF64($l11 + 72);
$l4 = $t9;
$t10 = __loadF64($l11 + 64);
$l3 = $t10;
__storeI64($l11 + 88, 0);
__storeI64($l11 + 80, 0);
$l7 = 0.0;
$l6 = 0;
} while (false);
F189::run(($l11 + 8) & 0xFFFFFFFF, ($l0 + 1360) & 0xFFFFFFFF, $l2);
$t11 = __loadI64($l11 + 24);
$l12 = $t11;
__storeI64($l11 + 48, $l12);
$t12 = __loadI64($l11 + 16);
__storeI64($l11 + 40, $t12);
$t13 = __loadI64($l11 + 8);
__storeI64($l11 + 32, $t13);
do {
do {
do {
do {
do {
do {
$t14 = __loadI64($l0 + 1512);
$l13 = $l2;
$t15 = !__ltu64($l13, $t14);
if ($t15) { break 1; }
$t16 = __loadI32($l0 + 1504);
$t17 = __loadI328U((($t16 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 27);
$t18 = F981::run(($l11 + 32) & 0xFFFFFFFF, $t17);
$l14 = $t18;
do {
$t19 = ($l12 < 1);
if ($t19) { break 1; }
F61::run(($l11 + 32) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
do {
$t20 = __loadI64($l0 + 1344);
$t21 = !__ltu64($l13, $t20);
if ($t21) { break 1; }
$t22 = __loadI32($l0 + 1336);
$t23 = __loadI32((($t22 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t23;
} while (false);
do {
$t24 = F1506::run($l0, $l8, $l3, $l4);
$l15 = $t24;
$l16 = (int)(($l15 === $l8));
$t25 = $l16;
if ($t25) { break 1; }
$t26 = __loadI64($l0 + 1344);
$l12 = $t26;
$t27 = !__ltu64($l13, $l12);
if ($t27) { break 3; }
$t28 = __loadI32($l0 + 1336);
$l17 = $t28;
do {
$t29 = __loadI64($l0 + 1352);
$t30 = ($t29 !== 0);
if ($t30) { break 1; }
__storeI64($l11 + 120, 0);
__storeI64($l11 + 136, 0);
__storeI64($l11 + 128, $l12);
__storeI32($l11 + 120, $l17);
F169::run(($l11 + 120) & 0xFFFFFFFF, $l12, $l12, 1652309399);
$t31 = __loadI32($l11 + 120);
$l17 = $t31;
__storeI32($l0 + 1336, $l17);
$t32 = __loadI64($l11 + 128);
__storeI64($l0 + 1344, $t32);
$t33 = __loadI64($l11 + 136);
__storeI64($l0 + 1352, $t33);
} while (false);
__storeI32((($l17 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
} while (false);
$t34 = __loadI64($l0 + 264);
$t35 = !__ltu64($l15, $t34);
if ($t35) { break 3; }
do {
do {
do {
do {
do {
do {
do {
do {
$t36 = $l14 & 1;
if ($t36) { break 1; }
$t37 = __loadI32($l0 + 256);
$t38 = __loadI328U((($t37 + (__mul32($l15, 2936))) & 0xFFFFFFFF) + 2851);
$t39 = ($t38 + 4294967292) & 0xFFFFFFFF;
if ($t39 === 0) { break 2; } elseif ($t39 === 1) { break 3; } elseif ($t39 === 2) { break 4; } elseif ($t39 === 3) { break 5; } elseif ($t39 === 4) { break 6; } elseif ($t39 === 5) { break 7; } else { break 8; }
} while (false);
$t40 = __loadI64($l9 + 16);
$t41 = ($t40 === 0);
if ($t41) { break 12; }
break 11;
} while (false);
$t42 = __loadI64($l9 + 16);
$t43 = (((int)(($t42 === 0))) === 0);
if ($t43) { break 10; }
break 11;
} while (false);
$t44 = __loadI64($l9 + 16);
$t45 = (((int)(($t44 === 0))) === 0);
if ($t45) { break 9; }
break 10;
} while (false);
$t46 = __loadI64($l9 + 16);
$t47 = (((int)(($t46 === 0))) === 0);
if ($t47) { break 8; }
break 9;
} while (false);
$t48 = __loadI64($l9 + 16);
$t49 = (((int)(($t48 === 0))) === 0);
if ($t49) { break 7; }
break 8;
} while (false);
$t50 = __loadI64($l9 + 16);
$t51 = (((int)(($t50 === 0))) === 0);
if ($t51) { break 6; }
break 7;
} while (false);
$t52 = __loadI64($l9 + 16);
$t53 = (((int)(($t52 === 0))) === 0);
if ($t53) { break 5; }
break 6;
} while (false);
F1490::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, ($l11 + 80) & 0xFFFFFFFF, $l9, $l10);
break 6;
} while (false);
F41::run(826154699, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(826154699, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(826154699, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t54 = __loadI6432U($l9);
F70::run($t54);
} while (false);
F1503::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, ($l11 + 80) & 0xFFFFFFFF, $l10);
} while (false);
$t55 = $l16;
if ($t55) { break 1; }
$t56 = __loadI64($l0 + 1344);
$l12 = $t56;
$t57 = !__ltu64($l13, $l12);
if ($t57) { break 2; }
$t58 = __loadI32($l0 + 1336);
$l9 = $t58;
do {
$t59 = __loadI64($l0 + 1352);
$t60 = ($t59 !== 0);
if ($t60) { break 1; }
__storeI64($l11 + 96, 0);
__storeI64($l11 + 112, 0);
__storeI64($l11 + 104, $l12);
__storeI32($l11 + 96, $l9);
F169::run(($l11 + 96) & 0xFFFFFFFF, $l12, $l12, 1652309399);
$t61 = __loadI32($l11 + 96);
$l9 = $t61;
__storeI32($l0 + 1336, $l9);
$t62 = __loadI64($l11 + 104);
__storeI64($l0 + 1344, $t62);
$t63 = __loadI64($l11 + 112);
__storeI64($l0 + 1352, $t63);
} while (false);
__storeI32((($l9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l8);
} while (false);
$__bloodpdfEngineG0 = ($l11 + 144) & 0xFFFFFFFF;
return;
} while (false);
F41::run(826154699, 145);
throw new \RuntimeException('wasm trap: unreachable');
}
}
