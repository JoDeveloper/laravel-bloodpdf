<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1446 {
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
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l8 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
__storeI64($l8 + 160, 0);
__storeI64($l8 + 152, 0);
__storeI64($l8 + 144, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t0 = ($l9 === $l2);
if ($t0) { break 1; }
$l10 = ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t1 = __loadI64($l10 + 8);
$l11 = $t1;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l12 === $l11);
if ($t2) { break 3; }
$t3 = __loadI32($l10);
F65::run($l8, ($t3 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t4 = __loadI64($l8 + 16);
$l13 = $t4;
__storeI64($l8 + 136, $l13);
$t5 = __loadI64($l8 + 8);
$l14 = $t5;
__storeI64($l8 + 128, $l14);
$t6 = __loadI32($l8 + 4);
__storeI32($l8 + 124, $t6);
$t7 = __loadI32($l8);
$l15 = $t7;
__storeI32($l8 + 120, $l15);
$l16 = (int)(($l13 < -6917529027641081856));
$l17 = ($l16) ? ((__shru64($l13, 56)) & 31) : $l14;
$l18 = ($l17 & 0xFFFFFFFF);
$l19 = __add64($l12, 1);
do {
do {
do {
$t8 = __ltu64(1, $l17);
if ($t8) { break 1; }
do {
$t9 = $l18;
if ($t9 === 0) { break 3; } elseif ($t9 === 1) { break 1; } else { break 3; }
} while (false);
$t10 = __loadI328U((($l16) ? (($l8 + 120) & 0xFFFFFFFF) : $l15));
$t11 = ($t10 === 46);
if ($t11) { break 2; }
} while (false);
$t12 = F66::run(($l8 + 120) & 0xFFFFFFFF, 1243760);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 2; }
} while (false);
$l12 = $l19;
$t14 = ($l13 < 1);
if ($t14) { continue 2; }
F64::run(($l8 + 120) & 0xFFFFFFFF);
$l12 = $l19;
continue 2;
} while (false);
$l20 = ($l16) ? (($l8 + 120) & 0xFFFFFFFF) : $l15;
$t15 = __loadI32($l8 + 144);
$l15 = $t15;
$t16 = __loadI64($l8 + 152);
$l13 = $t16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l13 === 0);
if ($t17) { break 2; }
do {
do {
$t18 = __loadI64((($l15 + 16) & 0xFFFFFFFF));
$l14 = $t18;
$t19 = __loadI64((($l15 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l14 < -6917529027641081856));
$t20 = ((($l16) ? ((__shru64($l14, 56)) & 31) : $t19) !== $l17);
if ($t20) { break 1; }
$t21 = __loadI32($l15);
$t22 = F21::run(($l16) ? $l15 : $t21, $l20, $l18);
$t23 = ($t22 === 0);
if ($t23) { break 2; }
} while (false);
$l13 = __add64($l13, -1);
$l15 = ($l15 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t24 = __loadI64($l15 + 24);
$l13 = $t24;
$t25 = __loadI64($l15 + 32);
$l14 = $t25;
$t26 = __loadI64($l15 + 40);
$l17 = $t26;
$t27 = __loadI64($l15 + 48);
$l21 = $t27;
F64::run($l15);
$t28 = __loadI64($l8 + 136);
__storeI64($l15 + 16, $t28);
$t29 = __loadI64($l8 + 128);
__storeI64($l15 + 8, $t29);
$t30 = __loadI64($l8 + 120);
__storeI64($l15, $t30);
__storeI64($l15 + 48, (__ltu64($l21, $l12)) ? $l12 : $l21);
__storeI64($l15 + 40, (__ltu64($l12, $l17)) ? $l12 : $l17);
__storeI64($l15 + 32, (__ltu64($l14, $l9)) ? $l9 : $l14);
__storeI64($l15 + 24, (__ltu64($l9, $l13)) ? $l9 : $l13);
$l12 = $l19;
continue 2;
} while (false);
$t31 = F74::run(($l8 + 144) & 0xFFFFFFFF, 56, 47610947);
$l15 = $t31;
__storeI64($l15 + 48, $l12);
__storeI64($l15 + 40, $l12);
__storeI64($l15 + 32, $l9);
__storeI64($l15 + 24, $l9);
$t32 = __loadI64($l8 + 136);
__storeI64($l15 + 16, $t32);
$t33 = __loadI64($l8 + 128);
__storeI64($l15 + 8, $t33);
$t34 = __loadI64($l8 + 120);
__storeI64($l15, $t34);
$l12 = $l19;
continue 1;
}
} while (false);
do {
$t35 = __loadI64($l8 + 152);
$l13 = $t35;
$t36 = ($l13 === 0);
if ($t36) { break 1; }
do {
$t37 = __loadI64($l6 + 8);
$l14 = $t37;
$l17 = (__ltu64($l3, $l4)) ? $l4 : $l3;
$t38 = __ltu64($l17, $l14);
if ($t38) { break 1; }
F2475::run($l6, __add64((__sub64($l17, $l14)), 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = __loadI64($l6 + 8);
$l14 = $t39;
$t40 = __ltu64($l17, $l14);
if ($t40) { break 2; }
$t41 = F74::run($l6, 24, 47610947);
$l15 = $t41;
__storeI64($l15 + 16, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15, 0);
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
$l12 = __add64($l5, 1);
$t42 = ($l12 === 0);
if ($t42) { break 1; }
do {
$t43 = __loadI64($l7 + 8);
$l17 = $t43;
$t44 = !__ltu64($l17, $l12);
if ($t44) { break 1; }
F2475::run($l7, __sub64($l12, $l17));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = __loadI64($l7 + 8);
$l17 = $t45;
$t46 = !__ltu64($l17, $l12);
if ($t46) { break 2; }
$t47 = F74::run($l7, 24, 47610947);
$l15 = $t47;
__storeI64($l15 + 16, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15, 0);
continue 1;
}
} while (false);
$t48 = __loadI32($l7);
$l22 = $t48;
$t49 = __loadI32($l6);
$l1 = $t49;
$t50 = __loadI64($l7 + 16);
$l2 = $t50;
$t51 = __loadI64($l6 + 16);
$l21 = $t51;
$l10 = (($l8 + 24) & 0xFFFFFFFF) | 4;
$l20 = (($l8 + 48) & 0xFFFFFFFF) | 4;
$l18 = (($l8 + 72) & 0xFFFFFFFF) | 4;
$l16 = (($l8 + 96) & 0xFFFFFFFF) | 4;
$t52 = __loadI32($l8 + 144);
$l15 = $t52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t53 = ($l13 === 0);
if ($t53) { break 7; }
$t54 = __loadI64((($l15 + 48) & 0xFFFFFFFF));
$l12 = $t54;
$t55 = __loadI64((($l15 + 32) & 0xFFFFFFFF));
$l11 = $t55;
$t56 = __loadI64((($l15 + 24) & 0xFFFFFFFF));
$l19 = $t56;
do {
$t57 = __loadI64((($l15 + 40) & 0xFFFFFFFF));
$l9 = $t57;
$t58 = !__ltu64($l9, $l14);
if ($t58) { break 1; }
__storeI64($l16, 0);
__storeI64($l16 + 8, 0);
__storeI32($l16 + 16, 0);
__storeI32($l8 + 96, 1097374);
F193::run($l15, ($l8 + 96) & 0xFFFFFFFF);
F188::run(($l8 + 96) & 0xFFFFFFFF, 1050811, 6, 47610947);
$l23 = ($l9 & 0xFFFFFFFF);
$t59 = __loadI64($l8 + 112);
$l9 = $t59;
$t60 = __loadI64($l8 + 104);
$l4 = $t60;
$t61 = __loadI32($l8 + 100);
$l24 = $t61;
$t62 = __loadI32($l8 + 96);
$l25 = $t62;
do {
$t63 = ($l21 !== 0);
if ($t63) { break 1; }
__storeI64($l8 + 184, 0);
__storeI64($l8 + 176, $l14);
__storeI32($l8 + 172, 0);
__storeI32($l8 + 168, $l1);
F2476::run(($l8 + 168) & 0xFFFFFFFF, $l14, $l14);
$t64 = __loadI32($l8 + 168);
$l1 = $t64;
$t65 = __loadI64($l8 + 176);
$l14 = $t65;
$t66 = __loadI64($l8 + 184);
$l21 = $t66;
__storeI64($l6 + 16, $l21);
__storeI64($l6 + 8, $l14);
__storeI32($l6 + 4, 0);
__storeI32($l6, $l1);
} while (false);
F2127::run(($l1 + (__mul32($l23, 24))) & 0xFFFFFFFF, $l25, $l24, $l4, $l9);
} while (false);
$l12 = __add64($l12, 1);
$t67 = ($l12 === 0);
if ($t67) { break 3; }
do {
$t68 = !__ltu64($l12, $l14);
if ($t68) { break 1; }
__storeI64($l18, 0);
__storeI64($l18 + 8, 0);
__storeI32($l18 + 16, 0);
__storeI32($l8 + 72, 1097374);
F193::run($l15, ($l8 + 72) & 0xFFFFFFFF);
F188::run(($l8 + 72) & 0xFFFFFFFF, 1059338, 4, 47610947);
$t69 = !__ltu64($l12, $l14);
if ($t69) { break 5; }
$l23 = ($l12 & 0xFFFFFFFF);
$t70 = __loadI64($l8 + 88);
$l12 = $t70;
$t71 = __loadI64($l8 + 80);
$l9 = $t71;
$t72 = __loadI32($l8 + 76);
$l24 = $t72;
$t73 = __loadI32($l8 + 72);
$l25 = $t73;
do {
$t74 = ($l21 !== 0);
if ($t74) { break 1; }
__storeI64($l8 + 184, 0);
__storeI64($l8 + 176, $l14);
__storeI32($l8 + 172, 0);
__storeI32($l8 + 168, $l1);
F2476::run(($l8 + 168) & 0xFFFFFFFF, $l14, $l14);
$t75 = __loadI32($l8 + 168);
$l1 = $t75;
$t76 = __loadI64($l8 + 176);
$l14 = $t76;
$t77 = __loadI64($l8 + 184);
$l21 = $t77;
__storeI64($l6 + 16, $l21);
__storeI64($l6 + 8, $l14);
__storeI32($l6 + 4, 0);
__storeI32($l6, $l1);
} while (false);
F2127::run(($l1 + (__mul32($l23, 24))) & 0xFFFFFFFF, $l25, $l24, $l9, $l12);
} while (false);
do {
$t78 = !__ltu64($l19, $l17);
if ($t78) { break 1; }
__storeI64($l20, 0);
__storeI64($l20 + 8, 0);
__storeI32($l20 + 16, 0);
__storeI32($l8 + 48, 1097374);
F193::run($l15, ($l8 + 48) & 0xFFFFFFFF);
F188::run(($l8 + 48) & 0xFFFFFFFF, 1050811, 6, 47610947);
$l23 = ($l19 & 0xFFFFFFFF);
$t79 = __loadI64($l8 + 64);
$l12 = $t79;
$t80 = __loadI64($l8 + 56);
$l19 = $t80;
$t81 = __loadI32($l8 + 52);
$l24 = $t81;
$t82 = __loadI32($l8 + 48);
$l25 = $t82;
do {
$t83 = ($l2 !== 0);
if ($t83) { break 1; }
__storeI64($l8 + 184, 0);
__storeI64($l8 + 176, $l17);
__storeI32($l8 + 172, 0);
__storeI32($l8 + 168, $l22);
F2476::run(($l8 + 168) & 0xFFFFFFFF, $l17, $l17);
$t84 = __loadI32($l8 + 168);
$l22 = $t84;
$t85 = __loadI64($l8 + 176);
$l17 = $t85;
$t86 = __loadI64($l8 + 184);
$l2 = $t86;
__storeI64($l7 + 16, $l2);
__storeI64($l7 + 8, $l17);
__storeI32($l7 + 4, 0);
__storeI32($l7, $l22);
} while (false);
F2127::run(($l22 + (__mul32($l23, 24))) & 0xFFFFFFFF, $l25, $l24, $l19, $l12);
} while (false);
$l12 = __add64($l11, 1);
$t87 = ($l12 === 0);
if ($t87) { break 5; }
do {
$t88 = !__ltu64($l12, $l17);
if ($t88) { break 1; }
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI32($l10 + 16, 0);
__storeI32($l8 + 24, 1097374);
F193::run($l15, ($l8 + 24) & 0xFFFFFFFF);
F188::run(($l8 + 24) & 0xFFFFFFFF, 1059338, 4, 47610947);
$t89 = !__ltu64($l12, $l17);
if ($t89) { break 7; }
$l23 = ($l12 & 0xFFFFFFFF);
$t90 = __loadI64($l8 + 40);
$l12 = $t90;
$t91 = __loadI64($l8 + 32);
$l19 = $t91;
$t92 = __loadI32($l8 + 28);
$l24 = $t92;
$t93 = __loadI32($l8 + 24);
$l25 = $t93;
do {
$t94 = ($l2 !== 0);
if ($t94) { break 1; }
__storeI64($l8 + 184, 0);
__storeI64($l8 + 176, $l17);
__storeI32($l8 + 172, 0);
__storeI32($l8 + 168, $l22);
F2476::run(($l8 + 168) & 0xFFFFFFFF, $l17, $l17);
$t95 = __loadI32($l8 + 168);
$l22 = $t95;
$t96 = __loadI64($l8 + 176);
$l17 = $t96;
$t97 = __loadI64($l8 + 184);
$l2 = $t97;
__storeI64($l7 + 16, $l2);
__storeI64($l7 + 8, $l17);
__storeI32($l7 + 4, 0);
__storeI32($l7, $l22);
} while (false);
F2127::run(($l22 + (__mul32($l23, 24))) & 0xFFFFFFFF, $l25, $l24, $l19, $l12);
} while (false);
$l13 = __add64($l13, -1);
$l15 = ($l15 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(23805473, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(23805473, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(23805473, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(23805473, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(23805473, 241);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t98 = __loadI64($l8 + 160);
__storeI64($l0 + 16, $t98);
$t99 = __loadI64($l8 + 152);
__storeI64($l0 + 8, $t99);
$t100 = __loadI64($l8 + 144);
__storeI64($l0, $t100);
$__bloodpdfEngineG0 = ($l8 + 192) & 0xFFFFFFFF;
return;
} while (false);
$l9 = __add64($l9, 1);
continue 1;
}
}
}
