<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1898 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l17 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
$t0 = __loadI64($l8 + 16);
$l18 = $t0;
$t1 = __loadI64($l8 + 8);
$l19 = $t1;
$t2 = __loadI64($l9 + 16);
$l20 = $t2;
$t3 = __loadI64($l9 + 8);
$l21 = $t3;
$t4 = __loadI64($l10 + 16);
$l22 = $t4;
$t5 = __loadI64($l10 + 8);
$l23 = $t5;
$t6 = __loadI64($l11 + 16);
$l24 = $t6;
$t7 = __loadI64($l11 + 8);
$l25 = $t7;
$t8 = __loadI64($l12 + 16);
$l26 = $t8;
$t9 = __loadI64($l12 + 8);
$l27 = $t9;
$t10 = __loadI64($l13 + 16);
$l28 = $t10;
$t11 = __loadI64($l13 + 8);
$l29 = $t11;
$t12 = __loadI64($l14 + 16);
$l30 = $t12;
$t13 = __loadI64($l14 + 8);
$l31 = $t13;
$t14 = __loadI64($l15 + 16);
$l32 = $t14;
$t15 = __loadI64($l15 + 8);
$l33 = $t15;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t16 = ($l34 === $l1);
if ($t16) { break 1; }
do {
$t17 = __loadI64($l4 + 392);
$t18 = __loadI32((($l0 + (((($l34 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l35 = $t18;
$t19 = !__ltu64($l35, $t17);
if ($t19) { break 1; }
$l34 = __add64($l34, 1);
$t20 = __loadI32($l4 + 384);
$l36 = ($t20 + (__mul32($l35, 144))) & 0xFFFFFFFF;
$t21 = __loadI64((($l36 + 112) & 0xFFFFFFFF));
$l37 = $t21;
$t22 = ($l37 === 0);
if ($t22) { break 3; }
$t23 = __loadI32($l36 + 104);
$l38 = $t23;
$t24 = ($l7 === 0);
if ($t24) { continue 4; }
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l39 === $l37);
if ($t25) { break 4; }
$l40 = ($l38 + (__mul32((($l39 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t26 = __loadI64($l40 + 16);
$l41 = $t26;
$t27 = __loadI64($l40 + 8);
$l42 = (int)(($l41 < -6917529027641081856));
$l43 = ($l42) ? ((__shru64($l41, 56)) & 31) : $t27;
$l44 = ($l43 & 0xFFFFFFFF);
$l39 = __add64($l39, 1);
$l45 = ($l40 + 24) & 0xFFFFFFFF;
$l46 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l46 < 1);
if ($t28) { continue 6; }
$l46 = __add64($l46, -1);
$l47 = ($l6 + (__mul32((($l46 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
do {
do {
$t29 = ($l43 === 0);
if ($t29) { break 1; }
$t30 = __loadI64($l47 + 16);
$l41 = $t30;
$t31 = __loadI64($l47 + 8);
$t32 = (((($l41 < -6917529027641081856)) ? ((__shru64($l41, 56)) & 31) : $t31) === 0);
if ($t32) { continue 3; }
F64::run(($l17 + 136) & 0xFFFFFFFF, $l47);
$t33 = __loadI32($l40);
$l48 = ($l42) ? $l40 : $t33;
$t34 = __loadI64($l17 + 152);
$l49 = $t34;
$t35 = __loadI64($l17 + 144);
$l50 = $t35;
$l41 = $l50;
$t36 = __loadI32($l17 + 136);
$l51 = $t36;
$l52 = $l51;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = ($l41 === 0);
if ($t37) { break 3; }
do {
do {
$t38 = __loadI64((($l52 + 16) & 0xFFFFFFFF));
$l53 = $t38;
$t39 = __loadI64((($l52 + 8) & 0xFFFFFFFF));
$l54 = (int)(($l53 < -6917529027641081856));
$t40 = ((($l54) ? ((__shru64($l53, 56)) & 31) : $t39) !== $l43);
if ($t40) { break 1; }
$t41 = __loadI32($l52);
$t42 = F20::run(($l54) ? $l52 : $t41, $l48, $l44);
$t43 = ($t42 === 0);
if ($t43) { break 2; }
} while (false);
$l41 = __add64($l41, -1);
$l52 = ($l52 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F69::run($l51, $l50, $l49);
} while (false);
$t44 = __loadF64($l47 + 24);
$t45 = __loadF64($l47 + 32);
$t46 = __loadI328U($l47 + 44);
$t47 = F1651::run($l45, $t44, $t45, 1, $t46, 0);
$t48 = (($t47 & 1) === 0);
if ($t48) { continue 7; }
continue 3;
} while (false);
F69::run($l51, $l50, $l49);
continue 1;
}
break;
}
} while (false);
F41::run(1165507283, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l17 + 160) & 0xFFFFFFFF;
return;
} while (false);
do {
$t49 = __loadI328U($l36 + 139);
$t50 = $t49;
if ($t50) { break 1; }
__storeI32($l17 + 136, 32768);
$t51 = F1691::run($l2, $l3, $l5, $l36, 0, ($l17 + 136) & 0xFFFFFFFF);
$t52 = (($t51 & 1) === 0);
if ($t52) { continue 2; }
} while (false);
do {
$t53 = __loadI328U($l36 + 137);
$t54 = ($t53 !== 1);
if ($t54) { break 1; }
__storeI328($l16, 1);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t55 = __loadI328U($l36 + 76);
$t56 = $t55;
if ($t56 === 0) { break 1; } elseif ($t56 === 1) { break 2; } elseif ($t56 === 2) { break 3; } elseif ($t56 === 3) { break 4; } elseif ($t56 === 4) { break 5; } elseif ($t56 === 5) { break 6; } elseif ($t56 === 6) { break 7; } elseif ($t56 === 7) { break 8; } else { break 1; }
} while (false);
$t57 = __loadI32($l8);
$l52 = $t57;
do {
$t58 = __ltu64($l19, $l18);
if ($t58) { break 1; }
F68::run(($l17 + 8) & 0xFFFFFFFF, $l52, $l19, $l18, 4, 2331014567);
$t59 = __loadI32($l17 + 8);
$l52 = $t59;
$t60 = __loadI64($l17 + 16);
$l18 = $t60;
__storeI64($l8, 0);
__storeI64($l8 + 16, $l18);
__storeI32($l8, $l52);
} while (false);
$l41 = __add64($l19, 1);
__storeI64($l8 + 8, $l41);
__storeI32((($l52 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l35);
$l19 = $l41;
continue 8;
} while (false);
$t61 = __loadI32($l9);
$l52 = $t61;
do {
$t62 = __ltu64($l21, $l20);
if ($t62) { break 1; }
F68::run(($l17 + 24) & 0xFFFFFFFF, $l52, $l21, $l20, 4, 2331014567);
$t63 = __loadI32($l17 + 24);
$l52 = $t63;
$t64 = __loadI64($l17 + 32);
$l20 = $t64;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l20);
__storeI32($l9, $l52);
} while (false);
$l41 = __add64($l21, 1);
__storeI64($l9 + 8, $l41);
__storeI32((($l52 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l35);
$l21 = $l41;
continue 7;
} while (false);
$t65 = __loadI32($l10);
$l52 = $t65;
do {
$t66 = __ltu64($l23, $l22);
if ($t66) { break 1; }
F68::run(($l17 + 40) & 0xFFFFFFFF, $l52, $l23, $l22, 4, 2331014567);
$t67 = __loadI32($l17 + 40);
$l52 = $t67;
$t68 = __loadI64($l17 + 48);
$l22 = $t68;
__storeI64($l10, 0);
__storeI64($l10 + 16, $l22);
__storeI32($l10, $l52);
} while (false);
$l41 = __add64($l23, 1);
__storeI64($l10 + 8, $l41);
__storeI32((($l52 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l35);
$l23 = $l41;
continue 6;
} while (false);
$t69 = __loadI32($l11);
$l52 = $t69;
do {
$t70 = __ltu64($l25, $l24);
if ($t70) { break 1; }
F68::run(($l17 + 56) & 0xFFFFFFFF, $l52, $l25, $l24, 4, 2331014567);
$t71 = __loadI32($l17 + 56);
$l52 = $t71;
$t72 = __loadI64($l17 + 64);
$l24 = $t72;
__storeI64($l11, 0);
__storeI64($l11 + 16, $l24);
__storeI32($l11, $l52);
} while (false);
$l41 = __add64($l25, 1);
__storeI64($l11 + 8, $l41);
__storeI32((($l52 + (((($l25 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l35);
$l25 = $l41;
continue 5;
} while (false);
$t73 = __loadI32($l12);
$l52 = $t73;
do {
$t74 = __ltu64($l27, $l26);
if ($t74) { break 1; }
F68::run(($l17 + 72) & 0xFFFFFFFF, $l52, $l27, $l26, 4, 2331014567);
$t75 = __loadI32($l17 + 72);
$l52 = $t75;
$t76 = __loadI64($l17 + 80);
$l26 = $t76;
__storeI64($l12, 0);
__storeI64($l12 + 16, $l26);
__storeI32($l12, $l52);
} while (false);
$l41 = __add64($l27, 1);
__storeI64($l12 + 8, $l41);
__storeI32((($l52 + (((($l27 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l35);
$l27 = $l41;
continue 4;
} while (false);
$t77 = __loadI32($l13);
$l52 = $t77;
do {
$t78 = __ltu64($l29, $l28);
if ($t78) { break 1; }
F68::run(($l17 + 88) & 0xFFFFFFFF, $l52, $l29, $l28, 4, 2331014567);
$t79 = __loadI32($l17 + 88);
$l52 = $t79;
$t80 = __loadI64($l17 + 96);
$l28 = $t80;
__storeI64($l13, 0);
__storeI64($l13 + 16, $l28);
__storeI32($l13, $l52);
} while (false);
$l41 = __add64($l29, 1);
__storeI64($l13 + 8, $l41);
__storeI32((($l52 + (((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l35);
$l29 = $l41;
continue 3;
} while (false);
$t81 = __loadI32($l14);
$l52 = $t81;
do {
$t82 = __ltu64($l31, $l30);
if ($t82) { break 1; }
F68::run(($l17 + 104) & 0xFFFFFFFF, $l52, $l31, $l30, 4, 2331014567);
$t83 = __loadI32($l17 + 104);
$l52 = $t83;
$t84 = __loadI64($l17 + 112);
$l30 = $t84;
__storeI64($l14, 0);
__storeI64($l14 + 16, $l30);
__storeI32($l14, $l52);
} while (false);
$l41 = __add64($l31, 1);
__storeI64($l14 + 8, $l41);
__storeI32((($l52 + (((($l31 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l35);
$l31 = $l41;
continue 2;
} while (false);
$t85 = __loadI32($l15);
$l52 = $t85;
do {
$t86 = __ltu64($l33, $l32);
if ($t86) { break 1; }
F68::run(($l17 + 120) & 0xFFFFFFFF, $l52, $l33, $l32, 4, 2331014567);
$t87 = __loadI32($l17 + 120);
$l52 = $t87;
$t88 = __loadI64($l17 + 128);
$l32 = $t88;
__storeI64($l15, 0);
__storeI64($l15 + 16, $l32);
__storeI32($l15, $l52);
} while (false);
$l41 = __add64($l33, 1);
__storeI64($l15 + 8, $l41);
__storeI32((($l52 + (((($l33 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l35);
$l33 = $l41;
continue 1;
}
}
}
