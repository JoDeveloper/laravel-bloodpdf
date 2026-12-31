<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2147 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
$t0 = !__ltu64($l2, $l1);
if ($t0) { break 1; }
do {
do {
do {
do {
do {
do {
$l8 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1 = __loadI328U($l8);
$l9 = $t1;
$t2 = ($l9 === 45);
if ($t2) { break 1; }
$t3 = (((($l9 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t3) { break 2; }
} while (false);
$t4 = __ltu64((__sub64($l1, $l2)), 10);
if ($t4) { break 5; }
$l7 = __add64($l2, (((int)(($l9 === 45)))));
$l9 = ($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = __loadI328U($l9);
$l10 = $t5;
$t6 = (((($l10 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t6) { break 5; }
$t7 = __loadI64($l9);
$l11 = $t7;
$l11 = __shru64((__ctz64((((__add64($l11, 5063812098665367110)) | (__add64($l11, -3472328296227680304))) & -9187201950435737472))), 3);
$l7 = __add64($l11, $l7);
$t8 = __loadI328U((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t8;
do {
$t9 = (($l10 & 255) !== 48);
if ($t9) { break 1; }
$t10 = ($l11 !== 1);
if ($t10) { break 6; }
} while (false);
do {
$t11 = ($l9 === 44);
if ($t11) { break 1; }
$t12 = ($l9 === ($l3 & 255));
if ($t12) { break 1; }
$l10 = ($l9 + 4294967287) & 0xFFFFFFFF;
$t13 = ($l10 > 23);
if ($t13) { break 5; }
$t14 = ((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 8388627) === 0);
if ($t14) { break 5; }
} while (false);
$t15 = __ltu64($l1, $l7);
if ($t15) { break 2; }
F2132::run(($l6 + 24) & 0xFFFFFFFF, $l8, __sub64($l7, $l2), 2248119431);
$t16 = __loadI32($l4);
$l0 = $t16;
$t17 = __loadI64($l6 + 40);
$l1 = $t17;
$t18 = __loadI64($l6 + 32);
$l11 = $t18;
$t19 = __loadI32($l6 + 28);
$l3 = $t19;
$t20 = __loadI32($l6 + 24);
$l8 = $t20;
do {
$t21 = __loadI64($l4 + 8);
$l2 = $t21;
$t22 = __loadI64($l4 + 16);
$l12 = $t22;
$t23 = __ltu64($l2, $l12);
if ($t23) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l0, $l2, $l12, 56, 2248119431);
$t24 = __loadI32($l6 + 8);
$l0 = $t24;
$t25 = __loadI64($l6 + 16);
$l12 = $t25;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l12);
__storeI32($l4, $l0);
} while (false);
__storeI328($l5, $l9);
__storeI64($l4 + 8, __add64($l2, 1));
$l0 = ($l0 + (__mul32((($l2 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l0 + 24, $l1);
__storeI64($l0 + 16, $l11);
__storeI32($l0 + 12, $l3);
__storeI32($l0 + 8, $l8);
__storeI328($l0, 2);
break 6;
} while (false);
$l11 = __sub64($l1, $l2);
do {
$t26 = ($l9 !== 34);
if ($t26) { break 1; }
$t27 = __ltu64($l11, 2);
if ($t27) { break 1; }
$l12 = __add64($l2, 1);
$t28 = F2073::run($l0, $l1, $l12);
$l11 = $t28;
$t29 = !__ltu64($l11, $l1);
if ($t29) { break 6; }
$t30 = __loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t31 = ($t30 !== 34);
if ($t31) { break 6; }
$t32 = !__ltu64($l2, $l11);
if ($t32) { break 3; }
F2132::run(($l6 + 104) & 0xFFFFFFFF, ($l0 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l11, $l12), 2248119431);
$t33 = __loadI32($l4);
$l9 = $t33;
$t34 = __loadI64($l6 + 120);
$l7 = $t34;
$t35 = __loadI64($l6 + 112);
$l12 = $t35;
$t36 = __loadI32($l6 + 108);
$l3 = $t36;
$t37 = __loadI32($l6 + 104);
$l8 = $t37;
do {
$t38 = __loadI64($l4 + 8);
$l2 = $t38;
$t39 = __loadI64($l4 + 16);
$l13 = $t39;
$t40 = __ltu64($l2, $l13);
if ($t40) { break 1; }
F68::run(($l6 + 88) & 0xFFFFFFFF, $l9, $l2, $l13, 56, 2248119431);
$t41 = __loadI32($l6 + 88);
$l9 = $t41;
$t42 = __loadI64($l6 + 96);
$l13 = $t42;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l13);
__storeI32($l4, $l9);
} while (false);
__storeI64($l4 + 8, __add64($l2, 1));
$l4 = ($l9 + (__mul32((($l2 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l4 + 24, $l7);
__storeI64($l4 + 16, $l12);
__storeI32($l4 + 12, $l3);
__storeI32($l4 + 8, $l8);
__storeI328($l4, 3);
$l4 = 0;
do {
$l7 = __add64($l11, 1);
$t43 = !__ltu64($l7, $l1);
if ($t43) { break 1; }
$t44 = __loadI328U((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = $t44;
} while (false);
__storeI328($l5, $l4);
break 6;
} while (false);
$l10 = ($l9 + 4294967194) & 0xFFFFFFFF;
$t45 = (($l10 & 255) > 14);
if ($t45) { break 5; }
do {
$t46 = (((1 << (($l10 & 255) & 63)) & 16385) === 0);
if ($t46) { break 1; }
$l1 = ((int)(($l9 !== 116)));
$l12 = $l1 | 4;
$t47 = !__ltu64($l12, $l11);
if ($t47) { break 6; }
$t48 = __loadI32((($l0 + (((__add64($l2, $l1)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = (int)(($l9 === 116));
$t49 = ($t48 !== (($l9) ? 1702195828 : 1702063201));
if ($t49) { break 6; }
do {
$l1 = __add64($l12, $l2);
$t50 = __loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l0 = $t50;
$t51 = ($l0 === 44);
if ($t51) { break 1; }
$t52 = ($l0 === ($l3 & 255));
if ($t52) { break 1; }
$l3 = ($l0 + 4294967287) & 0xFFFFFFFF;
$t53 = ($l3 > 23);
if ($t53) { break 7; }
$t54 = ((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 8388627) === 0);
if ($t54) { break 7; }
} while (false);
$t55 = __loadI32($l4);
$l3 = $t55;
do {
$t56 = __loadI64($l4 + 8);
$l2 = $t56;
$t57 = __loadI64($l4 + 16);
$l7 = $t57;
$t58 = __ltu64($l2, $l7);
if ($t58) { break 1; }
F68::run(($l6 + 144) & 0xFFFFFFFF, $l3, $l2, $l7, 56, 2248119431);
$t59 = __loadI32($l6 + 144);
$l3 = $t59;
$t60 = __loadI64($l6 + 152);
$l7 = $t60;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l7);
__storeI32($l4, $l3);
} while (false);
__storeI328($l5, $l0);
__storeI64($l4 + 8, __add64($l2, 1));
$l0 = ($l3 + (__mul32((($l2 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI328($l0 + 8, $l9);
__storeI328($l0, 1);
$l7 = $l1;
break 6;
} while (false);
$t61 = ($l9 !== 110);
if ($t61) { break 5; }
$t62 = __ltu64($l11, 5);
if ($t62) { break 5; }
$t63 = __loadI32($l8);
$t64 = ($t63 !== 1819047278);
if ($t64) { break 5; }
do {
$l1 = __add64($l2, 4);
$t65 = __loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l0 = $t65;
$t66 = ($l0 === 44);
if ($t66) { break 1; }
$t67 = ($l0 === ($l3 & 255));
if ($t67) { break 1; }
$l9 = ($l0 + 4294967287) & 0xFFFFFFFF;
$t68 = ($l9 > 23);
if ($t68) { break 6; }
$t69 = ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388627) === 0);
if ($t69) { break 6; }
} while (false);
$t70 = __loadI32($l4);
$l9 = $t70;
do {
$t71 = __loadI64($l4 + 8);
$l2 = $t71;
$t72 = __loadI64($l4 + 16);
$l7 = $t72;
$t73 = __ltu64($l2, $l7);
if ($t73) { break 1; }
F68::run(($l6 + 128) & 0xFFFFFFFF, $l9, $l2, $l7, 56, 2248119431);
$t74 = __loadI32($l6 + 128);
$l9 = $t74;
$t75 = __loadI64($l6 + 136);
$l7 = $t75;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l7);
__storeI32($l4, $l9);
} while (false);
__storeI328($l5, $l0);
__storeI64($l4 + 8, __add64($l2, 1));
__storeI328((($l9 + (__mul32((($l2 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF), 0);
$l7 = $l1;
break 5;
} while (false);
F41::run(1124059715, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1124059715, 227);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t76 = ($l9 !== 46);
if ($t76) { break 1; }
do {
do {
$l11 = __add64($l7, 1);
$t77 = __ltu64((__sub64($l1, $l11)), 17);
if ($t77) { break 1; }
do {
$t78 = __loadI64((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l12 = $t78;
$l12 = ((__add64($l12, 5063812098665367110)) | (__add64($l12, -3472328296227680304))) & -9187201950435737472;
$t79 = ($l12 === 0);
if ($t79) { break 1; }
$l7 = __add64((__shru64((__ctz64($l12)), 3)), $l11);
break 3;
} while (false);
do {
$l13 = __add64($l7, 9);
$t80 = __loadI64((($l0 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l12 = $t80;
$l12 = ((__add64($l12, 5063812098665367110)) | (__add64($l12, -3472328296227680304))) & -9187201950435737472;
$t81 = ($l12 === 0);
if ($t81) { break 1; }
$l7 = __add64((__shru64((__ctz64($l12)), 3)), $l13);
break 3;
} while (false);
$t82 = F2050::run($l0, $l1, __add64($l7, 17));
$l7 = $t82;
break 2;
} while (false);
$t83 = F2050::run($l0, $l1, $l11);
$l7 = $t83;
} while (false);
$t84 = !__ltu64($l11, $l7);
if ($t84) { break 1; }
$t85 = !__ltu64($l7, $l1);
if ($t85) { break 1; }
do {
$t86 = __loadI328U((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t86;
$t87 = ($l9 === 44);
if ($t87) { break 1; }
$t88 = ($l9 === ($l3 & 255));
if ($t88) { break 1; }
$l10 = ($l9 + 4294967287) & 0xFFFFFFFF;
$t89 = ($l10 > 23);
if ($t89) { break 2; }
$t90 = ((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 8388627) === 0);
if ($t90) { break 2; }
} while (false);
F2132::run(($l6 + 64) & 0xFFFFFFFF, $l8, __sub64($l7, $l2), 2248119431);
$t91 = __loadI32($l4);
$l0 = $t91;
$t92 = __loadI64($l6 + 80);
$l1 = $t92;
$t93 = __loadI64($l6 + 72);
$l11 = $t93;
$t94 = __loadI32($l6 + 68);
$l3 = $t94;
$t95 = __loadI32($l6 + 64);
$l8 = $t95;
do {
$t96 = __loadI64($l4 + 8);
$l2 = $t96;
$t97 = __loadI64($l4 + 16);
$l12 = $t97;
$t98 = __ltu64($l2, $l12);
if ($t98) { break 1; }
F68::run(($l6 + 48) & 0xFFFFFFFF, $l0, $l2, $l12, 56, 2248119431);
$t99 = __loadI32($l6 + 48);
$l0 = $t99;
$t100 = __loadI64($l6 + 56);
$l12 = $t100;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l12);
__storeI32($l4, $l0);
} while (false);
__storeI328($l5, $l9);
__storeI64($l4 + 8, __add64($l2, 1));
$l0 = ($l0 + (__mul32((($l2 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l0 + 24, $l1);
__storeI64($l0 + 16, $l11);
__storeI32($l0 + 12, $l3);
__storeI32($l0 + 8, $l8);
__storeI328($l0, 2);
break 2;
} while (false);
$t101 = F2154::run($l0, $l1, $l2, $l3, $l4, $l5);
$l7 = $t101;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 160) & 0xFFFFFFFF;
return $l7;
}
}
