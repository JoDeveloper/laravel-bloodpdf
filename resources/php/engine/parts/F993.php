<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F993 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l17 = 0;
$l7 = ($__bloodpdfEngineG0 - 784) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 384, 0);
__storeI64($l7 + 376, 0);
__storeI64($l7 + 368, 0);
__storeI64($l7 + 344, 0);
__storeI64($l7 + 352, 0);
__storeI64($l7 + 360, 0);
__storeI64($l7 + 320, 0);
__storeI64($l7 + 328, 0);
__storeI64($l7 + 336, 0);
do {
do {
do {
$t0 = ($l6 > 127);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 8);
$l8 = $t1;
$t2 = (((int)(($l8 === 0))) === 0);
if ($t2) { break 2; }
} while (false);
$t3 = __loadI32($l1);
$t4 = __loadI64($l1 + 8);
$t5 = __loadI64($l1 + 16);
F142::run($t3, $t4, $t5);
break 2;
} while (false);
do {
$t6 = __loadI32($l1);
$t7 = F1256::run($t6, $l8, $l2, $l4, $l5, 0);
$t8 = $t7 & 1;
if ($t8) { break 1; }
F1257::run($l0, $l1, $l6);
break 2;
} while (false);
__storeI64($l7 + 752, 0);
__storeI64($l7 + 744, 0);
__storeI64($l7 + 736, 0);
__storeI64($l7 + 712, 0);
__storeI64($l7 + 720, 0);
__storeI64($l7 + 728, 0);
__storeI64($l7 + 688, 0);
__storeI64($l7 + 696, 0);
__storeI64($l7 + 704, 0);
__storeI64($l7 + 664, 0);
__storeI64($l7 + 672, 0);
__storeI64($l7 + 680, 0);
__storeI64($l7 + 640, 0);
__storeI64($l7 + 648, 0);
__storeI64($l7 + 656, 0);
F1248::run(($l7 + 616) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, ($l7 + 736) & 0xFFFFFFFF, ($l7 + 712) & 0xFFFFFFFF, ($l7 + 688) & 0xFFFFFFFF, ($l7 + 664) & 0xFFFFFFFF, ($l7 + 640) & 0xFFFFFFFF, 0);
do {
$t9 = __loadI64($l7 + 752);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI6432U($l7 + 736);
F70::run($t11);
} while (false);
__storeI64($l7 + 608, 0);
__storeI64($l7 + 600, 0);
__storeI64($l7 + 592, 0);
do {
do {
do {
$t12 = __loadI64($l7 + 696);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
$t14 = __loadI64($l7 + 720);
$l9 = (int)(($t14 === 0));
$l1 = 1;
break 2;
} while (false);
__storeI64($l7 + 584, 0);
__storeI64($l7 + 576, 0);
__storeI64($l7 + 568, 0);
$t15 = __loadI64($l7 + 632);
__storeI64($l7 + 128, $t15);
$t16 = __loadI64($l7 + 624);
__storeI64($l7 + 120, $t16);
$t17 = __loadI64($l7 + 616);
__storeI64($l7 + 112, $t17);
F1246::run(($l7 + 616) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, ($l7 + 568) & 0xFFFFFFFF, ($l7 + 592) & 0xFFFFFFFF, 0);
do {
$t18 = __loadI64($l7 + 584);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$t20 = __loadI6432U($l7 + 568);
F70::run($t20);
} while (false);
$t21 = __loadI64($l7 + 720);
$l9 = (int)(($t21 === 0));
$l10 = 1;
$t22 = __loadI64($l7 + 696);
$t23 = ($t22 !== 0);
if ($t23) { break 2; }
$t24 = __loadI64($l7 + 600);
$l1 = (int)(($t24 === 0));
} while (false);
$l10 = 1;
$t25 = ($l1 === 0);
if ($t25) { break 1; }
$t26 = __loadI64($l7 + 672);
$t27 = ($t26 !== 0);
if ($t27) { break 1; }
$t28 = __loadI64($l7 + 648);
$l10 = (int)(($t28 !== 0));
} while (false);
$t29 = __loadI64($l7 + 656);
__storeI64($l7 + 128, $t29);
$t30 = __loadI64($l7 + 648);
__storeI64($l7 + 120, $t30);
$t31 = __loadI64($l7 + 640);
__storeI64($l7 + 112, $t31);
F1258::run($l0, ($l7 + 112) & 0xFFFFFFFF, $l6);
do {
do {
do {
do {
$t32 = __loadI64($l7 + 672);
$l11 = $t32;
$t33 = ($l11 === 0);
if ($t33) { break 1; }
F138::run(($l7 + 88) & 0xFFFFFFFF, 0, 0, 0, 184, $l11, 0, 2317311703);
$l1 = 8;
$t34 = __loadI64($l7 + 680);
$l8 = $t34;
$t35 = __loadI64($l7 + 672);
$l12 = $t35;
$t36 = __loadI32($l7 + 88);
$l3 = $t36;
$t37 = __loadI64($l7 + 104);
$l13 = $t37;
$t38 = __loadI32($l7 + 664);
$l14 = $t38;
$l4 = $l14;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l12 === $l5);
if ($t39) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 392) & 0xFFFFFFFF, $l4, 176);
do {
$t40 = ($l8 !== 0);
if ($t40) { break 1; }
F1249::run(($l7 + 392) & 0xFFFFFFFF);
} while (false);
do {
$t41 = __ltu64($l5, $l13);
if ($t41) { break 1; }
F68::run(($l7 + 72) & 0xFFFFFFFF, $l3, $l5, $l13, 184, 2317311703);
$t42 = __loadI32($l7 + 72);
$l3 = $t42;
$t43 = __loadI64($l7 + 80);
$l13 = $t43;
} while (false);
$l2 = ($l3 + $l1) & 0xFFFFFFFF;
__storeI328((($l2 + 4294967288) & 0xFFFFFFFF), 1);
__copy($__bloodpdfEngineM, $l2, ($l7 + 392) & 0xFFFFFFFF, 176);
$l5 = __add64($l5, 1);
$l4 = ($l4 + 176) & 0xFFFFFFFF;
$l1 = ($l1 + 184) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t44 = __loadI64(0 + 437080);
$l5 = $t44;
$l15 = $l5 & 4294967295;
__storeI64(0 + 437080, ((($l15 === 4294967295)) ? 4294967295 : (__add64($l15, 1))) | ($l5 & -4294967296));
F1251::run($l14, ($l14) ? ((($l8 === 0)) ? $l12 : 0) : $l12, $l8);
__storeI6432(0 + 437080, $l5);
$l5 = __add64($l11, -1);
$l4 = ((__mul32((($l11 & 0xFFFFFFFF)), 184)) + 4294967112) & 0xFFFFFFFF;
$l16 = ($l7 + 218) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = ($l5 === -1);
if ($t45) { break 3; }
$t46 = !__ltu64($l5, $l12);
if ($t46) { break 4; }
do {
$t47 = ($l13 !== 0);
if ($t47) { break 1; }
__storeI64($l7 + 760, 0);
__storeI64($l7 + 776, 0);
__storeI64($l7 + 768, $l12);
__storeI32($l7 + 760, $l3);
F1259::run(($l7 + 760) & 0xFFFFFFFF, $l12, $l12, 2317311703);
$t48 = __loadI64($l7 + 776);
$l13 = $t48;
$t49 = __loadI64($l7 + 768);
$l12 = $t49;
$t50 = __loadI32($l7 + 760);
$l3 = $t50;
} while (false);
$l1 = ($l3 + $l4) & 0xFFFFFFFF;
$t51 = __loadI328U($l1);
$l14 = $t51;
__copy($__bloodpdfEngineM, ($l7 + 211) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, 109);
$t52 = __loadI328U((($l1 + 111) & 0xFFFFFFFF));
$l17 = $t52;
$t53 = __loadI328U((($l1 + 110) & 0xFFFFFFFF));
$l2 = $t53;
$t54 = __loadI64((($l1 + 128) & 0xFFFFFFFF));
__storeI64($l7 + 200, $t54);
$t55 = __loadI64((($l1 + 120) & 0xFFFFFFFF));
__storeI64($l7 + 192, $t55);
$t56 = __loadI64((($l1 + 112) & 0xFFFFFFFF));
__storeI64($l7 + 184, $t56);
$t57 = __loadI64((($l1 + 152) & 0xFFFFFFFF));
__storeI64($l7 + 176, $t57);
$t58 = __loadI64((($l1 + 144) & 0xFFFFFFFF));
__storeI64($l7 + 168, $t58);
$t59 = __loadI64((($l1 + 136) & 0xFFFFFFFF));
__storeI64($l7 + 160, $t59);
$t60 = __loadI64((($l1 + 176) & 0xFFFFFFFF));
__storeI64($l7 + 152, $t60);
$t61 = __loadI64((($l1 + 160) & 0xFFFFFFFF));
__storeI64($l7 + 136, $t61);
$t62 = __loadI64((($l1 + 168) & 0xFFFFFFFF));
__storeI64($l7 + 144, $t62);
__storeI328($l1, 0);
do {
$t63 = ($l14 === 0);
if ($t63) { break 1; }
$t64 = __loadI64($l7 + 200);
__storeI64($l7 + 384, $t64);
$t65 = __loadI64($l7 + 192);
__storeI64($l7 + 376, $t65);
$t66 = __loadI64($l7 + 184);
__storeI64($l7 + 368, $t66);
$t67 = __loadI64($l7 + 160);
__storeI64($l7 + 344, $t67);
$t68 = __loadI64($l7 + 168);
__storeI64($l7 + 352, $t68);
$t69 = __loadI64($l7 + 176);
__storeI64($l7 + 360, $t69);
$t70 = __loadI64($l7 + 136);
__storeI64($l7 + 320, $t70);
$t71 = __loadI64($l7 + 144);
__storeI64($l7 + 328, $t71);
$t72 = __loadI64($l7 + 152);
__storeI64($l7 + 336, $t72);
$t73 = __loadI64($l0 + 16);
$l11 = $t73;
$t74 = __loadI32($l0);
$l1 = $t74;
$t75 = __loadI64($l0 + 8);
$l8 = $t75;
do {
$t76 = (($l2 & 255) !== 11);
if ($t76) { break 1; }
do {
$t77 = __ltu64($l8, $l11);
if ($t77) { break 1; }
F180::run(($l7 + 56) & 0xFFFFFFFF, $l1, $l8, $l11, 224, 2317311703);
$t78 = __loadI32($l7 + 56);
$l1 = $t78;
$t79 = __loadI64($l7 + 64);
$l11 = $t79;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l1);
} while (false);
__storeI328((($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 224))) & 0xFFFFFFFF), 1);
$l8 = __add64($l8, 1);
} while (false);
do {
$t80 = __ltu64($l8, $l11);
if ($t80) { break 1; }
F180::run(($l7 + 40) & 0xFFFFFFFF, $l1, $l8, $l11, 224, 2317311703);
$t81 = __loadI32($l7 + 40);
$l1 = $t81;
$t82 = __loadI64($l7 + 48);
$l11 = $t82;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 224))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l1 + 8) & 0xFFFFFFFF, $l16, 102);
__storeI328($l1 + 111, $l17);
__storeI328($l1 + 110, $l2);
$t83 = __loadI64($l7 + 384);
__storeI64($l1 + 136, $t83);
$t84 = __loadI64($l7 + 376);
__storeI64($l1 + 128, $t84);
$t85 = __loadI64($l7 + 368);
__storeI64($l1 + 120, $t85);
__storeI64($l7 + 384, 0);
__storeI64($l7 + 376, 0);
__storeI64($l7 + 368, 0);
$t86 = __loadI64($l7 + 360);
__storeI64($l1 + 160, $t86);
$t87 = __loadI64($l7 + 352);
__storeI64($l1 + 152, $t87);
$t88 = __loadI64($l7 + 344);
__storeI64($l1 + 144, $t88);
__storeI64($l7 + 352, 0);
__storeI64($l7 + 344, 0);
__storeI64($l7 + 360, 0);
$t89 = __loadI64($l7 + 336);
__storeI64($l1 + 184, $t89);
$t90 = __loadI64($l7 + 328);
__storeI64($l1 + 176, $t90);
$t91 = __loadI64($l7 + 320);
__storeI64($l1 + 168, $t91);
__storeI64($l7 + 328, 0);
__storeI64($l7 + 320, 0);
__storeI64($l7 + 336, 0);
__storeI328($l1 + 192, 0);
__storeI32($l1 + 112, $l6);
__storeI328($l1, 0);
__storeI64($l0 + 8, __add64($l8, 1));
} while (false);
$l5 = __add64($l5, -1);
$l4 = ($l4 + 4294967112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t92 = __loadI32($l7 + 664);
$t93 = __loadI64($l7 + 680);
F1251::run($t92, 0, $t93);
break 3;
} while (false);
F1260::run($l3, $l12, $l13);
break 2;
} while (false);
F41::run(1158655851, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t94 = __loadI64($l7 + 600);
$t95 = ($t94 === 0);
if ($t95) { break 1; }
F1261::run($l0, ($l7 + 592) & 0xFFFFFFFF, $l6);
break 2;
} while (false);
$t96 = __loadI32($l7 + 592);
$t97 = __loadI64($l7 + 608);
F1251::run($t96, 0, $t97);
} while (false);
do {
do {
$t98 = __loadI64($l7 + 696);
$t99 = ($t98 === 0);
if ($t99) { break 1; }
$t100 = __loadI64($l7 + 704);
__storeI64($l7 + 128, $t100);
$t101 = __loadI64($l7 + 696);
__storeI64($l7 + 120, $t101);
$t102 = __loadI64($l7 + 688);
__storeI64($l7 + 112, $t102);
F1261::run($l0, ($l7 + 112) & 0xFFFFFFFF, $l6);
break 2;
} while (false);
$t103 = __loadI32($l7 + 688);
$t104 = __loadI64($l7 + 704);
F1251::run($t103, 0, $t104);
} while (false);
do {
$t105 = ($l10 === 0);
if ($t105) { break 1; }
$t106 = __loadI32($l0);
$l1 = $t106;
do {
$t107 = __loadI64($l0 + 8);
$l5 = $t107;
$t108 = __loadI64($l0 + 16);
$l8 = $t108;
$t109 = __ltu64($l5, $l8);
if ($t109) { break 1; }
F180::run(($l7 + 24) & 0xFFFFFFFF, $l1, $l5, $l8, 224, 2317311703);
$t110 = __loadI32($l7 + 24);
$l1 = $t110;
$t111 = __loadI64($l7 + 32);
$l8 = $t111;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l1);
} while (false);
__storeI64($l0 + 8, __add64($l5, 1));
__storeI328((($l1 + (__mul32((($l5 & 0xFFFFFFFF)), 224))) & 0xFFFFFFFF), 1);
} while (false);
F1257::run($l0, ($l7 + 616) & 0xFFFFFFFF, $l6);
do {
$t112 = $l9;
if ($t112) { break 1; }
$t113 = __loadI32($l0);
$l1 = $t113;
do {
$t114 = __loadI64($l0 + 8);
$l5 = $t114;
$t115 = __loadI64($l0 + 16);
$l8 = $t115;
$t116 = __ltu64($l5, $l8);
if ($t116) { break 1; }
F180::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l5, $l8, 224, 2317311703);
$t117 = __loadI32($l7 + 8);
$l1 = $t117;
$t118 = __loadI64($l7 + 16);
$l8 = $t118;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l1);
} while (false);
__storeI64($l0 + 8, __add64($l5, 1));
__storeI328((($l1 + (__mul32((($l5 & 0xFFFFFFFF)), 224))) & 0xFFFFFFFF), 1);
$t119 = __loadI64($l7 + 728);
__storeI64($l7 + 128, $t119);
$t120 = __loadI64($l7 + 720);
__storeI64($l7 + 120, $t120);
$t121 = __loadI64($l7 + 712);
__storeI64($l7 + 112, $t121);
F1258::run($l0, ($l7 + 112) & 0xFFFFFFFF, $l6);
break 2;
} while (false);
$t122 = __loadI32($l7 + 712);
$t123 = __loadI64($l7 + 720);
$t124 = __loadI64($l7 + 728);
F1262::run($t122, $t123, $t124);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 784) & 0xFFFFFFFF;
}
}
