<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F491 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l4 = ($__bloodpdfEngineG0 - 832) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__fill($__bloodpdfEngineM, ($l4 + 560) & 0xFFFFFFFF, 0, 128);
do {
$t0 = __loadI32($l1);
$l5 = $t0;
$t1 = __loadI64($l1 + 8);
$l6 = $t1;
$t2 = F413::run((($l6 === 0)) ? 437376 : $l5, $l6);
$l7 = ($t2 + 1) & 0xFFFFFFFF;
$t3 = ($l7 === 0);
if ($t3) { break 1; }
$l8 = ($l4 + 392) & 0xFFFFFFFF;
$l9 = ($l4 + 384) & 0xFFFFFFFF;
$t4 = __loadI64($l1 + 16);
$l10 = $t4;
$t5 = __loadI64($l3 + 16);
$l11 = $t5;
$t6 = __loadI64($l3 + 8);
$l12 = $t6;
$l13 = ($l4 + 41) & 0xFFFFFFFF;
$t7 = __loadI64($l0 + 32);
$l14 = $t7;
$l15 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l15 === $l14);
if ($t8) { break 5; }
$t9 = __loadI64($l0 + 32);
$t10 = !__ltu64($l15, $t9);
if ($t10) { break 4; }
$l16 = __add64($l15, 1);
$t11 = __loadI32($l0 + 24);
$l17 = __mul32((($l15 & 0xFFFFFFFF)), 920);
$t12 = __loadI64((($t11 + $l17) & 0xFFFFFFFF) + 648);
$l18 = $t12;
$l19 = 0;
$l20 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t13 = ($l19 !== $l18);
if ($t13) { break 1; }
$l15 = $l16;
continue 3;
} while (false);
$t14 = __loadI64($l0 + 32);
$l21 = $t14;
$t15 = !__ltu64($l15, $l21);
if ($t15) { break 4; }
$t16 = __loadI32($l0 + 24);
$l22 = $t16;
$t17 = __loadI64((($l22 + $l17) & 0xFFFFFFFF) + 648);
$l23 = $t17;
$t18 = !__ltu64($l19, $l23);
if ($t18) { break 3; }
do {
$t19 = __loadI64($l0 + 40);
$t20 = ($t19 !== 0);
if ($t20) { break 1; }
__storeI64($l4 + 808, 0);
__storeI64($l4 + 824, 0);
__storeI64($l4 + 816, $l21);
__storeI32($l4 + 808, $l22);
F846::run(($l4 + 808) & 0xFFFFFFFF, $l21, $l21);
$t21 = __loadI32($l4 + 808);
$l22 = $t21;
__storeI32($l0 + 24, $l22);
$t22 = __loadI64($l4 + 816);
__storeI64($l0 + 32, $t22);
$t23 = __loadI64($l4 + 824);
__storeI64($l0 + 40, $t23);
$t24 = __loadI64((($l22 + $l17) & 0xFFFFFFFF) + 648);
$l23 = $t24;
} while (false);
do {
$t25 = !__ltu64($l19, $l23);
if ($t25) { break 1; }
$l22 = ($l22 + $l17) & 0xFFFFFFFF;
$t26 = __loadI32($l22 + 640);
$l24 = $t26;
do {
$t27 = __loadI64($l22 + 656);
$t28 = ($t27 !== 0);
if ($t28) { break 1; }
__storeI64($l4 + 784, 0);
__storeI64($l4 + 800, 0);
__storeI64($l4 + 792, $l23);
__storeI32($l4 + 784, $l24);
F847::run(($l4 + 784) & 0xFFFFFFFF, $l23, $l23, 3257869369);
$t29 = __loadI32($l4 + 784);
$l24 = $t29;
__storeI32($l22 + 640, $l24);
$t30 = __loadI64($l4 + 792);
__storeI64($l22 + 648, $t30);
$t31 = __loadI64($l4 + 800);
__storeI64($l22 + 656, $t31);
} while (false);
$l25 = __add64($l19, 1);
$l26 = __mul32((($l19 & 0xFFFFFFFF)), 608);
$l22 = ($l24 + $l26) & 0xFFFFFFFF;
$t32 = __loadI32($l22 + 300);
$l27 = $t32;
$t33 = __loadI32($l22 + 296);
$l28 = $t33;
__storeI64($l22 + 296, 0);
$t34 = __loadI64($l22 + 304);
$l21 = $t34;
__storeI64($l22 + 304, 0);
$t35 = __loadI64($l22 + 312);
$l29 = $t35;
__storeI64($l22 + 312, 0);
$l22 = 468;
$l30 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t36 = ($l21 === 0);
if ($t36) { break 1; }
$l24 = ((($l28 + $l22) & 0xFFFFFFFF) + 4294967236) & 0xFFFFFFFF;
$t37 = __loadI64($l24 + 16);
$l23 = $t37;
__storeI64($l4 + 272, $l23);
$t38 = __loadI64($l24 + 8);
__storeI64($l4 + 264, $t38);
$t39 = __loadI64($l24);
__storeI64($l4 + 256, $t39);
do {
do {
$t40 = ($l23 > 0);
if ($t40) { break 1; }
$t41 = ($l23 !== -5764607523034234880);
if ($t41) { break 2; }
} while (false);
F179::run(($l4 + 256) & 0xFFFFFFFF);
$t42 = __loadI64($l4 + 272);
$l23 = $t42;
} while (false);
$t43 = __loadI64($l4 + 272);
__storeI64($l4 + 552, $t43);
$t44 = __loadI64($l4 + 264);
$l31 = $t44;
__storeI64($l4 + 544, $l31);
$t45 = __loadI64($l4 + 256);
__storeI64($l4 + 536, $t45);
do {
$t46 = (((($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $l31) !== 0);
if ($t46) { break 1; }
$t47 = __loadI64($l4 + 552);
$t48 = ($t47 < 1);
if ($t48) { break 5; }
F61::run(($l4 + 536) & 0xFFFFFFFF);
break 5;
} while (false);
$t49 = F492::run(($l4 + 560) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF);
$l23 = $t49;
$t50 = (($l23 & 255) === 1);
if ($t50) { break 3; }
F825::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l7, ($l4 + 536) & 0xFFFFFFFF);
do {
$t51 = __loadI328U($l4 + 32);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
$t53 = __loadI64($l4 + 56);
__storeI64($l4 + 528, $t53);
$t54 = __loadI64($l4 + 48);
__storeI64($l4 + 520, $t54);
$t55 = __loadI64($l4 + 40);
__storeI64($l4 + 512, $t55);
__storeI64($l4 + 504, 0);
__storeI64($l4 + 496, 28);
__storeI32($l4 + 492, 0);
__storeI32($l4 + 488, 306273);
F300::run(($l4 + 512) & 0xFFFFFFFF, ($l4 + 488) & 0xFFFFFFFF);
do {
$t56 = __loadI64($l4 + 528);
$t57 = ($t56 < 1);
if ($t57) { break 1; }
F61::run(($l4 + 512) & 0xFFFFFFFF);
} while (false);
$t58 = __loadI32($l3);
$l24 = $t58;
do {
$t59 = __ltu64($l20, $l11);
if ($t59) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l24, $l20, $l11, 24, 3257869369);
$t60 = __loadI32($l4 + 16);
$l24 = $t60;
$t61 = __loadI64($l4 + 24);
$l11 = $t61;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l11);
__storeI32($l3, $l24);
} while (false);
$l12 = __add64($l20, 1);
__storeI64($l3 + 8, $l12);
$l24 = ($l24 + (__mul32((($l20 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t62 = __loadI64($l4 + 504);
__storeI64($l24 + 16, $t62);
$t63 = __loadI64($l4 + 496);
__storeI64($l24 + 8, $t63);
$t64 = __loadI64($l4 + 488);
__storeI64($l24, $t64);
$l20 = $l12;
break 3;
} while (false);
$t65 = __loadI328U($l4 + 40);
$l24 = $t65;
__copy($__bloodpdfEngineM, ($l4 + 377) & 0xFFFFFFFF, $l13, 111);
$t66 = ($l24 !== 1);
if ($t66) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 152) & 0xFFFFFFFF, $l9, 104);
do {
$t67 = __loadI328U($l4 + 152);
$t68 = $t67;
if ($t68) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 280) & 0xFFFFFFFF, $l8, 96);
do {
$t69 = (((int)(($l29 === 0))) === 0);
if ($t69) { break 1; }
__storeI64($l4 + 736, 0);
__storeI64($l4 + 752, 0);
__storeI64($l4 + 744, $l30);
__storeI32($l4 + 736, $l28);
F848::run(($l4 + 736) & 0xFFFFFFFF, $l30, $l30, 3257869369);
$l27 = 0;
$t70 = __loadI32($l4 + 736);
$l28 = $t70;
$t71 = __loadI64($l4 + 752);
$l29 = $t71;
$t72 = __loadI64($l4 + 744);
$l30 = $t72;
} while (false);
$l24 = ($l28 + $l22) & 0xFFFFFFFF;
__storeI32($l24, $l7);
$l32 = ($l24 + 4294967293) & 0xFFFFFFFF;
__storeI3216($l32, 0);
__storeI328((($l24 + 4294967292) & 0xFFFFFFFF), 1);
__storeI328((($l32 + 2) & 0xFFFFFFFF), 0);
$t73 = __loadI32($l4 + 536);
$t74 = __loadI32($l4 + 540);
$t75 = __loadI64($l4 + 544);
$t76 = __loadI64($l4 + 552);
F403::run(($l4 + 560) & 0xFFFFFFFF, $t73, $t74, $t75, $t76, $l7);
do {
$t77 = __ltu64($l6, $l10);
if ($t77) { break 1; }
F180::run($l4, $l5, $l6, $l10, 96, 3257869369);
$t78 = __loadI32($l4);
$l5 = $t78;
$t79 = __loadI64($l4 + 8);
$l10 = $t79;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l10);
__storeI32($l1, $l5);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + (__mul32((($l6 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF, ($l4 + 280) & 0xFFFFFFFF, 96);
$l6 = __add64($l6, 1);
__storeI64($l1 + 8, $l6);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t80 = $l7;
if ($t80) { break 5; }
F38::run(1628934684, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F714::run(($l4 + 152) & 0xFFFFFFFF);
$t81 = __loadI64($l4 + 552);
$t82 = ($t81 < 1);
if ($t82) { break 4; }
F61::run(($l4 + 536) & 0xFFFFFFFF);
break 4;
} while (false);
do {
do {
$t83 = __loadI64($l0 + 32);
$l23 = $t83;
$t84 = !__ltu64($l15, $l23);
if ($t84) { break 1; }
$t85 = __loadI32($l0 + 24);
$l22 = $t85;
do {
$t86 = __loadI64($l0 + 40);
$t87 = ($t86 !== 0);
if ($t87) { break 1; }
__storeI64($l4 + 712, 0);
__storeI64($l4 + 728, 0);
__storeI64($l4 + 720, $l23);
__storeI32($l4 + 712, $l22);
F846::run(($l4 + 712) & 0xFFFFFFFF, $l23, $l23);
$t88 = __loadI32($l4 + 712);
$l22 = $t88;
__storeI32($l0 + 24, $l22);
$t89 = __loadI64($l4 + 720);
__storeI64($l0 + 32, $t89);
$t90 = __loadI64($l4 + 728);
__storeI64($l0 + 40, $t90);
} while (false);
$l22 = ($l22 + $l17) & 0xFFFFFFFF;
$t91 = __loadI64($l22 + 648);
$l23 = $t91;
$t92 = !__ltu64($l19, $l23);
if ($t92) { break 2; }
$t93 = __loadI32($l22 + 640);
$l24 = $t93;
do {
$t94 = __loadI64($l22 + 656);
$t95 = ($t94 !== 0);
if ($t95) { break 1; }
__storeI64($l4 + 688, 0);
__storeI64($l4 + 704, 0);
__storeI64($l4 + 696, $l23);
__storeI32($l4 + 688, $l24);
F847::run(($l4 + 688) & 0xFFFFFFFF, $l23, $l23, 3257869369);
$t96 = __loadI32($l4 + 688);
$l24 = $t96;
__storeI32($l22 + 640, $l24);
$t97 = __loadI64($l4 + 696);
__storeI64($l22 + 648, $t97);
$t98 = __loadI64($l4 + 704);
__storeI64($l22 + 656, $t98);
} while (false);
$l22 = ($l24 + $l26) & 0xFFFFFFFF;
$t99 = __loadI32($l22 + 296);
$t100 = __loadI64($l22 + 304);
$t101 = __loadI64($l22 + 312);
F849::run($t99, $t100, $t101);
__storeI64($l22 + 312, $l29);
__storeI64($l22 + 304, $l30);
__storeI32($l22 + 300, $l27);
__storeI32($l22 + 296, $l28);
$l19 = $l25;
continue 8;
} while (false);
F41::run(1628934684, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1628934684, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t102 = __loadI64($l4 + 552);
$t103 = ($t102 < 1);
if ($t103) { break 2; }
F61::run(($l4 + 536) & 0xFFFFFFFF);
break 2;
} while (false);
$l23 = __shru64($l23, 32);
do {
$t104 = __loadI64($l4 + 552);
$t105 = ($t104 < 1);
if ($t105) { break 1; }
F61::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
$l32 = ($l23 & 0xFFFFFFFF);
do {
$t106 = (((int)(($l29 === 0))) === 0);
if ($t106) { break 1; }
__storeI64($l4 + 760, 0);
__storeI64($l4 + 776, 0);
__storeI64($l4 + 768, $l30);
__storeI32($l4 + 760, $l28);
F848::run(($l4 + 760) & 0xFFFFFFFF, $l30, $l30, 3257869369);
$l27 = 0;
$t107 = __loadI32($l4 + 760);
$l28 = $t107;
$t108 = __loadI64($l4 + 776);
$l29 = $t108;
$t109 = __loadI64($l4 + 768);
$l30 = $t109;
} while (false);
$l24 = ($l28 + $l22) & 0xFFFFFFFF;
__storeI32($l24, $l32);
$l32 = ($l24 + 4294967293) & 0xFFFFFFFF;
__storeI3216($l32, 0);
__storeI328((($l24 + 4294967292) & 0xFFFFFFFF), 1);
__storeI328((($l32 + 2) & 0xFFFFFFFF), 0);
} while (false);
$l21 = __add64($l21, -1);
$l22 = ($l22 + 472) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
break;
}
F41::run(1628934684, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1628934684, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1628934684, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1628934684, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F440::run(($l4 + 560) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 832) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1628934684, 3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
