<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2203 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
F189::run($l0, 1234504);
$t1 = __loadF64($l1 + 8);
$l9 = $t1;
$t2 = __loadF64($l1);
$l10 = $t2;
F189::run($l0, 1246632);
F210::run(($l8 + 312) & 0xFFFFFFFF, $l10);
$t3 = __loadI64($l8 + 328);
$l11 = $t3;
__storeI64($l8 + 864, $l11);
$t4 = __loadI64($l8 + 320);
__storeI64($l8 + 856, $t4);
$t5 = __loadI64($l8 + 312);
__storeI64($l8 + 848, $t5);
F189::run($l0, ($l8 + 848) & 0xFFFFFFFF);
do {
$t6 = ($l11 < 1);
if ($t6) { break 1; }
F64::run(($l8 + 848) & 0xFFFFFFFF);
} while (false);
F228::run($l0, 32);
F210::run(($l8 + 288) & 0xFFFFFFFF, $l9);
$t7 = __loadI64($l8 + 304);
$l11 = $t7;
__storeI64($l8 + 840, $l11);
$t8 = __loadI64($l8 + 296);
__storeI64($l8 + 832, $t8);
$t9 = __loadI64($l8 + 288);
__storeI64($l8 + 824, $t9);
F189::run($l0, ($l8 + 824) & 0xFFFFFFFF);
do {
$t10 = ($l11 < 1);
if ($t10) { break 1; }
F64::run(($l8 + 824) & 0xFFFFFFFF);
} while (false);
$l12 = (int)(($l7 > (0.0)));
$l13 = $l12 & ((int)(__ltu64(2, $l2)));
$l14 = __sub64(0, $l2);
$l10 = $l7 * (0.5);
$l15 = $l3 & $l12;
$l12 = (($l8 + 896) & 0xFFFFFFFF) | 4;
$l16 = $l3 & 1;
$l17 = $l1;
$l11 = 2;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l18 = __add64($l11, -1);
$t11 = __ltu64($l18, $l2);
if ($t11) { break 1; }
$t12 = ((((int)(((__add64($l14, $l11)) === 1))) & $l15) === 0);
if ($t12) { break 3; }
} while (false);
$l19 = ($l1 + (((((__remu64($l18, $l2)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t13 = __loadF64($l19 + 8);
$l7 = $t13;
$t14 = __loadF64($l19);
$l9 = $t14;
do {
do {
$t15 = $l13;
if ($t15) { break 1; }
F189::run($l0, 1245888);
break 2;
} while (false);
$t16 = !__ltu64((__add64($l11, -2)), $l2);
if ($t16) { break 4; }
$t17 = __loadF64((($l17 + 8) & 0xFFFFFFFF));
$l20 = $t17;
$t18 = __loadF64($l17);
$l21 = $t18;
do {
do {
$t19 = $l16;
if ($t19) { break 1; }
$l19 = 0;
$t20 = ($l11 === 2);
if ($t20) { break 2; }
} while (false);
$l19 = ((__remu64((__add64((__add64($l2, $l11)), -3)), $l2)) & 0xFFFFFFFF);
} while (false);
$l19 = ($l1 + (($l19 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t21 = __loadF64($l19 + 8);
$l22 = $t21;
$t22 = __loadF64($l19);
$l23 = $t22;
do {
do {
$t23 = $l16;
if ($t23) { break 1; }
$l24 = $l18;
$t24 = ($l2 === $l11);
if ($t24) { break 2; }
} while (false);
$l24 = __remu64($l11, $l2);
} while (false);
__storeI64($l8 + 936, 0);
__storeI64($l8 + 928, 2);
__storeI32($l8 + 924, 0);
__storeI32($l8 + 920, 1065477);
$l19 = ($l1 + (((($l24 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t25 = __loadF64($l19 + 8);
$l25 = $t25;
$t26 = __loadF64($l19);
$l26 = $t26;
F210::run(($l8 + 120) & 0xFFFFFFFF, $l21 + ($l10 * ($l9 - $l23)));
$t27 = __loadI64($l8 + 136);
__storeI64($l8 + 816, $t27);
$t28 = __loadI64($l8 + 128);
__storeI64($l8 + 808, $t28);
$t29 = __loadI64($l8 + 120);
__storeI64($l8 + 800, $t29);
F193::run(($l8 + 800) & 0xFFFFFFFF, ($l8 + 920) & 0xFFFFFFFF);
do {
$t30 = __loadI64($l8 + 816);
$t31 = ($t30 < 1);
if ($t31) { break 1; }
F64::run(($l8 + 800) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 920) & 0xFFFFFFFF, 1093900, 1, 2570252327);
F210::run(($l8 + 96) & 0xFFFFFFFF, $l20 + ($l10 * ($l7 - $l22)));
$t32 = __loadI64($l8 + 112);
__storeI64($l8 + 792, $t32);
$t33 = __loadI64($l8 + 104);
__storeI64($l8 + 784, $t33);
$t34 = __loadI64($l8 + 96);
__storeI64($l8 + 776, $t34);
F193::run(($l8 + 776) & 0xFFFFFFFF, ($l8 + 920) & 0xFFFFFFFF);
do {
$t35 = __loadI64($l8 + 792);
$t36 = ($t35 < 1);
if ($t36) { break 1; }
F64::run(($l8 + 776) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 920) & 0xFFFFFFFF, 1093900, 1, 2570252327);
F210::run(($l8 + 72) & 0xFFFFFFFF, $l9 - ($l10 * ($l26 - $l21)));
$t37 = __loadI64($l8 + 88);
__storeI64($l8 + 768, $t37);
$t38 = __loadI64($l8 + 80);
__storeI64($l8 + 760, $t38);
$t39 = __loadI64($l8 + 72);
__storeI64($l8 + 752, $t39);
F193::run(($l8 + 752) & 0xFFFFFFFF, ($l8 + 920) & 0xFFFFFFFF);
do {
$t40 = __loadI64($l8 + 768);
$t41 = ($t40 < 1);
if ($t41) { break 1; }
F64::run(($l8 + 752) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 920) & 0xFFFFFFFF, 1093900, 1, 2570252327);
F210::run(($l8 + 48) & 0xFFFFFFFF, $l7 - ($l10 * ($l25 - $l20)));
$t42 = __loadI64($l8 + 64);
__storeI64($l8 + 744, $t42);
$t43 = __loadI64($l8 + 56);
__storeI64($l8 + 736, $t43);
$t44 = __loadI64($l8 + 48);
__storeI64($l8 + 728, $t44);
F193::run(($l8 + 728) & 0xFFFFFFFF, ($l8 + 920) & 0xFFFFFFFF);
do {
$t45 = __loadI64($l8 + 744);
$t46 = ($t45 < 1);
if ($t46) { break 1; }
F64::run(($l8 + 728) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 920) & 0xFFFFFFFF, 1093900, 1, 2570252327);
F189::run($l0, ($l8 + 920) & 0xFFFFFFFF);
$t47 = __loadI64($l8 + 936);
$t48 = ($t47 < 1);
if ($t48) { break 1; }
F64::run(($l8 + 920) & 0xFFFFFFFF);
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI32($l12 + 16, 0);
__storeI32($l8 + 896, 1097345);
F210::run(($l8 + 24) & 0xFFFFFFFF, $l9);
$t49 = __loadI64($l8 + 40);
__storeI64($l8 + 720, $t49);
$t50 = __loadI64($l8 + 32);
__storeI64($l8 + 712, $t50);
$t51 = __loadI64($l8 + 24);
__storeI64($l8 + 704, $t51);
F193::run(($l8 + 704) & 0xFFFFFFFF, ($l8 + 896) & 0xFFFFFFFF);
do {
$t52 = __loadI64($l8 + 720);
$t53 = ($t52 < 1);
if ($t53) { break 1; }
F64::run(($l8 + 704) & 0xFFFFFFFF);
} while (false);
F188::run(($l8 + 896) & 0xFFFFFFFF, 1093900, 1, 2570252327);
F210::run($l8, $l7);
$t54 = __loadI64($l8 + 16);
__storeI64($l8 + 696, $t54);
$t55 = __loadI64($l8 + 8);
__storeI64($l8 + 688, $t55);
$t56 = __loadI64($l8);
__storeI64($l8 + 680, $t56);
F193::run(($l8 + 680) & 0xFFFFFFFF, ($l8 + 896) & 0xFFFFFFFF);
do {
$t57 = __loadI64($l8 + 696);
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F64::run(($l8 + 680) & 0xFFFFFFFF);
} while (false);
F189::run($l0, ($l8 + 896) & 0xFFFFFFFF);
do {
$t59 = __loadI64($l8 + 912);
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F64::run(($l8 + 896) & 0xFFFFFFFF);
} while (false);
$t61 = ($l18 === -1);
if ($t61) { break 4; }
$l17 = ($l17 + 16) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
do {
$t62 = (($l3 & 1) === 0);
if ($t62) { break 1; }
F189::run($l0, 1233592);
} while (false);
do {
$t63 = __loadI328U($l6);
$t64 = $t63;
if ($t64) { break 1; }
$l11 = 0;
$l2 = 4;
$l12 = 0;
$l17 = 1058055;
break 5;
} while (false);
F184::run(($l8 + 624) & 0xFFFFFFFF, $l6, 1245240);
F249::run(($l8 + 264) & 0xFFFFFFFF, ($l8 + 624) & 0xFFFFFFFF, $l5);
$t65 = __loadI64($l8 + 280);
$l11 = $t65;
$t66 = __loadI64($l8 + 272);
$l2 = $t66;
$t67 = __loadI32($l8 + 268);
$l12 = $t67;
$t68 = __loadI32($l8 + 264);
$l17 = $t68;
$t69 = __loadI328U($l8 + 624);
$t70 = ($t69 > 1);
if ($t70) { break 3; }
break 4;
} while (false);
F48::run(1285126163, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1285126163, 193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F180::run(($l8 + 624) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 888, $l11);
__storeI64($l8 + 880, $l2);
__storeI32($l8 + 876, $l12);
__storeI32($l8 + 872, $l17);
F184::run(($l8 + 568) & 0xFFFFFFFF, $l6, 1233952);
$t71 = F197::run(($l8 + 568) & 0xFFFFFFFF, 0.22);
$l7 = $t71;
do {
$t72 = __loadI328U($l8 + 568);
$t73 = ($t72 < 2);
if ($t73) { break 1; }
F180::run(($l8 + 568) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1232192);
F192::run(($l8 + 240) & 0xFFFFFFFF, ($l8 + 872) & 0xFFFFFFFF);
$t74 = __loadI64($l8 + 256);
$l2 = $t74;
__storeI64($l8 + 560, $l2);
$t75 = __loadI64($l8 + 248);
__storeI64($l8 + 552, $t75);
$t76 = __loadI64($l8 + 240);
__storeI64($l8 + 544, $t76);
do {
$t77 = ($l11 < 1);
if ($t77) { break 1; }
F64::run(($l8 + 872) & 0xFFFFFFFF);
} while (false);
F189::run($l0, ($l8 + 544) & 0xFFFFFFFF);
do {
$t78 = ($l2 < 1);
if ($t78) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1232240);
F210::run(($l8 + 216) & 0xFFFFFFFF, $l7);
$t79 = __loadI64($l8 + 232);
$l11 = $t79;
__storeI64($l8 + 536, $l11);
$t80 = __loadI64($l8 + 224);
__storeI64($l8 + 528, $t80);
$t81 = __loadI64($l8 + 216);
__storeI64($l8 + 520, $t81);
F189::run($l0, ($l8 + 520) & 0xFFFFFFFF);
do {
$t82 = ($l11 < 1);
if ($t82) { break 1; }
F64::run(($l8 + 520) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1231856);
F184::run(($l8 + 464) & 0xFFFFFFFF, $l4, 1245240);
F249::run(($l8 + 192) & 0xFFFFFFFF, ($l8 + 464) & 0xFFFFFFFF, $l5);
$t83 = __loadI64($l8 + 208);
$l11 = $t83;
__storeI64($l8 + 456, $l11);
$t84 = __loadI64($l8 + 200);
__storeI64($l8 + 448, $t84);
$t85 = __loadI64($l8 + 192);
__storeI64($l8 + 440, $t85);
do {
$t86 = __loadI328U($l8 + 464);
$t87 = ($t86 < 2);
if ($t87) { break 1; }
F180::run(($l8 + 464) & 0xFFFFFFFF);
} while (false);
F192::run(($l8 + 168) & 0xFFFFFFFF, ($l8 + 440) & 0xFFFFFFFF);
$t88 = __loadI64($l8 + 184);
$l2 = $t88;
__storeI64($l8 + 432, $l2);
$t89 = __loadI64($l8 + 176);
__storeI64($l8 + 424, $t89);
$t90 = __loadI64($l8 + 168);
__storeI64($l8 + 416, $t90);
do {
$t91 = ($l11 < 1);
if ($t91) { break 1; }
F64::run(($l8 + 440) & 0xFFFFFFFF);
} while (false);
F189::run($l0, ($l8 + 416) & 0xFFFFFFFF);
do {
$t92 = ($l2 < 1);
if ($t92) { break 1; }
F64::run(($l8 + 416) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1232120);
F184::run(($l8 + 360) & 0xFFFFFFFF, $l4, 1246968);
$t93 = F197::run(($l8 + 360) & 0xFFFFFFFF, 2.0);
$l7 = $t93;
do {
$t94 = __loadI328U($l8 + 360);
$t95 = ($t94 < 2);
if ($t95) { break 1; }
F180::run(($l8 + 360) & 0xFFFFFFFF);
} while (false);
F210::run(($l8 + 144) & 0xFFFFFFFF, $l7);
$t96 = __loadI64($l8 + 160);
$l11 = $t96;
__storeI64($l8 + 352, $l11);
$t97 = __loadI64($l8 + 152);
__storeI64($l8 + 344, $t97);
$t98 = __loadI64($l8 + 144);
__storeI64($l8 + 336, $t98);
F189::run($l0, ($l8 + 336) & 0xFFFFFFFF);
do {
$t99 = ($l11 < 1);
if ($t99) { break 1; }
F64::run(($l8 + 336) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1235224);
F483::run($l0, $l4);
F189::run($l0, 1231928);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 944) & 0xFFFFFFFF;
}
}
