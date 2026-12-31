<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F182 {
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
$l12 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
do {
do {
do {
do {
do {
do {
$l13 = __sub64($l10, $l9);
$t0 = __ltu64($l10, $l13);
if ($t0) { break 1; }
$l14 = 0;
$l15 = 0;
do {
$t1 = ($l13 === 0);
if ($t1) { break 1; }
F138::run(($l12 + 40) & 0xFFFFFFFF, 0, 0, 0, 20, $l13, 0, 3194186665);
$t2 = __loadI32($l12 + 40);
$l15 = $t2;
$t3 = __loadI64($l12 + 56);
$l14 = $t3;
} while (false);
__storeI32($l12 + 188, 0);
__storeI32($l12 + 184, $l15);
$l16 = __sub64($l8, $l9);
$l16 = (__ltu64($l8, $l16)) ? 0 : $l16;
$l8 = (__ltu64($l10, $l13)) ? 0 : $l13;
$l17 = ($l7 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l18 = 0;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l8 === $l13);
if ($t4) { break 2; }
$t5 = ($l16 === $l13);
if ($t5) { break 4; }
$l19 = 0;
$l7 = 0;
do {
$t6 = __loadI32($l17);
$l20 = $t6;
$t7 = (($l20 & 4294967294) === 8204);
if ($t7) { break 1; }
$t8 = F183::run($l0, $l20);
$l19 = $t8;
$t9 = F184::run($l20);
$l7 = $t9;
} while (false);
$l21 = (int)(($l20 === 32));
$l22 = $l7 & 1;
do {
$t10 = __ltu64($l13, $l14);
if ($t10) { break 1; }
F68::run(($l12 + 24) & 0xFFFFFFFF, $l15, $l13, $l14, 20, 3194186665);
__storeI64($l12 + 184, 0);
$t11 = __loadI32($l12 + 24);
$l15 = $t11;
__storeI32($l12 + 184, $l15);
$t12 = __loadI64($l12 + 32);
$l14 = $t12;
} while (false);
$l7 = ($l15 + $l18) & 0xFFFFFFFF;
__storeI32($l7, $l20);
__storeI328((($l7 + 18) & 0xFFFFFFFF), 0);
__storeI3216((($l7 + 16) & 0xFFFFFFFF), 0);
__storeI328((($l7 + 15) & 0xFFFFFFFF), $l21);
__storeI328((($l7 + 14) & 0xFFFFFFFF), $l22);
__storeI3216((($l7 + 12) & 0xFFFFFFFF), $l19);
__storeI64((($l7 + 4) & 0xFFFFFFFF), 0);
$l17 = ($l17 + 4) & 0xFFFFFFFF;
$l18 = ($l18 + 20) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
__storeI64($l12 + 200, $l14);
__storeI64($l12 + 192, $l8);
do {
$t13 = __ltu64($l9, $l10);
if ($t13) { break 1; }
$t14 = ($l14 === 0);
if ($t14) { break 9; }
break 8;
} while (false);
do {
$l18 = (int)(($l3 === 0));
$t15 = $l18;
if ($t15) { break 1; }
__storeI32($l12 + 180, 1634429038);
__storeI64($l12 + 172, 7959386064226837356);
F185::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 172) & 0xFFFFFFFF, 3, 0, ($l12 + 184) & 0xFFFFFFFF);
do {
$t16 = __loadI64($l12 + 192);
$l13 = $t16;
$t17 = __ltu64($l13, 3);
if ($t17) { break 1; }
$t18 = __loadI32($l12 + 184);
$l7 = $t18;
$t19 = __loadI32($l7);
$t20 = ($t19 !== 2352);
if ($t20) { break 1; }
$t21 = __loadI32((($l7 + 20) & 0xFFFFFFFF));
$t22 = ($t21 !== 2381);
if ($t22) { break 1; }
do {
$t23 = __loadI32((($l7 + 40) & 0xFFFFFFFF));
$l20 = $t23;
$t24 = ((($l20 + 4294964971) & 0xFFFFFFFF) < 37);
if ($t24) { break 1; }
$t25 = (($l20 & 4294967288) !== 2392);
if ($t25) { break 2; }
} while (false);
__storeI328($l7 + 18, 1);
__storeI32($l12 + 168, 1919969382);
F185::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 168) & 0xFFFFFFFF, 1, 1, ($l12 + 184) & 0xFFFFFFFF);
$t26 = __loadI64($l12 + 192);
$l8 = $t26;
$t27 = ($l8 === 0);
if ($t27) { break 5; }
$t28 = __loadI32($l12 + 184);
__storeI328($t28 + 18, (__ltu64($l8, $l13)) ? 9 : 0);
} while (false);
__storeI64($l12 + 160, 7092174795091702374);
F185::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 160) & 0xFFFFFFFF, 2, 0, ($l12 + 184) & 0xFFFFFFFF);
$t29 = __loadI64($l12 + 192);
$l16 = $t29;
$t30 = __loadI32($l12 + 184);
$l20 = $t30;
$l7 = ((((__mul32((($l16 & 0xFFFFFFFF)), 20)) + $l20) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF;
$l13 = $l16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l13 === 0);
if ($t31) { break 2; }
$l8 = __add64($l13, -1);
do {
do {
$t32 = __loadI328U((($l7 + 18) & 0xFFFFFFFF));
$t33 = ($t32 === 9);
if ($t33) { break 1; }
$t34 = __loadI32($l7);
$l17 = $t34;
$t35 = ((($l17 + 4294964971) & 0xFFFFFFFF) < 37);
if ($t35) { break 2; }
$t36 = (($l17 & 4294967288) === 2392);
if ($t36) { break 2; }
} while (false);
$l7 = ($l7 + 4294967276) & 0xFFFFFFFF;
$l13 = $l8;
continue 2;
} while (false);
break;
}
$t37 = ($l8 === 0);
if ($t37) { break 1; }
$l8 = 0;
$l14 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l13 === $l14);
if ($t38) { break 2; }
$l7 = 1;
do {
$t39 = !__ltu64((__add64($l8, 2)), $l16);
if ($t39) { break 1; }
$t40 = __loadI32((($l20 + 20) & 0xFFFFFFFF));
$t41 = ($t40 !== 2381);
if ($t41) { break 1; }
$t42 = __loadI32((($l20 + 40) & 0xFFFFFFFF));
$l7 = (int)(($t42 !== 8204));
} while (false);
$t43 = ($l8 === $l16);
if ($t43) { break 8; }
do {
$t44 = $l7 ^ 1;
$l7 = ($l20 + 18) & 0xFFFFFFFF;
$t45 = __loadI328U($l7);
$t46 = $t44 | ((int)(($t45 === 9)));
if ($t46) { break 1; }
$t47 = __loadI32($l20);
$t48 = (($t47 & 4294967294) === 8204);
if ($t48) { break 1; }
__storeI328($l7, 2);
} while (false);
$l8 = __add64($l8, 1);
$l14 = __add64($l14, 1);
$l20 = ($l20 + 20) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI32($l12 + 156, 1751215206);
F185::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 156) & 0xFFFFFFFF, 1, 2, ($l12 + 184) & 0xFFFFFFFF);
} while (false);
__storeI32($l12 + 152, 1667916660);
F185::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 152) & 0xFFFFFFFF, 1, 0, ($l12 + 184) & 0xFFFFFFFF);
$t49 = __loadI32($l12 + 184);
$l15 = $t49;
$t50 = __loadI64($l12 + 192);
$l8 = $t50;
} while (false);
$l16 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = (__ltu64($l8, $l13)) ? $l13 : $l8;
$l7 = ($l13 & 0xFFFFFFFF);
$l20 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = ($l15 + (__mul32($l7, 20))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l8 === $l13);
if ($t51) { break 2; }
$t52 = ($l14 === $l13);
if ($t52) { break 8; }
$l20 = ($l20 + 1) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$t53 = __loadI32($l7);
$l17 = $t53;
$l7 = ($l7 + 20) & 0xFFFFFFFF;
$t54 = F186::run($l17);
$t55 = $t54 & 1;
if ($t55) { continue 1; }
break;
}
$l7 = ($l15 + (__mul32($l20, 20))) & 0xFFFFFFFF;
$t56 = __loadI64($l7);
$l14 = $t56;
$t57 = __loadI64($l7 + 8);
$l10 = $t57;
$l20 = ($l15 + (__mul32((($l16 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
$t58 = __loadI32($l7 + 16);
__storeI32($l20 + 16, $t58);
__storeI64($l20 + 8, $l10);
__storeI64($l20, $l14);
$l16 = __add64($l16, 1);
continue 2;
} while (false);
break;
}
do {
$t59 = ($l15 === 0);
if ($t59) { break 1; }
$t60 = !__ltu64($l16, $l8);
if ($t60) { break 1; }
__storeI64($l12 + 192, $l16);
$l8 = $l16;
} while (false);
$l13 = 0;
$l20 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = ($l8 === $l13);
if ($t61) { break 2; }
do {
$t62 = __loadI32($l20);
$t63 = ($t62 === 2367);
if ($t63) { break 1; }
$l20 = ($l20 + 20) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 2;
} while (false);
break;
}
$t64 = ($l13 === 0);
if ($t64) { break 1; }
$l7 = ($l20 + 4294967276) & 0xFFFFFFFF;
$l13 = __sub64(0, $l13);
$t65 = __loadI32($l20 + 16);
__storeI32($l12 + 144, $t65);
$t66 = __loadI64($l20 + 8);
__storeI64($l12 + 136, $t66);
$t67 = __loadI64($l20);
__storeI64($l12 + 128, $t67);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t68 = ($l13 === 0);
if ($t68) { break 2; }
$t69 = __loadI64($l7);
__storeI64((($l7 + 20) & 0xFFFFFFFF), $t69);
$t70 = __loadI64($l7 + 8);
__storeI64((($l7 + 28) & 0xFFFFFFFF), $t70);
$t71 = __loadI32($l7 + 16);
__storeI32((($l7 + 36) & 0xFFFFFFFF), $t71);
$l13 = __add64($l13, 1);
$l7 = ($l7 + 4294967276) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t72 = __loadI32($l12 + 144);
__storeI32($l15 + 16, $t72);
$t73 = __loadI64($l12 + 136);
__storeI64($l15 + 8, $t73);
$t74 = __loadI64($l12 + 128);
__storeI64($l15, $t74);
} while (false);
$l20 = ($l15 + 18) & 0xFFFFFFFF;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l20;
$l13 = $l14;
$t75 = ($l8 === $l13);
if ($t75) { break 2; }
$l20 = ($l7 + 20) & 0xFFFFFFFF;
$l14 = __add64($l13, 1);
$t76 = __loadI328U($l7);
$t77 = ($t76 !== 9);
if ($t77) { continue 1; }
break;
}
$l17 = ($l7 + 4294967278) & 0xFFFFFFFF;
$l7 = ($l20 + 4294967258) & 0xFFFFFFFF;
$l20 = ($l15 + (__mul32((($l8 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
$l16 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t78 = !__ltu64($l14, $l16);
if ($t78) { break 2; }
$l16 = __add64($l16, -1);
$l20 = ($l20 + 4294967276) & 0xFFFFFFFF;
$t79 = __loadI32($l20);
$t80 = ((($t79 + 4294964991) & 0xFFFFFFFF) < 3);
if ($t80) { continue 1; }
break;
}
$t81 = __loadI32($l17 + 16);
__storeI32($l12 + 120, $t81);
$t82 = __loadI64($l17 + 8);
__storeI64($l12 + 112, $t82);
$t83 = __loadI64($l17);
__storeI64($l12 + 104, $t83);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t84 = !__ltu64($l13, $l16);
if ($t84) { break 2; }
$l17 = ($l7 + 20) & 0xFFFFFFFF;
$t85 = __loadI64($l17);
__storeI64($l7, $t85);
$t86 = __loadI64((($l7 + 28) & 0xFFFFFFFF));
__storeI64($l7 + 8, $t86);
$t87 = __loadI32((($l7 + 36) & 0xFFFFFFFF));
__storeI32($l7 + 16, $t87);
$l13 = __add64($l13, 1);
$l7 = $l17;
continue 1;
}
} while (false);
$t88 = __loadI32($l12 + 120);
__storeI32($l20 + 16, $t88);
$t89 = __loadI64($l12 + 112);
__storeI64($l20 + 8, $t89);
$t90 = __loadI64($l12 + 104);
__storeI64($l20, $t90);
} while (false);
do {
$t91 = $l18;
if ($t91) { break 1; }
__storeI64($l12 + 96, 8102948193490990963);
__storeI64($l12 + 88, 7017301407576515955);
F185::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 1684370994, ($l12 + 88) & 0xFFFFFFFF, 4, 0, ($l12 + 184) & 0xFFFFFFFF);
$t92 = __loadI64($l12 + 192);
$l8 = $t92;
$t93 = __loadI32($l12 + 184);
$l15 = $t93;
} while (false);
F187::run($l0, $l1, $l2, $l5, $l6, $l15, $l8);
$t94 = __loadI64($l11 + 8);
$l13 = $t94;
$l17 = __mul32((($l13 & 0xFFFFFFFF)), 20);
$t95 = __loadI64($l11 + 16);
$l14 = $t95;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t96 = ($l8 === 0);
if ($t96) { break 7; }
$l20 = ($l15 + $l7) & 0xFFFFFFFF;
$t97 = __loadI32($l20 + 16);
__storeI32($l12 + 80, $t97);
$t98 = __loadI64($l20 + 8);
__storeI64($l12 + 72, $t98);
$t99 = __loadI64($l20);
__storeI64($l12 + 64, $t99);
$t100 = __loadI32($l11);
$l20 = $t100;
do {
$t101 = __ltu64($l13, $l14);
if ($t101) { break 1; }
F68::run(($l12 + 8) & 0xFFFFFFFF, $l20, $l13, $l14, 20, 3194186665);
$t102 = __loadI32($l12 + 8);
$l20 = $t102;
$t103 = __loadI64($l12 + 16);
$l14 = $t103;
__storeI64($l11, 0);
__storeI64($l11 + 16, $l14);
__storeI32($l11, $l20);
} while (false);
$l13 = __add64($l13, 1);
__storeI64($l11 + 8, $l13);
$l20 = ((($l20 + $l17) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF;
$t104 = __loadI32($l12 + 80);
__storeI32($l20 + 16, $t104);
$t105 = __loadI64($l12 + 72);
__storeI64($l20 + 8, $t105);
$t106 = __loadI64($l12 + 64);
__storeI64($l20, $t106);
$l8 = __add64($l8, -1);
$l7 = ($l7 + 20) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F38::run(1597093332, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1597093332, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1597093332, 141);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1597093332, 261);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1597093332, 333);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t107 = __loadI64($l12 + 200);
$t108 = ($t107 === 0);
if ($t108) { break 2; }
} while (false);
F70::run($l15);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 208) & 0xFFFFFFFF;
}
}
