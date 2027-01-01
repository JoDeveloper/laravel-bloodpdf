<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2467 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI32($l3);
$t1 = __loadI64($l3 + 16);
$l6 = $t1;
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? $l3 : $t0;
$l9 = 17;
$l10 = 1084431;
do {
do {
$t2 = __loadI64($l3 + 8);
$l11 = ($l7) ? ((__shru64($l6, 56)) & 31) : $t2;
$t3 = ($l11 !== 9);
if ($t3) { break 1; }
$t4 = F21::run($l8, 1058937, 9);
$t5 = $t4;
if ($t5) { break 1; }
$l9 = 30;
$l12 = 1;
$l10 = 1084400;
break 2;
} while (false);
$l12 = 0;
} while (false);
$l13 = 0;
__storeI64($l5 + 280, 0);
__storeI64($l5 + 272, $l9);
__storeI32($l5 + 268, 0);
__storeI32($l5 + 264, $l10);
$l14 = ($l11 & 0xFFFFFFFF);
$l15 = (($l5 + 240) & 0xFFFFFFFF) | 4;
$l16 = 1097345;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t6 = ($l2 !== 4294967295);
if ($t6) { break 1; }
$l17 = 0;
break 3;
} while (false);
__storeI64($l15, 0);
__storeI64($l15 + 8, 0);
__storeI32($l15 + 16, 0);
__storeI32($l5 + 240, 1097345);
do {
$t7 = __loadI64($l1 + 152);
$t8 = !__ltu64($l2, $t7);
if ($t8) { break 1; }
do {
do {
$t9 = __loadI32($l1 + 144);
$l18 = ($t9 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t10 = __loadI328U((($l18 + 27) & 0xFFFFFFFF));
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
F2461::run(($l5 + 216) & 0xFFFFFFFF, $l1, $l2, $l4);
break 2;
} while (false);
F2466::run(($l5 + 216) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$l19 = 0;
$l20 = 1097345;
$l17 = 0;
$t12 = __loadI64($l5 + 232);
$l21 = $t12;
$t13 = __loadI64($l5 + 224);
$l22 = $t13;
$t14 = __loadI32($l5 + 216);
$l23 = $t14;
$l24 = 0;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t15 = ($l25 === $l22);
if ($t15) { break 1; }
$l2 = ($l23 + (__mul32((($l25 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t16 = __loadI32($l2);
$t17 = __loadI64($l2 + 16);
$l9 = $t17;
$l3 = (int)(($l9 < -6917529027641081856));
$l10 = ($l3) ? $l2 : $t16;
$l25 = __add64($l25, 1);
$l7 = ($l2 + 24) & 0xFFFFFFFF;
$l6 = (__shru64($l9, 56)) & 31;
$t18 = __loadI64($l2 + 8);
$l26 = $t18;
$l27 = ($l3) ? $l6 : $l26;
$t19 = ($l27 !== $l11);
if ($t19) { break 2; }
do {
$t20 = ($l11 === 0);
if ($t20) { break 1; }
$t21 = F21::run($l10, $l8, $l14);
$t22 = $t21;
if ($t22) { break 3; }
} while (false);
F1706::run(($l5 + 48) & 0xFFFFFFFF, $l7);
__storeI32($l5 + 196, 0);
$t23 = __loadI64($l5 + 64);
__storeI64($l5 + 208, $t23);
$t24 = __loadI64($l5 + 56);
__storeI64($l5 + 200, $t24);
$t25 = __loadI32($l5 + 48);
__storeI32($l5 + 192, $t25);
F1207::run(($l5 + 120) & 0xFFFFFFFF, ($l5 + 192) & 0xFFFFFFFF, 44);
do {
$t26 = __loadI64($l5 + 208);
$t27 = ($t26 < 1);
if ($t27) { break 1; }
F64::run(($l5 + 192) & 0xFFFFFFFF);
} while (false);
$t28 = __loadI64($l5 + 136);
$l27 = $t28;
$t29 = __loadI32($l5 + 120);
$l10 = $t29;
do {
$t30 = __loadI64($l5 + 128);
$l26 = $t30;
$t31 = (($l12 | ((int)(($l26 === 1)))) !== 1);
if ($t31) { break 1; }
$l9 = __add64($l26, 1);
$l2 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __add64($l9, -1);
$t32 = ($l9 === 0);
if ($t32) { break 5; }
F65::run(($l5 + 24) & 0xFFFFFFFF, $l2);
$t33 = __loadI64($l5 + 40);
$l6 = $t33;
__storeI64($l5 + 184, $l6);
$t34 = __loadI64($l5 + 32);
__storeI64($l5 + 176, $t34);
$t35 = __loadI64($l5 + 24);
__storeI64($l5 + 168, $t35);
$t36 = F386::run(($l5 + 264) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
$l3 = $t36;
do {
$t37 = ($l6 < 1);
if ($t37) { break 1; }
F64::run(($l5 + 168) & 0xFFFFFFFF);
} while (false);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$t38 = $l3 & 1;
if ($t38) { continue 1; }
break;
}
} while (false);
$t39 = F2462::run($l7);
$t40 = $t39 & 1;
if ($t40) { break 3; }
F347::run($l10, $l26, $l27);
continue 15;
} while (false);
F326::run($l23, $l22, $l21);
$l2 = (int)(($l19 < -6917529027641081856));
$l9 = __add64((($l2) ? ((__shru64($l19, 56)) & 31) : $l24), -5);
$t41 = __ltu64(4, $l9);
if ($t41) { break 8; }
$t42 = ($l9 & 0xFFFFFFFF);
if ($t42 === 0) { break 4; } elseif ($t42 === 1) { break 8; } elseif ($t42 === 2) { break 7; } elseif ($t42 === 3) { break 8; } elseif ($t42 === 4) { break 5; } else { break 4; }
} while (false);
$l27 = __add64($l27, -3);
$t43 = __ltu64(2, $l27);
if ($t43) { break 11; }
$t44 = ($l27 & 0xFFFFFFFF);
if ($t44 === 0) { break 2; } elseif ($t44 === 1) { break 11; } elseif ($t44 === 2) { break 10; } else { break 2; }
} while (false);
$t45 = ($l26 === 0);
if ($t45) { break 7; }
F65::run($l5, $l10);
$t46 = __loadI64($l5 + 16);
$l9 = $t46;
$t47 = __loadI64($l5 + 8);
$l24 = $t47;
$t48 = __loadI32($l5 + 4);
$l17 = $t48;
$t49 = __loadI32($l5);
$l20 = $t49;
F347::run($l10, $l26, $l27);
do {
$t50 = ($l19 < 1);
if ($t50) { break 1; }
F64::run(($l5 + 240) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 256, $l9);
__storeI64($l5 + 248, $l24);
__storeI32($l5 + 244, $l17);
__storeI32($l5 + 240, $l20);
$l19 = $l9;
continue 12;
} while (false);
$t51 = F21::run($l10, 1055687, 3);
$t52 = $t51;
if ($t52) { break 9; }
$t53 = F2462::run($l7);
$t54 = $t53 & 1;
if ($t54) { break 10; }
$t55 = __loadI64($l2 + 16);
$l9 = $t55;
$l6 = (__shru64($l9, 56)) & 31;
$t56 = __loadI64($l2 + 8);
$l26 = $t56;
break 9;
} while (false);
$t57 = F21::run((($l19 < -6917529027641081856)) ? (($l5 + 240) & 0xFFFFFFFF) : $l20, 1060163, 5);
$t58 = ($t57 === 0);
if ($t58) { break 2; }
break 4;
} while (false);
$t59 = F21::run((($l19 < -6917529027641081856)) ? (($l5 + 240) & 0xFFFFFFFF) : $l20, 1059108, 9);
$t60 = $t59;
if ($t60) { break 3; }
} while (false);
$l16 = $l20;
$l13 = $l24;
break 12;
} while (false);
$t61 = F21::run(($l2) ? (($l5 + 240) & 0xFFFFFFFF) : $l20, 1051369, 7);
$t62 = ($t61 === 0);
if ($t62) { break 3; }
} while (false);
$l13 = 0;
$l17 = 0;
$l16 = 1097345;
$t63 = ($l19 < 1);
if ($t63) { break 9; }
F64::run(($l5 + 240) & 0xFFFFFFFF);
break 9;
} while (false);
F48::run(361966874, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t64 = ($l19 < 1);
if ($t64) { break 1; }
F64::run(($l5 + 240) & 0xFFFFFFFF);
} while (false);
$t65 = __loadI32($l18);
$l2 = $t65;
continue 6;
} while (false);
$t66 = F21::run($l10, 1089565, 5);
$t67 = $t66;
if ($t67) { break 1; }
$t68 = __loadI32($l2 + 24);
$t69 = __loadI64($l2 + 40);
$l27 = $t69;
$l3 = (int)(($l27 < -6917529027641081856));
$l10 = ($l3) ? $l7 : $t68;
do {
do {
$t70 = __loadI64($l2 + 32);
$l27 = ($l3) ? ((__shru64($l27, 56)) & 31) : $t70;
$t71 = ($l27 !== $l11);
if ($t71) { break 1; }
$t72 = ($l11 === 0);
if ($t72) { break 2; }
$t73 = F21::run($l10, $l8, $l14);
$t74 = ($t73 === 0);
if ($t74) { break 2; }
} while (false);
$t75 = ($l27 !== 3);
if ($t75) { break 2; }
$t76 = F21::run($l10, 1055687, 3);
$t77 = $t76;
if ($t77) { break 2; }
} while (false);
do {
$t78 = ($l19 < 1);
if ($t78) { break 1; }
F64::run(($l5 + 240) & 0xFFFFFFFF);
} while (false);
$l19 = 0;
__storeI64($l15, 0);
__storeI64($l15 + 8, 0);
$l17 = 0;
__storeI32($l15 + 16, 0);
$l20 = 1097345;
__storeI32($l5 + 240, 1097345);
$l24 = 0;
continue 3;
} while (false);
$l3 = (int)(($l9 < -6917529027641081856));
$t79 = ((($l3) ? $l6 : $l26) !== 4);
if ($t79) { continue 2; }
$t80 = __loadI32($l2);
$t81 = __loadI32((($l3) ? $l2 : $t80));
$t82 = ($l12 ^ 1) | ((int)(($t81 !== 1802723693)));
if ($t82) { continue 2; }
} while (false);
F65::run(($l5 + 96) & 0xFFFFFFFF, $l7);
$t83 = __loadI64($l5 + 112);
$l6 = $t83;
__storeI64($l5 + 160, $l6);
$t84 = __loadI64($l5 + 104);
__storeI64($l5 + 152, $t84);
$t85 = __loadI64($l5 + 96);
__storeI64($l5 + 144, $t85);
F1706::run(($l5 + 72) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF);
$t86 = __loadI64($l5 + 88);
$l9 = $t86;
$t87 = __loadI64($l5 + 80);
$l24 = $t87;
$t88 = __loadI32($l5 + 72);
$l20 = $t88;
do {
$t89 = ($l6 < 1);
if ($t89) { break 1; }
F64::run(($l5 + 144) & 0xFFFFFFFF);
} while (false);
do {
$t90 = ($l19 < 1);
if ($t90) { break 1; }
F64::run(($l5 + 240) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 256, $l9);
__storeI64($l5 + 248, $l24);
$l17 = 0;
__storeI32($l5 + 244, 0);
__storeI32($l5 + 240, $l20);
$l19 = $l9;
continue 1;
}
} while (false);
break;
}
F48::run(361966874, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = 0;
} while (false);
__storeI32($l0, $l16);
__storeI32($l0 + 4, $l17);
__storeI64($l0 + 8, $l13);
__storeI64($l0 + 16, $l19);
$__bloodpdfEngineG0 = ($l5 + 288) & 0xFFFFFFFF;
}
}
