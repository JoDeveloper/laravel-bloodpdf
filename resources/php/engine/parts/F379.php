<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F379 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F870::run($l0, $l1, $l2, $l3);
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI32($l1 + 92);
$l5 = $t0;
$t1 = ($l5 === 4294967295);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 4736);
$l6 = $l5;
$t3 = !__ltu64($l6, $t2);
if ($t3) { break 1; }
F871::run($l0, $l1, $l2, $l3);
$t4 = __loadI64($l0 + 4760);
$l7 = $l2;
$t5 = !__ltu64($l7, $t4);
if ($t5) { break 2; }
$t6 = __loadI64($l0 + 4736);
$t7 = !__ltu64($l6, $t6);
if ($t7) { break 3; }
$t8 = __loadI32($l0 + 4752);
$l1 = ($t8 + (__mul32($l2, 896))) & 0xFFFFFFFF;
$t9 = __loadF64($l1 + 848);
$l8 = $t9;
$t10 = __loadF64($l1 + 816);
$l9 = $t10;
do {
$t11 = __loadI32($l0 + 4728);
$l1 = ($t11 + (__mul32($l5, 672))) & 0xFFFFFFFF;
$t12 = __loadI64((($l1 + 536) & 0xFFFFFFFF));
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = __loadI64($l0 + 5048);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI64($l1 + 544);
__storeI64($l4 + 136, $t16);
$t17 = __loadI64($l1 + 536);
__storeI64($l4 + 128, $t17);
$t18 = __loadI64($l1 + 528);
__storeI64($l4 + 120, $t18);
F853::run(($l4 + 120) & 0xFFFFFFFF);
$t19 = __loadI32($l4 + 120);
$l1 = $t19;
$t20 = __loadI64($l4 + 128);
$l10 = $t20;
F760::run($l0, (($l10 === 0)) ? 437376 : $l1, $l10, $l2, 0);
$t21 = __loadI64($l4 + 136);
$t22 = ($t21 === 0);
if ($t22) { break 1; }
F70::run($l1);
} while (false);
$t23 = __loadI64($l0 + 4736);
$t24 = !__ltu64($l6, $t23);
if ($t24) { break 4; }
do {
$t25 = __loadI32($l0 + 4728);
$t26 = __loadI32((($t25 + (__mul32($l5, 672))) & 0xFFFFFFFF) + 664);
$l1 = $t26;
$t27 = ($l1 === 4294967295);
if ($t27) { break 1; }
$t28 = __loadI64($l0 + 5096);
$t29 = !__ltu64($l1, $t28);
if ($t29) { break 1; }
$t30 = __loadI64($l0 + 4760);
$l10 = $t30;
$t31 = !__ltu64($l7, $l10);
if ($t31) { break 1; }
$t32 = __loadI32($l0 + 5088);
$l11 = ($t32 + (__mul32($l1, 136))) & 0xFFFFFFFF;
$t33 = __loadI64($l11 + 104);
__storeI64($l4 + 96, $t33);
$t34 = __loadI64($l11 + 112);
__storeI64($l4 + 104, $t34);
$t35 = __loadI64($l11 + 120);
$l12 = $t35;
__storeI64($l4 + 112, $l12);
do {
do {
$t36 = ($l12 > 0);
if ($t36) { break 1; }
$t37 = ($l12 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F179::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
do {
$t38 = __loadI32($l0 + 4752);
$l11 = $t38;
$l13 = ($l11 + (__mul32($l2, 896))) & 0xFFFFFFFF;
$t39 = __loadI32($l13 + 688);
$t40 = __loadI64($l13 + 696);
$l12 = $t40;
$t41 = F155::run((($l12 === 0)) ? 437376 : $t39, $l12, ($l4 + 96) & 0xFFFFFFFF);
$t42 = $t41 & 1;
if ($t42) { break 1; }
do {
$t43 = __loadI64($l0 + 4768);
$t44 = ($t43 !== 0);
if ($t44) { break 1; }
__storeI64($l4 + 168, 0);
__storeI64($l4 + 184, 0);
__storeI64($l4 + 176, $l10);
__storeI32($l4 + 168, $l11);
F363::run(($l4 + 168) & 0xFFFFFFFF, $l10, $l10, 1492305251);
$t45 = __loadI32($l4 + 168);
$l11 = $t45;
__storeI32($l0 + 4752, $l11);
$t46 = __loadI64($l4 + 176);
$l10 = $t46;
__storeI64($l0 + 4760, $l10);
$t47 = __loadI64($l4 + 184);
__storeI64($l0 + 4768, $t47);
} while (false);
F177::run(((($l11 + (__mul32($l2, 896))) & 0xFFFFFFFF) + 688) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, $l1);
} while (false);
$t48 = !__ltu64($l7, $l10);
if ($t48) { break 6; }
do {
$t49 = __loadI64($l0 + 4768);
$t50 = ($t49 !== 0);
if ($t50) { break 1; }
__storeI64($l4 + 144, 0);
__storeI64($l4 + 160, 0);
__storeI64($l4 + 152, $l10);
__storeI32($l4 + 144, $l11);
F363::run(($l4 + 144) & 0xFFFFFFFF, $l10, $l10, 1492305251);
$t51 = __loadI32($l4 + 144);
$l11 = $t51;
__storeI32($l0 + 4752, $l11);
$t52 = __loadI64($l4 + 152);
__storeI64($l0 + 4760, $t52);
$t53 = __loadI64($l4 + 160);
__storeI64($l0 + 4768, $t53);
} while (false);
F177::run(((($l11 + (__mul32($l2, 896))) & 0xFFFFFFFF) + 712) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, $l1);
$t54 = __loadI64($l4 + 112);
$t55 = ($t54 < 1);
if ($t55) { break 1; }
F61::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
$t56 = __loadI64($l0 + 4736);
$l7 = $t56;
$t57 = !__ltu64($l6, $l7);
if ($t57) { break 6; }
$l9 = ((1.0) - $l8) * $l9;
do {
$t58 = __loadI32($l0 + 4728);
$l1 = ($t58 + (__mul32($l5, 672))) & 0xFFFFFFFF;
$t59 = __loadI64((($l1 + 304) & 0xFFFFFFFF));
$l10 = $t59;
$t60 = __loadI64((($l1 + 296) & 0xFFFFFFFF));
$t61 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t60) === 0);
if ($t61) { break 1; }
$l11 = ($l0 + 4480) & 0xFFFFFFFF;
$l1 = ($l1 + 288) & 0xFFFFFFFF;
$t62 = F872::run($l11, $l1);
$t63 = $t62 & 1;
if ($t63) { break 1; }
$l14 = ($l3 * $l8) + $l9;
$t64 = __loadI32($l0 + 4824);
$l15 = $t64;
$t65 = __loadI64($l0 + 4832);
$l7 = $t65;
$l13 = ($l7 & 0xFFFFFFFF);
do {
$t66 = __loadI64($l0 + 4840);
$l10 = $t66;
$t67 = __ltu64($l7, $l10);
if ($t67) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l15, $l7, $l10, 16, 1492305251);
$t68 = __loadI32($l4 + 16);
$l15 = $t68;
$t69 = __loadI64($l4 + 24);
$l10 = $t69;
__storeI64($l0 + 4824, 0);
__storeI64($l0 + 4840, $l10);
__storeI32($l0 + 4824, $l15);
} while (false);
$l15 = ($l15 + (($l13 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l15 + 8, $l2);
__storeF64($l15, $l14);
__storeI64($l0 + 4832, __add64($l7, 1));
$t70 = __loadI64($l1);
__storeI64($l4 + 72, $t70);
$t71 = __loadI64($l1 + 8);
__storeI64($l4 + 80, $t71);
$t72 = __loadI64($l1 + 16);
$l7 = $t72;
__storeI64($l4 + 88, $l7);
do {
do {
$t73 = ($l7 > 0);
if ($t73) { break 1; }
$t74 = ($l7 !== -5764607523034234880);
if ($t74) { break 2; }
} while (false);
F179::run(($l4 + 72) & 0xFFFFFFFF);
$t75 = __loadI64($l4 + 88);
$l7 = $t75;
} while (false);
$t76 = __loadI32($l4 + 72);
$t77 = __loadI32($l4 + 76);
$t78 = __loadI64($l4 + 80);
F403::run($l11, $t76, $t77, $t78, $l7, $l13);
$t79 = __loadI64($l0 + 4736);
$l7 = $t79;
} while (false);
$t80 = !__ltu64($l6, $l7);
if ($t80) { break 7; }
$t81 = __loadI32($l0 + 4728);
$l1 = ($t81 + (__mul32($l5, 672))) & 0xFFFFFFFF;
$t82 = __loadI328U($l1 + 669);
$l5 = $t82;
$t83 = ($l5 === 0);
if ($t83) { break 1; }
$t84 = __loadI64((($l1 + 376) & 0xFFFFFFFF));
$l6 = $t84;
$t85 = __loadI64((($l1 + 368) & 0xFFFFFFFF));
$t86 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t85) === 0);
if ($t86) { break 1; }
$t87 = __loadI64($l1 + 376);
$l6 = $t87;
__storeI64($l4 + 48, $l6);
$t88 = __loadI64($l1 + 368);
__storeI64($l4 + 40, $t88);
$t89 = __loadI64($l1 + 360);
__storeI64($l4 + 32, $t89);
$l3 = ($l3 * $l8) + $l9;
do {
do {
$t90 = ($l6 > 0);
if ($t90) { break 1; }
$t91 = ($l6 !== -5764607523034234880);
if ($t91) { break 2; }
} while (false);
F179::run(($l4 + 32) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 69, $l5);
__storeI32($l4 + 64, $l2);
__storeF64($l4 + 56, $l3);
$t92 = __loadI328U($l1 + 668);
__storeI328($l4 + 68, $t92);
$t93 = __loadI32($l0 + 4848);
$l2 = $t93;
do {
$t94 = __loadI64($l0 + 4856);
$l6 = $t94;
$t95 = __loadI64($l0 + 4864);
$l7 = $t95;
$t96 = __ltu64($l6, $l7);
if ($t96) { break 1; }
F68::run($l4, $l2, $l6, $l7, 40, 1492305251);
$t97 = __loadI32($l4);
$l2 = $t97;
$t98 = __loadI64($l4 + 8);
$l7 = $t98;
__storeI64($l0 + 4848, 0);
__storeI64($l0 + 4864, $l7);
__storeI32($l0 + 4848, $l2);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + (__mul32((($l6 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, 40);
__storeI64($l0 + 4856, __add64($l6, 1));
} while (false);
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
return;
} while (false);
F41::run(746152625, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(746152625, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(746152625, 62);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(746152625, 121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(746152625, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(746152625, 174);
throw new \RuntimeException('wasm trap: unreachable');
}
}
