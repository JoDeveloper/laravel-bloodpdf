<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1325 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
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
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 7248) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
do {
do {
do {
do {
do {
$t0 = (($l5 & 1) === 0);
if ($t0) { break 1; }
F824::run(($l12 + 32) & 0xFFFFFFFF, $l0, $l3);
$t1 = __loadI64($l12 + 32);
$l13 = $t1;
$t2 = (($l13 & 255) === 1);
if ($t2) { break 2; }
break 3;
} while (false);
F825::run(($l12 + 48) & 0xFFFFFFFF, $l0, $l3);
$t3 = __loadI64($l12 + 48);
$l13 = $t3;
$t4 = (($l13 & 255) !== 1);
if ($t4) { break 2; }
F1128::run($l0, $l3);
} while (false);
$l14 = __shru64($l13, 32);
$l15 = ($l14 & 0xFFFFFFFF);
$t5 = F1129::run($l0, $l15, $l3, $l10);
$t6 = $t5 & 1;
if ($t6) { break 1; }
do {
do {
do {
do {
do {
do {
$t7 = __loadI64($l0 + 264);
$t8 = !__ltu64($l14, $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l12 + 64) & 0xFFFFFFFF, ($t9 + (__mul32($l15, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l12 + 64) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l12 + 4120) & 0xFFFFFFFF, ($l12 + 64) & 0xFFFFFFFF, 3128);
$t10 = __loadI328U($l12 + 7206);
$t11 = ($t10 !== 1);
if ($t11) { break 2; }
$t12 = __loadI328U($l12 + 7155);
$l16 = $t12;
$t13 = ($l16 === 20);
if ($t13) { break 3; }
$l17 = ($l12 + 3480) & 0xFFFFFFFF;
$l18 = ($l12 + 112) & 0xFFFFFFFF;
$l19 = ($l12 + 80) & 0xFFFFFFFF;
$t14 = __loadI64($l2 + 8);
$l20 = $t14;
$l13 = -1;
$t15 = __loadI64($l12 + 6272);
$l21 = $t15;
$t16 = __loadI32($l12 + 6264);
$l22 = $t16;
$l5 = $l22;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __add64($l13, 1);
$t17 = ($l21 === $l13);
if ($t17) { break 2; }
$t18 = __loadI328U($l5);
$l23 = $t18;
$l5 = ($l5 + 112) & 0xFFFFFFFF;
$t19 = ($l23 !== 15);
if ($t19) { continue 1; }
break;
}
F1133::run($l0, $l1, $l2, ($l12 + 4120) & 0xFFFFFFFF, $l15, $l4, $l3, $l6, $l10, $l11);
F807::run(($l12 + 4120) & 0xFFFFFFFF);
$t20 = __loadI64($l0 + 264);
$t21 = !__ltu64($l14, $t20);
if ($t21) { break 5; }
$t22 = __loadI32($l0 + 256);
F1333::run($l2, $l20, ($t22 + (__mul32($l15, 3128))) & 0xFFFFFFFF, $l6, $l8, $l9);
break 8;
} while (false);
F1124::run(($l12 + 8) & 0xFFFFFFFF, $l0, ($l12 + 4120) & 0xFFFFFFFF, (($l21 === 0)) ? 1298624 : $l22, $l21, $l3);
$t23 = __loadI64($l12 + 24);
$l13 = $t23;
__storeI64($l12 + 4112, $l13);
$t24 = __loadI64($l12 + 16);
$l21 = $t24;
__storeI64($l12 + 4104, $l21);
$t25 = __loadI64($l12 + 8);
__storeI64($l12 + 4096, $t25);
do {
$t26 = __loadI328U($l12 + 7207);
$l5 = $t26;
$t27 = $l5;
if ($t27) { break 1; }
$l24 = (__shru64($l13, 56)) & 31;
break 7;
} while (false);
do {
$l24 = (__shru64($l13, 56)) & 31;
$t28 = (((($l13 < -6917529027641081856)) ? $l24 : $l21) !== 0);
if ($t28) { break 1; }
$t29 = F1130::run(($l12 + 4120) & 0xFFFFFFFF);
$t30 = (($t29 & 1) === 0);
if ($t30) { break 7; }
} while (false);
$t31 = __loadI64($l0 + 264);
$t32 = !__ltu64($l4, $t31);
if ($t32) { break 5; }
$t33 = __loadI32($l0 + 256);
$l0 = ($t33 + (__mul32($l4, 3128))) & 0xFFFFFFFF;
$t34 = __loadI32($l0 + 1952);
$t35 = __loadI64((($l0 + 1960) & 0xFFFFFFFF));
$t36 = __loadI3216U($l0 + 3012);
$t37 = __loadI328U($l0 + 3049);
$t38 = F1102::run($l1, $t34, $t35, $t36, $t37, 100.0);
$l23 = $t38;
$t39 = __loadI328U($l12 + 7208);
$l1 = $t39;
F807::run(($l12 + 4120) & 0xFFFFFFFF);
$t40 = __loadI64($l10 + 16);
__storeI64($l19 + 16, $t40);
$t41 = __loadI64($l10 + 8);
__storeI64($l19 + 8, $t41);
$t42 = __loadI64($l10);
__storeI64($l19, $t42);
do {
do {
$t43 = __loadI64($l12 + 96);
$l13 = $t43;
$t44 = ($l13 > 0);
if ($t44) { break 1; }
$t45 = ($l13 !== -5764607523034234880);
if ($t45) { break 2; }
} while (false);
F73::run($l19);
} while (false);
$t46 = __loadI64($l12 + 4112);
__storeI64($l18 + 16, $t46);
$t47 = __loadI64($l12 + 4104);
__storeI64($l18 + 8, $t47);
$t48 = __loadI64($l12 + 4096);
__storeI64($l18, $t48);
__storeI32($l12 + 104, $l15);
__storeI328($l12 + 77, $l1);
__storeI328($l12 + 76, $l5);
__storeI32($l12 + 72, $l3);
__storeI328($l12 + 64, 9);
F1135::run(($l12 + 3264) & 0xFFFFFFFF, $l0);
F1120::run($l2, ($l12 + 64) & 0xFFFFFFFF, ($l12 + 3264) & 0xFFFFFFFF, $l23, 0.0, 0.0, 0.0, 0.0, $l10);
break 7;
} while (false);
F48::run(647560609, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F807::run(($l12 + 4120) & 0xFFFFFFFF);
break 5;
} while (false);
F807::run(($l12 + 4120) & 0xFFFFFFFF);
break 4;
} while (false);
F48::run(647560609, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(647560609, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t49 = (((($l13 < -6917529027641081856)) ? $l24 : $l21) === 0);
if ($t49) { break 1; }
$t50 = ($l16 > 7);
if ($t50) { break 2; }
$t51 = ((((1 << ($l16 & 31)) & 0xFFFFFFFF) & 168) === 0);
if ($t51) { break 2; }
F807::run(($l12 + 4120) & 0xFFFFFFFF);
F1136::run(($l12 + 3992) & 0xFFFFFFFF, $l0, $l1, $l15, $l3, ($l12 + 4096) & 0xFFFFFFFF, $l10, $l6, $l7, 1, 0);
do {
$t52 = __loadI64($l12 + 4112);
$t53 = ($t52 < 1);
if ($t53) { break 1; }
F64::run(($l12 + 4096) & 0xFFFFFFFF);
} while (false);
F1137::run($l0, $l1, $l2, ($l12 + 3992) & 0xFFFFFFFF, $l15, $l4, $l10);
__storeI328($l11, 0);
break 3;
} while (false);
do {
$t54 = ($l13 < 1);
if ($t54) { break 1; }
F64::run(($l12 + 4096) & 0xFFFFFFFF);
} while (false);
$t55 = F1130::run(($l12 + 4120) & 0xFFFFFFFF);
$l5 = $t55;
F807::run(($l12 + 4120) & 0xFFFFFFFF);
$t56 = (($l5 & 1) === 0);
if ($t56) { break 2; }
F1144::run(($l12 + 3368) & 0xFFFFFFFF, $l0, $l1, $l15, $l6, $l7, 0);
$t57 = __loadI32($l12 + 3456);
F111::run(($l12 + 64) & 0xFFFFFFFF, $t57, ($l0 + 2000) & 0xFFFFFFFF);
$t58 = __loadI64($l0 + 264);
$t59 = !__ltu64($l14, $t58);
if ($t59) { break 6; }
$t60 = __loadF64($l12 + 80);
$l7 = $t60;
$t61 = __loadF64($l12 + 64);
$l25 = $t61;
$t62 = __loadF64($l12 + 3392);
$l26 = $t62;
$t63 = __loadF64($l12 + 72);
$l27 = $t63;
$t64 = __loadF64($l12 + 88);
$l28 = $t64;
$t65 = __loadF64($l12 + 3384);
$l29 = $t65;
$t66 = __loadI32($l0 + 256);
$l5 = ($t66 + (__mul32($l15, 3128))) & 0xFFFFFFFF;
$t67 = __loadI32($l5 + 1952);
$t68 = __loadI64((($l5 + 1960) & 0xFFFFFFFF));
$t69 = __loadI3216U($l5 + 3012);
$t70 = __loadI328U($l5 + 3049);
$t71 = F1102::run($l1, $t67, $t68, $t69, $t70, 100.0);
$l3 = $t71;
F1126::run(($l12 + 3336) & 0xFFFFFFFF, $l0, $l1, $l4);
F1135::run(($l12 + 3192) & 0xFFFFFFFF, $l5);
$l7 = $l7 + ($l26 + $l25);
$t72 = F1103::run($l1, $l3, $l5);
F1338::run($l2, ($l12 + 3368) & 0xFFFFFFFF, $l7, ($l12 + 3192) & 0xFFFFFFFF, $l3, $l27 + ($l29 + $l28), $l7, $t72, ($l12 + 3336) & 0xFFFFFFFF, $l10);
__storeI328($l11, 0);
break 2;
} while (false);
$t73 = F134::run(($l12 + 4120) & 0xFFFFFFFF, $l6);
$l5 = $t73;
F807::run(($l12 + 4120) & 0xFFFFFFFF);
$l23 = 0;
do {
$t74 = (($l5 & 1) === 0);
if ($t74) { break 1; }
F1125::run($l17, $l0, $l1, $l2, $l15, $l4, $l6, $l10);
$l23 = 1;
} while (false);
__storeI328($l12 + 3472, $l23);
F1126::run(($l12 + 3960) & 0xFFFFFFFF, $l0, $l1, $l4);
$t75 = __loadI64($l0 + 264);
$t76 = !__ltu64($l14, $t75);
if ($t76) { break 3; }
$t77 = __loadI64($l0 + 1624);
$t78 = !__ltu64($l3, $t77);
if ($t78) { break 4; }
$t79 = __loadI32($l0 + 256);
$t80 = __loadI32($l0 + 1616);
$t81 = __loadI32((((($t80 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1115::run($l2, $l1, ($l12 + 4096) & 0xFFFFFFFF, ($t79 + (__mul32($l15, 3128))) & 0xFFFFFFFF, $l15, $t81, $l10, 0, 0, ($l12 + 3960) & 0xFFFFFFFF, $l11);
do {
$t82 = __loadI64($l12 + 4112);
$t83 = ($t82 < 1);
if ($t83) { break 1; }
F64::run(($l12 + 4096) & 0xFFFFFFFF);
} while (false);
$t84 = (($l5 & 1) === 0);
if ($t84) { break 1; }
__copy($__bloodpdfEngineM, ($l12 + 3720) & 0xFFFFFFFF, $l17, 240);
F1127::run($l2, $l17);
F64::run(($l12 + 3792) & 0xFFFFFFFF);
} while (false);
$t85 = __loadI64($l0 + 264);
$t86 = !__ltu64($l14, $t85);
if ($t86) { break 5; }
$t87 = __loadI32($l0 + 256);
F1333::run($l2, $l20, ($t87 + (__mul32($l15, 3128))) & 0xFFFFFFFF, $l6, $l8, $l9);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 7248) & 0xFFFFFFFF;
return;
} while (false);
F48::run(647560609, 222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(647560609, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(647560609, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(647560609, 330);
throw new \RuntimeException('wasm trap: unreachable');
}
}
