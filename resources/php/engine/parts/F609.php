<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F609 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI32($l1 + 240);
$t1 = __loadI64($l1 + 248);
$t2 = __loadI64($l1 + 256);
F69::run($t0, $t1, $t2);
__storeI64($l1 + 256, 0);
__storeI64($l1 + 248, 0);
__storeI64($l1 + 240, 0);
$t3 = __loadI32($l0 + 496);
$t4 = __loadI64($l0 + 504);
$t5 = __loadI64($l0 + 512);
F69::run($t3, $t4, $t5);
__storeI64($l0 + 512, 0);
__storeI64($l0 + 504, 0);
__storeI64($l0 + 496, 0);
$t6 = __loadI64($l1 + 144);
$l4 = $t6;
__storeI64($l1 + 144, 0);
$t7 = __loadI64($l1 + 152);
$l5 = $t7;
__storeI64($l1 + 152, 0);
$t8 = __loadI64($l1 + 160);
$l6 = $t8;
__storeI64($l1 + 160, 0);
__storeI64($l3 + 216, $l4);
__storeI64($l3 + 224, $l5);
__storeI64($l3 + 232, $l6);
$l7 = ($l0 + 304) & 0xFFFFFFFF;
do {
$t9 = __loadI64($l0 + 320);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI6432U($l7);
F70::run($t11);
} while (false);
$t12 = __loadI64($l3 + 232);
__storeI64($l7 + 16, $t12);
$t13 = __loadI64($l3 + 224);
__storeI64($l7 + 8, $t13);
$t14 = __loadI64($l3 + 216);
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
__storeI64($l3 + 192, $l4);
__storeI64($l3 + 200, $l5);
__storeI64($l3 + 208, $l6);
$l8 = ($l0 + 376) & 0xFFFFFFFF;
do {
$t18 = __loadI64($l0 + 392);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$t20 = __loadI6432U($l8);
F70::run($t20);
} while (false);
$t21 = __loadI64($l3 + 208);
__storeI64($l8 + 16, $t21);
$t22 = __loadI64($l3 + 200);
__storeI64($l8 + 8, $t22);
$t23 = __loadI64($l3 + 192);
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
__storeI64($l3 + 168, $l4);
__storeI64($l3 + 176, $l5);
__storeI64($l3 + 184, $l6);
$t27 = __loadI32($l0 + 400);
$t28 = __loadI64($l0 + 408);
$t29 = __loadI64($l0 + 416);
F69::run($t27, $t28, $t29);
$t30 = __loadI64($l3 + 184);
__storeI64($l0 + 416, $t30);
$t31 = __loadI64($l3 + 176);
__storeI64($l0 + 408, $t31);
$t32 = __loadI64($l3 + 168);
__storeI64($l0 + 400, $t32);
__copy($__bloodpdfEngineM, ($l3 + 24) & 0xFFFFFFFF, $l1, 144);
__fill($__bloodpdfEngineM, $l1, 0, 144);
F517::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l3 + 24) & 0xFFFFFFFF, 144);
do {
$t33 = __loadI64($l2);
$l4 = $t33;
$t34 = __loadI64($l0 + 312);
$t35 = __ltu64($t34, $l4);
if ($t35) { break 1; }
do {
$t36 = __loadI32($l7);
$t37 = ($t36 === 0);
if ($t37) { break 1; }
$t38 = __loadI64($l7 + 8);
$t39 = !__ltu64($l4, $t38);
if ($t39) { break 1; }
__storeI64($l0 + 312, $l4);
} while (false);
do {
$t40 = __loadI32($l0 + 328);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
$t42 = __loadI64($l0 + 336);
$t43 = !__ltu64($l4, $t42);
if ($t43) { break 1; }
__storeI64($l0 + 336, $l4);
} while (false);
$t44 = __loadI32($l0 + 352);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
$t46 = __loadI64($l0 + 360);
$t47 = !__ltu64($l4, $t46);
if ($t47) { break 1; }
__storeI64($l0 + 360, $l4);
} while (false);
do {
$t48 = __loadI64($l2 + 8);
$l4 = $t48;
$t49 = __loadI64($l0 + 384);
$t50 = __ltu64($t49, $l4);
if ($t50) { break 1; }
$t51 = __loadI32($l8);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
$t53 = __loadI64($l8 + 8);
$t54 = !__ltu64($l4, $t53);
if ($t54) { break 1; }
__storeI64($l0 + 384, $l4);
} while (false);
$t55 = __loadI64($l2 + 16);
$l5 = $t55;
$t56 = __loadI64($l1 + 208);
$l9 = $t56;
$t57 = __loadI64($l1 + 200);
$l10 = (int)(($l9 < -6917529027641081856));
$l6 = ($l10) ? ((__shru64($l9, 56)) & 31) : $t57;
$l4 = (__ltu64($l5, $l6)) ? $l5 : $l6;
F520::run(($l3 + 240) & 0xFFFFFFFF, (__ltu64(4096, $l4)) ? $l4 : 4096);
$l8 = ($l1 + 192) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
$t58 = ($l4 === 0);
if ($t58) { break 1; }
$t59 = __loadI32($l8);
$l10 = ($l10) ? $l8 : $t59;
$t60 = __loadI328S($l10);
$t61 = (__s32($t60) <= __s32(4294967231));
if ($t61) { break 4; }
do {
$t62 = !__ltu64($l5, $l6);
if ($t62) { break 1; }
$t63 = __loadI328S((($l10 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t64 = (__s32($t63) <= __s32(4294967231));
if ($t64) { break 6; }
} while (false);
__storeI64($l3 + 16, -5764607523034234880);
__storeI64($l3 + 8, $l4);
__storeI32($l3 + 4, 0);
__storeI32($l3, $l10);
F89::run(($l3 + 240) & 0xFFFFFFFF, $l3);
$t65 = __loadI64($l1 + 208);
$t66 = ($t65 >= 1);
if ($t66) { break 2; }
break 3;
} while (false);
$t67 = ($l9 < 1);
if ($t67) { break 2; }
} while (false);
F61::run($l8);
} while (false);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
__storeI64($l8, 0);
F118::run(($l0 + 272) & 0xFFFFFFFF);
$t68 = __loadI64($l3 + 264);
__storeI64($l0 + 296, $t68);
$t69 = __loadI64($l3 + 256);
__storeI64($l0 + 288, $t69);
$t70 = __loadI64($l3 + 248);
__storeI64($l0 + 280, $t70);
$t71 = __loadI64($l3 + 240);
__storeI64($l0 + 272, $t71);
do {
$t72 = __loadI64($l0 + 312);
$l5 = $t72;
$t73 = __loadI32($l2 + 24);
$l1 = $t73;
$l4 = $l1;
$t74 = !__ltu64($l4, $l5);
if ($t74) { break 1; }
$t75 = __loadI32($l0 + 304);
$l8 = $t75;
do {
$t76 = __loadI64($l0 + 320);
$t77 = ($t76 !== 0);
if ($t77) { break 1; }
__storeI64($l3 + 296, 0);
__storeI64($l3 + 312, 0);
__storeI64($l3 + 304, $l5);
__storeI32($l3 + 296, $l8);
F583::run(($l3 + 296) & 0xFFFFFFFF, $l5, $l5, 1784594881);
$t78 = __loadI32($l3 + 296);
$l8 = $t78;
__storeI32($l7, $l8);
$t79 = __loadI64($l3 + 304);
__storeI64($l7 + 8, $t79);
$t80 = __loadI64($l3 + 312);
__storeI64($l7 + 16, $t80);
} while (false);
__storeI32((($l8 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4, 4294967295);
$t81 = __loadI64($l0 + 336);
$l5 = $t81;
$t82 = !__ltu64($l4, $l5);
if ($t82) { break 4; }
$t83 = __loadI32($l0 + 328);
$l8 = $t83;
do {
$t84 = __loadI64($l0 + 344);
$t85 = ($t84 !== 0);
if ($t85) { break 1; }
__storeI64($l3 + 272, 0);
__storeI64($l3 + 288, 0);
__storeI64($l3 + 280, $l5);
__storeI32($l3 + 272, $l8);
F169::run(($l3 + 272) & 0xFFFFFFFF, $l5, $l5, 1784594881);
$t86 = __loadI32($l3 + 272);
$l8 = $t86;
__storeI32($l0 + 328, $l8);
$t87 = __loadI64($l3 + 280);
__storeI64($l0 + 336, $t87);
$t88 = __loadI64($l3 + 288);
__storeI64($l0 + 344, $t88);
} while (false);
__storeI32((($l8 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 4294967295);
} while (false);
$t89 = __loadI32($l0 + 648);
$l1 = $t89;
$t90 = __loadI32($l0 + 644);
$l8 = ($l1 + $t90) & 0xFFFFFFFF;
$t91 = ($l8 < $l1);
if ($t91) { break 4; }
__storeI32($l0 + 644, 0);
__storeI32($l0 + 648, $l8);
$__bloodpdfEngineG0 = ($l3 + 320) & 0xFFFFFFFF;
return;
} while (false);
F46::run(892297440, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(892297440, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(892297440, 140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(892297440, 151);
throw new \RuntimeException('wasm trap: unreachable');
}
}
