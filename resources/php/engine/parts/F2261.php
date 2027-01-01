<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2261 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI32($l1 + 240);
$t1 = __loadI64($l1 + 248);
$t2 = __loadI64($l1 + 256);
F347::run($t0, $t1, $t2);
__storeI64($l1 + 256, 0);
__storeI64($l1 + 248, 0);
__storeI64($l1 + 240, 0);
$t3 = __loadI32($l0 + 512);
$t4 = __loadI64($l0 + 520);
$t5 = __loadI64($l0 + 528);
F347::run($t3, $t4, $t5);
__storeI64($l0 + 528, 0);
__storeI64($l0 + 520, 0);
__storeI64($l0 + 512, 0);
$t6 = __loadI64($l1 + 144);
$l4 = $t6;
__storeI64($l1 + 144, 0);
$t7 = __loadI64($l1 + 152);
$l5 = $t7;
__storeI64($l1 + 152, 0);
$t8 = __loadI64($l1 + 160);
$l6 = $t8;
__storeI64($l1 + 160, 0);
__storeI64($l3 + 24, $l6);
__storeI64($l3 + 16, $l5);
__storeI64($l3 + 8, $l4);
$l7 = ($l0 + 272) & 0xFFFFFFFF;
do {
$t9 = __loadI64($l0 + 288);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI6432U($l7);
F85::run($t11);
} while (false);
$t12 = __loadI64($l3 + 24);
__storeI64($l7 + 16, $t12);
$t13 = __loadI64($l3 + 16);
__storeI64($l7 + 8, $t13);
$t14 = __loadI64($l3 + 8);
__storeI64($l7, $t14);
$t15 = __loadI64($l1 + 168);
$l4 = $t15;
__storeI64($l1 + 168, 0);
$t16 = __loadI64($l1 + 176);
$l5 = $t16;
__storeI64($l1 + 176, 0);
$t17 = __loadI64($l1 + 184);
$l6 = $t17;
__storeI64($l1 + 184, 0);
__storeI64($l3 + 24, $l6);
__storeI64($l3 + 16, $l5);
__storeI64($l3 + 8, $l4);
$l8 = ($l0 + 344) & 0xFFFFFFFF;
do {
$t18 = __loadI64($l0 + 360);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$t20 = __loadI6432U($l8);
F85::run($t20);
} while (false);
$t21 = __loadI64($l3 + 24);
__storeI64($l8 + 16, $t21);
$t22 = __loadI64($l3 + 16);
__storeI64($l8 + 8, $t22);
$t23 = __loadI64($l3 + 8);
__storeI64($l8, $t23);
$t24 = __loadI64($l1 + 216);
$l4 = $t24;
__storeI64($l1 + 216, 0);
$t25 = __loadI64($l1 + 224);
$l5 = $t25;
__storeI64($l1 + 224, 0);
$t26 = __loadI64($l1 + 232);
$l6 = $t26;
__storeI64($l1 + 232, 0);
__storeI64($l3 + 24, $l6);
__storeI64($l3 + 16, $l5);
__storeI64($l3 + 8, $l4);
$t27 = __loadI32($l0 + 392);
$t28 = __loadI64($l0 + 400);
$t29 = __loadI64($l0 + 408);
F347::run($t27, $t28, $t29);
$t30 = __loadI64($l3 + 24);
__storeI64($l0 + 408, $t30);
$t31 = __loadI64($l3 + 16);
__storeI64($l0 + 400, $t31);
$t32 = __loadI64($l3 + 8);
__storeI64($l0 + 392, $t32);
__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, $l1, 144);
__fill($__bloodpdfEngineM, $l1, 0, 144);
F2251::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l3 + 8) & 0xFFFFFFFF, 144);
do {
$t33 = __loadI64($l0 + 496);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
__storeI64($l0 + 496, 0);
} while (false);
$t35 = __loadI32($l2 + 24);
$l9 = $t35;
$l6 = $l9;
do {
do {
do {
do {
do {
do {
do {
do {
$t36 = __loadI328U($l0 + 798);
$t37 = ($t36 !== 1);
if ($t37) { break 1; }
$t38 = __loadI32($l0 + 780);
$t39 = ($l9 === $t38);
if ($t39) { break 2; }
} while (false);
$t40 = __loadI64($l2);
$l5 = $t40;
__storeI64($l0 + 536, $l5);
$t41 = __loadI32($l0 + 768);
$l7 = $t41;
$t42 = __loadI32($l0 + 764);
$l8 = ($l7 + $t42) & 0xFFFFFFFF;
$t43 = ($l8 < $l7);
if ($t43) { break 3; }
__storeI32($l0 + 764, 0);
__storeI32($l0 + 768, $l8);
$t44 = __loadI64($l0 + 280);
$l4 = $t44;
break 2;
} while (false);
$l8 = 0;
do {
$t45 = __loadI64($l0 + 280);
$l4 = $t45;
$t46 = !__ltu64($l6, $l4);
if ($t46) { break 1; }
$t47 = __loadI32($l7);
$l10 = $t47;
$l7 = ((($l10 + (__mul32($l9, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = __loadI32($l7);
$l7 = $t48;
$t49 = ($l7 === 4294967295);
if ($t49) { break 2; }
$t50 = !__ltu64($l7, $l4);
if ($t50) { break 2; }
do {
$l7 = ($l10 + (__mul32($l7, 28))) & 0xFFFFFFFF;
$t51 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$t52 = ($t51 !== 1);
if ($t52) { break 1; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t53 = ($l8 === 0);
if ($t53) { break 6; }
} while (false);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t54 = __loadI32($l0 + 788);
$l7 = $t54;
$l8 = ($l7 + $l8) & 0xFFFFFFFF;
$t55 = ($l8 < $l7);
if ($t55) { break 4; }
__storeI32($l0 + 784, 0);
__storeI32($l0 + 788, $l8);
$t56 = __loadI64($l2);
$l5 = $t56;
} while (false);
do {
$t57 = __ltu64($l4, $l5);
if ($t57) { break 1; }
do {
$t58 = !__ltu64($l5, $l4);
if ($t58) { break 1; }
__storeI64($l0 + 280, $l5);
$l4 = $l5;
} while (false);
do {
$t59 = __loadI64($l0 + 304);
$t60 = !__ltu64($l5, $t59);
if ($t60) { break 1; }
__storeI64($l0 + 304, $l5);
} while (false);
$t61 = __loadI64($l0 + 328);
$t62 = !__ltu64($l5, $t61);
if ($t62) { break 1; }
__storeI64($l0 + 328, $l5);
} while (false);
do {
$t63 = __loadI64($l2 + 8);
$l5 = $t63;
$t64 = __loadI64($l0 + 352);
$t65 = !__ltu64($l5, $t64);
if ($t65) { break 1; }
__storeI64($l0 + 352, $l5);
} while (false);
$t66 = __loadI64($l2 + 16);
$l11 = $t66;
$t67 = __loadI64($l1 + 208);
$l12 = $t67;
$t68 = __loadI64($l1 + 200);
$l7 = (int)(($l12 < -6917529027641081856));
$l13 = ($l7) ? ((__shru64($l12, 56)) & 31) : $t68;
$l5 = (__ltu64($l11, $l13)) ? $l11 : $l13;
F97::run(($l3 + 152) & 0xFFFFFFFF, (__ltu64(4096, $l5)) ? $l5 : 4096);
$l1 = ($l1 + 192) & 0xFFFFFFFF;
do {
do {
do {
$t69 = ($l5 === 0);
if ($t69) { break 1; }
$t70 = __loadI32($l1);
$l7 = ($l7) ? $l1 : $t70;
do {
$t71 = !__ltu64($l11, $l13);
if ($t71) { break 1; }
$t72 = __loadI328S((($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t73 = (__s32($t72) <= __s32(4294967231));
if ($t73) { break 8; }
} while (false);
F98::run(($l3 + 152) & 0xFFFFFFFF, $l7, $l5);
$t74 = ($l12 >= 1);
if ($t74) { break 2; }
break 3;
} while (false);
$t75 = ($l12 < 1);
if ($t75) { break 2; }
} while (false);
F64::run($l1);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l1 = ($l0 + 368) & 0xFFFFFFFF;
do {
$t76 = __loadI64($l0 + 384);
$t77 = ($t76 === 0);
if ($t77) { break 1; }
$t78 = __loadI6432U($l1);
F85::run($t78);
} while (false);
$t79 = __loadI64($l3 + 168);
__storeI64($l1 + 16, $t79);
$t80 = __loadI64($l3 + 160);
__storeI64($l1 + 8, $t80);
$t81 = __loadI64($l3 + 152);
__storeI64($l1, $t81);
do {
$t82 = !__ltu64($l6, $l4);
if ($t82) { break 1; }
$t83 = __loadI32($l0 + 272);
$l1 = $t83;
do {
$t84 = __loadI64($l0 + 288);
$t85 = ($t84 !== 0);
if ($t85) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l4);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l1);
F681::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 1784594881);
$t86 = __loadI32($l3 + 8);
$l1 = $t86;
$t87 = __loadI64($l3 + 16);
$l4 = $t87;
$t88 = __loadI64($l3 + 24);
__storeI64($l0 + 288, $t88);
__storeI64($l0 + 280, $l4);
__storeI32($l0 + 276, 0);
__storeI32($l0 + 272, $l1);
} while (false);
__storeI32((((($l1 + (__mul32($l9, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), 4294967295);
$t89 = __loadI64($l0 + 304);
$l4 = $t89;
$t90 = !__ltu64($l6, $l4);
if ($t90) { break 6; }
$t91 = __loadI32($l0 + 296);
$l1 = $t91;
do {
$t92 = __loadI64($l0 + 312);
$t93 = ($t92 !== 0);
if ($t93) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l4);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l1);
F530::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 1784594881);
$t94 = __loadI32($l3 + 8);
$l1 = $t94;
$t95 = __loadI64($l3 + 16);
$l4 = $t95;
$t96 = __loadI64($l3 + 24);
__storeI64($l0 + 312, $t96);
__storeI64($l0 + 304, $l4);
__storeI32($l0 + 300, 0);
__storeI32($l0 + 296, $l1);
} while (false);
__storeI32((($l1 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 4294967295);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
return;
} while (false);
F45::run(892297440, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(892297440, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(892297440, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(892297440, 213);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(892297440, 244);
throw new \RuntimeException('wasm trap: unreachable');
}
}
