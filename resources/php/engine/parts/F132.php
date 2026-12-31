<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F132 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l6 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
$t0 = __loadI64($l5 + 64);
$l8 = $t0;
$t1 = !__ltu64(1, $l8);
if ($t1) { break 1; }
do {
do {
$t2 = __loadI328U($l5);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadF64($l5 + 96);
$l9 = $t4;
$t5 = ($l9 <= (0.0001));
if ($t5) { break 3; }
$t6 = __loadF64($l5 + 48);
$l10 = $t6;
$t7 = __loadF64($l5 + 40);
$l11 = $t7;
$t8 = __loadF64($l5 + 32);
$l12 = $t8;
$t9 = __loadF64($l5 + 24);
$l13 = $t9;
$t10 = __loadF64($l5 + 16);
$l14 = $t10;
$t11 = __loadF64($l5 + 8);
$l15 = $t11;
$t12 = __loadI32($l5 + 56);
$t13 = __loadI328U($l5 + 143);
F1168::run(($l6 + 152) & 0xFFFFFFFF, $t12, $l8, $t13, $l9);
do {
$t14 = __loadI64($l6 + 160);
$l8 = $t14;
$t15 = __ltu64(1, $l8);
if ($t15) { break 1; }
$t16 = __loadI64($l6 + 168);
$t17 = ($t16 === 0);
if ($t17) { break 4; }
$t18 = __loadI6432U($l6 + 152);
F70::run($t18);
break 4;
} while (false);
$t19 = __loadF64($l5 + 128);
$l16 = $t19;
$l16 = (($l16 > (0.0))) ? $l16 : (0.0);
$t20 = __loadI32($l6 + 152);
$l3 = $t20;
$t21 = F1963::run($l1, $l3, $l8, 0);
$l7 = $t21;
do {
$t22 = __loadI64($l6 + 168);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
F70::run($l3);
} while (false);
__storeF64($l6 + 144, $l9);
__storeF64($l6 + 120, $l16);
$t24 = __loadF64($l5 + 88);
__storeF64($l6 + 136, $t24);
$t25 = __loadF64($l5 + 80);
__storeF64($l6 + 128, $t25);
$t26 = __loadF64($l5 + 120);
__storeF64($l6 + 112, $t26);
$t27 = __loadF64($l5 + 112);
__storeF64($l6 + 104, $t27);
$t28 = F1964::run($l1, 3, 0, ($l6 + 104) & 0xFFFFFFFF, 6, $l7);
$l3 = $t28;
$t29 = __loadI32($l2 + 72);
$l7 = $t29;
$t30 = __loadI64($l2 + 80);
$l8 = $t30;
$l5 = ($l8 & 0xFFFFFFFF);
do {
$t31 = __loadI64($l2 + 88);
$l17 = $t31;
$t32 = __ltu64($l8, $l17);
if ($t32) { break 1; }
F68::run(($l6 + 16) & 0xFFFFFFFF, $l7, $l8, $l17, 4, 3267729779);
$t33 = __loadI32($l6 + 16);
$l7 = $t33;
$t34 = __loadI64($l6 + 24);
$l17 = $t34;
__storeI64($l2 + 72, 0);
__storeI64($l2 + 88, $l17);
__storeI32($l2 + 72, $l7);
} while (false);
__storeI6432($l0 + 73, 0);
__storeI32($l0 + 80, $l5);
__storeI328($l0 + 72, 0);
__storeI3216($l0 + 84, 256);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 56, 4607182418800017408);
__storeF64($l0 + 40, $l11);
__storeF64($l0 + 24, $l13);
__storeF64($l0 + 8, $l15);
__storeI648((($l0 + 79) & 0xFFFFFFFF), 0);
__storeI6416((($l0 + 77) & 0xFFFFFFFF), 0);
__storeI64($l2 + 80, __add64($l8, 1));
__storeF64($l0 + 48, $l4 - $l10);
__storeF64($l0 + 32, -$l12);
__storeF64($l0 + 16, -$l14);
__storeI32((($l7 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
break 2;
} while (false);
$t35 = __loadF64($l5 + 80);
$l9 = $t35;
$t36 = __loadF64($l3 + 16);
$l11 = $t36;
$t37 = __loadI328U($l5 + 137);
$l13 = ($t37) ? ($l9 * $l11) : $l9;
$t38 = __loadF64($l3);
$l18 = $t38;
$l19 = $l13 + $l18;
$l15 = $l19;
$t39 = __loadF64($l5 + 88);
$l9 = $t39;
$t40 = __loadF64($l3 + 24);
$l10 = $t40;
$t41 = __loadI328U($l5 + 138);
$l14 = ($t41) ? ($l9 * $l10) : $l9;
$t42 = __loadF64($l3 + 8);
$l20 = $t42;
$l21 = $l14 + $l20;
$l16 = $l21;
do {
$t43 = __loadI328U($l5 + 144);
$t44 = $t43;
if ($t44) { break 1; }
$t45 = __loadF64($l5 + 112);
$l9 = $t45;
do {
do {
$t46 = __loadI328U($l5 + 136);
$t47 = ($t46 !== 1);
if ($t47) { break 1; }
$l9 = $l9 * $l11;
$t48 = __loadF64($l5 + 120);
$l12 = $t48 * $l10;
break 2;
} while (false);
$t49 = __loadF64($l5 + 120);
$l12 = $t49;
} while (false);
$l16 = $l20 + $l12;
$l15 = $l18 + $l9;
} while (false);
do {
do {
$t50 = __loadI328U($l5 + 142);
$l3 = $t50;
$t51 = ($l3 !== 4);
if ($t51) { break 1; }
$t52 = __loadF64($l5 + 104);
$l9 = $t52;
$t53 = __loadI328U($l5 + 140);
$l22 = $t53;
$l12 = ($l22) ? ($l9 * $l10) : $l9;
$t54 = __loadF64($l5 + 96);
$l9 = $t54;
$l23 = $l9 * $l11;
$t55 = __loadI328U($l5 + 139);
$l3 = $t55;
$l9 = ($l3) ? $l23 : $l9;
$t56 = __loadI328U($l5 + 141);
$t57 = ($t56 === 0);
if ($t57) { break 2; }
$t58 = ($l3 === 0);
if ($t58) { break 2; }
$l9 = ($l22) ? $l23 : $l9;
break 2;
} while (false);
$l12 = \abs($l13);
$l15 = \abs(($l11 - $l13));
$t59 = F54::run($l12, $l15);
$l9 = $t59;
$t60 = F55::run($l12, $l15);
$l23 = $t60;
$l15 = \abs($l14);
$l16 = \abs(($l10 - $l14));
$t61 = F54::run($l15, $l16);
$l12 = $t61;
$t62 = F55::run($l15, $l16);
$l24 = $t62;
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
$t63 = __loadI328U($l5 + 141);
$t64 = $t63;
if ($t64) { break 1; }
$l16 = $l21;
$l15 = $l19;
$t65 = $l3;
if ($t65 === 0) { break 11; } elseif ($t65 === 1) { break 3; } elseif ($t65 === 2) { break 2; } elseif ($t65 === 3) { break 4; } elseif ($t65 === 4) { break 4; } else { break 11; }
} while (false);
$t66 = $l3;
if ($t66 === 0) { break 6; } elseif ($t66 === 1) { break 5; } elseif ($t66 === 2) { break 4; } elseif ($t66 === 3) { break 7; } elseif ($t66 === 4) { break 7; } else { break 6; }
} while (false);
$l12 = $l12 * (1.4142135623730951);
$l9 = $l9 * (1.4142135623730951);
break 8;
} while (false);
$l12 = $l24;
$l9 = $l23;
break 7;
} while (false);
$l12 = $l24 * (1.4142135623730951);
$l9 = $l23 * (1.4142135623730951);
break 6;
} while (false);
$t67 = F1169::run($l9, $l12);
$l12 = $t67;
break 4;
} while (false);
$t68 = F55::run($l23, $l24);
$l12 = $t68;
break 3;
} while (false);
$t69 = F54::run($l9, $l12);
$l12 = $t69;
break 2;
} while (false);
$t70 = F1169::run($l23, $l24);
$l12 = $t70;
} while (false);
$l9 = $l12;
} while (false);
$l16 = $l21;
$l15 = $l19;
} while (false);
do {
do {
$t71 = __loadI328U($l5 + 136);
$t72 = ($t71 !== 1);
if ($t72) { break 1; }
$t73 = F55::run($l11, $l10);
$t74 = __loadF64($l5 + 128);
$l24 = $t73 * $t74;
break 2;
} while (false);
$t75 = __loadF64($l5 + 128);
$l24 = $t75;
} while (false);
$t76 = ($l9 <= (0.0001));
if ($t76) { break 2; }
$t77 = ($l12 <= (0.0001));
if ($t77) { break 2; }
$l23 = 1.0;
do {
$t78 = __loadI328U($l5 + 143);
$l3 = $t78;
$t79 = ($l3 !== 1);
if ($t79) { break 1; }
$l23 = 1.0;
$t80 = F55::run(\abs($l13), \abs(($l11 - $l13)));
$t81 = F55::run(\abs($l14), \abs(($l10 - $l14)));
$t82 = F1169::run(__fdiv($t80, $l9), __fdiv($t81, $l12));
$l13 = $t82;
$t83 = ($l13 < (1.0));
if ($t83) { break 1; }
$l17 = \unpack('q', \pack('e', $l13))[1];
$t84 = __ltu64(9218868437227405312, ($l17 & 9223372036854775807));
if ($t84) { break 1; }
$l23 = (($l13 > (1.0))) ? $l13 : (\unpack('e', \pack('q', ($l17 & 4607182418800017408)))[1]);
} while (false);
$t85 = __loadI32($l5 + 56);
F1965::run(($l6 + 80) & 0xFFFFFFFF, $t85, $l8, $l3, $l9, $l23);
do {
$t86 = __loadI64($l6 + 88);
$l8 = $t86;
$t87 = __ltu64(1, $l8);
if ($t87) { break 1; }
$t88 = __loadI64($l6 + 96);
$t89 = ($t88 === 0);
if ($t89) { break 3; }
$t90 = __loadI6432U($l6 + 80);
F70::run($t90);
break 3;
} while (false);
$l14 = $l4 - $l16;
$l13 = $l4 - $l21;
do {
$l12 = __fdiv($l12, $l9);
$l16 = \abs(($l12 + (-1.0)));
$l22 = (int)(($l16 > (0.001)));
$t91 = ($l22 === 0);
if ($t91) { break 1; }
$l14 = $l13 + (__fdiv(($l14 - $l13), $l12));
} while (false);
$t92 = __loadI32($l6 + 80);
$l7 = $t92;
$t93 = F1963::run($l1, $l7, $l8, 0);
$l5 = $t93;
__storeF64($l6 + 72, $l9 * $l23);
__storeF64($l6 + 64, $l13);
__storeF64($l6 + 56, $l19);
__storeF64($l6 + 40, $l14);
__storeF64($l6 + 32, $l15);
__storeF64($l6 + 48, (($l24 > (0.0))) ? $l24 : (0.0));
$t94 = F1964::run($l1, 3, 0, ($l6 + 32) & 0xFFFFFFFF, 6, $l5);
$l25 = $t94;
$t95 = __loadI32($l2 + 72);
$l3 = $t95;
$t96 = __loadI64($l2 + 80);
$l17 = $t96;
$l5 = ($l17 & 0xFFFFFFFF);
do {
$t97 = __loadI64($l2 + 88);
$l26 = $t97;
$t98 = __ltu64($l17, $l26);
if ($t98) { break 1; }
F68::run($l6, $l3, $l17, $l26, 4, 3267729779);
$t99 = __loadI32($l6);
$l3 = $t99;
$t100 = __loadI64($l6 + 8);
$l26 = $t100;
__storeI64($l2 + 72, 0);
__storeI64($l2 + 88, $l26);
__storeI32($l2 + 72, $l3);
} while (false);
__storeI64($l2 + 80, __add64($l17, 1));
__storeI32((($l3 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l25);
$l4 = ($l4 - $l20) - $l10;
do {
do {
$t101 = (((int)(($l16 > (0.001)))) === 0);
if ($t101) { break 1; }
$l9 = $l13 + (__fdiv(($l4 - $l13), $l12));
$l10 = $l13 + (__fdiv((($l10 + $l4) - $l13), $l12));
break 2;
} while (false);
$l10 = $l10 + $l4;
$l9 = $l4;
} while (false);
$t102 = F54::run($l9, $l10);
$t103 = F55::run($l9, $l10);
$t104 = F1962::run($l1, $l2, $l7, $l8, 3, ($l6 + 32) & 0xFFFFFFFF, 6, $l18, $t102, $l18 + $l11, $t103);
$l8 = $t104;
do {
$t105 = __loadI64($l6 + 96);
$t106 = ($t105 === 0);
if ($t106) { break 1; }
F70::run($l7);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 4607182418800017408);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 40, 0);
__storeI64($l0 + 32, 4607182418800017408);
__storeI64($l0 + 48, 0);
__storeI32($l0 + 80, $l5);
__storeI328($l0 + 84, $l22);
__storeI64($l0 + 72, $l8);
__storeI328($l0 + 85, 0);
__storeF64($l0 + 64, $l13);
__storeF64($l0 + 56, $l12);
} while (false);
$l7 = 1;
} while (false);
__storeI328($l0, $l7);
$__bloodpdfEngineG0 = ($l6 + 176) & 0xFFFFFFFF;
}
}
