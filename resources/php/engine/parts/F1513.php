<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1513 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l8 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l9 !== $l2);
if ($t0) { break 1; }
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = ($l9 !== $l4);
if ($t1) { break 1; }
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l9 === $l6);
if ($t2) { break 2; }
$l10 = __add64($l9, 1);
$t3 = __loadI64($l0 + 3008);
$l11 = $t3;
$l12 = ($l11 & 0xFFFFFFFF);
$l13 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l14 = ($l5 + (((($l9 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = __loadI32($l0 + 3000);
$l15 = $t4;
$l16 = ($l12 << (5 & 31)) & 0xFFFFFFFF;
$l12 = ((($l15 + $l16) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$l9 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l9 === 0);
if ($t5) { break 2; }
do {
do {
$t6 = __loadI64((($l12 + 16) & 0xFFFFFFFF));
$l17 = $t6;
$t7 = __loadI64((($l12 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l17 < -6917529027641081856));
$l19 = ($l18) ? ((__shru64($l17, 56)) & 31) : $t7;
$t8 = __loadI64($l14 + 16);
$l17 = $t8;
$t9 = __loadI64($l14 + 8);
$l20 = (int)(($l17 < -6917529027641081856));
$t10 = ($l19 !== (($l20) ? ((__shru64($l17, 56)) & 31) : $t9));
if ($t10) { break 1; }
$t11 = ($l19 === 0);
if ($t11) { break 2; }
$t12 = __loadI32($l12);
$t13 = __loadI32($l14);
$t14 = F20::run(($l18) ? $l12 : $t12, ($l20) ? $l14 : $t13, ($l19 & 0xFFFFFFFF));
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$l9 = __add64($l9, -1);
$l12 = ($l12 + 4294967264) & 0xFFFFFFFF;
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t16 = __loadI32($l14 + 24);
$l12 = $t16;
do {
$t17 = __loadI64($l0 + 3016);
$t18 = ($t17 !== 0);
if ($t18) { break 1; }
__storeI64($l8 + 152, 0);
__storeI64($l8 + 168, 0);
__storeI64($l8 + 160, $l11);
__storeI32($l8 + 152, $l15);
F1215::run(($l8 + 152) & 0xFFFFFFFF, $l11, $l11, 4001820393);
$t19 = __loadI32($l8 + 152);
$l15 = $t19;
__storeI32($l0 + 3000, $l15);
$t20 = __loadI64($l8 + 160);
__storeI64($l0 + 3008, $t20);
$t21 = __loadI64($l8 + 168);
__storeI64($l0 + 3016, $t21);
} while (false);
__storeI32((($l15 + (($l13 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24, $l12);
$l9 = $l10;
continue 2;
} while (false);
$t22 = __loadI64($l14 + 16);
$l9 = $t22;
__storeI64($l8 + 72, $l9);
$t23 = __loadI64($l14 + 8);
__storeI64($l8 + 64, $t23);
$t24 = __loadI64($l14);
__storeI64($l8 + 56, $t24);
do {
do {
$t25 = ($l9 > 0);
if ($t25) { break 1; }
$t26 = ($l9 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F179::run(($l8 + 56) & 0xFFFFFFFF);
} while (false);
__storeI32($l8 + 84, $l7);
$t27 = __loadI32($l14 + 24);
__storeI32($l8 + 80, $t27);
do {
$t28 = __loadI64($l0 + 3016);
$l9 = $t28;
$t29 = __ltu64($l11, $l9);
if ($t29) { break 1; }
F180::run(($l8 + 8) & 0xFFFFFFFF, $l15, $l11, $l9, 32, 4001820393);
$t30 = __loadI32($l8 + 8);
$l15 = $t30;
$t31 = __loadI64($l8 + 16);
$l9 = $t31;
__storeI64($l0 + 3000, 0);
__storeI64($l0 + 3016, $l9);
__storeI32($l0 + 3000, $l15);
} while (false);
__storeI64($l0 + 3008, __add64($l11, 1));
$l12 = ($l15 + $l16) & 0xFFFFFFFF;
$t32 = __loadI64($l8 + 80);
__storeI64($l12 + 24, $t32);
$t33 = __loadI64($l8 + 72);
__storeI64($l12 + 16, $t33);
$t34 = __loadI64($l8 + 64);
__storeI64($l12 + 8, $t34);
$t35 = __loadI64($l8 + 56);
__storeI64($l12, $t35);
$l9 = $l10;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l8 + 224) & 0xFFFFFFFF;
return;
} while (false);
$l10 = __add64($l9, 1);
$t36 = __loadI64($l0 + 3008);
$l11 = $t36;
$l12 = ($l11 & 0xFFFFFFFF);
$l13 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l14 = ($l3 + (((($l9 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t37 = __loadI32($l0 + 3000);
$l15 = $t37;
$l16 = ($l12 << (5 & 31)) & 0xFFFFFFFF;
$l12 = ((($l15 + $l16) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$l9 = $l11;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l9 === 0);
if ($t38) { break 2; }
do {
do {
$t39 = __loadI64((($l12 + 16) & 0xFFFFFFFF));
$l17 = $t39;
$t40 = __loadI64((($l12 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l17 < -6917529027641081856));
$l19 = ($l18) ? ((__shru64($l17, 56)) & 31) : $t40;
$t41 = __loadI64($l14 + 16);
$l17 = $t41;
$t42 = __loadI64($l14 + 8);
$l20 = (int)(($l17 < -6917529027641081856));
$t43 = ($l19 !== (($l20) ? ((__shru64($l17, 56)) & 31) : $t42));
if ($t43) { break 1; }
$t44 = ($l19 === 0);
if ($t44) { break 2; }
$t45 = __loadI32($l12);
$t46 = __loadI32($l14);
$t47 = F20::run(($l18) ? $l12 : $t45, ($l20) ? $l14 : $t46, ($l19 & 0xFFFFFFFF));
$t48 = ($t47 === 0);
if ($t48) { break 2; }
} while (false);
$l9 = __add64($l9, -1);
$l12 = ($l12 + 4294967264) & 0xFFFFFFFF;
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t49 = __loadI32($l14 + 24);
$l14 = $t49;
$t50 = __loadI32($l12 + 24);
$l12 = $t50;
$t51 = (int)((__s32($l14) < __s32(0)));
$l14 = ($l12 + $l14) & 0xFFFFFFFF;
$t52 = ($t51 !== ((int)((__s32($l14) < __s32($l12)))));
if ($t52) { break 2; }
do {
$t53 = __loadI64($l0 + 3016);
$t54 = ($t53 !== 0);
if ($t54) { break 1; }
__storeI64($l8 + 176, 0);
__storeI64($l8 + 192, 0);
__storeI64($l8 + 184, $l11);
__storeI32($l8 + 176, $l15);
F1215::run(($l8 + 176) & 0xFFFFFFFF, $l11, $l11, 4001820393);
$t55 = __loadI32($l8 + 176);
$l15 = $t55;
__storeI32($l0 + 3000, $l15);
$t56 = __loadI64($l8 + 184);
__storeI64($l0 + 3008, $t56);
$t57 = __loadI64($l8 + 192);
__storeI64($l0 + 3016, $t57);
} while (false);
__storeI32((($l15 + (($l13 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24, $l14);
$l9 = $l10;
continue 3;
} while (false);
$t58 = __loadI64($l14 + 16);
$l9 = $t58;
__storeI64($l8 + 104, $l9);
$t59 = __loadI64($l14 + 8);
__storeI64($l8 + 96, $t59);
$t60 = __loadI64($l14);
__storeI64($l8 + 88, $t60);
do {
do {
$t61 = ($l9 > 0);
if ($t61) { break 1; }
$t62 = ($l9 !== -5764607523034234880);
if ($t62) { break 2; }
} while (false);
F179::run(($l8 + 88) & 0xFFFFFFFF);
} while (false);
__storeI32($l8 + 116, $l7);
$t63 = __loadI32($l14 + 24);
__storeI32($l8 + 112, $t63);
do {
$t64 = __loadI64($l0 + 3016);
$l9 = $t64;
$t65 = __ltu64($l11, $l9);
if ($t65) { break 1; }
F180::run(($l8 + 24) & 0xFFFFFFFF, $l15, $l11, $l9, 32, 4001820393);
$t66 = __loadI32($l8 + 24);
$l15 = $t66;
$t67 = __loadI64($l8 + 32);
$l9 = $t67;
__storeI64($l0 + 3000, 0);
__storeI64($l0 + 3016, $l9);
__storeI32($l0 + 3000, $l15);
} while (false);
__storeI64($l0 + 3008, __add64($l11, 1));
$l12 = ($l15 + $l16) & 0xFFFFFFFF;
$t68 = __loadI64($l8 + 112);
__storeI64($l12 + 24, $t68);
$t69 = __loadI64($l8 + 104);
__storeI64($l12 + 16, $t69);
$t70 = __loadI64($l8 + 96);
__storeI64($l12 + 8, $t70);
$t71 = __loadI64($l8 + 88);
__storeI64($l12, $t71);
$l9 = $l10;
continue 2;
} while (false);
break;
}
F38::run(2000910196, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = __add64($l9, 1);
$t72 = __loadI64($l0 + 3008);
$l11 = $t72;
$l21 = ($l11 & 0xFFFFFFFF);
$l12 = ($l21 << (5 & 31)) & 0xFFFFFFFF;
$l13 = ($l21 + 4294967295) & 0xFFFFFFFF;
$l20 = ($l1 + (((($l9 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t73 = __loadI32($l0 + 3000);
$l15 = $t73;
$l9 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t74 = ($l9 === 0);
if ($t74) { break 2; }
$l14 = ($l15 + $l12) & 0xFFFFFFFF;
$t75 = __loadI32((($l14 + 4294967292) & 0xFFFFFFFF));
$l18 = $t75;
$t76 = ($l18 < $l7);
if ($t76) { break 2; }
do {
do {
$t77 = ($l18 !== $l7);
if ($t77) { break 1; }
$t78 = __loadI64((($l14 + 4294967280) & 0xFFFFFFFF));
$l17 = $t78;
$t79 = __loadI64((($l14 + 4294967272) & 0xFFFFFFFF));
$l18 = (int)(($l17 < -6917529027641081856));
$l19 = ($l18) ? ((__shru64($l17, 56)) & 31) : $t79;
$t80 = __loadI64($l20 + 16);
$l17 = $t80;
$t81 = __loadI64($l20 + 8);
$l16 = (int)(($l17 < -6917529027641081856));
$t82 = ($l19 !== (($l16) ? ((__shru64($l17, 56)) & 31) : $t81));
if ($t82) { break 1; }
$t83 = ($l19 === 0);
if ($t83) { break 2; }
$l14 = ($l14 + 4294967264) & 0xFFFFFFFF;
$t84 = __loadI32($l14);
$t85 = __loadI32($l20);
$t86 = F20::run(($l18) ? $l14 : $t84, ($l16) ? $l20 : $t85, ($l19 & 0xFFFFFFFF));
$t87 = ($t86 === 0);
if ($t87) { break 2; }
} while (false);
$l9 = __add64($l9, -1);
$l12 = ($l12 + 4294967264) & 0xFFFFFFFF;
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t88 = __loadI32($l20 + 24);
$l12 = $t88;
do {
$t89 = __loadI64($l0 + 3016);
$t90 = ($t89 !== 0);
if ($t90) { break 1; }
__storeI64($l8 + 200, 0);
__storeI64($l8 + 216, 0);
__storeI64($l8 + 208, $l11);
__storeI32($l8 + 200, $l15);
F1215::run(($l8 + 200) & 0xFFFFFFFF, $l11, $l11, 4001820393);
$t91 = __loadI32($l8 + 200);
$l15 = $t91;
__storeI32($l0 + 3000, $l15);
$t92 = __loadI64($l8 + 208);
__storeI64($l0 + 3008, $t92);
$t93 = __loadI64($l8 + 216);
__storeI64($l0 + 3016, $t93);
} while (false);
__storeI32((($l15 + (($l13 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24, $l12);
$l9 = $l10;
continue 2;
} while (false);
$t94 = __loadI64($l20 + 16);
$l9 = $t94;
__storeI64($l8 + 136, $l9);
$t95 = __loadI64($l20 + 8);
__storeI64($l8 + 128, $t95);
$t96 = __loadI64($l20);
__storeI64($l8 + 120, $t96);
do {
do {
$t97 = ($l9 > 0);
if ($t97) { break 1; }
$t98 = ($l9 !== -5764607523034234880);
if ($t98) { break 2; }
} while (false);
F179::run(($l8 + 120) & 0xFFFFFFFF);
} while (false);
__storeI32($l8 + 148, $l7);
$t99 = __loadI32($l20 + 24);
__storeI32($l8 + 144, $t99);
do {
$t100 = __loadI64($l0 + 3016);
$l9 = $t100;
$t101 = __ltu64($l11, $l9);
if ($t101) { break 1; }
F180::run(($l8 + 40) & 0xFFFFFFFF, $l15, $l11, $l9, 32, 4001820393);
$t102 = __loadI32($l8 + 40);
$l15 = $t102;
$t103 = __loadI64($l8 + 48);
$l9 = $t103;
__storeI64($l0 + 3000, 0);
__storeI64($l0 + 3016, $l9);
__storeI32($l0 + 3000, $l15);
} while (false);
__storeI64($l0 + 3008, __add64($l11, 1));
$l12 = ($l15 + (($l21 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t104 = __loadI64($l8 + 144);
__storeI64($l12 + 24, $t104);
$t105 = __loadI64($l8 + 136);
__storeI64($l12 + 16, $t105);
$t106 = __loadI64($l8 + 128);
__storeI64($l12 + 8, $t106);
$t107 = __loadI64($l8 + 120);
__storeI64($l12, $t107);
$l9 = $l10;
continue 1;
}
}
}
