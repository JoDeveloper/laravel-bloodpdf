<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1503 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l10 = ($__bloodpdfEngineG0 - 1056) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__fill($__bloodpdfEngineM, ($l10 + 896) & 0xFFFFFFFF, 0, 112);
do {
do {
do {
do {
$t0 = __loadI64($l0 + 1512);
$l11 = $l2;
$t1 = !__ltu64($l11, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 1504);
$t3 = __loadI328U((($t2 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 27);
$l12 = $t3;
F189::run(($l10 + 120) & 0xFFFFFFFF, ($l0 + 1360) & 0xFFFFFFFF, $l2);
$t4 = __loadI64($l10 + 136);
$l13 = $t4;
__storeI64($l10 + 1024, $l13);
$t5 = __loadI64($l10 + 128);
$l14 = $t5;
__storeI64($l10 + 1016, $l14);
$t6 = __loadI32($l10 + 124);
__storeI32($l10 + 1012, $t6);
$t7 = __loadI32($l10 + 120);
$l15 = $t7;
__storeI32($l10 + 1008, $l15);
do {
$l16 = (int)(($l13 < -6917529027641081856));
$l14 = ($l16) ? ((__shru64($l13, 56)) & 31) : $l14;
$t8 = ($l14 !== 4);
if ($t8) { break 1; }
$t9 = __loadI32((($l16) ? (($l10 + 1008) & 0xFFFFFFFF) : $l15));
$t10 = ($t9 !== 1752457581);
if ($t10) { break 1; }
do {
$t11 = ($l13 < 1);
if ($t11) { break 1; }
F61::run(($l10 + 1008) & 0xFFFFFFFF);
} while (false);
F1384::run(($l10 + 896) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
__copy($__bloodpdfEngineM, ($l10 + 792) & 0xFFFFFFFF, ($l10 + 896) & 0xFFFFFFFF, 104);
$t12 = __loadI32($l9);
$l0 = $t12;
do {
$t13 = __loadI64($l9 + 8);
$l13 = $t13;
$t14 = __loadI64($l9 + 16);
$l14 = $t14;
$t15 = __ltu64($l13, $l14);
if ($t15) { break 1; }
F68::run(($l10 + 8) & 0xFFFFFFFF, $l0, $l13, $l14, 104, 3000869945);
$t16 = __loadI32($l10 + 8);
$l0 = $t16;
$t17 = __loadI64($l10 + 16);
$l14 = $t17;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l14);
__storeI32($l9, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 792) & 0xFFFFFFFF, 104);
__storeI64($l9 + 8, __add64($l13, 1));
break 5;
} while (false);
do {
$t18 = F190::run(($l10 + 1008) & 0xFFFFFFFF, $l12);
$t19 = (($t18 & 1) === 0);
if ($t19) { break 1; }
do {
$t20 = ($l13 < 1);
if ($t20) { break 1; }
F61::run(($l10 + 1008) & 0xFFFFFFFF);
} while (false);
F191::run(($l10 + 688) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
$t21 = __loadI32($l9);
$l0 = $t21;
do {
$t22 = __loadI64($l9 + 8);
$l13 = $t22;
$t23 = __loadI64($l9 + 16);
$l14 = $t23;
$t24 = __ltu64($l13, $l14);
if ($t24) { break 1; }
F68::run(($l10 + 24) & 0xFFFFFFFF, $l0, $l13, $l14, 104, 3000869945);
$t25 = __loadI32($l10 + 24);
$l0 = $t25;
$t26 = __loadI64($l10 + 32);
$l14 = $t26;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l14);
__storeI32($l9, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 688) & 0xFFFFFFFF, 104);
__storeI64($l9 + 8, __add64($l13, 1));
break 5;
} while (false);
do {
$t27 = ($l14 !== 3);
if ($t27) { break 1; }
$t28 = F20::run((($l13 < -6917529027641081856)) ? (($l10 + 1008) & 0xFFFFFFFF) : $l15, 269543, 3);
$t29 = $t28;
if ($t29) { break 1; }
do {
$t30 = ($l13 < 1);
if ($t30) { break 1; }
F61::run(($l10 + 1008) & 0xFFFFFFFF);
} while (false);
F192::run(($l10 + 584) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
$t31 = __loadI32($l9);
$l0 = $t31;
do {
$t32 = __loadI64($l9 + 8);
$l13 = $t32;
$t33 = __loadI64($l9 + 16);
$l14 = $t33;
$t34 = __ltu64($l13, $l14);
if ($t34) { break 1; }
F68::run(($l10 + 40) & 0xFFFFFFFF, $l0, $l13, $l14, 104, 3000869945);
$t35 = __loadI32($l10 + 40);
$l0 = $t35;
$t36 = __loadI64($l10 + 48);
$l14 = $t36;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l14);
__storeI32($l9, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 584) & 0xFFFFFFFF, 104);
__storeI64($l9 + 8, __add64($l13, 1));
break 5;
} while (false);
$t37 = F193::run(($l10 + 1008) & 0xFFFFFFFF);
$l12 = $t37;
do {
$t38 = ($l13 < 1);
if ($t38) { break 1; }
F61::run(($l10 + 1008) & 0xFFFFFFFF);
} while (false);
do {
$t39 = (($l12 & 1) === 0);
if ($t39) { break 1; }
F194::run(($l10 + 480) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5);
$t40 = __loadI32($l9);
$l0 = $t40;
do {
$t41 = __loadI64($l9 + 8);
$l13 = $t41;
$t42 = __loadI64($l9 + 16);
$l14 = $t42;
$t43 = __ltu64($l13, $l14);
if ($t43) { break 1; }
F68::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l13, $l14, 104, 3000869945);
$t44 = __loadI32($l10 + 56);
$l0 = $t44;
$t45 = __loadI64($l10 + 64);
$l14 = $t45;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l14);
__storeI32($l9, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 480) & 0xFFFFFFFF, 104);
__storeI64($l9 + 8, __add64($l13, 1));
break 5;
} while (false);
$l12 = 0;
do {
$t46 = __loadI64($l0 + 1344);
$t47 = !__ltu64($l11, $t46);
if ($t47) { break 1; }
$t48 = __loadI32($l0 + 1336);
$t49 = __loadI32((($t48 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t49;
} while (false);
do {
$t50 = F1506::run($l0, $l12, $l3, $l4);
$l15 = $t50;
$t51 = ($l15 === $l12);
if ($t51) { break 1; }
$t52 = __loadI64($l0 + 1344);
$l13 = $t52;
$t53 = !__ltu64($l11, $l13);
if ($t53) { break 3; }
$t54 = __loadI32($l0 + 1336);
$l12 = $t54;
do {
$t55 = __loadI64($l0 + 1352);
$t56 = ($t55 !== 0);
if ($t56) { break 1; }
__storeI64($l10 + 1032, 0);
__storeI64($l10 + 1048, 0);
__storeI64($l10 + 1040, $l13);
__storeI32($l10 + 1032, $l12);
F169::run(($l10 + 1032) & 0xFFFFFFFF, $l13, $l13, 3000869945);
$t57 = __loadI32($l10 + 1032);
$l12 = $t57;
__storeI32($l0 + 1336, $l12);
$t58 = __loadI64($l10 + 1040);
__storeI64($l0 + 1344, $t58);
$t59 = __loadI64($l10 + 1048);
__storeI64($l0 + 1352, $t59);
} while (false);
__storeI32((($l12 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
} while (false);
$t60 = __loadI64($l0 + 264);
$t61 = !__ltu64($l15, $t60);
if ($t61) { break 3; }
do {
$t62 = __loadI32($l0 + 256);
$t63 = __loadI328U((($t62 + (__mul32($l15, 2936))) & 0xFFFFFFFF) + 2851);
$l12 = $t63;
$t64 = ($l12 > 9);
if ($t64) { break 1; }
do {
do {
$l15 = (1 << ($l12 & 31)) & 0xFFFFFFFF;
$t65 = $l15 & 48;
if ($t65) { break 1; }
$t66 = $l15 & 192;
if ($t66) { break 2; }
$t67 = ((((1 << ($l12 & 31)) & 0xFFFFFFFF) & 768) === 0);
if ($t67) { break 3; }
F195::run(($l10 + 168) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
$t68 = __loadI32($l9);
$l0 = $t68;
do {
$t69 = __loadI64($l9 + 8);
$l13 = $t69;
$t70 = __loadI64($l9 + 16);
$l14 = $t70;
$t71 = __ltu64($l13, $l14);
if ($t71) { break 1; }
F68::run(($l10 + 104) & 0xFFFFFFFF, $l0, $l13, $l14, 104, 3000869945);
$t72 = __loadI32($l10 + 104);
$l0 = $t72;
$t73 = __loadI64($l10 + 112);
$l14 = $t73;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l14);
__storeI32($l9, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 168) & 0xFFFFFFFF, 104);
__storeI64($l9 + 8, __add64($l13, 1));
break 7;
} while (false);
$t74 = __loadI328U($l8);
$t75 = __loadF64($l8 + 8);
F200::run(($l10 + 376) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $t74, $t75);
$t76 = __loadI32($l9);
$l0 = $t76;
do {
$t77 = __loadI64($l9 + 8);
$l13 = $t77;
$t78 = __loadI64($l9 + 16);
$l14 = $t78;
$t79 = __ltu64($l13, $l14);
if ($t79) { break 1; }
F68::run(($l10 + 72) & 0xFFFFFFFF, $l0, $l13, $l14, 104, 3000869945);
$t80 = __loadI32($l10 + 72);
$l0 = $t80;
$t81 = __loadI64($l10 + 80);
$l14 = $t81;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l14);
__storeI32($l9, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 376) & 0xFFFFFFFF, 104);
__storeI64($l9 + 8, __add64($l13, 1));
break 6;
} while (false);
$t82 = __loadI328U($l8);
$t83 = __loadF64($l8 + 8);
F201::run(($l10 + 272) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $t82, $t83);
$t84 = __loadI32($l9);
$l0 = $t84;
do {
$t85 = __loadI64($l9 + 8);
$l13 = $t85;
$t86 = __loadI64($l9 + 16);
$l14 = $t86;
$t87 = __ltu64($l13, $l14);
if ($t87) { break 1; }
F68::run(($l10 + 88) & 0xFFFFFFFF, $l0, $l13, $l14, 104, 3000869945);
$t88 = __loadI32($l10 + 88);
$l0 = $t88;
$t89 = __loadI64($l10 + 96);
$l14 = $t89;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l14);
__storeI32($l9, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 272) & 0xFFFFFFFF, 104);
__storeI64($l9 + 8, __add64($l13, 1));
break 5;
} while (false);
__storeI64($l10 + 160, 0);
__storeI64($l10 + 152, 0);
__storeI64($l10 + 144, 0);
F1490::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l10 + 144) & 0xFFFFFFFF, $l9);
break 4;
} while (false);
F41::run(1500434972, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1500434972, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1500434972, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l10 + 1056) & 0xFFFFFFFF;
}
}
