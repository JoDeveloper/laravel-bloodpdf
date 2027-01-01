<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1157 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l10 = ($__bloodpdfEngineG0 - 896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = 0;
do {
$t0 = F134::run($l3, $l7);
$l12 = $t0;
$t1 = (($l12 & 1) === 0);
if ($t1) { break 1; }
F1149::run(((($l10 + 648) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l4, $l5, $l7, $l8);
$l11 = 1;
} while (false);
$l13 = ((($l10 + 160) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__storeI328($l10 + 648, $l11);
F1150::run(($l10 + 616) & 0xFFFFFFFF, $l0, $l1, $l5);
$t2 = __loadI32($l3 + 1952);
$t3 = __loadI64((($l3 + 1960) & 0xFFFFFFFF));
$t4 = __loadI3216U($l3 + 3012);
$t5 = __loadI328U($l3 + 3049);
$t6 = F1126::run($l1, $t2, $t3, $t4, $t5, 100.0);
$l14 = $t6;
$t7 = __loadF64($l3 + 2808);
$l15 = $t7;
$t8 = F117::run($l1, $l14, $l15);
$l16 = $t8;
$t9 = F118::run($l1, $l14, $l15);
$l7 = $t9;
$t10 = F1127::run($l1, $l14, $l3);
$l17 = $t10;
__storeI64($l10 + 608, 0);
__storeI64($l10 + 600, 0);
__storeI64($l10 + 592, 0);
$l18 = -$l7;
$l19 = $l6;
$l20 = $l4;
$t11 = __loadI64($l3 + 2152);
$l21 = $t11;
$l22 = __mul32($l6, 28);
$l23 = __mul32($l4, 3128);
$l24 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t12 = ($l24 === $l21);
if ($t12) { break 1; }
$l25 = __add64($l24, 1);
$t13 = __loadI32($l3 + 2144);
$l11 = ($t13 + (__mul32((($l24 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t14 = __loadI328U($l11);
$t15 = ($t14 !== 15);
if ($t15) { break 2; }
do {
$t16 = __loadI64($l10 + 600);
$l24 = $t16;
$t17 = ($l24 === 0);
if ($t17) { break 1; }
$t18 = __loadI32($l10 + 592);
$l5 = $t18;
F1148::run(($l10 + 24) & 0xFFFFFFFF, $l0, $l3, $l5, $l24, $l6);
$t19 = __loadI64($l10 + 40);
$l26 = $t19;
__storeI64($l10 + 584, $l26);
$t20 = __loadI64($l10 + 32);
$l27 = $t20;
__storeI64($l10 + 576, $l27);
$t21 = __loadI64($l10 + 24);
__storeI64($l10 + 568, $t21);
do {
do {
do {
$t22 = (((($l26 < -6917529027641081856)) ? ((__shru64($l26, 56)) & 31) : $l27) === 0);
if ($t22) { break 1; }
$t23 = __loadI64($l0 + 264);
$t24 = !__ltu64($l20, $t23);
if ($t24) { break 8; }
$t25 = __loadI64($l0 + 1624);
$t26 = !__ltu64($l19, $t25);
if ($t26) { break 9; }
$t27 = __loadI32($l0 + 256);
$t28 = __loadI32($l0 + 1616);
$t29 = __loadI32((((($t28 + $l22) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1139::run($l2, $l1, ($l10 + 568) & 0xFFFFFFFF, ($t27 + $l23) & 0xFFFFFFFF, $l4, $t29, $l8, 0, 0, ($l10 + 616) & 0xFFFFFFFF, $l9);
$t30 = __loadI64($l10 + 584);
$t31 = ($t30 >= 1);
if ($t31) { break 2; }
break 3;
} while (false);
$t32 = ($l26 < 1);
if ($t32) { break 2; }
} while (false);
F64::run(($l10 + 568) & 0xFFFFFFFF);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = ($l24 === 0);
if ($t33) { break 2; }
$l24 = __add64($l24, -1);
F1993::run($l5);
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l10 + 600, 0);
} while (false);
$l5 = ($l11 + 8) & 0xFFFFFFFF;
$t34 = __loadF64($l3 + 2824);
$t35 = __loadI328U($l3 + 3102);
$t36 = __loadI328U($l3 + 3103);
$t37 = F1137::run($l1, $l14, $l5, $l15, $t34, $t35, $t36);
$l7 = $t37;
$t38 = __loadI64($l5 + 16);
__storeI64($l13 + 16, $t38);
$t39 = __loadI64($l5 + 8);
__storeI64($l13 + 8, $t39);
$t40 = __loadI64($l5);
__storeI64($l13, $t40);
do {
do {
$t41 = __loadI64($l10 + 184);
$l24 = $t41;
$t42 = ($l24 > 0);
if ($t42) { break 1; }
$t43 = ($l24 !== -5764607523034234880);
if ($t43) { break 2; }
} while (false);
F73::run($l13);
} while (false);
__storeI328($l10 + 160, 3);
F1159::run(($l10 + 232) & 0xFFFFFFFF, $l3);
F1321::run($l2, ($l10 + 160) & 0xFFFFFFFF, ($l10 + 232) & 0xFFFFFFFF, $l4, 4294967295, $l14, $l7, $l16, $l18, $l17, ($l10 + 616) & 0xFFFFFFFF, $l8, 0, 0.0, 0.0);
$t44 = __loadI64($l2 + 8);
$l24 = $t44;
$l26 = __add64($l24, -1);
$t45 = __ltu64($l24, $l26);
if ($t45) { break 6; }
$t46 = __loadI64($l0 + 1624);
$t47 = !__ltu64($l19, $t46);
if ($t47) { break 7; }
$t48 = __loadI32($l0 + 1616);
$t49 = __loadI32((((($t48 + $l22) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$l11 = $t49;
$t50 = __loadI32($l2);
$l5 = $t50;
do {
$t51 = __loadI64($l2 + 16);
$t52 = ($t51 !== 0);
if ($t52) { break 1; }
__storeI64($l10 + 176, 0);
__storeI64($l10 + 168, $l24);
__storeI32($l10 + 164, 0);
__storeI32($l10 + 160, $l5);
F1135::run(($l10 + 160) & 0xFFFFFFFF, $l24, $l24, 2208199793);
$t53 = __loadI32($l10 + 160);
$l5 = $t53;
$t54 = __loadI64($l10 + 168);
$l24 = $t54;
$t55 = __loadI64($l10 + 176);
__storeI64($l2 + 16, $t55);
__storeI64($l2 + 8, $l24);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l5);
} while (false);
__storeI32((((($l5 + (__mul32((($l26 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF), $l11);
$l24 = $l25;
continue 3;
} while (false);
$t56 = __loadI32($l10 + 592);
$l5 = $t56;
$t57 = __loadI64($l10 + 600);
$l25 = $t57;
$t58 = ($l25 === 0);
if ($t58) { break 7; }
F1148::run($l10, $l0, $l3, $l5, $l25, $l6);
$t59 = __loadI64($l10 + 16);
$l24 = $t59;
__storeI64($l10 + 560, $l24);
$t60 = __loadI64($l10 + 8);
$l21 = $t60;
__storeI64($l10 + 552, $l21);
$t61 = __loadI64($l10);
__storeI64($l10 + 544, $t61);
$t62 = __loadI64($l10 + 608);
F818::run($l5, $l25, $t62);
do {
$t63 = (((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $l21) === 0);
if ($t63) { break 1; }
$t64 = __loadI64($l0 + 264);
$t65 = !__ltu64($l20, $t64);
if ($t65) { break 9; }
$t66 = __loadI64($l0 + 1624);
$t67 = !__ltu64($l19, $t66);
if ($t67) { break 10; }
$t68 = __loadI32($l0 + 256);
$t69 = __loadI32($l0 + 1616);
$t70 = __loadI32((((($t69 + (__mul32($l6, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1139::run($l2, $l1, ($l10 + 544) & 0xFFFFFFFF, ($t68 + (__mul32($l4, 3128))) & 0xFFFFFFFF, $l4, $t70, $l8, 0, 0, ($l10 + 616) & 0xFFFFFFFF, $l9);
$t71 = ($l24 < 1);
if ($t71) { break 11; }
F64::run(($l10 + 544) & 0xFFFFFFFF);
break 11;
} while (false);
$t72 = ($l24 < 1);
if ($t72) { break 10; }
F64::run(($l10 + 544) & 0xFFFFFFFF);
break 10;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 48) & 0xFFFFFFFF, $l11, 112);
F820::run(($l10 + 48) & 0xFFFFFFFF);
$t73 = F74::run(($l10 + 592) & 0xFFFFFFFF, 112, 2208199793);
__copy($__bloodpdfEngineM, $t73, ($l10 + 48) & 0xFFFFFFFF, 112);
$l24 = $l25;
continue 1;
}
} while (false);
F48::run(1104099896, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1104099896, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1104099896, 146);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1104099896, 150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t74 = __loadI64($l10 + 608);
F818::run($l5, 0, $t74);
break 3;
} while (false);
F48::run(1104099896, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1104099896, 191);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t75 = (($l12 & 1) === 0);
if ($t75) { break 1; }
$l5 = ($l10 + 656) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l10 + 304) & 0xFFFFFFFF, $l5, 240);
F1151::run($l2, $l5);
F64::run(($l10 + 376) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 896) & 0xFFFFFFFF;
}
}
