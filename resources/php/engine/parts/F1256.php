<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1256 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 1008) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
do {
$t0 = __loadI328U($l2);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI3216U($l2 + 120);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI64($l2 + 24);
$l7 = $t4;
$t5 = __loadI64($l2 + 16);
$l8 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t5;
$t6 = __ltu64($l8, 2);
if ($t6) { break 1; }
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$l6 = 0;
$l11 = 0;
F78::run(($l5 + 72) & 0xFFFFFFFF, 0, 0, 0, 8, __add64($l8, 1), 0, 1149189797);
__storeI64($l5 + 992, 0);
__storeI32($l5 + 988, 0);
$t7 = __loadI64($l5 + 88);
__storeI64($l5 + 1000, $t7);
$t8 = __loadI64($l5 + 72);
__storeI6432($l5 + 984, $t8);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l8 === $l11);
if ($t9) { break 2; }
do {
$t10 = __loadI32($l10);
$t11 = __loadI328S(((((($l7 < -6917529027641081856)) ? $l10 : $t10) + $l6) & 0xFFFFFFFF));
$t12 = (__s32($t11) < __s32(4294967232));
if ($t12) { break 1; }
F753::run(($l5 + 984) & 0xFFFFFFFF, $l11);
} while (false);
$l11 = __add64($l11, 1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F753::run(($l5 + 984) & 0xFFFFFFFF, $l8);
do {
do {
$t13 = __loadI64($l5 + 992);
$l12 = $t13;
$l13 = __add64($l12, -1);
$t14 = __ltu64($l12, $l13);
if ($t14) { break 1; }
do {
$t15 = __ltu64(1, $l13);
if ($t15) { break 1; }
$l6 = 0;
$t16 = __loadI64($l5 + 1000);
$t17 = ($t16 === 0);
if ($t17) { break 4; }
$t18 = __loadI6432U($l5 + 984);
F85::run($t18);
break 4;
} while (false);
$l14 = 0.0;
do {
$t19 = __loadI328U($l2 + 344);
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$t21 = __loadF64($l2 + 264);
$l14 = $t21;
} while (false);
$l11 = 0;
$l3 = $l3 - $l14;
$t22 = (((int)(($l3 > (0.0)))) === 0);
if ($t22) { break 2; }
$l3 = $l3 + (0.001);
$t23 = __loadI32($l5 + 984);
$l6 = $t23;
$l15 = $l13;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l7;
$t24 = !__ltu64($l11, $l15);
if ($t24) { break 3; }
do {
do {
do {
do {
$l7 = __add64((__sub64($l15, $l11)), 1);
$t25 = ($l7 === 0);
if ($t25) { break 1; }
$l7 = __add64((__shru64($l7, 1)), $l11);
$t26 = !__ltu64($l7, $l12);
if ($t26) { break 2; }
$t27 = __loadI64((($l6 + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t27;
$t28 = __ltu64($l8, $l16);
if ($t28) { break 3; }
F531::run($l5, $l10, 0, $l16, 1, 1149189797);
$t29 = __loadI64($l5 + 16);
__storeI64($l5 + 976, $t29);
$t30 = __loadI64($l5 + 8);
__storeI64($l5 + 968, $t30);
$t31 = __loadI64($l5);
__storeI64($l5 + 960, $t31);
$t32 = __loadI32($l2 + 324);
$t33 = __loadF64($l2 + 96);
$t34 = __loadF64($l2 + 104);
$t35 = __loadI328U($l2 + 129);
$t36 = __loadI328U($l2 + 130);
$t37 = F1296::run($l1, $t32, ($l5 + 960) & 0xFFFFFFFF, $t33, $t34, $t35, $t36);
$t38 = ($t37 <= $l3);
if ($t38) { continue 5; }
$l15 = __add64($l7, -1);
$t39 = !__ltu64($l7, $l15);
if ($t39) { break 4; }
F45::run(574594898, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(574594898, 93);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(574594898, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(574594898, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l11;
continue 1;
}
} while (false);
F45::run(574594898, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t40 = $l4 & 1;
if ($t40) { break 1; }
$t41 = ($l11 !== 0);
if ($t41) { break 1; }
$l6 = 0;
$t42 = __loadI64($l5 + 1000);
$t43 = ($t42 === 0);
if ($t43) { break 2; }
$t44 = __loadI6432U($l5 + 984);
F85::run($t44);
break 2;
} while (false);
do {
$l11 = (($l11 !== 0)) ? $l11 : 1;
$t45 = __ltu64($l11, $l13);
if ($t45) { break 1; }
$l6 = 0;
$t46 = __loadI64($l5 + 1000);
$t47 = ($t46 === 0);
if ($t47) { break 2; }
$t48 = __loadI6432U($l5 + 984);
F85::run($t48);
break 2;
} while (false);
do {
do {
$t49 = !__ltu64($l11, $l12);
if ($t49) { break 1; }
$t50 = __loadI32($l5 + 984);
$l6 = $t50;
$t51 = __loadI64((($l6 + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t51;
do {
$t52 = __loadI64($l5 + 1000);
$t53 = ($t52 === 0);
if ($t53) { break 1; }
F85::run($l6);
} while (false);
$t54 = __ltu64($l8, $l7);
if ($t54) { break 2; }
F531::run(($l5 + 48) & 0xFFFFFFFF, $l10, 0, $l7, 0, 1149189797);
$t55 = __loadI64($l5 + 48);
$l15 = $t55;
__storeI64($l5 + 936, $l15);
$t56 = __loadI64($l5 + 64);
$l11 = $t56;
__storeI64($l5 + 952, $l11);
$t57 = __loadI64($l5 + 56);
$l16 = $t57;
__storeI64($l5 + 944, $l16);
__storeI64($l5 + 928, $l11);
__storeI64($l5 + 912, $l15);
__storeI64($l5 + 920, $l16);
do {
do {
$t58 = ($l11 > 0);
if ($t58) { break 1; }
$t59 = ($l11 !== -5764607523034234880);
if ($t59) { break 2; }
} while (false);
F73::run(($l5 + 912) & 0xFFFFFFFF);
} while (false);
do {
$t60 = ($l11 < 1);
if ($t60) { break 1; }
F64::run(($l5 + 936) & 0xFFFFFFFF);
} while (false);
F531::run(($l5 + 24) & 0xFFFFFFFF, $l10, $l7, $l8, 0, 1149189797);
$t61 = __loadI64($l5 + 24);
$l8 = $t61;
__storeI64($l5 + 888, $l8);
$t62 = __loadI64($l5 + 40);
$l11 = $t62;
__storeI64($l5 + 904, $l11);
$t63 = __loadI64($l5 + 32);
$l7 = $t63;
__storeI64($l5 + 896, $l7);
__storeI64($l5 + 880, $l11);
__storeI64($l5 + 864, $l8);
__storeI64($l5 + 872, $l7);
do {
do {
$t64 = ($l11 > 0);
if ($t64) { break 1; }
$t65 = ($l11 !== -5764607523034234880);
if ($t65) { break 2; }
} while (false);
F73::run(($l5 + 864) & 0xFFFFFFFF);
} while (false);
do {
$t66 = ($l11 < 1);
if ($t66) { break 1; }
F64::run(($l5 + 888) & 0xFFFFFFFF);
} while (false);
$t67 = __loadI32($l2 + 324);
$l6 = $t67;
$t68 = __loadF64($l2 + 96);
$l3 = $t68;
$t69 = __loadF64($l2 + 104);
$l14 = $t69;
$t70 = __loadI328U($l2 + 129);
$l10 = $t70;
$t71 = __loadI328U($l2 + 130);
$l4 = $t71;
$t72 = F1296::run($l1, $l6, ($l5 + 912) & 0xFFFFFFFF, $l3, $l14, $l10, $l4);
$l17 = $t72;
$t73 = F1296::run($l1, $l6, ($l5 + 864) & 0xFFFFFFFF, $l3, $l14, $l10, $l4);
$l3 = $t73;
__copy($__bloodpdfEngineM, ($l5 + 512) & 0xFFFFFFFF, $l2, 352);
F1130::run(($l5 + 512) & 0xFFFFFFFF);
$t74 = __loadI64($l5 + 928);
__storeI64($l5 + 152, $t74);
$t75 = __loadI64($l5 + 920);
__storeI64($l5 + 144, $t75);
$t76 = __loadI64($l5 + 912);
__storeI64($l5 + 136, $t76);
do {
do {
$t77 = __loadI328U($l5 + 512);
$l6 = $t77;
$t78 = ($l6 > 7);
if ($t78) { break 1; }
$t79 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 180;
if ($t79) { break 2; }
} while (false);
F1136::run(($l5 + 512) & 0xFFFFFFFF);
} while (false);
__storeI328($l5 + 512, 0);
$t80 = __loadI64($l5 + 129);
__storeI64($l5 + 513, $t80);
$t81 = __loadI64($l5 + 137);
__storeI64($l5 + 521, $t81);
$t82 = __loadI64($l5 + 145);
__storeI64($l5 + 529, $t82);
$t83 = __loadI64($l5 + 152);
__storeI64($l5 + 536, $t83);
__storeI64($l5 + 784, 0);
__storeF64($l5 + 704, $l17);
__copy($__bloodpdfEngineM, ($l5 + 160) & 0xFFFFFFFF, $l2, 352);
F1130::run(($l5 + 160) & 0xFFFFFFFF);
$t84 = __loadI64($l5 + 880);
__storeI64($l5 + 121, $t84);
$t85 = __loadI64($l5 + 872);
__storeI64($l5 + 113, $t85);
$t86 = __loadI64($l5 + 864);
__storeI64($l5 + 105, $t86);
do {
do {
$t87 = __loadI328U($l5 + 160);
$l2 = $t87;
$t88 = ($l2 > 7);
if ($t88) { break 1; }
$t89 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 180;
if ($t89) { break 2; }
} while (false);
F1136::run(($l5 + 160) & 0xFFFFFFFF);
} while (false);
__storeI328($l5 + 160, 0);
$t90 = __loadI64($l5 + 98);
__storeI64($l5 + 161, $t90);
$t91 = __loadI64($l5 + 106);
__storeI64($l5 + 169, $t91);
$t92 = __loadI64($l5 + 114);
__storeI64($l5 + 177, $t92);
$t93 = __loadI64($l5 + 121);
__storeI64($l5 + 184, $t93);
__storeI64($l5 + 424, 0);
__storeF64($l5 + 352, $l3);
__copy($__bloodpdfEngineM, $l9, ($l5 + 512) & 0xFFFFFFFF, 352);
__copy($__bloodpdfEngineM, ($l0 + 360) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF, 352);
$l6 = 1;
break 3;
} while (false);
F48::run(574594898, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(574594898, 174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 1008) & 0xFFFFFFFF;
}
}
