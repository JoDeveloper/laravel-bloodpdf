<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1747 {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 928) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
do {
$t0 = __loadI328U($l2 + 72);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI3216U($l2 + 48);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI64($l2 + 96);
$l7 = $t4;
$t5 = __loadI64($l2 + 88);
$l8 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t5;
$t6 = __ltu64($l8, 2);
if ($t6) { break 1; }
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l10 = ($l2 + 80) & 0xFFFFFFFF;
$l11 = 0;
F138::run(($l5 + 112) & 0xFFFFFFFF, 0, 0, 0, 8, __add64($l8, 1), 0, 1149189797);
$t7 = __loadI32($l5 + 112);
$l12 = $t7;
$t8 = __loadI64($l5 + 128);
$l13 = $t8;
$l14 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l11 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l11;
$t9 = ($l8 === $l15);
if ($t9) { break 2; }
$l11 = __add64($l15, 1);
$t10 = __loadI32($l10);
$l16 = (((($l7 < -6917529027641081856)) ? $l10 : $t10) + $l6) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t11 = __loadI328S($l16);
$t12 = (__s32($t11) < __s32(4294967232));
if ($t12) { continue 1; }
break;
}
do {
$t13 = __ltu64($l14, $l13);
if ($t13) { break 1; }
$t14 = ($l14 === -1);
if ($t14) { break 4; }
F68::run(($l5 + 96) & 0xFFFFFFFF, $l12, $l14, $l13, 8, 1149189797);
$t15 = __loadI32($l5 + 96);
$l12 = $t15;
$t16 = __loadI64($l5 + 104);
$l13 = $t16;
} while (false);
__storeI64((($l12 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
$l14 = __add64($l14, 1);
continue 2;
} while (false);
break;
}
do {
do {
do {
$t17 = __ltu64($l14, $l13);
if ($t17) { break 1; }
$t18 = ($l14 === -1);
if ($t18) { break 5; }
F68::run(($l5 + 80) & 0xFFFFFFFF, $l12, $l14, $l13, 8, 1149189797);
$t19 = __loadI64($l5 + 88);
$l11 = $t19;
$t20 = __loadI32($l5 + 80);
$l12 = $t20;
__storeI64((($l12 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l8);
$t21 = __ltu64($l14, 2);
if ($t21) { break 2; }
$l16 = (int)(($l11 === 0));
break 7;
} while (false);
__storeI64((($l12 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l8);
$t22 = __ltu64($l14, 2);
if ($t22) { break 2; }
$l16 = 0;
break 6;
} while (false);
$t23 = ($l11 === 0);
if ($t23) { break 4; }
} while (false);
F70::run($l12);
break 3;
} while (false);
F44::run(574594898, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(574594898, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
break 2;
} while (false);
$l17 = 0.0;
do {
$t24 = __loadI328U($l2 + 300);
$t25 = ($t24 !== 1);
if ($t25) { break 1; }
$t26 = __loadF64($l2 + 224);
$l17 = $t26;
} while (false);
$l11 = 0;
do {
$l3 = $l3 - $l17;
$t27 = (((int)(($l3 > (0.0)))) === 0);
if ($t27) { break 1; }
$l3 = $l3 + (0.001);
$l7 = $l14;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l15;
$t28 = !__ltu64($l11, $l7);
if ($t28) { break 2; }
do {
do {
do {
do {
$l15 = __add64((__sub64($l7, $l11)), 1);
$t29 = ($l15 === 0);
if ($t29) { break 1; }
$l15 = __add64((__shru64($l15, 1)), $l11);
$t30 = __ltu64($l14, $l15);
if ($t30) { break 2; }
$t31 = __loadI64((($l12 + (((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t31;
$t32 = __ltu64($l8, $l13);
if ($t32) { break 3; }
F308::run(($l5 + 8) & 0xFFFFFFFF, $l10, 0, $l13, 1, 1149189797);
$t33 = __loadI64($l5 + 24);
__storeI64($l5 + 920, $t33);
$t34 = __loadI64($l5 + 16);
__storeI64($l5 + 912, $t34);
$t35 = __loadI64($l5 + 8);
__storeI64($l5 + 904, $t35);
$t36 = __loadI32($l2 + 280);
$t37 = __loadF64($l2 + 24);
$t38 = __loadF64($l2 + 32);
$t39 = __loadI328U($l2 + 57);
$t40 = F1371::run($l1, $t36, ($l5 + 904) & 0xFFFFFFFF, $t37, $t38, $t39);
$t41 = ($t40 <= $l3);
if ($t41) { continue 5; }
$l7 = __add64($l15, -1);
$t42 = !__ltu64($l15, $l7);
if ($t42) { break 4; }
F38::run(574594898, 133);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(574594898, 93);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(574594898, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(574594898, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = $l11;
continue 1;
}
} while (false);
do {
$t43 = $l4 & 1;
if ($t43) { break 1; }
$t44 = ($l11 !== 0);
if ($t44) { break 1; }
$l6 = 0;
$t45 = $l16;
if ($t45) { break 2; }
F70::run($l12);
break 2;
} while (false);
do {
$l11 = (($l11 !== 0)) ? $l11 : 1;
$t46 = __ltu64($l11, $l14);
if ($t46) { break 1; }
$l6 = 0;
$t47 = $l16;
if ($t47) { break 2; }
F70::run($l12);
break 2;
} while (false);
$t48 = __loadI64((($l12 + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t48;
do {
$t49 = $l16;
if ($t49) { break 1; }
F70::run($l12);
} while (false);
do {
$t50 = __ltu64($l8, $l15);
if ($t50) { break 1; }
F308::run(($l5 + 56) & 0xFFFFFFFF, $l10, 0, $l15, 0, 1149189797);
$t51 = __loadI64($l5 + 56);
$l7 = $t51;
__storeI64($l5 + 880, $l7);
$t52 = __loadI64($l5 + 72);
$l11 = $t52;
__storeI64($l5 + 896, $l11);
$t53 = __loadI64($l5 + 64);
$l14 = $t53;
__storeI64($l5 + 888, $l14);
__storeI64($l5 + 872, $l11);
__storeI64($l5 + 856, $l7);
__storeI64($l5 + 864, $l14);
do {
do {
$t54 = ($l11 > 0);
if ($t54) { break 1; }
$t55 = ($l11 !== -5764607523034234880);
if ($t55) { break 2; }
} while (false);
F179::run(($l5 + 856) & 0xFFFFFFFF);
} while (false);
do {
$t56 = ($l11 < 1);
if ($t56) { break 1; }
F61::run(($l5 + 880) & 0xFFFFFFFF);
} while (false);
F308::run(($l5 + 32) & 0xFFFFFFFF, $l10, $l15, $l8, 0, 1149189797);
$t57 = __loadI64($l5 + 32);
$l15 = $t57;
__storeI64($l5 + 832, $l15);
$t58 = __loadI64($l5 + 48);
$l11 = $t58;
__storeI64($l5 + 848, $l11);
$t59 = __loadI64($l5 + 40);
$l8 = $t59;
__storeI64($l5 + 840, $l8);
__storeI64($l5 + 824, $l11);
__storeI64($l5 + 808, $l15);
__storeI64($l5 + 816, $l8);
do {
do {
$t60 = ($l11 > 0);
if ($t60) { break 1; }
$t61 = ($l11 !== -5764607523034234880);
if ($t61) { break 2; }
} while (false);
F179::run(($l5 + 808) & 0xFFFFFFFF);
} while (false);
do {
$t62 = ($l11 < 1);
if ($t62) { break 1; }
F61::run(($l5 + 832) & 0xFFFFFFFF);
} while (false);
$t63 = __loadI32($l2 + 280);
$l6 = $t63;
$t64 = __loadF64($l2 + 24);
$l3 = $t64;
$t65 = __loadF64($l2 + 32);
$l17 = $t65;
$t66 = __loadI328U($l2 + 57);
$l10 = $t66;
$t67 = F1371::run($l1, $l6, ($l5 + 856) & 0xFFFFFFFF, $l3, $l17, $l10);
$l18 = $t67;
$t68 = F1371::run($l1, $l6, ($l5 + 808) & 0xFFFFFFFF, $l3, $l17, $l10);
$l3 = $t68;
__copy($__bloodpdfEngineM, ($l5 + 504) & 0xFFFFFFFF, $l2, 304);
F1533::run(($l5 + 504) & 0xFFFFFFFF);
$t69 = __loadI64($l5 + 872);
__storeI64($l5 + 192, $t69);
$t70 = __loadI64($l5 + 864);
__storeI64($l5 + 184, $t70);
$t71 = __loadI64($l5 + 856);
__storeI64($l5 + 176, $t71);
do {
do {
$t72 = __loadI328U($l5 + 576);
$l6 = $t72;
$t73 = ($l6 > 7);
if ($t73) { break 1; }
$t74 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 180;
if ($t74) { break 2; }
} while (false);
F1534::run(($l5 + 576) & 0xFFFFFFFF);
} while (false);
__storeI328($l5 + 576, 0);
$t75 = __loadI64($l5 + 169);
__storeI64($l5 + 577, $t75);
$t76 = __loadI64($l5 + 177);
__storeI64($l5 + 585, $t76);
$t77 = __loadI64($l5 + 185);
__storeI64($l5 + 593, $t77);
$t78 = __loadI64($l5 + 192);
__storeI64($l5 + 600, $t78);
__storeI64($l5 + 736, 0);
__storeF64($l5 + 656, $l18);
__copy($__bloodpdfEngineM, ($l5 + 200) & 0xFFFFFFFF, $l2, 304);
F1533::run(($l5 + 200) & 0xFFFFFFFF);
$t79 = __loadI64($l5 + 824);
__storeI64($l5 + 161, $t79);
$t80 = __loadI64($l5 + 816);
__storeI64($l5 + 153, $t80);
$t81 = __loadI64($l5 + 808);
__storeI64($l5 + 145, $t81);
do {
do {
$t82 = __loadI328U($l5 + 272);
$l2 = $t82;
$t83 = ($l2 > 7);
if ($t83) { break 1; }
$t84 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 180;
if ($t84) { break 2; }
} while (false);
F1534::run(($l5 + 272) & 0xFFFFFFFF);
} while (false);
__storeI328($l5 + 272, 0);
$t85 = __loadI64($l5 + 138);
__storeI64($l5 + 273, $t85);
$t86 = __loadI64($l5 + 146);
__storeI64($l5 + 281, $t86);
$t87 = __loadI64($l5 + 154);
__storeI64($l5 + 289, $t87);
$t88 = __loadI64($l5 + 161);
__storeI64($l5 + 296, $t88);
__storeI64($l5 + 424, 0);
__storeF64($l5 + 352, $l3);
__copy($__bloodpdfEngineM, $l9, ($l5 + 504) & 0xFFFFFFFF, 304);
__copy($__bloodpdfEngineM, ($l0 + 312) & 0xFFFFFFFF, ($l5 + 200) & 0xFFFFFFFF, 304);
$l6 = 1;
break 2;
} while (false);
F41::run(574594898, 171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 928) & 0xFFFFFFFF;
}
}
