<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1194 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI32($l1 + 208);
$l3 = $t0;
$t1 = F1189::run($l0, $l3);
$t2 = (($t1 & 1) === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 80);
$l4 = $t3;
$t4 = ($l4 === 0);
if ($t4) { break 1; }
$t5 = __loadI328U($l1 + 216);
$t6 = $t5 & 255;
if ($t6) { break 1; }
$t7 = __loadI328U($l1 + 228);
$t8 = $t7 & 1;
if ($t8) { break 1; }
$t9 = __loadI328U($l1 + 224);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$l5 = $l3;
$l6 = __add64($l5, -14);
$t11 = __ltu64($l5, $l6);
if ($t11) { break 2; }
$t12 = __loadI64($l0 + 32);
$l7 = $t12;
$t13 = !__ltu64($l6, $l7);
if ($t13) { break 3; }
$l8 = ($l1 + 221) & 0xFFFFFFFF;
$l9 = ($l1 + 24) & 0xFFFFFFFF;
$t14 = __loadI32($l0 + 24);
$l10 = $t14;
$l11 = ($l10 + (__mul32((($l6 & 0xFFFFFFFF)), 1384))) & 0xFFFFFFFF;
$t15 = __loadF64($l1 + 144);
$l12 = $t15;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l13 === $l4);
if ($t16) { break 2; }
$t17 = __loadI64($l1 + 80);
$t18 = !__ltu64($l13, $t17);
if ($t18) { break 5; }
$t19 = __loadI64($l11 + 1008);
$t20 = __loadI32($l1 + 72);
$l14 = ($l13 & 0xFFFFFFFF);
$t21 = __loadI3216U((($t20 + (($l14 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t21;
$l16 = $l15;
$t22 = !__ltu64($l16, $t19);
if ($t22) { break 2; }
$t23 = __loadI64($l11 + 960);
$t24 = !__ltu64($l16, $t23);
if ($t24) { break 6; }
$l17 = __add64($l13, 1);
$t25 = __loadI32($l11 + 952);
$l18 = ($l15 << (1 & 31)) & 0xFFFFFFFF;
$t26 = __loadI3216U((($t25 + $l18) & 0xFFFFFFFF));
$l19 = $t26;
$t27 = __loadI64($l0 + 56);
$l5 = $t27;
$l3 = 0;
$t28 = __loadI32($l11 + 1000);
$t29 = __loadI32((($t28 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t29;
$l21 = (int)(((($l20 + 4294840320) & 0xFFFFFFFF) > 2815));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l5 === 0);
if ($t30) { break 2; }
$t31 = __loadI32($l0 + 48);
__copy($__bloodpdfEngineM, $l2, ($t31 + $l3) & 0xFFFFFFFF, 56);
do {
do {
do {
do {
$t32 = $l21;
if ($t32) { break 1; }
$t33 = __loadI64($l2);
$l22 = $t33;
$t34 = __loadI328U($l1 + 226);
$t35 = ($t34 !== 1);
if ($t35) { break 2; }
$t36 = ($l22 === $l6);
if ($t36) { break 2; }
break 3;
} while (false);
$l22 = $l6;
$t37 = __loadI64($l2);
$t38 = ($t37 !== $l6);
if ($t38) { break 2; }
} while (false);
$t39 = !__ltu64($l22, $l7);
if ($t39) { break 11; }
$l23 = ($l10 + (__mul32((($l22 & 0xFFFFFFFF)), 1384))) & 0xFFFFFFFF;
$l15 = $l19;
do {
$t40 = ($l22 === $l6);
if ($t40) { break 1; }
$t41 = F183::run($l23, $l20);
$l15 = $t41;
} while (false);
$t42 = (($l15 & 65535) === 0);
if ($t42) { break 1; }
$t43 = __loadF64($l1 + 160);
$l24 = $t43;
$l25 = 0.0;
do {
$t44 = __loadI64($l1 + 128);
$t45 = !__ltu64($l13, $t44);
if ($t45) { break 1; }
$t46 = __loadI32($l1 + 120);
$t47 = __loadF32((($t46 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = __fdiv(($l24 * $t47), (1000.0));
} while (false);
$t48 = __loadF64($l1 + 152);
$t49 = F1632::run($l9, $l2, $l23, $l15, $l12, $t48 - $l25, $l24, $l8);
$t50 = $t49 & 1;
if ($t50) { break 2; }
} while (false);
$l5 = __add64($l5, -1);
$l3 = ($l3 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
do {
$t51 = __loadI64($l1 + 8);
$l5 = $t51;
$t52 = ($l5 === 0);
if ($t52) { break 1; }
$t53 = __loadI32($l1);
$l3 = $t53;
break 2;
} while (false);
do {
do {
$t54 = __loadI64($l1 + 80);
$l5 = $t54;
$t55 = (((int)(($l5 === 0))) === 0);
if ($t55) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t56 = F721::run($l5, 1, 593243447);
$l3 = ($t56 & 0xFFFFFFFF);
} while (false);
do {
$t57 = __loadI64($l1 + 16);
$t58 = ($t57 === 0);
if ($t58) { break 1; }
$t59 = __loadI6432U($l1);
F70::run($t59);
} while (false);
__storeI64($l1 + 16, $l5);
__storeI64($l1 + 8, $l5);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l3);
} while (false);
$t60 = !__ltu64($l13, $l5);
if ($t60) { break 9; }
do {
$t61 = __loadI64($l1 + 16);
$t62 = ($t61 !== 0);
if ($t62) { break 1; }
__storeI64($l2 + 56, 0);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, $l5);
__storeI32($l2 + 56, $l3);
F1143::run(($l2 + 56) & 0xFFFFFFFF, $l5, $l5, 593243447);
$t63 = __loadI32($l2 + 56);
$l3 = $t63;
__storeI32($l1, $l3);
$t64 = __loadI64($l2 + 64);
__storeI64($l1 + 8, $t64);
$t65 = __loadI64($l2 + 72);
__storeI64($l1 + 16, $t65);
} while (false);
__storeI328((($l3 + $l14) & 0xFFFFFFFF), 1);
} while (false);
$t66 = __loadI64($l11 + 984);
$t67 = !__ltu64($l16, $t66);
if ($t67) { break 9; }
do {
$t68 = __loadI32($l11 + 976);
$t69 = __loadI3216U((($t68 + $l18) & 0xFFFFFFFF));
$l3 = $t69;
$t70 = ($l3 !== 65535);
if ($t70) { break 1; }
$t71 = F738::run($l11, $l19);
$l3 = $t71;
} while (false);
$l24 = 0.0;
do {
$t72 = __loadI64($l1 + 104);
$t73 = !__ltu64($l13, $t72);
if ($t73) { break 1; }
$t74 = __loadI32($l1 + 96);
$t75 = __loadF64((($t74 + (($l14 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t75;
} while (false);
$t76 = __loadF64($l1 + 168);
$t77 = __loadF64($l1 + 160);
$l24 = $l12 + ($t76 + (__fdiv((($l24 + ((float)($l3 & 65535))) * $t77), (1000.0))));
$t78 = __loadF64($l1 + 176);
$l12 = (($l20 === 32)) ? ($l24 + $t78) : $l24;
$l13 = $l17;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
F38::run(296621723, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(296621723, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(296621723, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(296621723, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(296621723, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(296621723, 170);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(296621723, 180);
throw new \RuntimeException('wasm trap: unreachable');
}
}
