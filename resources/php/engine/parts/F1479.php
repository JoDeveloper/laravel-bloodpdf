<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1479 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0.0;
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
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0.0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0;
$l84 = 0;
$l85 = 0;
$l86 = 0;
$l87 = 0;
$l88 = 0;
$l89 = 0;
$l90 = 0;
$l91 = 0;
$l92 = 0;
$l93 = 0;
$l94 = 0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0;
$l100 = 0;
$l101 = 0;
$l102 = 0;
$l103 = 0;
$l104 = 0;
$l105 = 0;
$l106 = 0;
$l107 = 0;
$l108 = 0;
$l109 = 0;
$l110 = 0;
$l111 = 0;
$l112 = 0;
$l113 = 0;
$l114 = 0.0;
$l115 = 0;
$l116 = 0;
$l117 = 0;
$l118 = 0;
$l119 = 0;
$l120 = 0.0;
$l121 = 0;
$l122 = 0;
$l123 = 0;
$l124 = 0;
$l125 = 0.0;
$l126 = 0.0;
$l127 = 0;
$l128 = 0;
$l129 = 0;
$l130 = 0;
$l131 = 0;
$l132 = 0.0;
$l133 = 0.0;
$l134 = 0.0;
$l135 = 0.0;
$l136 = 0.0;
$l137 = 0.0;
$l138 = 0.0;
$l139 = 0.0;
$l140 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 22560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = 0;
__fill($__bloodpdfEngineM, ($l11 + 22384) & 0xFFFFFFFF, 0, 56);
__fill($__bloodpdfEngineM, ($l11 + 22280) & 0xFFFFFFFF, 0, 56);
__fill($__bloodpdfEngineM, ($l11 + 12496) & 0xFFFFFFFF, 0, 40);
__fill($__bloodpdfEngineM, ($l11 + 12256) & 0xFFFFFFFF, 0, 240);
__storeI64($l11 + 11848, 0);
__storeI64($l11 + 11840, 0);
__storeI64($l11 + 11832, 0);
__storeI64($l11 + 11824, 0);
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t3;
} while (false);
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $l12;
$t5 = !(($l13 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t6 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l11 + 22528) & 0xFFFFFFFF, $l14, $l4);
F143::run(($l11 + 22496) & 0xFFFFFFFF, $l14);
F507::run(($l11 + 22464) & 0xFFFFFFFF, $l14, $l4);
if (($addr = $l11 + 22512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t7;
if (($addr = $l11 + 22496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t8;
if (($addr = $l11 + 22544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t9;
if (($addr = $l11 + 22528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t10;
$l19 = ($l1 + 1472) & 0xFFFFFFFF;
F937::run(($l11 + 784) & 0xFFFFFFFF, $l19, $l3, $l6);
if (($addr = $l11 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22456, $t11);
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22448, $t12);
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22440, $t13);
F1480::run(($l11 + 768) & 0xFFFFFFFF, $l1, $l2, $l3, $l14, ($l11 + 22528) & 0xFFFFFFFF, ($l11 + 22496) & 0xFFFFFFFF, $l4, $l5, $l7, $l8, ($l11 + 22464) & 0xFFFFFFFF);
$l20 = $l15 + ($l16 + ($l18 + $l17));
$l21 = 1;
if (($addr = $l11 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t14;
if (($addr = $l11 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t15;
do {
do {
$t16 = (($l9 & 255) !== 1);
if ($t16) { break 1; }
$l23 = 0.0;
$l24 = 0;
$l10 = $l10 - $l20;
$t17 = (((int)(($l10 >= (0.0)))) === 0);
if ($t17) { break 4; }
$l23 = 0.0;
$l21 = 1;
$t18 = ($l10 == (0.0));
if ($t18) { break 4; }
break 2;
} while (false);
F508::run(($l11 + 752) & 0xFFFFFFFF, ($l14 + 1472) & 0xFFFFFFFF, $l5);
do {
if (($addr = $l11 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$l21 = 1;
$l24 = 0;
$t21 = __loadI328U((($l14 + 3037) & 0xFFFFFFFF));
if (($addr = $l11 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = F1188::run($t21, \unpack('e', \pack('q', $t22))[1], $l18, $l17, $l16, $l15);
$t24 = F1113::run($l14, $t23, $l5, $l18, $l17, $l16, $l15);
$l10 = $t24;
break 2;
} while (false);
if (($addr = $l11 + 22536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1481::run(($l11 + 736) & 0xFFFFFFFF, $l14, $l8, $t25, $t26, $t27, $t28);
do {
if (($addr = $l11 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 === 1);
if ($t30) { break 1; }
$l23 = 0.0;
$l21 = 0;
$l24 = 1;
$l10 = -1.0;
break 5;
} while (false);
$l21 = 1;
$l24 = 0;
$t31 = __loadI328U((($l14 + 3037) & 0xFFFFFFFF));
if (($addr = $l11 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = F1188::run($t31, \unpack('e', \pack('q', $t32))[1], $l18, $l17, $l16, $l15);
$t34 = F1113::run($l14, $t33, $l5, $l18, $l17, $l16, $l15);
$l10 = $t34;
} while (false);
$l23 = $l10;
break 3;
} while (false);
F48::run(865874381, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 0.0;
} while (false);
$l25 = 0;
do {
$t35 = (((int)(($l5 < (0.0)))) === 0);
if ($t35) { break 1; }
if (($addr = $l1 + 3636) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 !== $l3);
if ($t37) { break 1; }
$t38 = ($l24 === 0);
if ($t38) { break 1; }
$t39 = __loadI328U((($l14 + 1488) & 0xFFFFFFFF));
$t40 = $t39;
if ($t40) { break 1; }
if (($addr = $l14 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$l25 = (int)(($t41 === 0));
} while (false);
if (($addr = $l14 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t44 = F619::run($t42 + ($l8 * (__fdiv($t43, (100.0)))));
$l26 = $t44;
do {
do {
$t45 = ($l21 === 0);
if ($t45) { break 1; }
if (($addr = $l14 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t46 + ((__fdiv($t47, (100.0))) * $l23);
break 2;
} while (false);
if (($addr = $l14 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t48;
} while (false);
$t49 = F619::run($l4);
$l27 = $t49;
if (($addr = $l14 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t50;
if (($addr = $l14 + 3093) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t51;
if (($addr = $l14 + 3090) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
$l30 = $t52;
if (($addr = $l14 + 3073) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$l31 = $t53;
if (($addr = $l14 + 3091) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$l32 = $t54;
if (($addr = $l14 + 3072) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t55;
$t56 = F154::run($l14);
$l34 = $t56;
if (($addr = $l14 + 2048) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 2056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t58;
F1482::run(($l11 + 22384) & 0xFFFFFFFF, (($l35 === 0)) ? 1298688 : $t57, $l35, 1, $l8, $l26);
if (($addr = $l11 + 22400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22376, $t59);
if (($addr = $l11 + 22392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22368, $t60);
if (($addr = $l11 + 22384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22360, $t61);
__storeI64($l11 + 22384, 0);
__storeI64($l11 + 22392, 0);
__storeI64($l11 + 22400, 0);
if (($addr = $l11 + 22408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t62;
__storeI64($l11 + 22408, 0);
__storeI64($l11 + 22336, $l35);
if (($addr = $l11 + 22416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t63;
__storeI64($l11 + 22416, 0);
__storeI64($l11 + 22344, $l35);
if (($addr = $l11 + 22424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t64;
__storeI64($l11 + 22424, 0);
__storeI64($l11 + 22352, $l35);
if (($addr = $l11 + 22432) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t65;
if (($addr = $l14 + 2072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 2080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t67;
F1482::run(($l11 + 22280) & 0xFFFFFFFF, (($l35 === 0)) ? 1298688 : $t66, $l35, $l21, $l23, $l27);
if (($addr = $l11 + 22280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t68;
__storeI64($l11 + 22280, 0);
if (($addr = $l11 + 22288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t69;
__storeI64($l11 + 22288, 0);
if (($addr = $l11 + 22296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t70;
__storeI64($l11 + 22296, 0);
if (($addr = $l11 + 22304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t71;
__storeI64($l11 + 22304, 0);
if (($addr = $l11 + 22312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t72;
__storeI64($l11 + 22312, 0);
if (($addr = $l11 + 22320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t73;
__storeI64($l11 + 22320, 0);
if (($addr = $l14 + 2096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22256, $t74);
if (($addr = $l14 + 2104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22264, $t75);
if (($addr = $l14 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22272, $t76);
if (($addr = $l11 + 22328) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t77 = \ord($__bloodpdfEngineM[$addr]);
$l43 = $t77;
F1483::run(($l11 + 22256) & 0xFFFFFFFF);
if (($addr = $l14 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22248, $t78);
if (($addr = $l14 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22240, $t79);
if (($addr = $l14 + 2120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22232, $t80);
F1483::run(($l11 + 22232) & 0xFFFFFFFF);
if (($addr = $l14 + 2256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22224, $t81);
if (($addr = $l14 + 2248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22216, $t82);
if (($addr = $l14 + 2240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22208, $t83);
F1484::run(($l11 + 22208) & 0xFFFFFFFF);
if (($addr = $l14 + 2232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22200, $t84);
if (($addr = $l14 + 2224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22192, $t85);
if (($addr = $l14 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 22184, $t86);
F1484::run(($l11 + 22184) & 0xFFFFFFFF);
if (($addr = $l11 + 22208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t87;
if (($addr = $l11 + 22216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t88;
$l46 = (($l45 === 0)) ? 1298688 : $l44;
$t89 = F1485::run($l14, $l46, $l45, ($l11 + 22360) & 0xFFFFFFFF, ($l11 + 22336) & 0xFFFFFFFF);
$l47 = $t89;
if (($addr = $l14 + 2168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t91;
if (($addr = $l11 + 22368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = ((($l38 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l38;
F1486::run(($l11 + 22160) & 0xFFFFFFFF, (($l35 === 0)) ? 1298688 : $t90, $l35, $l47, $t92, $l48, ($l11 + 22256) & 0xFFFFFFFF, ($l11 + 22232) & 0xFFFFFFFF);
__storeI64($l11 + 22152, 0);
__storeI64($l11 + 22144, 0);
__storeI64($l11 + 22136, 0);
__storeI64($l11 + 22112, 0);
__storeI64($l11 + 22120, 0);
__storeI64($l11 + 22128, 0);
__storeI64($l11 + 22088, 0);
__storeI64($l11 + 22096, 0);
__storeI64($l11 + 22104, 0);
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t94 = !(($l13 ^ \PHP_INT_MIN) < ($t93 ^ \PHP_INT_MIN));
if ($t94) { break 1; }
$l49 = ($l11 + 984) & 0xFFFFFFFF;
$l6 = ((($l11 + 920) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l50 = ($l1 + 3200) & 0xFFFFFFFF;
$l51 = ($l1 + 3176) & 0xFFFFFFFF;
if (($addr = $l1 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t95;
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = $t96;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l11 + 18960) & 0xFFFFFFFF, ($t97 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 18960) & 0xFFFFFFFF);
$t98 = F1487::run($l1, $l3, ($l11 + 18960) & 0xFFFFFFFF, $l8, $l21, $l23);
$l54 = $t98;
$t99 = F1354::run($l1, ($l11 + 18960) & 0xFFFFFFFF, $l3);
$l55 = $t99;
F865::run(($l11 + 18960) & 0xFFFFFFFF);
__storeI64($l11 + 18940, 0);
__storeI32($l11 + 18936, 1097352);
__storeI64($l11 + 18948, 0);
__storeI32($l11 + 18956, 0);
__storeI64($l11 + 18916, 0);
__storeI32($l11 + 18912, 1097352);
__storeI64($l11 + 18924, 0);
__storeI32($l11 + 18932, 0);
F880::run(($l11 + 720) & 0xFFFFFFFF, $l1, $l3);
do {
do {
if (($addr = $l11 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t100;
$t101 = (($l35 & 255) !== 1);
if ($t101) { break 1; }
$l35 = (($l35 >> 32) & 4294967295);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t103 = !(($l35 ^ \PHP_INT_MIN) < ($t102 ^ \PHP_INT_MIN));
if ($t103) { break 2; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($l35 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 15784) & 0xFFFFFFFF, ($t104 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 15784) & 0xFFFFFFFF);
do {
if (($addr = $l11 + 18870) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t105 = \ord($__bloodpdfEngineM[$addr]);
$t106 = $t105;
if ($t106) { break 1; }
F865::run(($l11 + 15784) & 0xFFFFFFFF);
break 2;
} while (false);
do {
if (($addr = $l11 + 18819) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
$t108 = ($t107 === 20);
if ($t108) { break 1; }
if (($addr = $l11 + 17928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 17936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t110;
F1195::run(($l11 + 696) & 0xFFFFFFFF, $l1, ($l11 + 15784) & 0xFFFFFFFF, (($l35 === 0)) ? 1298688 : $t109, $l35, $l3);
if (($addr = $l11 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 15776, $t111);
if (($addr = $l11 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 15768, $t112);
if (($addr = $l11 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 15760, $t113);
do {
do {
do {
if (($addr = $l11 + 18820) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t114 = \ord($__bloodpdfEngineM[$addr]);
$t115 = ($t114 + 4294967294) & 0xFFFFFFFF;
if ($t115 === 0) { break 3; } elseif ($t115 === 1) { break 1; } else { break 2; }
} while (false);
F865::run(($l11 + 15784) & 0xFFFFFFFF);
if (($addr = $l11 + 22456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t116);
if (($addr = $l11 + 22440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t117);
if (($addr = $l11 + 22448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t118);
__storeI328($l11 + 920, 0);
do {
do {
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t119;
$t120 = ($l35 > 0);
if ($t120) { break 1; }
$t121 = ($l35 !== -5764607523034234880);
if ($t121) { break 2; }
} while (false);
F73::run($l6);
} while (false);
if (($addr = $l11 + 15776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 16, $t122);
if (($addr = $l11 + 15768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 8, $t123);
if (($addr = $l11 + 15760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49, $t124);
__storeI32($l11 + 1040, $l3);
__storeI3216($l11 + 1052, 1);
__storeI32($l11 + 1044, $l14);
__storeI32($l11 + 1048, 0);
__storeI64($l11 + 1008, 0);
__storeI64($l11 + 1016, 0);
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1032, 0);
F485::run($l50, ($l11 + 920) & 0xFFFFFFFF);
break 4;
} while (false);
if (($addr = $l11 + 18839) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t125 = \ord($__bloodpdfEngineM[$addr]);
F1488::run(($l11 + 672) & 0xFFFFFFFF, ($l11 + 15760) & 0xFFFFFFFF, $t125);
if (($addr = $l11 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t126;
if (($addr = $l11 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t127;
if (($addr = $l11 + 676) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t128;
if (($addr = $l11 + 672) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t129;
do {
if (($addr = $l11 + 15776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t131 = ($t130 < 1);
if ($t131) { break 1; }
F64::run(($l11 + 15760) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 18952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t133 = ($t132 < 1);
if ($t133) { break 1; }
F64::run(($l11 + 18936) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 18952, $l35);
__storeI64($l11 + 18944, $l56);
__storeI32($l11 + 18940, $l9);
__storeI32($l11 + 18936, $l7);
if (($addr = $l11 + 18776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t134;
F865::run(($l11 + 15784) & 0xFFFFFFFF);
__storeI328($l11 + 4262, 1);
__storeI3216($l11 + 4260, 256);
__storeI32($l11 + 4256, $l9);
__storeI32($l11 + 4252, $l14);
__storeI32($l11 + 4248, $l3);
F1489::run(($l11 + 22136) & 0xFFFFFFFF, ($l11 + 4248) & 0xFFFFFFFF);
break 3;
} while (false);
F865::run(($l11 + 15784) & 0xFFFFFFFF);
if (($addr = $l11 + 22456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t135);
if (($addr = $l11 + 22440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t136);
if (($addr = $l11 + 22448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t137);
__storeI328($l11 + 920, 0);
do {
do {
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t138;
$t139 = ($l35 > 0);
if ($t139) { break 1; }
$t140 = ($l35 !== -5764607523034234880);
if ($t140) { break 2; }
} while (false);
F73::run($l6);
} while (false);
if (($addr = $l11 + 15776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 16, $t141);
if (($addr = $l11 + 15768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 8, $t142);
if (($addr = $l11 + 15760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49, $t143);
__storeI32($l11 + 1040, $l3);
__storeI3216($l11 + 1052, 1);
__storeI32($l11 + 1044, $l14);
__storeI32($l11 + 1048, 0);
__storeI64($l11 + 1008, 0);
__storeI64($l11 + 1016, 0);
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1032, 0);
F485::run($l51, ($l11 + 920) & 0xFFFFFFFF);
break 2;
} while (false);
F865::run(($l11 + 15784) & 0xFFFFFFFF);
} while (false);
F1490::run(($l11 + 15736) & 0xFFFFFFFF, $l1, $l3);
$l57 = ($l11 + 988) & 0xFFFFFFFF;
if (($addr = $l11 + 15744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t144;
if (($addr = $l11 + 15736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t145;
$l14 = $l58;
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
$t146 = ($l35 === 0);
if ($t146) { break 1; }
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t148;
$l56 = $l9;
$t149 = (($l56 ^ \PHP_INT_MIN) < ($t147 ^ \PHP_INT_MIN));
if ($t149) { break 2; }
F48::run(865874381, 367);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l11 + 15752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t151 = ($t150 === 0);
if ($t151) { break 1; }
F85::run($l58);
} while (false);
F881::run(($l11 + 608) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l11 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t152;
$t153 = (($l35 & 255) !== 1);
if ($t153) { break 3; }
F1199::run($l1, $l3);
$l35 = (($l35 >> 32) & 4294967295);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t155 = (($l35 ^ \PHP_INT_MIN) < ($t154 ^ \PHP_INT_MIN));
if ($t155) { break 2; }
F48::run(865874381, 518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t157 = __loadI328U((((($t156 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$l7 = $t157;
$t158 = ($l7 + 4294967294) & 0xFFFFFFFF;
if ($t158 === 0) { break 1; } elseif ($t158 === 1) { break 12; } else { break 2; }
} while (false);
F471::run(($l11 + 648) & 0xFFFFFFFF, $l19, $l9);
if (($addr = $l11 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t159;
__storeI64($l11 + 4240, $l56);
if (($addr = $l11 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 4232, $t160);
if (($addr = $l11 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 4224, $t161);
$t162 = F1491::run(($l11 + 4224) & 0xFFFFFFFF);
$l7 = $t162;
do {
$t163 = ($l56 < 1);
if ($t163) { break 1; }
F64::run(($l11 + 4224) & 0xFFFFFFFF);
} while (false);
$t164 = $l7 & 1;
if ($t164) { break 11; }
$t165 = F1492::run($l1, $l12);
$l7 = $t165;
__storeI328($l11 + 4222, 1);
__storeI3216($l11 + 4220, 1);
__storeI32($l11 + 4216, 0);
__storeI32($l11 + 4212, $l7);
__storeI32($l11 + 4208, $l9);
F1489::run(($l11 + 22136) & 0xFFFFFFFF, ($l11 + 4208) & 0xFFFFFFFF);
break 11;
} while (false);
F873::run(($l11 + 624) & 0xFFFFFFFF, $l19, $l9);
if (($addr = $l11 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t166;
__storeI64($l11 + 15728, $l59);
if (($addr = $l11 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 15720, $t167);
if (($addr = $l11 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 15712, $t168);
do {
$t169 = ($l7 === 1);
if ($t169) { break 1; }
$t170 = ($l59 < 1);
if ($t170) { break 11; }
F64::run(($l11 + 15712) & 0xFFFFFFFF);
break 11;
} while (false);
$t171 = F1353::run(($l11 + 15712) & 0xFFFFFFFF);
$l7 = $t171;
do {
$t172 = ($l59 < 1);
if ($t172) { break 1; }
F64::run(($l11 + 15712) & 0xFFFFFFFF);
} while (false);
$t173 = $l7 & 1;
if ($t173) { break 10; }
$l7 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t175 = !(($l56 ^ \PHP_INT_MIN) < ($t174 ^ \PHP_INT_MIN));
if ($t175) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t177 = __loadI32((($t176 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t177;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t179 = !(($l7 ^ \PHP_INT_MIN) < ($t178 ^ \PHP_INT_MIN));
if ($t179) { break 3; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l60 = ($t180 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l60 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t181 = \ord($__bloodpdfEngineM[$addr]);
$t182 = ($t181 === 20);
if ($t182) { break 10; }
do {
do {
do {
if (($addr = $l60 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t183 = \ord($__bloodpdfEngineM[$addr]);
$t184 = ($t183 + 4294967294) & 0xFFFFFFFF;
if ($t184 === 0) { break 2; } elseif ($t184 === 1) { break 1; } else { break 3; }
} while (false);
if (($addr = $l1 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t185;
if (($addr = $l11 + 22456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t186);
if (($addr = $l11 + 22440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t187);
if (($addr = $l11 + 22448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t188);
__storeI328($l11 + 920, 0);
do {
do {
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t189;
$t190 = ($l59 > 0);
if ($t190) { break 1; }
$t191 = ($l59 !== -5764607523034234880);
if ($t191) { break 2; }
} while (false);
F73::run($l6);
} while (false);
__storeI32($l11 + 1040, $l9);
__storeI3216($l11 + 1052, 0);
__storeI32($l11 + 984, 1097352);
__storeI64($l11 + 1044, 0);
__fill($__bloodpdfEngineM, $l57, 0, 52);
F485::run($l50, ($l11 + 920) & 0xFFFFFFFF);
$t192 = F74::run(($l11 + 22088) & 0xFFFFFFFF, 16, 1731748763);
$l7 = $t192;
__storeI32($l7 + 8, $l9);
__storeI64($l7, $l56);
break 12;
} while (false);
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t193;
if (($addr = $l11 + 22456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t194);
if (($addr = $l11 + 22440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t195);
if (($addr = $l11 + 22448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t196);
__storeI328($l11 + 920, 0);
do {
do {
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t197;
$t198 = ($l59 > 0);
if ($t198) { break 1; }
$t199 = ($l59 !== -5764607523034234880);
if ($t199) { break 2; }
} while (false);
F73::run($l6);
} while (false);
__storeI32($l11 + 1040, $l9);
__storeI3216($l11 + 1052, 0);
__storeI32($l11 + 984, 1097352);
__storeI64($l11 + 1044, 0);
__fill($__bloodpdfEngineM, $l57, 0, 52);
F485::run($l51, ($l11 + 920) & 0xFFFFFFFF);
$t200 = F74::run(($l11 + 22112) & 0xFFFFFFFF, 16, 1731748763);
$l7 = $t200;
__storeI32($l7 + 8, $l9);
__storeI64($l7, $l56);
break 11;
} while (false);
__storeI328($l11 + 4206, 1);
__storeI3216($l11 + 4204, 0);
__storeI32($l11 + 4196, $l7);
__storeI32($l11 + 4192, $l9);
if (($addr = $l60 + 2992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 4200, $t201);
F1489::run(($l11 + 22136) & 0xFFFFFFFF, ($l11 + 4192) & 0xFFFFFFFF);
break 10;
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($l35 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 12584) & 0xFFFFFFFF, ($t202 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 12584) & 0xFFFFFFFF);
do {
if (($addr = $l11 + 15670) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t203 = \ord($__bloodpdfEngineM[$addr]);
$t204 = $t203;
if ($t204) { break 1; }
F865::run(($l11 + 12584) & 0xFFFFFFFF);
break 2;
} while (false);
do {
if (($addr = $l11 + 15619) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t205 = \ord($__bloodpdfEngineM[$addr]);
$t206 = ($t205 === 20);
if ($t206) { break 1; }
if (($addr = $l11 + 14728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 14736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t208;
F1195::run(($l11 + 584) & 0xFFFFFFFF, $l1, ($l11 + 12584) & 0xFFFFFFFF, (($l35 === 0)) ? 1298688 : $t207, $l35, $l3);
if (($addr = $l11 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 12576, $t209);
if (($addr = $l11 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 12568, $t210);
if (($addr = $l11 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 12560, $t211);
do {
do {
do {
if (($addr = $l11 + 15620) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t212 = \ord($__bloodpdfEngineM[$addr]);
$t213 = ($t212 + 4294967294) & 0xFFFFFFFF;
if ($t213 === 0) { break 3; } elseif ($t213 === 1) { break 1; } else { break 2; }
} while (false);
F865::run(($l11 + 12584) & 0xFFFFFFFF);
if (($addr = $l11 + 22456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t214);
if (($addr = $l11 + 22440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t215);
if (($addr = $l11 + 22448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t216);
__storeI328($l11 + 920, 0);
do {
do {
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t217;
$t218 = ($l35 > 0);
if ($t218) { break 1; }
$t219 = ($l35 !== -5764607523034234880);
if ($t219) { break 2; }
} while (false);
F73::run($l6);
} while (false);
if (($addr = $l11 + 12576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 16, $t220);
if (($addr = $l11 + 12568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 8, $t221);
if (($addr = $l11 + 12560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49, $t222);
__storeI32($l11 + 1040, $l3);
__storeI3216($l11 + 1052, 1);
__storeI32($l11 + 1044, $l14);
__storeI32($l11 + 1048, 0);
__storeI64($l11 + 1008, 0);
__storeI64($l11 + 1016, 0);
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1032, 0);
F485::run($l50, ($l11 + 920) & 0xFFFFFFFF);
break 4;
} while (false);
if (($addr = $l11 + 15639) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t223 = \ord($__bloodpdfEngineM[$addr]);
F1488::run(($l11 + 560) & 0xFFFFFFFF, ($l11 + 12560) & 0xFFFFFFFF, $t223);
if (($addr = $l11 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t224;
if (($addr = $l11 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t225;
if (($addr = $l11 + 564) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t226;
if (($addr = $l11 + 560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t227;
do {
if (($addr = $l11 + 12576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t229 = ($t228 < 1);
if ($t229) { break 1; }
F64::run(($l11 + 12560) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 18928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t231 = ($t230 < 1);
if ($t231) { break 1; }
F64::run(($l11 + 18912) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 18928, $l35);
__storeI64($l11 + 18920, $l56);
__storeI32($l11 + 18916, $l9);
__storeI32($l11 + 18912, $l7);
if (($addr = $l11 + 15576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t232;
F865::run(($l11 + 12584) & 0xFFFFFFFF);
__storeI328($l11 + 4190, 0);
__storeI3216($l11 + 4188, 256);
__storeI32($l11 + 4184, $l9);
__storeI32($l11 + 4180, $l14);
__storeI32($l11 + 4176, $l3);
F1489::run(($l11 + 22136) & 0xFFFFFFFF, ($l11 + 4176) & 0xFFFFFFFF);
break 3;
} while (false);
F865::run(($l11 + 12584) & 0xFFFFFFFF);
if (($addr = $l11 + 22456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t233);
if (($addr = $l11 + 22440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t234);
if (($addr = $l11 + 22448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t235);
__storeI328($l11 + 920, 0);
do {
do {
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t236;
$t237 = ($l35 > 0);
if ($t237) { break 1; }
$t238 = ($l35 !== -5764607523034234880);
if ($t238) { break 2; }
} while (false);
F73::run($l6);
} while (false);
if (($addr = $l11 + 12576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 16, $t239);
if (($addr = $l11 + 12568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 8, $t240);
if (($addr = $l11 + 12560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49, $t241);
__storeI32($l11 + 1040, $l3);
__storeI3216($l11 + 1052, 1);
__storeI32($l11 + 1044, $l14);
__storeI32($l11 + 1048, 0);
__storeI64($l11 + 1008, 0);
__storeI64($l11 + 1016, 0);
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1032, 0);
F485::run($l51, ($l11 + 920) & 0xFFFFFFFF);
break 2;
} while (false);
F865::run(($l11 + 12584) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 22136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t242;
if (($addr = $l11 + 22144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t243;
F1493::run($l14, $l35);
__storeI64($l11 + 12552, 0);
__storeI64($l11 + 12544, 0);
__storeI64($l11 + 12536, 0);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t245;
if (($addr = $l11 + 22160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t247;
if (($addr = $l11 + 22256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l61 = $t249;
if (($addr = $l11 + 22232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = $t251;
F1494::run(($l11 + 920) & 0xFFFFFFFF, (($l56 === 0)) ? 1298688 : $t244, $l56, (($l35 === 0)) ? 1298688 : $l14, $l35, (($l59 === 0)) ? 1298688 : $t246, $l59, (($l61 === 0)) ? 1298688 : $t248, $l61, (($l62 === 0)) ? 1298688 : $t250, $l62, $l46, $l45, $l47, $l48, $l29, ($l11 + 22360) & 0xFFFFFFFF, ($l11 + 22336) & 0xFFFFFFFF, ($l11 + 12536) & 0xFFFFFFFF);
do {
if (($addr = $l11 + 22152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t253 = ($t252 === 0);
if ($t253) { break 1; }
F85::run($l14);
} while (false);
do {
if (($addr = $l11 + 22224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t255 = ($t254 === 0);
if ($t255) { break 1; }
F85::run($l44);
} while (false);
if (($addr = $l11 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t256;
if (($addr = $l11 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t257;
if (($addr = $l11 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l61 = $t258;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t259;
if (($addr = $l11 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l66 = $t260;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t261;
if (($addr = $l11 + 22336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t262;
if (($addr = $l11 + 22344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t263;
if (($addr = $l11 + 12536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = $t264;
if (($addr = $l11 + 12544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l67 = $t265;
$l68 = (($l67 === 0)) ? 1298688 : $l46;
F1495::run(($l11 + 12496) & 0xFFFFFFFF, $l45, $l36, (($l35 === 0)) ? 1298688 : $l14, $l35, $l68, $l67, $l26);
do {
if (($addr = $l11 + 22352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t267 = ($t266 === 0);
if ($t267) { break 1; }
F85::run($l14);
} while (false);
if (($addr = $l11 + 12496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t268;
$l35 = 0;
__storeI64($l11 + 12496, 0);
if (($addr = $l11 + 12504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t269;
__storeI64($l11 + 12504, 0);
if (($addr = $l11 + 12512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l69 = $t270;
__storeI64($l11 + 12512, 0);
if (($addr = $l11 + 12520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t271;
if (($addr = $l11 + 12528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t272;
if (($addr = $l11 + 22360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t273;
if (($addr = $l11 + 22368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t274;
$l72 = (($l48 === 0)) ? 1298688 : $l14;
F1496::run(($l11 + 12256) & 0xFFFFFFFF, (($l56 === 0)) ? 1298688 : $l9, $l56, $l72, $l48, 1, $l8);
do {
if (($addr = $l11 + 22376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t276 = ($t275 === 0);
if ($t276) { break 1; }
F85::run($l9);
} while (false);
if (($addr = $l11 + 12400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = $t277;
__storeI64($l11 + 12400, 0);
if (($addr = $l11 + 12408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t278;
__storeI64($l11 + 12408, 0);
if (($addr = $l11 + 12416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l74 = $t279;
__storeI64($l11 + 12416, 0);
if (($addr = $l11 + 12424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t280;
__storeI64($l11 + 12424, 0);
if (($addr = $l11 + 12432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = $t281;
__storeI64($l11 + 12432, 0);
if (($addr = $l11 + 12440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l76 = $t282;
__storeI64($l11 + 12440, 0);
if (($addr = $l11 + 12456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l77 = $t283;
__storeI64($l11 + 12456, 0);
if (($addr = $l11 + 12464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l78 = $t284;
__storeI64($l11 + 12464, 0);
if (($addr = $l11 + 12448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l79 = $t285;
__storeI64($l11 + 12448, 0);
if (($addr = $l11 + 12272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l80 = $t286;
if (($addr = $l11 + 12264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l81 = $t287;
if (($addr = $l11 + 12256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t288;
__storeI64($l11 + 12272, 0);
__storeI64($l11 + 12264, 0);
__storeI64($l11 + 12256, 0);
if (($addr = $l11 + 12296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l82 = $t289;
if (($addr = $l11 + 12288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l83 = $t290;
if (($addr = $l11 + 12280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l84 = $t291;
__storeI64($l11 + 12296, 0);
__storeI64($l11 + 12288, 0);
__storeI64($l11 + 12280, 0);
if (($addr = $l11 + 12320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l85 = $t292;
if (($addr = $l11 + 12312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l86 = $t293;
if (($addr = $l11 + 12304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l87 = $t294;
__storeI64($l11 + 12320, 0);
__storeI64($l11 + 12312, 0);
__storeI64($l11 + 12304, 0);
if (($addr = $l11 + 12344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l88 = $t295;
if (($addr = $l11 + 12336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l89 = $t296;
if (($addr = $l11 + 12328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l90 = $t297;
__storeI64($l11 + 12344, 0);
__storeI64($l11 + 12336, 0);
__storeI64($l11 + 12328, 0);
if (($addr = $l11 + 12368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l91 = $t298;
if (($addr = $l11 + 12360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l92 = $t299;
if (($addr = $l11 + 12352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l93 = $t300;
__storeI64($l11 + 12368, 0);
__storeI64($l11 + 12360, 0);
__storeI64($l11 + 12352, 0);
if (($addr = $l11 + 12392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l94 = $t301;
if (($addr = $l11 + 12384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l95 = $t302;
if (($addr = $l11 + 12376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l96 = $t303;
__storeI64($l11 + 12392, 0);
__storeI64($l11 + 12384, 0);
__storeI64($l11 + 12376, 0);
if (($addr = $l11 + 12488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l97 = $t304;
if (($addr = $l11 + 12480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l98 = $t305;
if (($addr = $l11 + 12472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l99 = $t306;
__storeI64($l11 + 12488, 0);
__storeI64($l11 + 12480, 0);
__storeI64($l11 + 12472, 0);
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t307 = ($l45 === $l35);
if ($t307) { break 2; }
$t308 = ($l48 === $l35);
if ($t308) { break 4; }
do {
$t309 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t310 = $t309;
if ($t310) { break 1; }
$t311 = !(($l35 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t311) { break 6; }
$t312 = __loadI328U((($l44 + $l9) & 0xFFFFFFFF));
$t313 = (((($t312 + 4294967295) & 0xFFFFFFFF) & 255) > 3);
if ($t313) { break 8; }
$t314 = !(($l35 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN));
if ($t314) { break 7; }
$t315 = __loadI328U((($l79 + $l9) & 0xFFFFFFFF));
$t316 = $t315;
if ($t316) { break 8; }
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t317 = ($l97 === 0);
if ($t317) { break 1; }
F85::run($l99);
} while (false);
do {
$t318 = ($l88 === 0);
if ($t318) { break 1; }
F85::run($l90);
} while (false);
$t319 = (((int)(($l80 === 0))) === 0);
if ($t319) { break 6; }
break 7;
} while (false);
F48::run(865874381, 430);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 675);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 682);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 696);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = $l67;
$l9 = $l46;
do {
do {
do {
do {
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
do {
do {
do {
$t320 = ($l35 === 0);
if ($t320) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 12200) & 0xFFFFFFFF, $l9, 56);
if (($addr = $l11 + 12216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t322 = ($t321 !== 1);
if ($t322) { break 17; }
if (($addr = $l11 + 12208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t323;
$t324 = !(($l56 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN));
if ($t324) { break 17; }
$t325 = !(($l56 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t325) { break 11; }
$l7 = ($l56 & 0xFFFFFFFF);
$t326 = __loadI328U((($l14 + $l7) & 0xFFFFFFFF));
$t327 = $t326;
if ($t327) { break 17; }
$t328 = !(($l56 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t328) { break 10; }
$t329 = !(($l56 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN));
if ($t329) { break 9; }
$t330 = !(($l56 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN));
if ($t330) { break 8; }
$t331 = __loadI328U((($l44 + $l7) & 0xFFFFFFFF));
$l36 = $t331;
$t332 = __loadI328U((($l84 + $l7) & 0xFFFFFFFF));
$l60 = $t332;
$l6 = 1;
do {
$l57 = ($l87 + $l7) & 0xFFFFFFFF;
if (($addr = $l57) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t333 = \ord($__bloodpdfEngineM[$addr]);
$t334 = $t333;
if ($t334) { break 1; }
$l6 = 1;
$t335 = ($l60 === 0);
if ($t335) { break 1; }
$l6 = 1;
$t336 = ($l60 === 5);
if ($t336) { break 1; }
$l6 = (int)(($l60 === 6));
$t337 = $l6;
if ($t337) { break 1; }
$t338 = (((97 >> ($l36 & 31)) & 1) === 0);
if ($t338) { break 18; }
} while (false);
F1497::run(($l11 + 536) & 0xFFFFFFFF, $l1, $l2, ($l11 + 12200) & 0xFFFFFFFF, 1, $l8, ($l11 + 18936) & 0xFFFFFFFF, ($l11 + 18912) & 0xFFFFFFFF, 0);
if (($addr = $l11 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t339;
if (($addr = $l11 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t340;
do {
do {
do {
$t341 = $l36;
if ($t341 === 0) { break 2; } elseif ($t341 === 1) { break 19; } elseif ($t341 === 2) { break 19; } elseif ($t341 === 3) { break 19; } elseif ($t341 === 4) { break 19; } elseif ($t341 === 5) { break 1; } elseif ($t341 === 6) { break 3; } else { break 19; }
} while (false);
$t342 = !(($l56 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t342) { break 9; }
$t343 = __loadF64((($l29 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t343;
$t344 = ($l17 > $l15);
if ($t344) { break 16; }
$t345 = ($l15 != $l15);
if ($t345) { break 16; }
$l16 = $l15;
$t346 = ($l17 != $l15);
if ($t346) { break 17; }
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
break 17;
} while (false);
$t347 = !(($l56 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t347) { break 7; }
if (($addr = $l11 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t348;
do {
$t349 = __loadI328U((($l99 + $l7) & 0xFFFFFFFF));
$t350 = ($t349 !== 1);
if ($t350) { break 1; }
do {
if (($addr = $l11 + 12248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t351 = \ord($__bloodpdfEngineM[$addr]);
$t352 = $t351;
if ($t352) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 12244) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t354;
$t355 = !(($l36 ^ \PHP_INT_MIN) < ($t353 ^ \PHP_INT_MIN));
if ($t355) { break 8; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t357 = __loadI328U((((($t356 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1512) & 0xFFFFFFFF));
$t358 = $t357;
if ($t358) { break 2; }
} while (false);
$t359 = !(($l56 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN));
if ($t359) { break 6; }
$t360 = __loadF64((($l58 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t360;
$t361 = ($l17 < $l16);
if ($t361) { break 1; }
$t362 = ($l16 != $l16);
if ($t362) { break 1; }
do {
$t363 = ($l17 == $l16);
if ($t363) { break 1; }
$l17 = $l16;
break 2;
} while (false);
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l17))[1]))))[1];
} while (false);
$t364 = !(($l56 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t364) { break 4; }
$t365 = __loadF64((($l29 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t365;
$t366 = ($l16 > $l17);
if ($t366) { break 16; }
$t367 = ($l17 != $l17);
if ($t367) { break 16; }
do {
$t368 = ($l16 == $l17);
if ($t368) { break 1; }
$l16 = $l17;
break 17;
} while (false);
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
break 16;
} while (false);
$t369 = !(($l56 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t369) { break 2; }
$t370 = __loadF64((($l29 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t370;
$t371 = ($l17 > $l4);
if ($t371) { break 13; }
$t372 = ($l4 != $l4);
if ($t372) { break 13; }
$l16 = $l4;
$t373 = ($l17 != $l4);
if ($t373) { break 15; }
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
break 15;
} while (false);
$l49 = (($l77 === 0)) ? 1298688 : $l79;
$l100 = (($l73 === 0)) ? 1298688 : $l29;
F1498::run($l58, $l75, $l49, $l77, $l100, $l73, $l72, $l48, 0, $l45);
F1499::run(($l11 + 12176) & 0xFFFFFFFF, $l68, $l67);
$l101 = (($l75 === 0)) ? 1298688 : $l58;
$l102 = (($l89 === 0)) ? 1298688 : $l90;
$l103 = (($l86 === 0)) ? 1298688 : $l87;
$l104 = (($l95 === 0)) ? 1298688 : $l96;
$l105 = (($l98 === 0)) ? 1298688 : $l99;
if (($addr = $l11 + 12176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t374;
if (($addr = $l11 + 12184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l106 = $t375;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t376 = ($l6 === 2);
if ($t376) { break 12; }
$l107 = ($l6 + 1) & 0xFFFFFFFF;
$l62 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t377 = ($l62 !== $l106);
if ($t377) { break 1; }
$l6 = $l107;
continue 3;
} while (false);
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
do {
do {
do {
do {
$t378 = __loadI64((($l36 + (((($l62 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l35 = $t378;
$t379 = !(($l35 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN));
if ($t379) { break 1; }
$l62 = (\is_int($v64 = $l62 + 1) ? $v64 : __add64($l62, 1));
__copy($__bloodpdfEngineM, ($l11 + 12120) & 0xFFFFFFFF, ($l46 + (__mul32((($l35 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, 56);
$l35 = 0;
__storeI64($l11 + 12112, 0);
__storeI64($l11 + 12104, 0);
__storeI64($l11 + 12096, 0);
__storeI64($l11 + 12072, 0);
__storeI64($l11 + 12080, 0);
__storeI64($l11 + 12088, 0);
__storeI64($l11 + 12048, 0);
__storeI64($l11 + 12056, 0);
__storeI64($l11 + 12064, 0);
__storeI64($l11 + 12024, 0);
__storeI64($l11 + 12032, 0);
__storeI64($l11 + 12040, 0);
$l7 = 0;
$l60 = 1;
$l15 = 0.0;
if (($addr = $l11 + 12128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t380;
if (($addr = $l11 + 12136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t381;
$l4 = 0.0;
$l108 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t382 = ($l47 === $l35);
if ($t382) { break 2; }
$l56 = (\is_int($v64 = $l59 + $l35) ? $v64 : __add64($l59, $l35));
$t383 = (($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t383) { break 4; }
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$t384 = !(($l56 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN));
if ($t384) { continue 1; }
$t385 = !(($l56 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t385) { break 5; }
$l9 = ($l56 & 0xFFFFFFFF);
$t386 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t387 = $t386;
if ($t387) { continue 1; }
$t388 = !(($l56 ^ \PHP_INT_MIN) < ($l92 ^ \PHP_INT_MIN));
if ($t388) { break 6; }
do {
$t389 = __loadI328U((($l93 + $l9) & 0xFFFFFFFF));
$t390 = ($t389 !== 1);
if ($t390) { break 1; }
F813::run(($l11 + 12024) & 0xFFFFFFFF, $l56);
$l7 = 1;
} while (false);
$t391 = !(($l56 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t391) { break 7; }
$t392 = !(($l56 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t392) { break 8; }
$l57 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t393 = __loadF64((($l29 + $l57) & 0xFFFFFFFF));
$l16 = $t393;
do {
do {
$t394 = __loadI328U((($l99 + $l9) & 0xFFFFFFFF));
$t395 = ($t394 === 1);
if ($t395) { break 1; }
$l60 = 0;
break 2;
} while (false);
$t396 = !(($l56 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN));
if ($t396) { break 10; }
$t397 = __loadF64((($l58 + $l57) & 0xFFFFFFFF));
$l15 = $l15 + $t397;
} while (false);
$t398 = !(($l56 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t398) { break 10; }
do {
$t399 = __loadI328U((($l44 + $l9) & 0xFFFFFFFF));
$l57 = $t399;
$t400 = (((($l57 + 4294967295) & 0xFFFFFFFF) & 255) < 4);
if ($t400) { break 1; }
F813::run(($l11 + 12096) & 0xFFFFFFFF, $l56);
$t401 = (($l57 & 255) !== 6);
if ($t401) { break 1; }
F813::run(($l11 + 12072) & 0xFFFFFFFF, $l56);
} while (false);
$t402 = !(($l56 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN));
if ($t402) { break 11; }
$t403 = !(($l56 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN));
if ($t403) { break 12; }
$l108 = (\is_int($v64 = $l108 + 1) ? $v64 : __add64($l108, 1));
$l4 = $l4 + $l16;
do {
$t404 = __loadI328U((($l84 + $l9) & 0xFFFFFFFF));
$t405 = (((($t404 + 4294967291) & 0xFFFFFFFF) & 255) < 252);
if ($t405) { break 1; }
$t406 = __loadI328U((($l87 + $l9) & 0xFFFFFFFF));
$t407 = (($t406 & 1) === 0);
if ($t407) { continue 2; }
} while (false);
F813::run(($l11 + 12048) & 0xFFFFFFFF, $l56);
continue 1;
}
} while (false);
do {
do {
$t408 = ((int)(($l6 === 0))) & $l7;
if ($t408) { break 1; }
$t409 = (((((int)(($l6 !== 1))) | $l7) & 1) === 0);
if ($t409) { break 1; }
if (($addr = $l11 + 12104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t410;
$t411 = ($l35 !== 0);
if ($t411) { break 2; }
if (($addr = $l11 + 12056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t413 = ($t412 !== 0);
if ($t413) { break 2; }
if (($addr = $l11 + 12032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t415 = (((int)(($t414 === 0))) === 0);
if ($t415) { break 2; }
do {
if (($addr = $l11 + 12040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t417 = ($t416 === 0);
if ($t417) { break 1; }
$t418 = __loadI6432U($l11 + 12024);
F85::run($t418);
} while (false);
do {
if (($addr = $l11 + 12064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t420 = ($t419 === 0);
if ($t420) { break 1; }
$t421 = __loadI6432U($l11 + 12048);
F85::run($t421);
} while (false);
do {
if (($addr = $l11 + 12088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t423 = ($t422 === 0);
if ($t423) { break 1; }
$t424 = __loadI6432U($l11 + 12072);
F85::run($t424);
} while (false);
if (($addr = $l11 + 12112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t426 = ($t425 === 0);
if ($t426) { continue 21; }
$t427 = __loadI6432U($l11 + 12096);
F85::run($t427);
continue 21;
} while (false);
do {
if (($addr = $l11 + 12040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t429 = ($t428 === 0);
if ($t429) { break 1; }
$t430 = __loadI6432U($l11 + 12024);
F85::run($t430);
} while (false);
do {
if (($addr = $l11 + 12064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t432 = ($t431 === 0);
if ($t432) { break 1; }
$t433 = __loadI6432U($l11 + 12048);
F85::run($t433);
} while (false);
do {
if (($addr = $l11 + 12088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t435 = ($t434 === 0);
if ($t435) { break 1; }
$t436 = __loadI6432U($l11 + 12072);
F85::run($t436);
} while (false);
if (($addr = $l11 + 12112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t438 = ($t437 === 0);
if ($t438) { continue 20; }
$t439 = __loadI6432U($l11 + 12096);
F85::run($t439);
continue 20;
} while (false);
F1497::run(($l11 + 512) & 0xFFFFFFFF, $l1, $l2, ($l11 + 12120) & 0xFFFFFFFF, 1, $l8, ($l11 + 18936) & 0xFFFFFFFF, ($l11 + 18912) & 0xFFFFFFFF, 0);
$l16 = (((1 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN))) ? ($l26 * (__u64tof(((\is_int($v64 = $l108 + -1) ? $v64 : __add64($l108, -1)))))) : (0.0);
if (($addr = $l11 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t440;
if (($addr = $l11 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t441;
do {
$t442 = (($l60 & 1) === 0);
if ($t442) { break 1; }
do {
if (($addr = $l11 + 12168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t443 = \ord($__bloodpdfEngineM[$addr]);
$t444 = $t443;
if ($t444) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 12164) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t446;
$t447 = !(($l9 ^ \PHP_INT_MIN) < ($t445 ^ \PHP_INT_MIN));
if ($t447) { break 13; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t449 = __loadI328U((((($t448 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1512) & 0xFFFFFFFF));
$t450 = $t449;
if ($t450) { break 2; }
} while (false);
$l15 = $l15 + $l16;
$t451 = ($l17 < $l15);
if ($t451) { break 1; }
$t452 = ($l15 != $l15);
if ($t452) { break 1; }
do {
$t453 = ($l17 == $l15);
if ($t453) { break 1; }
$l17 = $l15;
break 2;
} while (false);
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) | (\unpack('q', \pack('e', $l17))[1]))))[1];
} while (false);
if (($addr = $l11 + 12096) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t454;
$l9 = (($l35 === 0)) ? 1298688 : $l57;
if (($addr = $l11 + 12024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l68 = $t455;
if (($addr = $l11 + 12032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t456;
$l60 = (($l56 === 0)) ? 1298688 : $l68;
do {
do {
$l4 = $l17 - ($l4 + $l16);
$t457 = (((int)(($l4 >= (0.0)))) === 0);
if ($t457) { break 1; }
$t458 = ($l4 != (0.0));
if ($t458) { break 2; }
} while (false);
$l4 = 0.0;
} while (false);
F1500::run($l29, $l73, $l101, $l75, $l49, $l77, $l105, $l98, $l104, $l95, $l60, $l56, $l9, $l35, $l6, $l4);
do {
if (($addr = $l11 + 12040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t460 = ($t459 === 0);
if ($t460) { break 1; }
F85::run($l68);
} while (false);
do {
if (($addr = $l11 + 12112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t462 = ($t461 === 0);
if ($t462) { break 1; }
F85::run($l57);
} while (false);
if (($addr = $l11 + 12080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l108 = $t463;
$t464 = ($l108 === 0);
if ($t464) { break 15; }
$l4 = 0.0;
$l35 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t465 = ($l47 === $l35);
if ($t465) { break 2; }
$l56 = (\is_int($v64 = $l59 + $l35) ? $v64 : __add64($l59, $l35));
$t466 = (($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t466) { break 14; }
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$t467 = !(($l56 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN));
if ($t467) { continue 1; }
$t468 = !(($l56 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t468) { break 15; }
$l9 = ($l56 & 0xFFFFFFFF);
$t469 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t470 = $t469;
if ($t470) { continue 1; }
$t471 = !(($l56 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t471) { break 16; }
$t472 = __loadF64((($l29 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t472;
continue 1;
}
} while (false);
do {
$l4 = $l18 - ($l16 + $l4);
$t473 = (((int)(($l4 > (0.001)))) === 0);
if ($t473) { break 1; }
if (($addr = $l11 + 12072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t474;
F1501::run($l29, $l73, $l9, $l108, $l101, $l75, $l49, $l77, $l105, $l98, $l104, $l95, $l4, 1, 0);
if (($addr = $l11 + 12088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t476 = (((int)(($t475 === 0))) === 0);
if ($t476) { break 18; }
break 19;
} while (false);
if (($addr = $l11 + 12088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t478 = ($t477 === 0);
if ($t478) { break 18; }
break 16;
} while (false);
F48::run(865874381, 921);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 950);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 971);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 986);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 990);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 997);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1004);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1034);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1041);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 1163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l11 + 12088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t480 = ($t479 === 0);
if ($t480) { break 3; }
} while (false);
if (($addr = $l11 + 12072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t481;
} while (false);
F85::run($l9);
} while (false);
do {
do {
do {
do {
do {
$t482 = $l7 & 1;
if ($t482) { break 1; }
if (($addr = $l11 + 12056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t483;
$t484 = ($l35 === 0);
if ($t484) { break 2; }
if (($addr = $l11 + 12048) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t485;
F1502::run($l58, $l75, $l79, $l77, $l100, $l73, $l103, $l86, $l102, $l89, $l72, $l48, $l9, $l35, $l59, $l47, $l16, $l18);
if (($addr = $l11 + 12064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t487 = (((int)(($t486 === 0))) === 0);
if ($t487) { break 4; }
break 5;
} while (false);
if (($addr = $l11 + 12064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t489 = (((int)(($t488 === 0))) === 0);
if ($t489) { break 2; }
break 4;
} while (false);
if (($addr = $l11 + 12064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t491 = ($t490 === 0);
if ($t491) { break 3; }
} while (false);
if (($addr = $l11 + 12048) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t492;
} while (false);
F85::run($l9);
} while (false);
do {
$l35 = (\is_int($v64 = $l59 + $l47) ? $v64 : __add64($l59, $l47));
$t493 = (($l35 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t493) { break 1; }
F1498::run($l58, $l75, $l49, $l77, $l100, $l73, $l72, $l48, $l59, $l35);
continue 2;
} while (false);
break;
}
break;
}
F45::run(865874381, 1250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 851);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 838);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 829);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 817);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 811);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 759);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 740);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 736);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 726);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l11 + 12192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t495 = ($t494 === 0);
if ($t495) { break 1; }
F85::run($l36);
} while (false);
do {
$t496 = ($l97 === 0);
if ($t496) { break 1; }
F85::run($l99);
} while (false);
do {
$t497 = ($l88 === 0);
if ($t497) { break 1; }
F85::run($l90);
} while (false);
$t498 = ($l80 === 0);
if ($t498) { break 12; }
break 11;
} while (false);
$l16 = $l17;
break 2;
} while (false);
$l16 = $l17;
} while (false);
__storeF64((($l29 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
} while (false);
$t499 = ($l6 === 0);
if ($t499) { break 1; }
do {
do {
if (($addr = $l57) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t500 = \ord($__bloodpdfEngineM[$addr]);
$t501 = ($t500 !== 1);
if ($t501) { break 1; }
$t502 = !(($l56 ^ \PHP_INT_MIN) < ($l89 ^ \PHP_INT_MIN));
if ($t502) { break 6; }
$t503 = __loadF64((($l90 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t503;
$t504 = ($l4 < $l15);
if ($t504) { break 2; }
$t505 = ($l15 != $l15);
if ($t505) { break 2; }
do {
$t506 = ($l4 == $l15);
if ($t506) { break 1; }
$l4 = $l15;
break 3;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
break 2;
} while (false);
$l4 = (($l60 === 5)) ? $l15 : $l4;
} while (false);
$t507 = !(($l56 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN));
if ($t507) { break 5; }
do {
$l6 = ($l79 + $l7) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t508 = \ord($__bloodpdfEngineM[$addr]);
$t509 = $t508;
if ($t509) { break 1; }
$t510 = !(($l56 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN));
if ($t510) { break 4; }
do {
$l7 = ($l58 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t511;
$t512 = ($l15 > $l4);
if ($t512) { break 1; }
$t513 = ($l4 != $l4);
if ($t513) { break 1; }
do {
$t514 = ($l15 == $l4);
if ($t514) { break 1; }
$l15 = $l4;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
__storeF64($l7, $l15);
break 2;
} while (false);
$t515 = !(($l56 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN));
if ($t515) { break 6; }
__storeF64((($l58 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
__storeI328($l6, 0);
} while (false);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(865874381, 894);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 865);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 875);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 879);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l44);
} while (false);
$l109 = (($l73 === 0)) ? 1298688 : $l29;
$l9 = (($l92 === 0)) ? 1298688 : $l93;
F1008::run($l58, $l75, $l79, $l77, $l109, $l73, $l9, $l92, $l72, $l48);
do {
$t516 = ($l78 === 0);
if ($t516) { break 1; }
F85::run($l79);
} while (false);
F1503::run($l29, $l73, (($l75 === 0)) ? 1298688 : $l58, $l75, $l9, $l92, $l72, $l48, $l8, $l71);
do {
$t517 = ($l76 === 0);
if ($t517) { break 1; }
F85::run($l58);
} while (false);
F1262::run($l29, $l73, $l9, $l92, (($l95 === 0)) ? 1298688 : $l96, $l95, $l72, $l48, $l8, $l71);
do {
$t518 = ($l94 === 0);
if ($t518) { break 1; }
F85::run($l96);
} while (false);
do {
$t519 = ($l91 === 0);
if ($t519) { break 1; }
F85::run($l93);
} while (false);
do {
do {
do {
do {
$t520 = ($l33 > 1);
if ($t520) { break 1; }
$l56 = 0;
$l59 = 0;
$l4 = $l71;
break 2;
} while (false);
do {
$t521 = ($l85 === 0);
if ($t521) { break 1; }
F85::run($l87);
} while (false);
$t522 = ($l82 === 0);
if ($t522) { break 3; }
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l56 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l7;
$l35 = $l56;
$t523 = ($l45 === $l35);
if ($t523) { break 2; }
$t524 = ($l48 === $l35);
if ($t524) { break 4; }
$l7 = ($l9 + 1) & 0xFFFFFFFF;
$l56 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$t525 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t526 = $t525;
if ($t526) { continue 1; }
break;
}
$t527 = !(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t527) { break 4; }
$t528 = !(($l35 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN));
if ($t528) { break 5; }
$t529 = __loadF64((($l29 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t529;
$t530 = __loadI328U((($l87 + $l9) & 0xFFFFFFFF));
$t531 = ($t530 === 1);
if ($t531) { continue 2; }
$t532 = !(($l35 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN));
if ($t532) { break 6; }
$t533 = __loadI328U((($l84 + $l9) & 0xFFFFFFFF));
$l59 = __add64($l59, (((int)(($t533 === 0)))));
continue 2;
} while (false);
break;
}
$t534 = ($l59 === 0);
if ($t534) { break 9; }
$t535 = (((int)(($l8 > ($l4 + (0.001))))) === 0);
if ($t535) { break 8; }
$l4 = __fdiv(($l8 - $l4), (__u64tof($l59)));
$l35 = 0;
$l9 = $l14;
$l7 = $l87;
$l6 = $l84;
$l60 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t536 = ($l45 === $l35);
if ($t536) { break 1; }
$t537 = ($l48 !== $l35);
if ($t537) { break 2; }
F48::run(865874381, 1356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t538 = ($l85 === 0);
if ($t538) { break 1; }
F85::run($l87);
} while (false);
$t539 = (((int)(($l82 === 0))) === 0);
if ($t539) { break 12; }
break 13;
} while (false);
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t540 = \ord($__bloodpdfEngineM[$addr]);
$t541 = $t540;
if ($t541) { break 1; }
$t542 = !(($l35 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN));
if ($t542) { break 7; }
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t543 = \ord($__bloodpdfEngineM[$addr]);
$t544 = $t543;
if ($t544) { break 1; }
$t545 = !(($l35 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN));
if ($t545) { break 8; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t546 = \ord($__bloodpdfEngineM[$addr]);
$t547 = $t546;
if ($t547) { break 1; }
$t548 = !(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t548) { break 9; }
if (($addr = $l60) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t549 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l60, $l4 + $t549);
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l60 = ($l60 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(865874381, 1303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1322);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1373);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t550 = ($l85 === 0);
if ($t550) { break 1; }
F85::run($l87);
} while (false);
$t551 = (((int)(($l82 === 0))) === 0);
if ($t551) { break 2; }
break 3;
} while (false);
do {
$t552 = ($l85 === 0);
if ($t552) { break 1; }
F85::run($l87);
} while (false);
$t553 = ($l82 === 0);
if ($t553) { break 2; }
} while (false);
F85::run($l84);
} while (false);
$l56 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l56 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l7;
$l35 = $l56;
$t554 = ($l45 === $l35);
if ($t554) { break 2; }
$t555 = ($l48 === $l35);
if ($t555) { break 4; }
$l7 = ($l9 + 1) & 0xFFFFFFFF;
$l56 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$t556 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t557 = $t556;
if ($t557) { continue 1; }
break;
}
$t558 = !(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t558) { break 4; }
$t559 = __loadF64((($l29 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l71 = $l71 + $t559;
continue 2;
} while (false);
break;
}
$l15 = 0.0;
$l16 = 0.0;
do {
$l4 = $l8 - $l71;
$t560 = (((int)(($l4 >= (0.0)))) === 0);
if ($t560) { break 1; }
$l16 = $l4;
$t561 = ($l4 != (0.0));
if ($t561) { break 1; }
$l16 = 0.0;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t562 = $l33;
if ($t562 === 0) { break 1; } elseif ($t562 === 1) { break 1; } elseif ($t562 === 2) { break 1; } elseif ($t562 === 3) { break 13; } elseif ($t562 === 4) { break 1; } elseif ($t562 === 5) { break 13; } elseif ($t562 === 6) { break 3; } elseif ($t562 === 7) { break 4; } elseif ($t562 === 8) { break 2; } elseif ($t562 === 9) { break 5; } elseif ($t562 === 10) { break 7; } elseif ($t562 === 11) { break 8; } else { break 1; }
} while (false);
$l4 = 0.0;
break 5;
} while (false);
$l4 = $l4 * (0.5);
break 11;
} while (false);
$l15 = 0.0;
$l4 = ($l28 & 255) ? $l4 : (0.0);
break 10;
} while (false);
$l15 = 0.0;
$l4 = ($l28 & 255) ? (0.0) : $l4;
break 9;
} while (false);
$l4 = 0.0;
$t563 = ((1 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t563) { break 4; }
} while (false);
$l15 = 0.0;
break 7;
} while (false);
$l4 = 0.0;
$l15 = 0.0;
$t564 = ($l70 === 0);
if ($t564) { break 6; }
$l15 = __fdiv($l16, (__u64tof($l70)));
$l4 = $l15 * (0.5);
break 6;
} while (false);
$l35 = (\is_int($v64 = $l70 + 1) ? $v64 : __add64($l70, 1));
$t565 = (((int)(($l35 === 0))) === 0);
if ($t565) { break 4; }
F45::run(865874381, 1468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = __fdiv($l16, (__u64tof(((\is_int($v64 = $l70 + -1) ? $v64 : __add64($l70, -1))))));
break 4;
} while (false);
F48::run(865874381, 1388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1395);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = __fdiv($l16, (__u64tof($l35)));
$l15 = $l4;
} while (false);
$l9 = 0;
$l35 = 0;
do {
$l110 = (int)(($l45 === 0));
$t566 = $l110;
if ($t566) { break 1; }
F78::run(($l11 + 488) & 0xFFFFFFFF, 0, 0, 0, 8, $l45, 0, 1731748763);
if (($addr = $l11 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t567 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t567;
if (($addr = $l11 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t568 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t568;
} while (false);
$l16 = $l26 + $l15;
__storeI64($l11 + 12016, $l35);
__storeI64($l11 + 12008, 0);
__storeI32($l11 + 12004, 0);
__storeI32($l11 + 12000, $l9);
if (($addr = $l11 + 22520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t569 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t570 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t569 + $t570;
do {
do {
$t571 = (($l28 & 255) === 0);
if ($t571) { break 1; }
$l4 = ($l8 + $l15) - $l4;
$l35 = 0;
$l59 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l35 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t572 = ($l45 === $l35);
if ($t572) { break 6; }
$t573 = ($l48 === $l35);
if ($t573) { break 2; }
$l56 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
do {
$t574 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t575 = ($t574 !== 1);
if ($t575) { break 1; }
F948::run(($l11 + 12000) & 0xFFFFFFFF, $l4);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = $l56;
continue 2;
} while (false);
break;
}
$t576 = !(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t576) { break 3; }
$t577 = __loadF64((($l29 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = ((($l59 === 0)) ? $l4 : ($l4 - $l16)) - $t577;
F948::run(($l11 + 12000) & 0xFFFFFFFF, $l4);
$l59 = (\is_int($v64 = $l59 + 1) ? $v64 : __add64($l59, 1));
$l35 = $l56;
continue 2;
} while (false);
break;
}
F48::run(865874381, 1503);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1524);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l4 + $l15;
$l35 = 0;
$l59 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l35 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t578 = ($l45 === $l35);
if ($t578) { break 5; }
$t579 = ($l48 === $l35);
if ($t579) { break 2; }
$l56 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
do {
$t580 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t581 = ($t580 !== 1);
if ($t581) { break 1; }
F948::run(($l11 + 12000) & 0xFFFFFFFF, $l4);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = $l56;
continue 2;
} while (false);
break;
}
$l4 = (($l59 === 0)) ? $l4 : ($l16 + $l4);
F948::run(($l11 + 12000) & 0xFFFFFFFF, $l4);
$t582 = !(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t582) { break 3; }
$l59 = (\is_int($v64 = $l59 + 1) ? $v64 : __add64($l59, 1));
$t583 = __loadF64((($l29 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t583;
$l35 = $l56;
continue 2;
} while (false);
break;
}
F48::run(865874381, 1549);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1573);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
$l35 = 0;
$l56 = 0;
$l7 = 0;
$l59 = 0;
do {
if (($addr = $l11 + 12544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l67 = $t584;
$t585 = ($l67 === 0);
if ($t585) { break 1; }
F78::run(($l11 + 464) & 0xFFFFFFFF, 0, 0, 0, 112, $l67, 0, 1731748763);
if (($addr = $l11 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t586 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t586;
if (($addr = $l11 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t587;
$l56 = $l67;
} while (false);
__storeI64($l11 + 11992, $l59);
__storeI64($l11 + 11984, 0);
__storeI32($l11 + 11980, 0);
__storeI32($l11 + 11976, $l7);
$l59 = 0;
do {
$t588 = ($l56 === 0);
if ($t588) { break 1; }
F78::run(($l11 + 440) & 0xFFFFFFFF, 0, 0, 0, 8, $l56, 0, 1731748763);
if (($addr = $l11 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t589;
if (($addr = $l11 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t590 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t590;
$l35 = $l67;
} while (false);
__storeI64($l11 + 11968, $l59);
__storeI64($l11 + 11960, 0);
__storeI32($l11 + 11956, 0);
__storeI32($l11 + 11952, $l9);
$l56 = 0;
$l9 = 0;
$l59 = 0;
do {
$t591 = ($l35 === 0);
if ($t591) { break 1; }
F78::run(($l11 + 416) & 0xFFFFFFFF, 0, 0, 0, 8, $l35, 0, 1731748763);
if (($addr = $l11 + 416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t592 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t592;
if (($addr = $l11 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t593;
$l56 = $l67;
} while (false);
__storeI64($l11 + 11944, $l59);
__storeI64($l11 + 11936, 0);
__storeI32($l11 + 11932, 0);
__storeI32($l11 + 11928, $l9);
if (($addr = $l1 + 3064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l106 = $t594;
F78::run(($l11 + 392) & 0xFFFFFFFF, 0, 0, 0, 88, (\is_int($v64 = $l56 + 1) ? $v64 : __add64($l56, 1)), 0, 1731748763);
__storeI64($l11 + 11912, 0);
__storeI32($l11 + 11908, 0);
if (($addr = $l11 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 11920, $t595);
if (($addr = $l11 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l11 + 11904, $t596);
$l57 = (($l38 === 0)) ? 1298688 : $l37;
$l62 = 0;
$l108 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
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
do {
do {
$l35 = $l108;
$t597 = ($l35 === $l67);
if ($t597) { break 1; }
F1504::run(($l11 + 11904) & 0xFFFFFFFF, $l1);
$l108 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
if (($addr = $l11 + 12536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t598 + (__mul32((($l35 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
if (($addr = $l9 + 50) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t599 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t599;
if (($addr = $l9 + 49) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t600 = \ord($__bloodpdfEngineM[$addr]);
$l46 = $t600;
if (($addr = $l9 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t601 = \ord($__bloodpdfEngineM[$addr]);
$l60 = $t601;
if (($addr = $l9 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t602 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t602;
if (($addr = $l9 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t603;
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = $t604;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t605 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l98 = $t605;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t606 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t606;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t607 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t607;
$l4 = 0.0;
$l35 = 0;
$l62 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t608 = ($l47 === $l35);
if ($t608) { break 3; }
$l56 = (\is_int($v64 = $l59 + $l35) ? $v64 : __add64($l59, $l35));
$t609 = (($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t609) { break 5; }
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$t610 = !(($l56 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN));
if ($t610) { continue 1; }
$t611 = !(($l56 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t611) { break 6; }
$l9 = ($l56 & 0xFFFFFFFF);
$t612 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t613 = $t612;
if ($t613) { continue 1; }
$t614 = !(($l56 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t614) { break 7; }
$l62 = (\is_int($v64 = $l62 + 1) ? $v64 : __add64($l62, 1));
$t615 = __loadF64((($l29 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t615;
continue 1;
}
} while (false);
do {
if (($addr = $l11 + 18928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t617 = ($t616 < 1);
if ($t617) { break 1; }
F64::run(($l11 + 18912) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 18952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t619 = ($t618 < 1);
if ($t619) { break 1; }
F64::run(($l11 + 18936) & 0xFFFFFFFF);
} while (false);
F1504::run(($l11 + 11904) & 0xFFFFFFFF, $l1);
if (($addr = $l1 + 3064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t620;
$l35 = ((($l35 ^ \PHP_INT_MIN) < ($l106 ^ \PHP_INT_MIN))) ? $l106 : $l35;
$l9 = ((($l106 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t621 = ($l106 === $l35);
if ($t621) { break 3; }
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t622;
if (($addr = $l1 + 3056) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t623 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t623 + $l9) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t624 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t624;
$t625 = !(($l6 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN));
if ($t625) { break 9; }
$t626 = __loadI32((($l7 + 4) & 0xFFFFFFFF));
$l60 = $t626;
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t627 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t627;
do {
if (($addr = $l1 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t628 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t629 = ($t628 !== 0);
if ($t629) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l56);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l7);
F527::run(($l11 + 920) & 0xFFFFFFFF, $l56, $l56, 1731748763);
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t630 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t630;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t631;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t632 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1432, $t632);
__storeI64($l1 + 1424, $l56);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l7);
} while (false);
__storeI32((($l7 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l60);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = (((1 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN))) ? ($l4 + ($l16 * (__u64tof(((\is_int($v64 = $l62 + -1) ? $v64 : __add64($l62, -1))))))) : $l4;
F948::run(($l11 + 11952) & 0xFFFFFFFF, $l4);
do {
$t633 = (($l60 & 1) === 0);
if ($t633) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t635 = !(($l7 ^ \PHP_INT_MIN) < ($t634 ^ \PHP_INT_MIN));
if ($t635) { break 6; }
__storeI64($l11 + 11880, 0);
__storeI64($l11 + 11888, 0);
__storeI64($l11 + 11896, 0);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t636 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t636;
F471::run(($l11 + 328) & 0xFFFFFFFF, $l19, $l6);
if (($addr = $l11 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t637 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 4168, $t637);
if (($addr = $l11 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t638 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 4160, $t638);
if (($addr = $l11 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t639 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 4152, $t639);
$l46 = ($l9 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l46 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t640 = \ord($__bloodpdfEngineM[$addr]);
F1488::run(($l11 + 304) & 0xFFFFFFFF, ($l11 + 4152) & 0xFFFFFFFF, $t640);
if (($addr = $l11 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t641 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t641;
if (($addr = $l11 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t642 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t642;
if (($addr = $l11 + 308) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t643 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t643;
if (($addr = $l11 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l60 = $t644;
do {
if (($addr = $l11 + 4168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t645 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t646 = ($t645 < 1);
if ($t646) { break 1; }
F64::run(($l11 + 4152) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 11872, $l35);
__storeI64($l11 + 11864, $l56);
__storeI32($l11 + 11860, $l9);
__storeI32($l11 + 11856, $l60);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t647 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t648 = !(($l6 ^ \PHP_INT_MIN) < ($t647 ^ \PHP_INT_MIN));
if ($t648) { break 7; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t650 = __loadI32((((($t649 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1212::run(($l11 + 11880) & 0xFFFFFFFF, $l2, ($l11 + 11856) & 0xFFFFFFFF, $l46, $l7, $t650, ($l11 + 22440) & 0xFFFFFFFF);
do {
if (($addr = $l11 + 11872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t652 = ($t651 < 1);
if ($t652) { break 1; }
F64::run(($l11 + 11856) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 11896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t653 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 936, $t653);
if (($addr = $l11 + 11888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t654 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 928, $t654);
if (($addr = $l11 + 11880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t655 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 920, $t655);
$l15 = 1.0;
do {
$t656 = ($l4 < (1.0));
if ($t656) { break 1; }
$t657 = ($l4 != $l4);
if ($t657) { break 1; }
$l15 = $l4;
$t658 = ($l4 != (1.0));
if ($t658) { break 1; }
$l15 = 1.0;
} while (false);
F1187::run(($l11 + 11824) & 0xFFFFFFFF, $l1, $l2, ($l11 + 920) & 0xFFFFFFFF, 0.0, 0.0, $l15, $l7);
__storeI64($l11 + 4120, 0);
__storeI64($l11 + 4128, 0);
__storeF64($l11 + 4136, $l4);
if (($addr = $l11 + 11824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t659 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t659;
__storeI64($l11 + 11824, 0);
__storeI64($l11 + 11800, $l35);
if (($addr = $l11 + 11832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t660;
__storeI64($l11 + 11832, 0);
__storeI64($l11 + 11808, $l35);
if (($addr = $l11 + 11840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t661;
__storeI64($l11 + 11840, 0);
__storeI64($l11 + 11816, $l35);
if (($addr = $l11 + 11848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t662 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 4144, $t662);
F145::run(($l11 + 8336) & 0xFFFFFFFF, 14, ($l11 + 4120) & 0xFFFFFFFF, $l7, 0, 0, 0, ($l11 + 11800) & 0xFFFFFFFF);
$l15 = $l10;
break 15;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t663 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t663;
$l35 = $l7;
$t664 = $l46 & 1;
if ($t664) { break 12; }
$t665 = (($l35 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN));
if ($t665) { break 13; }
F48::run(865874381, 1849);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l1 + 3064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t666 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t667 = !(($l106 ^ \PHP_INT_MIN) < ($t666 ^ \PHP_INT_MIN));
if ($t667) { break 1; }
__storeI64($l1 + 3064, $l106);
} while (false);
do {
do {
$t668 = ($l61 !== 0);
if ($t668) { break 1; }
$l7 = 0;
$l6 = 0;
$t669 = $l43 & 1;
if ($t669) { break 2; }
break 10;
} while (false);
$t670 = F267::run($l61, 1, 1731748763);
$l7 = ($t670 & 0xFFFFFFFF);
$t671 = (($l43 & 1) === 0);
if ($t671) { break 9; }
$t672 = F267::run($l61, 1, 1731748763);
$l6 = ($t672 & 0xFFFFFFFF);
} while (false);
$l35 = 0;
if (($addr = $l11 + 12536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t673 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l60 = $t673;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t674 = ($l35 !== $l67);
if ($t674) { break 1; }
$l35 = 0;
$l56 = (\is_int($v64 = 0 - $l65) ? $v64 : __sub64(0, $l65));
$l60 = ($l40 - (($l65 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t675 = ($l61 === $l35);
if ($t675) { break 4; }
do {
$t676 = (($l35 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN));
if ($t676) { break 1; }
$t677 = !__ltu64(((\is_int($v64 = $l56 + $l35) ? $v64 : __add64($l56, $l35))), $l41);
if ($t677) { break 1; }
$t678 = __loadI328U((($l60 + $l9) & 0xFFFFFFFF));
$t679 = ($t678 !== 1);
if ($t679) { break 1; }
$t680 = __loadI328U((($l6 + $l9) & 0xFFFFFFFF));
$t681 = $t680;
if ($t681) { break 1; }
__storeI328((($l7 + $l9) & 0xFFFFFFFF), 1);
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l108 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l60 + (__mul32((($l35 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$t682 = __loadI64((($l9 + 32) & 0xFFFFFFFF));
$l47 = $t682;
$l35 = 0;
$l9 = ($l9 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t683 = ($l47 !== $l35);
if ($t683) { break 1; }
$l35 = $l108;
continue 3;
} while (false);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t684 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t684;
$l56 = (\is_int($v64 = $l59 + $l35) ? $v64 : __add64($l59, $l35));
$t685 = (($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t685) { break 10; }
do {
$t686 = !(($l56 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t686) { break 1; }
__storeI328((($l6 + (($l56 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1);
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
continue 1;
}
break;
}
} while (false);
do {
$t687 = ($l61 === 0);
if ($t687) { break 1; }
F85::run($l6);
} while (false);
$t688 = ($l42 === 0);
if ($t688) { break 10; }
break 9;
} while (false);
F45::run(865874381, 1626);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1636);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1644);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1678);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1705);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2289);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 2325);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t689 = ($l42 === 0);
if ($t689) { break 2; }
} while (false);
F85::run($l40);
} while (false);
$l77 = 0;
$l35 = $l61;
$l9 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t690 = ($l35 === 0);
if ($t690) { break 2; }
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$t691 = __loadI648U($l9);
$l77 = __add64($l77, ($t691 ^ 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l35 = 0;
$l9 = 0;
$l84 = 0;
$l93 = 0;
$l108 = 0;
$l58 = 0;
$l6 = 0;
$l56 = 0;
do {
$l111 = (int)(($l61 === 0));
$t692 = $l111;
if ($t692) { break 1; }
$t693 = F267::run($l61, 8, 1731748763);
$l56 = $t693;
$t694 = F267::run($l61, 8, 1731748763);
$l59 = $t694;
$t695 = F267::run($l61, 1, 1731748763);
$l47 = $t695;
F78::run(($l11 + 280) & 0xFFFFFFFF, 0, 0, 0, 1, $l61, 0, 1731748763);
$l58 = ($l56 & 0xFFFFFFFF);
$l93 = ($l59 & 0xFFFFFFFF);
$l84 = ($l47 & 0xFFFFFFFF);
if (($addr = $l11 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t696 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t696;
if (($addr = $l11 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t697 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t697;
$l108 = $l61;
} while (false);
__storeI64($l11 + 8328, $l56);
__storeI64($l11 + 8320, 0);
__storeI32($l11 + 8316, 0);
__storeI32($l11 + 8312, $l6);
do {
$t698 = $l111;
if ($t698) { break 1; }
F78::run(($l11 + 256) & 0xFFFFFFFF, 0, 0, 0, 1, $l61, 0, 1731748763);
if (($addr = $l11 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t699 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t699;
if (($addr = $l11 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t700 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t700;
} while (false);
__storeI64($l11 + 8304, $l35);
$l35 = 0;
__storeI64($l11 + 8296, 0);
__storeI32($l11 + 8292, 0);
__storeI32($l11 + 8288, $l9);
$l40 = 0;
$l90 = 0;
$l49 = 0;
$l60 = 0;
$l33 = 0;
do {
$t701 = $l111;
if ($t701) { break 1; }
$t702 = F267::run($l61, 1, 1731748763);
$l49 = ($t702 & 0xFFFFFFFF);
$t703 = F267::run($l61, 8, 1731748763);
$l90 = ($t703 & 0xFFFFFFFF);
$t704 = F267::run($l61, 1, 1731748763);
$l60 = ($t704 & 0xFFFFFFFF);
$t705 = F267::run($l61, 8, 1731748763);
$l40 = ($t705 & 0xFFFFFFFF);
$t706 = F267::run($l61, 1, 1731748763);
$l33 = ($t706 & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 22184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t707 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l68 = $t707;
if (($addr = $l11 + 22192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t708 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t708;
$l44 = (($l56 === 0)) ? 1298688 : $l68;
$l87 = ((($l11 + 8216) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l6 = 0;
$l9 = 0;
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
$t709 = ($l61 === $l35);
if ($t709) { break 1; }
F1505::run(($l11 + 8216) & 0xFFFFFFFF, $l35, $l65, $l57, $l38, $l44, $l56);
if (($addr = $l11 + 8216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t710 = \ord($__bloodpdfEngineM[$addr]);
$t711 = ($t710 !== 1);
if ($t711) { break 4; }
F1506::run(($l11 + 920) & 0xFFFFFFFF, $l87);
if (($addr = $l11 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t712 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t712;
if (($addr = $l11 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t713 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t713;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t714 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t714;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t715 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t715;
if (($addr = $l11 + 968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t716 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t716;
if (($addr = $l11 + 944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t717 = \ord($__bloodpdfEngineM[$addr]);
$l46 = $t717;
if (($addr = $l11 + 920) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t718 = \ord($__bloodpdfEngineM[$addr]);
$l99 = $t718;
F1507::run(($l11 + 8312) & 0xFFFFFFFF, $l99);
F1507::run(($l11 + 8288) & 0xFFFFFFFF, $l46);
__storeI328((($l49 + $l9) & 0xFFFFFFFF), $l36);
$t719 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t720 = $t719;
if ($t720) { break 9; }
F1508::run(($l11 + 240) & 0xFFFFFFFF, $l99, $l17, $l15, $l21, $l23);
$t721 = !(($l35 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t721) { break 3; }
if (($addr = $l11 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t722 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t723 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (($t723 === 0)) ? (0.0) : $t722;
__storeF64((($l58 + $l6) & 0xFFFFFFFF), $l15);
F1508::run(($l11 + 224) & 0xFFFFFFFF, $l46, $l4, $l18, $l21, $l23);
if (($addr = $l11 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t724 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t724;
if (($addr = $l11 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t725 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t725;
$t726 = $l36 & 1;
if ($t726) { break 2; }
$t727 = ($l59 !== 1);
if ($t727) { break 5; }
$l4 = \unpack('e', \pack('q', $l47))[1];
$t728 = (((int)(($l15 > $l4))) === 0);
if ($t728) { break 6; }
break 7;
} while (false);
do {
if (($addr = $l11 + 22200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t729 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t730 = ($t729 === 0);
if ($t730) { break 1; }
F85::run($l68);
} while (false);
do {
$t731 = ($l39 === 0);
if ($t731) { break 1; }
F85::run($l37);
} while (false);
$l104 = 0;
$l105 = 0;
$l37 = 0;
$l103 = 0;
do {
$t732 = $l111;
if ($t732) { break 1; }
$t733 = F267::run($l61, 8, 1731748763);
$l37 = ($t733 & 0xFFFFFFFF);
$t734 = F267::run($l61, 8, 1731748763);
$l105 = ($t734 & 0xFFFFFFFF);
$t735 = F267::run($l61, 8, 1731748763);
$l103 = ($t735 & 0xFFFFFFFF);
} while (false);
$l67 = 0;
$l86 = 0;
$l112 = 0;
$l100 = 0;
do {
if (($addr = $l11 + 12544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t736 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l106 = $t736;
$l113 = (int)(($l106 === 0));
$t737 = $l113;
if ($t737) { break 1; }
$t738 = F267::run($l106, 8, 1731748763);
$l112 = ($t738 & 0xFFFFFFFF);
$t739 = F267::run($l106, 8, 1731748763);
$l104 = ($t739 & 0xFFFFFFFF);
$t740 = F267::run($l106, 8, 1731748763);
$l100 = ($t740 & 0xFFFFFFFF);
$l86 = $l106;
} while (false);
if (($addr = $l11 + 11976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t741 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l101 = $t741;
if (($addr = $l11 + 12536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t742 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = $t742;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l35 = $l67;
$t743 = ($l35 === $l86);
if ($t743) { break 1; }
do {
$t744 = ($l35 === $l106);
if ($t744) { break 1; }
do {
$t745 = ($l35 === $l62);
if ($t745) { break 1; }
$l67 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l6 = ($l35 & 0xFFFFFFFF);
$l9 = ($l46 + ((($l6 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 49) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t746 = \ord($__bloodpdfEngineM[$addr]);
$l87 = $t746;
if (($addr = $l9 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t747 = \ord($__bloodpdfEngineM[$addr]);
$l57 = $t747;
if (($addr = $l9 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t748 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t748;
if (($addr = $l9 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t749 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l99 = $t749;
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t750 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t750;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t751 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t751;
$l36 = ($l101 + ((($l6 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t752 = \ord($__bloodpdfEngineM[$addr]);
$t753 = ($t752 === 0);
if ($t753) { continue 6; }
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t754 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l36 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t755 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t755;
$t756 = !(($l9 ^ \PHP_INT_MIN) < ($t754 ^ \PHP_INT_MIN));
if ($t756) { break 4; }
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t757 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t757 + ((($l9 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t758 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t758;
if (($addr = $l9 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t759 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t759;
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t760 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t760;
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t761 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t761;
$l6 = ($l6 << (3 & 31)) & 0xFFFFFFFF;
$l68 = ($l104 + $l6) & 0xFFFFFFFF;
if (($addr = $l36 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t762 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t763 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t763;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t764 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l114 = $t764;
$l4 = ($t762 + $l71) + $l114;
__storeF64($l68, $l4);
$l36 = 1;
$t765 = (($l47 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t765) { break 5; }
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t766 = ($l47 === $l35);
if ($t766) { break 6; }
do {
do {
$l56 = (\is_int($v64 = $l59 + $l35) ? $v64 : __add64($l59, $l35));
$t767 = (($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t767) { break 1; }
$t768 = !(($l56 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t768) { break 2; }
$t769 = __loadI328U((($l60 + (($l56 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t770 = ($t769 === 0);
if ($t770) { break 2; }
$l36 = 0;
break 8;
} while (false);
F45::run(865874381, 2660);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
continue 1;
}
} while (false);
F48::run(865874381, 2618);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2614);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l96 = $l21 ^ 1;
$l115 = ($l1 + 1752) & 0xFFFFFFFF;
$l68 = ($l1 + 2000) & 0xFFFFFFFF;
$l35 = 0;
if (($addr = $l11 + 8288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t771 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l79 = $t771;
if (($addr = $l11 + 8296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t772 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l81 = $t772;
if (($addr = $l11 + 8312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t773 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l87 = $t773;
if (($addr = $l11 + 8320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t774 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l98 = $t774;
$l116 = (int)((($l31 & 255) === 7));
$l9 = 0;
$l6 = $l101;
$l36 = $l112;
$l57 = $l100;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t775 = ($l106 !== $l35);
if ($t775) { break 1; }
$l35 = 0;
$l9 = 0;
$l6 = 0;
do {
do {
do {
do {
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
$t776 = ($l61 === $l35);
if ($t776) { break 1; }
$l36 = ($l7 + $l9) & 0xFFFFFFFF;
if (($addr = $l36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t777 = \ord($__bloodpdfEngineM[$addr]);
$t778 = $t777;
if ($t778) { break 10; }
$t779 = __loadF64((($l105 + $l6) & 0xFFFFFFFF));
$l4 = $t779;
do {
$t780 = __loadF64((($l37 + $l6) & 0xFFFFFFFF));
$l15 = $t780;
$t781 = ($l15 > (0.0));
if ($t781) { break 1; }
$t782 = (((int)(($l4 > (0.0)))) === 0);
if ($t782) { break 11; }
} while (false);
$t783 = !(($l35 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t783) { break 6; }
$t784 = __loadI328U((($l87 + $l9) & 0xFFFFFFFF));
$t785 = F1509::run($t784, $l21);
$t786 = (($t785 & 1) === 0);
if ($t786) { break 9; }
$t787 = __loadI328U((($l49 + $l9) & 0xFFFFFFFF));
$t788 = ($t787 !== 1);
if ($t788) { break 2; }
break 7;
} while (false);
do {
$t789 = $l111;
if ($t789) { break 1; }
F85::run($l103);
F85::run($l105);
} while (false);
if (($addr = $l11 + 11984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t790 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l83 = $t790;
$l67 = 0;
break 2;
} while (false);
$t791 = !(($l35 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t791) { break 3; }
$t792 = __loadI328U((($l84 + $l9) & 0xFFFFFFFF));
$t793 = $t792;
if ($t793) { break 5; }
$t794 = !(($l35 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t794) { break 2; }
do {
do {
$t795 = __loadI328U((($l79 + $l9) & 0xFFFFFFFF));
$l57 = $t795;
$t796 = ((int)(($l57 === 1))) | ($l21 ^ 1);
if ($t796) { break 1; }
$t797 = (($l57 & 6) !== 2);
if ($t797) { break 7; }
break 2;
} while (false);
$t798 = ($l57 !== 1);
if ($t798) { break 6; }
} while (false);
$t799 = __loadF64((($l103 + $l6) & 0xFFFFFFFF));
$l17 = $l15 + $t799;
$t800 = __loadF64((($l93 + $l6) & 0xFFFFFFFF));
$l18 = $t800;
$t801 = ($l17 < $l18);
if ($t801) { break 6; }
$t802 = ($l18 != $l18);
if ($t802) { break 6; }
do {
$t803 = ($l17 == $l18);
if ($t803) { break 1; }
$l17 = $l18;
break 7;
} while (false);
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l17))[1]))))[1];
break 6;
} while (false);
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
do {
do {
do {
$l62 = $l67;
$t804 = ($l62 === $l106);
if ($t804) { break 1; }
$l67 = (\is_int($v64 = $l62 + 1) ? $v64 : __add64($l62, 1));
$l57 = ($l62 & 0xFFFFFFFF);
$l9 = ($l46 + ((($l57 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 49) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t805 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t805;
if (($addr = $l9 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t806 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t806;
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t807 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t807;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t808 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t808;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t809 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = $t809;
if (($addr = $l9 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t810 = \ord($__bloodpdfEngineM[$addr]);
$t811 = $t810 & 1;
if ($t811) { continue 18; }
$t812 = $l36 & 1;
if ($t812) { continue 18; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t813 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t814 = !(($l6 ^ \PHP_INT_MIN) < ($t813 ^ \PHP_INT_MIN));
if ($t814) { break 16; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t815 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t815 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t816 = \ord($__bloodpdfEngineM[$addr]);
$t817 = (($t816 & 30) !== 6);
if ($t817) { continue 18; }
if (($addr = $l9 + 3078) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t818 = \ord($__bloodpdfEngineM[$addr]);
$t819 = ($t818 !== 1);
if ($t819) { continue 18; }
$l35 = 0;
__storeI64($l11 + 8208, 0);
__storeI64($l11 + 8200, 0);
__storeI64($l11 + 8192, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t820 = ($l47 === $l35);
if ($t820) { break 2; }
$l56 = (\is_int($v64 = $l59 + $l35) ? $v64 : __add64($l59, $l35));
$t821 = (($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t821) { break 17; }
do {
$t822 = !(($l56 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t822) { break 1; }
$t823 = __loadI328U((($l7 + (($l56 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t824 = $t823;
if ($t824) { break 1; }
F813::run(($l11 + 8192) & 0xFFFFFFFF, $l56);
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l11 + 8200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t825 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t825;
$t826 = ($l59 !== 0);
if ($t826) { break 1; }
if (($addr = $l11 + 8208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t827 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t828 = ($t827 === 0);
if ($t828) { continue 19; }
break 18;
} while (false);
$t829 = !(($l62 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN));
if ($t829) { break 14; }
do {
$l36 = ($l101 + ((($l57 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t830 = \ord($__bloodpdfEngineM[$addr]);
$t831 = $t830;
if ($t831) { break 1; }
if (($addr = $l11 + 8208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t832 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t833 = (((int)(($t832 === 0))) === 0);
if ($t833) { break 18; }
continue 19;
} while (false);
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t834 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l36 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t835 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t835;
$t836 = !(($l6 ^ \PHP_INT_MIN) < ($t834 ^ \PHP_INT_MIN));
if ($t836) { break 2; }
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t837 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t837 + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t838 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t838;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t839 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t839;
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t840 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t840;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t841 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t841;
$l4 = $l27;
do {
if (($addr = $l9 + 3075) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t842 = \ord($__bloodpdfEngineM[$addr]);
$t843 = ($t842 === 0);
if ($t843) { break 1; }
if (($addr = $l9 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t844 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t844;
} while (false);
$l15 = $l17 + $l15;
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t845 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t845;
$l18 = $l26 + $l18;
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t846 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t846;
$l4 = $l27 - $l4;
do {
if (($addr = $l9 + 3077) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t847 = \ord($__bloodpdfEngineM[$addr]);
$t848 = $t847;
if ($t848) { break 1; }
if (($addr = $l9 + 2056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t849 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = $t849;
} while (false);
$l71 = $l17 + $l15;
$l18 = $l26 + $l18;
$l15 = $l4 * (0.5);
$l95 = (((1 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN))) ? $l75 : 1;
$l92 = (\is_int($v64 = $l59 + -1) ? $v64 : __add64($l59, -1));
if (($addr = $l36 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t850 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t850;
$l35 = 0;
if (($addr = $l11 + 8192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t851 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t851;
$l75 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ((__mul32((($l35 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t852 = ($l56 === $l35);
if ($t852) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t853 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l36 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t854 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t854;
$t855 = __loadI32((($l57 + $l9) & 0xFFFFFFFF));
$l6 = $t855;
$t856 = (($l6 ^ \PHP_INT_MIN) < ($t853 ^ \PHP_INT_MIN));
if ($t856) { break 2; }
F48::run(865874381, 3296);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l11 + 8208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t857 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t858 = ($t857 === 0);
if ($t858) { continue 21; }
break 20;
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l9 + 104) & 0xFFFFFFFF;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t859 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t859 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t860 = \ord($__bloodpdfEngineM[$addr]);
$t861 = (($t860 & 6) === 2);
if ($t861) { continue 1; }
break;
}
$l9 = ((($l57 + $l9) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF;
$t862 = __loadI32((($l9 + 88) & 0xFFFFFFFF));
F110::run(($l11 + 920) & 0xFFFFFFFF, $t862, $l68);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t863 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t863;
if (($addr = $l11 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t864 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t864;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t865 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t865;
do {
do {
if (($addr = $l6 + 584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t866 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t866;
$t867 = (($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) < __s32(1));
if ($t867) { break 1; }
$l47 = (($l9 + 4294967295) & 0xFFFFFFFF);
break 2;
} while (false);
$l47 = __divu64($l75, $l95);
} while (false);
$l62 = ((($l92 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN))) ? $l92 : $l47;
$t868 = !(($l62 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t868) { break 14; }
$t869 = __loadI64((($l44 + (((($l62 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l47 = $t869;
do {
do {
$l4 = ($l4 + $l17) + $l26;
$l9 = (int)(($l62 === 0));
$l4 = ($l9) ? ($l18 + $l4) : $l4;
$l62 = (\is_int($v64 = $l62 + 1) ? $v64 : __add64($l62, 1));
$l4 = (($l62 === $l59)) ? ($l71 + $l4) : $l4;
$l4 = ($l9) ? $l4 : ($l4 - $l15);
$l4 = ((($l62 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN))) ? ($l4 - $l15) : $l4;
$t870 = (((int)(($l4 >= (0.0)))) === 0);
if ($t870) { break 1; }
$t871 = ($l4 != (0.0));
if ($t871) { break 2; }
} while (false);
$l4 = 0.0;
} while (false);
$t872 = !(($l47 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t872) { break 13; }
$t873 = !(($l47 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t873) { break 12; }
$l9 = ($l47 & 0xFFFFFFFF);
$t874 = __loadI328U((($l79 + $l9) & 0xFFFFFFFF));
$l6 = $t874;
do {
$t875 = __loadI328U((($l87 + $l9) & 0xFFFFFFFF));
$l57 = $t875;
$t876 = F1509::run($l57, $l21);
$t877 = (($t876 & 1) === 0);
if ($t877) { break 1; }
$l17 = $l4;
do {
$t878 = $l57 & 255;
if ($t878) { break 1; }
$t879 = !(($l47 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t879) { break 13; }
$l17 = $l4;
$t880 = __loadI328U((($l49 + $l9) & 0xFFFFFFFF));
$t881 = $t880;
if ($t881) { break 1; }
$t882 = !(($l47 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t882) { break 12; }
$l17 = $l4;
$t883 = __loadI328U((($l84 + $l9) & 0xFFFFFFFF));
$t884 = $t883;
if ($t884) { break 1; }
do {
do {
$l57 = $l6 & 255;
$t885 = ((int)(($l57 === 1))) | ($l21 ^ 1);
if ($t885) { break 1; }
$l17 = $l4;
$t886 = (($l6 & 6) === 2);
if ($t886) { break 2; }
break 3;
} while (false);
$l17 = $l4;
$t887 = ($l57 !== 1);
if ($t887) { break 2; }
} while (false);
$l17 = $l4;
$t888 = __loadF64((($l93 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t888;
$t889 = ($l4 < $l26);
if ($t889) { break 1; }
$l17 = $l4;
$t890 = ($l26 != $l26);
if ($t890) { break 1; }
do {
$t891 = ($l4 == $l26);
if ($t891) { break 1; }
$l17 = $l26;
break 2;
} while (false);
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
$t892 = !(($l47 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t892) { break 10; }
do {
$l57 = ($l58 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t893 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t893;
$t894 = ($l26 > $l17);
if ($t894) { break 1; }
$t895 = ($l17 != $l17);
if ($t895) { break 1; }
do {
$t896 = ($l26 == $l17);
if ($t896) { break 1; }
$l26 = $l17;
break 2;
} while (false);
$l26 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1];
} while (false);
__storeF64($l57, $l26);
} while (false);
$t897 = !(($l47 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t897) { break 8; }
$l75 = (\is_int($v64 = $l75 + 1) ? $v64 : __add64($l75, 1));
do {
do {
$t898 = __loadI328U((($l49 + $l9) & 0xFFFFFFFF));
$t899 = $t898;
if ($t899) { break 1; }
$t900 = F1509::run($l6, $l21);
$t901 = (($t900 & 1) === 0);
if ($t901) { continue 3; }
break 2;
} while (false);
$t902 = __loadF64((($l90 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t902;
$t903 = ($l4 < $l17);
if ($t903) { break 1; }
$t904 = ($l17 != $l17);
if ($t904) { break 1; }
do {
$t905 = ($l4 == $l17);
if ($t905) { break 1; }
$l4 = $l17;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
$t906 = !(($l47 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t906) { break 7; }
$l6 = ($l93 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$l9 = ($l84 + $l9) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t907 = \ord($__bloodpdfEngineM[$addr]);
$t908 = $t907;
if ($t908) { break 1; }
do {
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t909 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t909;
$t910 = ($l17 > $l4);
if ($t910) { break 1; }
$t911 = ($l4 != $l4);
if ($t911) { break 1; }
do {
$t912 = ($l17 == $l4);
if ($t912) { break 1; }
$l17 = $l4;
break 2;
} while (false);
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
} while (false);
__storeF64($l6, $l17);
continue 2;
} while (false);
__storeF64($l6, $l4);
__storeI328($l9, 0);
continue 1;
}
} while (false);
$l9 = 0;
$l101 = 0;
do {
$t913 = $l111;
if ($t913) { break 1; }
$t914 = F267::run($l61, 1, 1731748763);
$l101 = ($t914 & 0xFFFFFFFF);
} while (false);
$l35 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t915 = ($l61 === $l35);
if ($t915) { break 2; }
$l6 = 0;
do {
$t916 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t917 = $t916;
if ($t917) { break 1; }
$t918 = __loadI328U((($l49 + $l9) & 0xFFFFFFFF));
$t919 = $t918;
if ($t919) { break 1; }
$t920 = !(($l35 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t920) { break 7; }
$t921 = __loadI328U((($l84 + $l9) & 0xFFFFFFFF));
$t922 = $t921;
if ($t922) { break 1; }
$t923 = !(($l35 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t923) { break 6; }
$t924 = __loadI328U((($l79 + $l9) & 0xFFFFFFFF));
$l46 = $t924;
$l6 = (int)(($l46 === 1));
$t925 = $l6 | $l96;
if ($t925) { break 1; }
$l6 = (int)((($l46 & 6) === 2));
} while (false);
__storeI328((($l101 + $l9) & 0xFFFFFFFF), $l6);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l35 = 0;
__storeI64($l11 + 8184, 0);
__storeI64($l11 + 8176, 0);
__storeI64($l11 + 8168, 0);
if (($addr = $l11 + 12536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t926 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t926;
$l9 = ($l6 + 49) & 0xFFFFFFFF;
if (($addr = $l11 + 12544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t927 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = $t927;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t928 = ($l62 === $l35);
if ($t928) { break 2; }
do {
$t929 = __loadI64((($l9 + 4294967279) & 0xFFFFFFFF));
$t930 = (($t929 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t930) { break 1; }
do {
$t931 = __loadI328U((($l9 + 4294967295) & 0xFFFFFFFF));
$t932 = $t931 & 1;
if ($t932) { break 1; }
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t933 = \ord($__bloodpdfEngineM[$addr]);
$t934 = $t933 & 1;
if ($t934) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t935 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t936 = __loadI32((($l9 + 4294967291) & 0xFFFFFFFF));
$l46 = $t936;
$t937 = !(($l46 ^ \PHP_INT_MIN) < ($t935 ^ \PHP_INT_MIN));
if ($t937) { break 6; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t938 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = ($t938 + ((($l46 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l46 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t939 = \ord($__bloodpdfEngineM[$addr]);
$t940 = (($t939 & 30) !== 6);
if ($t940) { break 1; }
if (($addr = $l46 + 3078) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t941 = \ord($__bloodpdfEngineM[$addr]);
$t942 = $t941;
if ($t942) { break 2; }
} while (false);
F813::run(($l11 + 8168) & 0xFFFFFFFF, $l35);
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l11 + 8176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t943 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l92 = $t943;
$l75 = (((1 ^ \PHP_INT_MIN) < ($l92 ^ \PHP_INT_MIN))) ? $l92 : 1;
if (($addr = $l11 + 8168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t944 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t944;
$l46 = $l44;
$l35 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t945 = ($l35 !== $l75);
if ($t945) { break 1; }
$l117 = (int)(($l108 === 0));
$l102 = ($l117) ? 1298688 : $l58;
$l105 = ($l117) ? 1298688 : $l84;
$l103 = ($l117) ? 1298688 : $l93;
$l118 = ($l111) ? 1298688 : $l7;
$l43 = ($l111) ? 1298688 : $l90;
$l116 = ($l111) ? 1298688 : $l49;
$l107 = ($l111) ? 1298688 : $l40;
$l96 = ($l111) ? 1298688 : $l101;
$l75 = 0;
if (($addr = $l11 + 8312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t946 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t946;
if (($addr = $l11 + 8320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t947 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l67 = $t947;
if (($addr = $l11 + 8288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t948 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l119 = $t948;
if (($addr = $l11 + 8296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t949 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l95 = $t949;
if (($addr = $l11 + 11976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t950 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l79 = $t950;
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
do {
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t951 = ($l75 === $l92);
if ($t951) { break 1; }
$t952 = __loadI64((($l44 + (((($l75 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l98 = $t952;
$t953 = (($l98 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN));
if ($t953) { break 2; }
F48::run(865874381, 3662);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l11 + 8184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t954 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t955 = ($t954 === 0);
if ($t955) { break 1; }
F85::run($l44);
} while (false);
do {
$t956 = $l111;
if ($t956) { break 1; }
F85::run($l101);
} while (false);
do {
$l9 = (int)(($l86 === 0));
$t957 = $l9;
if ($t957) { break 1; }
F85::run($l100);
} while (false);
$t958 = ($l111 === 0);
if ($t958) { break 3; }
$l44 = 1298688;
break 4;
} while (false);
$t959 = !(($l98 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN));
if ($t959) { break 4; }
$l75 = (\is_int($v64 = $l75 + 1) ? $v64 : __add64($l75, 1));
$l99 = ($l98 & 0xFFFFFFFF);
$l9 = ($l6 + ((($l99 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t960 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t960;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t961 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t961;
$l9 = ($l79 + ((($l99 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t962 = \ord($__bloodpdfEngineM[$addr]);
$t963 = ($t962 === 0);
if ($t963) { continue 1; }
$t964 = __loadI32((($l9 + 96) & 0xFFFFFFFF));
F110::run(($l11 + 920) & 0xFFFFFFFF, $t964, $l68);
$l56 = 0;
__storeI64($l11 + 8144, 0);
__storeI64($l11 + 8152, 0);
__storeI64($l11 + 8160, 0);
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t965 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t966 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t967 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = ($t965 + $t966) + $t967;
$l4 = 0.0;
$l46 = 0;
$l81 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t968 = ($l47 === $l56);
if ($t968) { break 2; }
$l59 = (\is_int($v64 = $l35 + $l56) ? $v64 : __add64($l35, $l56));
$t969 = (($l59 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t969) { break 7; }
$l56 = (\is_int($v64 = $l56 + 1) ? $v64 : __add64($l56, 1));
$t970 = !(($l59 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t970) { continue 1; }
$l9 = ($l59 & 0xFFFFFFFF);
$t971 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t972 = $t971;
if ($t972) { continue 1; }
$t973 = !(($l59 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t973) { break 8; }
$l81 = (\is_int($v64 = $l81 + 1) ? $v64 : __add64($l81, 1));
$t974 = __loadI328U((($l60 + $l9) & 0xFFFFFFFF));
$l46 = $t974 | $l46;
$t975 = __loadF64((($l58 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t975;
do {
$t976 = __loadI328U((($l49 + $l9) & 0xFFFFFFFF));
$t977 = $t976;
if ($t977) { break 1; }
$t978 = !(($l59 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN));
if ($t978) { break 10; }
$t979 = __loadI328U((($l119 + $l9) & 0xFFFFFFFF));
$t980 = F1509::run($t979, $l21);
$t981 = (($t980 & 1) === 0);
if ($t981) { continue 2; }
} while (false);
F813::run(($l11 + 8144) & 0xFFFFFFFF, $l59);
continue 1;
}
} while (false);
$l56 = 0;
__storeI64($l11 + 8136, 0);
__storeI64($l11 + 8128, 0);
__storeI64($l11 + 8120, 0);
$l18 = (((1 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN))) ? ($l27 * (__u64tof(((\is_int($v64 = $l81 + -1) ? $v64 : __add64($l81, -1)))))) : (0.0);
$l87 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t982 = ($l47 === $l56);
if ($t982) { break 2; }
$l59 = (\is_int($v64 = $l35 + $l56) ? $v64 : __add64($l35, $l56));
$t983 = (($l59 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t983) { break 10; }
$l56 = (\is_int($v64 = $l56 + 1) ? $v64 : __add64($l56, 1));
$t984 = !(($l59 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t984) { continue 1; }
$l9 = ($l59 & 0xFFFFFFFF);
$t985 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t986 = $t985;
if ($t986) { continue 1; }
$t987 = !(($l59 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN));
if ($t987) { break 11; }
$l36 = ($l57 + $l9) & 0xFFFFFFFF;
if (($addr = $l36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t988 = \ord($__bloodpdfEngineM[$addr]);
$t989 = F1509::run($t988, $l21);
$t990 = (($t989 & 1) === 0);
if ($t990) { continue 1; }
$t991 = __loadI328U((($l60 + $l9) & 0xFFFFFFFF));
$t992 = (($l46 & 1) !== $t991);
if ($t992) { continue 1; }
F813::run(($l11 + 8120) & 0xFFFFFFFF, $l59);
if (($addr = $l36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t993 = \ord($__bloodpdfEngineM[$addr]);
$l87 = ((int)(($t993 === 0))) & $l87;
continue 1;
}
} while (false);
$l15 = $l17;
do {
$t994 = (($l87 & 1) === 0);
if ($t994) { break 1; }
$t995 = !(($l98 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN));
if ($t995) { break 11; }
$t996 = __loadF64((($l100 + (($l99 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t996;
} while (false);
if (($addr = $l11 + 8120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t997 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t997;
if (($addr = $l11 + 8128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t998 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t998;
F1501::run($l58, $l108, (($l56 === 0)) ? 1298688 : $l9, $l56, $l103, $l108, $l105, $l108, $l96, $l61, $l107, $l61, ($l15 - $l4) - $l18, $l46 ^ 1, $l46);
do {
if (($addr = $l11 + 8136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t999 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1000 = ($t999 === 0);
if ($t1000) { break 1; }
F85::run($l9);
} while (false);
do {
do {
do {
do {
do {
$t1001 = $l46 & 1;
if ($t1001) { break 1; }
if (($addr = $l11 + 8152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1002 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1002;
$t1003 = ($l56 === 0);
if ($t1003) { break 2; }
if (($addr = $l11 + 8144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1004 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1004;
F1502::run($l93, $l108, $l84, $l108, $l102, $l108, $l116, $l61, $l43, $l61, $l118, $l61, $l9, $l56, $l35, $l47, $l18, $l17);
if (($addr = $l11 + 8160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1005 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1006 = (((int)(($t1005 === 0))) === 0);
if ($t1006) { break 4; }
break 5;
} while (false);
if (($addr = $l11 + 8160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1007 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1008 = (((int)(($t1007 === 0))) === 0);
if ($t1008) { break 2; }
break 4;
} while (false);
if (($addr = $l11 + 8160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1009 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1010 = ($t1009 === 0);
if ($t1010) { break 3; }
} while (false);
if (($addr = $l11 + 8144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1011 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1011;
} while (false);
F85::run($l9);
} while (false);
$l56 = (\is_int($v64 = $l35 + $l47) ? $v64 : __add64($l35, $l47));
$t1012 = (($l56 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t1012) { break 11; }
F1498::run($l93, $l108, $l105, $l108, $l102, $l108, $l118, $l61, $l35, $l56);
continue 1;
}
} while (false);
F85::run($l90);
$l44 = $l60;
} while (false);
F1008::run($l93, $l108, $l84, $l108, $l102, $l108, $l44, $l61, $l118, $l61);
$l71 = __u64tof(((\is_int($v64 = $l77 + -1) ? $v64 : __add64($l77, -1))));
$l17 = (((1 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN))) ? ($l27 * $l71) : (0.0);
do {
do {
$t1013 = ($l24 === 0);
if ($t1013) { break 1; }
__storeI64($l11 + 8112, $l108);
__storeI64($l11 + 8104, $l108);
$l57 = 0;
__storeI32($l11 + 8100, 0);
__storeI32($l11 + 8096, $l58);
F1510::run(($l11 + 8096) & 0xFFFFFFFF);
$l35 = 0;
$l9 = $l7;
$l46 = $l60;
$l36 = $l84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1014 = ($l61 === $l35);
if ($t1014) { break 3; }
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1015 = \ord($__bloodpdfEngineM[$addr]);
$t1016 = $t1015;
if ($t1016) { break 1; }
if (($addr = $l46) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1017 = \ord($__bloodpdfEngineM[$addr]);
$t1018 = $t1017;
if ($t1018) { break 1; }
$t1019 = !(($l35 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t1019) { break 13; }
if (($addr = $l36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1020 = \ord($__bloodpdfEngineM[$addr]);
$t1021 = $t1020;
if ($t1021) { break 1; }
$t1022 = __loadF64((($l93 + $l57) & 0xFFFFFFFF));
$l4 = $t1022;
$l99 = ($l58 + $l57) & 0xFFFFFFFF;
if (($addr = $l99) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1023 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1024 = (((int)(($l4 > $t1023))) === 0);
if ($t1024) { break 1; }
__storeF64($l99, $l4);
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l46 = ($l46 + 1) & 0xFFFFFFFF;
$l36 = ($l36 + 1) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t1025 = $l9;
if ($t1025) { break 1; }
F85::run($l104);
} while (false);
$l18 = 0.0;
$t1026 = $l117;
if ($t1026) { break 13; }
break 12;
} while (false);
$l56 = 0;
$t1027 = ($l108 === 0);
if ($t1027) { break 10; }
F85::run($l84);
break 10;
} while (false);
F48::run(865874381, 3667);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 3701);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3725);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3744);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 3770);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3788);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3815);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 3875);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3930);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l56 & 0xFFFFFFFF);
$l35 = $l56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1028 = ($l61 !== $l35);
if ($t1028) { break 1; }
$l35 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l75 = ((($l62 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l62;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t1029 = ($l35 === $l62);
if ($t1029) { break 1; }
$t1030 = ($l35 !== $l86);
if ($t1030) { break 2; }
F48::run(865874381, 3982);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = 0;
$t1031 = ($l86 === 0);
if ($t1031) { break 4; }
F85::run($l104);
break 4;
} while (false);
do {
$t1032 = ($l35 === $l75);
if ($t1032) { break 1; }
$l67 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l35 & 0xFFFFFFFF);
$t1033 = __loadF64((($l104 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t1033;
$l9 = ($l6 + ((($l9 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1034 = __loadI64((($l9 + 32) & 0xFFFFFFFF));
$l47 = $t1034;
$l15 = 0.0;
$l59 = 0;
$l9 = ($l9 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l35 = $l59;
$t1035 = ($l47 === $l35);
if ($t1035) { break 1; }
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1036 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t1036;
$l56 = (\is_int($v64 = $l59 + $l35) ? $v64 : __add64($l59, $l35));
$t1037 = (($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t1037) { break 2; }
$l59 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$t1038 = !(($l56 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t1038) { continue 4; }
$l46 = ($l56 & 0xFFFFFFFF);
$t1039 = __loadI328U((($l7 + $l46) & 0xFFFFFFFF));
$t1040 = $t1039;
if ($t1040) { continue 4; }
$l4 = (($l35 === 0)) ? $l4 : ($l4 - $l27);
do {
$t1041 = __loadI328U((($l60 + $l46) & 0xFFFFFFFF));
$t1042 = ($t1041 === 0);
if ($t1042) { break 1; }
$t1043 = __loadF64((($l40 + (($l46 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $l15 + $t1043;
continue 5;
} while (false);
$t1044 = (($l56 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t1044) { break 3; }
F48::run(865874381, 4037);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = $l67;
$t1045 = (((int)(($l15 > (0.0)))) === 0);
if ($t1045) { continue 5; }
do {
do {
$t1046 = ($l15 < (1.0));
if ($t1046) { break 1; }
$t1047 = ($l15 != (1.0));
if ($t1047) { break 2; }
} while (false);
$l15 = 1.0;
} while (false);
$l35 = $l67;
$l4 = __fdiv($l4, $l15);
$t1048 = ($l18 > $l4);
if ($t1048) { continue 6; }
$l35 = $l67;
$t1049 = ($l4 != $l4);
if ($t1049) { continue 6; }
$l18 = (($l18 == $l4)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1]) : $l4;
$l35 = $l67;
continue 6;
} while (false);
F45::run(865874381, 3995);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1050 = __loadF64((($l58 + (($l46 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 - $t1050;
continue 1;
}
} while (false);
break;
}
break;
}
F48::run(865874381, 3990);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l46 = 0;
$l9 = $l7;
$l6 = $l60;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1051 = ($l61 !== $l35);
if ($t1051) { break 1; }
$l35 = 0;
$l18 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l35 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l6;
$l56 = $l35;
$t1052 = ($l61 === $l56);
if ($t1052) { break 5; }
$l6 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = (\is_int($v64 = $l56 + 1) ? $v64 : __add64($l56, 1));
$t1053 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1054 = $t1053;
if ($t1054) { continue 1; }
break;
}
$t1055 = !(($l56 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t1055) { break 6; }
$t1056 = __loadF64((($l58 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $l18 + $t1056;
continue 1;
}
} while (false);
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1057 = \ord($__bloodpdfEngineM[$addr]);
$t1058 = $t1057;
if ($t1058) { break 1; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1059 = \ord($__bloodpdfEngineM[$addr]);
$t1060 = ($t1059 !== 1);
if ($t1060) { break 1; }
$t1061 = !(($l35 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t1061) { break 4; }
do {
$l36 = ($l58 + $l46) & 0xFFFFFFFF;
if (($addr = $l36) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1062 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1062;
$t1063 = __loadF64((($l40 + $l46) & 0xFFFFFFFF));
$l4 = $l18 * $t1063;
$t1064 = ($l15 > $l4);
if ($t1064) { break 1; }
$t1065 = ($l4 != $l4);
if ($t1065) { break 1; }
do {
$t1066 = ($l15 == $l4);
if ($t1066) { break 1; }
$l15 = $l4;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
__storeF64($l36, $l15);
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l46 = ($l46 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1067 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1068 = !(($l13 ^ \PHP_INT_MIN) < ($t1067 ^ \PHP_INT_MIN));
if ($t1068) { break 3; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1069 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1070 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1071 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1072 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1073 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1074 = F1113::run(($t1069 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l18, $l5, $t1070, $t1071, $t1072, $t1073);
$l4 = $t1074;
$t1075 = ($l25 === 0);
if ($t1075) { break 4; }
$t1076 = ($l4 > $l18);
if ($t1076) { break 4; }
$t1077 = ($l18 != $l18);
if ($t1077) { break 4; }
$l120 = $l18;
$t1078 = ($l4 != $l18);
if ($t1078) { break 5; }
$l120 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
break 5;
} while (false);
F48::run(865874381, 4071);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4095);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l120 = $l4;
} while (false);
$l35 = 0;
$l9 = $l60;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1079 = ($l61 !== $l35);
if ($t1079) { break 1; }
$l56 = $l61;
break 3;
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1080 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t1080;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t1081 = ($l6 !== 1);
if ($t1081) { continue 1; }
break;
}
$l56 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
} while (false);
$l4 = 0.0;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l35 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1082 = ($l61 === $l35);
if ($t1082) { break 2; }
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
do {
do {
$t1083 = __loadI328U((($l60 + $l9) & 0xFFFFFFFF));
$t1084 = ($t1083 !== 1);
if ($t1084) { break 1; }
$t1085 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1086 = ($t1085 !== 1);
if ($t1086) { break 2; }
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t1087 = __loadF64((($l40 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t1087;
continue 2;
} while (false);
break;
}
$l9 = (int)((($l56 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)));
do {
do {
do {
$t1088 = ((\abs(($l120 - $l18))) > (0.01));
if ($t1088) { break 1; }
$t1089 = (($l9 & ((int)(($l4 < (1.0))))) === 0);
if ($t1089) { break 2; }
} while (false);
$t1090 = ($l9 === 0);
if ($t1090) { break 2; }
do {
$t1091 = $l117;
if ($t1091) { break 1; }
F85::run($l58);
} while (false);
if (($addr = $l11 + 8112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1092 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l95 = $t1092;
if (($addr = $l11 + 8104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1093 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l92 = $t1093;
if (($addr = $l11 + 8100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1094 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l79 = $t1094;
if (($addr = $l11 + 8096) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1095 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t1095;
break 8;
} while (false);
if (($addr = $l11 + 8112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1096 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1097 = ($t1096 === 0);
if ($t1097) { break 6; }
if (($addr = $l11 + 8096) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1098 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l84 = $t1098;
break 5;
} while (false);
$l79 = 0;
do {
if (($addr = $l11 + 8112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1099 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1100 = ($t1099 === 0);
if ($t1100) { break 1; }
$t1101 = __loadI6432U($l11 + 8096);
F85::run($t1101);
} while (false);
$l95 = $l108;
$l92 = $l108;
break 6;
} while (false);
$l56 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
do {
do {
$t1102 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1103 = $t1102;
if ($t1103) { break 1; }
$t1104 = __loadI328U((($l60 + $l9) & 0xFFFFFFFF));
$t1105 = $t1104;
if ($t1105) { break 2; }
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = $l56;
continue 2;
} while (false);
break;
}
do {
$t1106 = !(($l35 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t1106) { break 1; }
do {
do {
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t1107 = __loadF64((($l40 + $l9) & 0xFFFFFFFF));
$l4 = $t1107;
$t1108 = ($l4 < (1.0));
if ($t1108) { break 1; }
$t1109 = ($l4 != $l4);
if ($t1109) { break 1; }
$t1110 = ($l4 != (1.0));
if ($t1110) { break 2; }
} while (false);
$l4 = 1.0;
} while (false);
$t1111 = __loadF64((($l58 + $l9) & 0xFFFFFFFF));
$l4 = __fdiv($t1111, $l4);
$t1112 = ($l18 > $l4);
if ($t1112) { continue 2; }
$t1113 = ($l4 != $l4);
if ($t1113) { continue 2; }
$l18 = (($l18 == $l4)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1]) : $l4;
continue 2;
} while (false);
break;
}
F48::run(865874381, 3968);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l84);
} while (false);
$l79 = 0;
$t1114 = ($l21 === 0);
if ($t1114) { break 2; }
$l95 = $l108;
$l92 = $l108;
$l120 = $l23;
} while (false);
F1503::run($l58, $l92, $l103, $l108, $l44, $l61, $l118, $l61, $l120, $l17);
do {
$t1115 = $l117;
if ($t1115) { break 1; }
F85::run($l93);
} while (false);
F1262::run($l58, $l92, $l44, $l61, $l107, $l61, $l118, $l61, $l120, $l17);
do {
do {
$t1116 = ($l61 !== 0);
if ($t1116) { break 1; }
$l46 = 1;
$t1117 = ($l30 > 1);
if ($t1117) { break 9; }
$t1118 = ($l77 === 0);
if ($t1118) { break 9; }
break 2;
} while (false);
F85::run($l40);
$l46 = 1;
$t1119 = ($l30 > 1);
if ($t1119) { break 6; }
$t1120 = ($l77 === 0);
if ($t1120) { break 6; }
} while (false);
$l35 = 0;
$l59 = 0;
$l4 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l35 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l6;
$l56 = $l35;
$t1121 = ($l61 === $l56);
if ($t1121) { break 4; }
$l6 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = (\is_int($v64 = $l56 + 1) ? $v64 : __add64($l56, 1));
$t1122 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1123 = $t1122;
if ($t1123) { continue 1; }
break;
}
$t1124 = !(($l56 ^ \PHP_INT_MIN) < ($l92 ^ \PHP_INT_MIN));
if ($t1124) { break 4; }
$t1125 = __loadI648U((($l33 + $l9) & 0xFFFFFFFF));
$l59 = (\is_int($v64 = $l59 + $t1125) ? $v64 : __add64($l59, $t1125));
$t1126 = __loadF64((($l58 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t1126;
continue 1;
}
} while (false);
do {
$t1127 = $l111;
if ($t1127) { break 1; }
F85::run($l33);
F85::run($l40);
} while (false);
$l79 = 0;
do {
$t1128 = $l117;
if ($t1128) { break 1; }
$l33 = $l93;
$l95 = $l108;
$l92 = $l108;
$l46 = 0;
$l120 = $l23;
$l121 = $l21;
break 6;
} while (false);
$l95 = 0;
$l92 = 0;
$l46 = 0;
$l120 = $l23;
$l121 = $l21;
break 7;
} while (false);
do {
$t1129 = ($l59 === 0);
if ($t1129) { break 1; }
$t1130 = (((int)((($l4 + (0.01)) < $l120))) === 0);
if ($t1130) { break 1; }
$l4 = __fdiv(($l120 - $l4), (__u64tof($l59)));
$l35 = 0;
$l9 = 0;
$l6 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1131 = ($l61 === $l35);
if ($t1131) { break 2; }
do {
$t1132 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1133 = $t1132;
if ($t1133) { break 1; }
$t1134 = __loadI328U((($l33 + $l9) & 0xFFFFFFFF));
$t1135 = ($t1134 !== 1);
if ($t1135) { break 1; }
$t1136 = !(($l35 ^ \PHP_INT_MIN) < ($l92 ^ \PHP_INT_MIN));
if ($t1136) { break 5; }
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1137 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l6, $l4 + $t1137);
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l46 = 1;
$l121 = 1;
$t1138 = $l111;
if ($t1138) { break 6; }
break 4;
} while (false);
F48::run(865874381, 4239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l121 = 1;
} while (false);
F85::run($l33);
break 2;
} while (false);
$l121 = 1;
} while (false);
$l35 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l35 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l6;
$l56 = $l35;
$t1139 = ($l61 === $l56);
if ($t1139) { break 2; }
$l6 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = (\is_int($v64 = $l56 + 1) ? $v64 : __add64($l56, 1));
$t1140 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1141 = $t1140;
if ($t1141) { continue 1; }
break;
}
$t1142 = !(($l56 ^ \PHP_INT_MIN) < ($l92 ^ \PHP_INT_MIN));
if ($t1142) { break 3; }
$t1143 = __loadF64((($l58 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $l17 + $t1143;
continue 2;
} while (false);
break;
}
$l4 = 0.0;
$l26 = 0.0;
do {
$l15 = ($l46) ? ($l120 - $l17) : (0.0);
$t1144 = (((int)(($l15 >= (0.0)))) === 0);
if ($t1144) { break 1; }
$l26 = $l15;
$t1145 = ($l15 != (0.0));
if ($t1145) { break 1; }
$l26 = 0.0;
} while (false);
do {
do {
do {
do {
do {
$t1146 = $l30;
if ($t1146 === 0) { break 4; } elseif ($t1146 === 1) { break 4; } elseif ($t1146 === 2) { break 4; } elseif ($t1146 === 3) { break 10; } elseif ($t1146 === 4) { break 4; } elseif ($t1146 === 5) { break 10; } elseif ($t1146 === 6) { break 1; } elseif ($t1146 === 7) { break 2; } elseif ($t1146 === 8) { break 3; } elseif ($t1146 === 9) { break 5; } else { break 4; }
} while (false);
$l15 = $l15 * (0.5);
break 9;
} while (false);
$l15 = 0.0;
$t1147 = ((1 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN));
if ($t1147) { break 7; }
break 5;
} while (false);
$t1148 = (((int)(($l77 === 0))) === 0);
if ($t1148) { break 5; }
} while (false);
$l15 = 0.0;
break 3;
} while (false);
$l15 = __fdiv($l26, (__u64tof(((\is_int($v64 = $l77 + 1) ? $v64 : __add64($l77, 1))))));
$l4 = $l15;
break 5;
} while (false);
F48::run(865874381, 4309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0.0;
break 3;
} while (false);
$l4 = __fdiv($l26, (__u64tof($l77)));
$l15 = $l4 * (0.5);
break 2;
} while (false);
$l4 = __fdiv($l26, $l71);
} while (false);
do {
do {
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1150 = !(($l13 ^ \PHP_INT_MIN) < ($t1149 ^ \PHP_INT_MIN));
if ($t1150) { break 1; }
if (($addr = $l1 + 3576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1151 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t1151;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1152 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1153 = __loadI328U((((($t1152 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF));
$l84 = $t1153;
$l122 = 0;
$l123 = 0;
do {
if (($addr = $l11 + 12544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l77 = $t1154;
$l124 = (int)(($l77 === 0));
$t1155 = $l124;
if ($t1155) { break 1; }
$t1156 = F267::run($l77, 8, 1731748763);
$l123 = ($t1156 & 0xFFFFFFFF);
} while (false);
$l101 = 0;
do {
$t1157 = $l111;
if ($t1157) { break 1; }
$t1158 = F267::run($l61, 8, 1731748763);
$l122 = ($t1158 & 0xFFFFFFFF);
$t1159 = F267::run($l61, 8, 1731748763);
$l101 = ($t1159 & 0xFFFFFFFF);
} while (false);
$l108 = 0;
__storeI64($l11 + 8088, 0);
__storeI64($l11 + 8080, 0);
__storeI64($l11 + 8072, 0);
if (($addr = $l11 + 8288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l93 = $t1160;
if (($addr = $l11 + 8296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t1161;
if (($addr = $l11 + 12536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l105 = $t1162;
if (($addr = $l1 + 3580) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1164 = ($t1163 !== $l3);
if ($t1164) { break 2; }
$l9 = ($l105 + 49) & 0xFFFFFFFF;
$l35 = $l77;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1165 = ($l35 === 0);
if ($t1165) { break 2; }
do {
$t1166 = __loadI64((($l9 + 4294967279) & 0xFFFFFFFF));
$t1167 = ($t1166 !== 1);
if ($t1167) { break 1; }
$t1168 = __loadI64((($l9 + 4294967271) & 0xFFFFFFFF));
$l56 = $t1168;
$t1169 = !(($l56 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t1169) { break 1; }
$l6 = ($l56 & 0xFFFFFFFF);
$t1170 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1171 = $t1170;
if ($t1171) { break 1; }
$t1172 = __loadI328U((($l9 + 4294967295) & 0xFFFFFFFF));
$l46 = $t1172;
$t1173 = __loadI32((($l9 + 4294967291) & 0xFFFFFFFF));
$l36 = $t1173;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1174 = \ord($__bloodpdfEngineM[$addr]);
$l57 = $t1174;
do {
$t1175 = __loadI328U((($l49 + $l6) & 0xFFFFFFFF));
$t1176 = $t1175;
if ($t1176) { break 1; }
$t1177 = !(($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t1177) { break 7; }
$t1178 = __loadI328U((($l93 + $l6) & 0xFFFFFFFF));
$t1179 = F1509::run($t1178, $l21);
$t1180 = (($t1179 & 1) === 0);
if ($t1180) { break 2; }
} while (false);
do {
$t1181 = $l46 & 1;
if ($t1181) { break 1; }
$t1182 = $l57 & 1;
if ($t1182) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1184 = !(($l36 ^ \PHP_INT_MIN) < ($t1183 ^ \PHP_INT_MIN));
if ($t1184) { break 8; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1185 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1186 = __loadI328U((((($t1185 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF));
$t1187 = $t1186;
if ($t1187) { break 2; }
} while (false);
F813::run(($l11 + 8072) & 0xFFFFFFFF, $l56);
} while (false);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l11 + 8072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l102 = $t1188;
if (($addr = $l11 + 8080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l108 = $t1189;
$l104 = (($l108 === 0)) ? 1298688 : $l102;
break 5;
} while (false);
F48::run(865874381, 4384);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l104 = 1298688;
$l102 = 0;
break 3;
} while (false);
F48::run(865874381, 4452);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4463);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l125 = $l27 + $l4;
$l99 = ((int)(($l84 === 0))) | ((int)(($l44 === $l3)));
$l100 = 0;
$l35 = 0;
if (($addr = $l11 + 11952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1190 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = $t1190;
if (($addr = $l11 + 11960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l67 = $t1191;
if (($addr = $l11 + 11976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1192 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1192;
if (($addr = $l11 + 11984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = $t1193;
if (($addr = $l11 + 8312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1194 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l84 = $t1194;
if (($addr = $l11 + 8320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t1195;
$l9 = $l105;
$l36 = $l123;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t1196 = ($l77 === $l35);
if ($t1196) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 8016) & 0xFFFFFFFF, $l9, 56);
if (($addr = $l11 + 8048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1198 = ($t1197 !== 1);
if ($t1198) { break 7; }
if (($addr = $l11 + 8040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1199;
$t1200 = !(($l56 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t1200) { break 7; }
$l57 = ($l56 & 0xFFFFFFFF);
$t1201 = __loadI328U((($l7 + $l57) & 0xFFFFFFFF));
$t1202 = $t1201;
if ($t1202) { break 7; }
$t1203 = !(($l56 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN));
if ($t1203) { break 3; }
$t1204 = !(($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t1204) { break 2; }
$t1205 = __loadI328U((($l84 + $l57) & 0xFFFFFFFF));
$l44 = $t1205;
$t1206 = __loadI328U((($l49 + $l57) & 0xFFFFFFFF));
$t1207 = $t1206;
if ($t1207) { break 6; }
$t1208 = __loadI328U((($l93 + $l57) & 0xFFFFFFFF));
$l87 = $t1208;
$t1209 = F1509::run($l44, $l21);
$t1210 = $t1209 & 1;
if ($t1210) { break 6; }
$t1211 = F1509::run($l87, $l21);
$t1212 = $t1211 & 1;
if ($t1212) { break 6; }
$l103 = (int)((($l87 & 255) === 1));
$t1213 = $l103 | ($l21 ^ 1);
if ($t1213) { break 5; }
$t1214 = (($l87 & 6) !== 2);
if ($t1214) { break 6; }
break 7;
} while (false);
do {
if (($addr = $l11 + 8088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1216 = ($t1215 === 0);
if ($t1216) { break 1; }
F85::run($l102);
} while (false);
do {
$t1217 = $l111;
if ($t1217) { break 1; }
F85::run($l49);
} while (false);
do {
if (($addr = $l11 + 8304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1219 = ($t1218 === 0);
if ($t1219) { break 1; }
F85::run($l93);
} while (false);
do {
if (($addr = $l11 + 8328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1221 = ($t1220 === 0);
if ($t1221) { break 1; }
F85::run($l84);
} while (false);
$t1222 = (($l100 & 1) === 0);
if ($t1222) { break 3; }
$l4 = 0.0;
$l35 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l35 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l6;
do {
$l56 = $l35;
$t1223 = ($l61 !== $l56);
if ($t1223) { break 1; }
$l9 = ($l105 + 24) & 0xFFFFFFFF;
$l56 = 0;
$l35 = $l77;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1224 = ($l35 === 0);
if ($t1224) { break 4; }
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t1225;
$l56 = ((($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN))) ? $l59 : $l56;
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l6 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = (\is_int($v64 = $l56 + 1) ? $v64 : __add64($l56, 1));
$t1226 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1227 = $t1226;
if ($t1227) { continue 1; }
break;
}
$t1228 = !(($l56 ^ \PHP_INT_MIN) < ($l92 ^ \PHP_INT_MIN));
if ($t1228) { break 3; }
do {
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t1229 = __loadF64((($l58 + $l9) & 0xFFFFFFFF));
$l26 = $l4 + $t1229;
$t1230 = __loadF64((($l101 + $l9) & 0xFFFFFFFF));
$l4 = $t1230;
$t1231 = ($l26 > $l4);
if ($t1231) { break 1; }
$t1232 = ($l4 != $l4);
if ($t1232) { break 1; }
do {
$t1233 = ($l26 == $l4);
if ($t1233) { break 1; }
$l26 = $l4;
break 2;
} while (false);
$l26 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1];
} while (false);
$l4 = $l125 + $l26;
continue 2;
} while (false);
break;
}
$t1234 = F1511::run($l1, $l3, $l4 - $l125);
$l9 = $t1234 & 255;
$t1235 = ($l9 === 2);
if ($t1235) { break 4; }
$l35 = (($l9 === 1)) ? $l56 : $l61;
$l9 = ($l105 + 24) & 0xFFFFFFFF;
$l6 = $l123;
$l56 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1236 = ($l77 !== $l56);
if ($t1236) { break 1; }
$l56 = $l61;
$l9 = $l101;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1237 = ($l35 === 0);
if ($t1237) { break 7; }
do {
$t1238 = ($l56 === 0);
if ($t1238) { break 1; }
__storeI64($l9, 0);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$l56 = (\is_int($v64 = $l56 + -1) ? $v64 : __add64($l56, -1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(865874381, 4681);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1240 = !(($t1239 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t1240) { break 1; }
$t1241 = !(($l56 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN));
if ($t1241) { break 2; }
__storeI64($l6, 0);
} while (false);
$l56 = (\is_int($v64 = $l56 + 1) ? $v64 : __add64($l56, 1));
$l9 = ($l9 + 56) & 0xFFFFFFFF;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(865874381, 4672);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4626);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4513);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4510);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = 0;
$l9 = 0;
$l56 = 0;
do {
$t1242 = $l111;
if ($t1242) { break 1; }
F78::run(($l11 + 160) & 0xFFFFFFFF, 0, 0, 0, 8, $l61, 0, 1731748763);
if (($addr = $l11 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1243 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1243;
if (($addr = $l11 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1244;
} while (false);
__storeI64($l11 + 8008, $l56);
__storeI64($l11 + 8000, 0);
__storeI32($l11 + 7996, 0);
__storeI32($l11 + 7992, $l9);
__storeI64($l11 + 7984, $l95);
__storeI64($l11 + 7976, $l92);
__storeI32($l11 + 7972, $l79);
__storeI32($l11 + 7968, $l58);
if (($addr = $l11 + 22496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1245 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1246 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l114 = $l15 + ($t1245 + $t1246);
F1510::run(($l11 + 7968) & 0xFFFFFFFF);
$l59 = 0;
$l4 = 0.0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l35 & 0xFFFFFFFF);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1247 = ($l61 === $l35);
if ($t1247) { break 2; }
$l56 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$t1248 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1249 = ($t1248 === 0);
if ($t1249) { break 3; }
F948::run(($l11 + 7992) & 0xFFFFFFFF, $l114);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = $l56;
continue 1;
}
} while (false);
do {
$t1250 = $l111;
if ($t1250) { break 1; }
F85::run($l101);
} while (false);
$l15 = ($l24) ? $l18 : (0.0);
$l35 = $l61;
$l9 = $l60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1251 = ($l35 === 0);
if ($t1251) { break 3; }
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1252 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t1252;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t1253 = ($l6 === 0);
if ($t1253) { continue 1; }
break;
}
F85::run($l60);
break 4;
} while (false);
$l15 = (($l59 === 0)) ? $l114 : ($l125 + $l114);
F948::run(($l11 + 7992) & 0xFFFFFFFF, $l15);
do {
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t1254 = __loadF64((($l101 + $l9) & 0xFFFFFFFF));
$l26 = $t1254;
$t1255 = (((int)(($l26 > (0.0)))) === 0);
if ($t1255) { break 1; }
$t1256 = !(($l35 ^ \PHP_INT_MIN) < ($l92 ^ \PHP_INT_MIN));
if ($t1256) { break 6; }
do {
do {
$t1257 = __loadF64((($l58 + $l9) & 0xFFFFFFFF));
$l26 = ($l26 - $l15) - $t1257;
$t1258 = (((int)(($l26 >= (0.0)))) === 0);
if ($t1258) { break 1; }
$t1259 = ($l26 != (0.0));
if ($t1259) { break 2; }
} while (false);
$l26 = 0.0;
} while (false);
__storeF64((($l122 + $l9) & 0xFFFFFFFF), $l26);
} while (false);
$t1260 = !(($l35 ^ \PHP_INT_MIN) < ($l92 ^ \PHP_INT_MIN));
if ($t1260) { break 4; }
$l6 = ($l58 + $l9) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1261 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l122 + $l9) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1262 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t1261 + $t1262;
__storeF64($l6, $l26);
$l114 = $l15 + $l26;
$l59 = (\is_int($v64 = $l59 + 1) ? $v64 : __add64($l59, 1));
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1263 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $l4 + $t1263;
$l35 = $l56;
continue 2;
} while (false);
break;
}
do {
$t1264 = $l111;
if ($t1264) { break 1; }
F85::run($l60);
} while (false);
$t1265 = ($l15 > $l17);
if ($t1265) { break 1; }
$t1266 = ($l17 != $l17);
if ($t1266) { break 1; }
do {
$t1267 = ($l15 == $l17);
if ($t1267) { break 1; }
$l15 = $l17;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
do {
if (($addr = $l11 + 11912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l81 = $t1268;
$t1269 = ($l81 === 0);
if ($t1269) { break 1; }
$l126 = $l4 + $l15;
if (($addr = $l11 + 11904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1270 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l93 = $t1270;
F1015::run(($l11 + 7896) & 0xFFFFFFFF, $l1, $l93);
$l127 = ($l1 + 3080) & 0xFFFFFFFF;
$l128 = ((($l11 + 809) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l129 = ($l11 + 6768) & 0xFFFFFFFF;
$l130 = ($l11 + 6720) & 0xFFFFFFFF;
if (($addr = $l11 + 12544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = $t1271;
$l67 = 0;
do {
do {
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
do {
$l108 = $l67;
$t1272 = ($l108 === $l62);
if ($t1272) { break 1; }
if (($addr = $l11 + 11984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l86 = $t1273;
$t1274 = (($l108 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN));
if ($t1274) { break 2; }
F48::run(865874381, 4824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1512::run(($l11 + 7896) & 0xFFFFFFFF);
do {
if (($addr = $l11 + 7984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1276 = ($t1275 === 0);
if ($t1276) { break 1; }
$t1277 = __loadI6432U($l11 + 7968);
F85::run($t1277);
} while (false);
do {
$t1278 = $l111;
if ($t1278) { break 1; }
F85::run($l122);
} while (false);
do {
$t1279 = $l124;
if ($t1279) { break 1; }
F85::run($l123);
} while (false);
do {
$t1280 = $l113;
if ($t1280) { break 1; }
F85::run($l112);
} while (false);
do {
$t1281 = $l111;
if ($t1281) { break 1; }
F85::run($l37);
F85::run($l7);
} while (false);
if (($addr = $l11 + 11912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1513::run($l93, $t1282, $t1283);
do {
if (($addr = $l11 + 11944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1285 = ($t1284 === 0);
if ($t1285) { break 1; }
$t1286 = __loadI6432U($l11 + 11928);
F85::run($t1286);
} while (false);
do {
if (($addr = $l11 + 11968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1288 = ($t1287 === 0);
if ($t1288) { break 1; }
$t1289 = __loadI6432U($l11 + 11952);
F85::run($t1289);
} while (false);
do {
$t1290 = ($l69 === 0);
if ($t1290) { break 1; }
F85::run($l14);
} while (false);
$l35 = 0;
$l14 = 0;
$l56 = 0;
do {
$l60 = (int)(($l62 === 0));
$t1291 = $l60;
if ($t1291) { break 1; }
F78::run(($l11 + 112) & 0xFFFFFFFF, 0, 0, 0, 8, $l62, 0, 1731748763);
if (($addr = $l11 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1292 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1292;
if (($addr = $l11 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1293;
} while (false);
__storeI64($l11 + 4544, $l56);
__storeI64($l11 + 4536, 0);
__storeI32($l11 + 4532, 0);
__storeI32($l11 + 4528, $l14);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1294 = ($l62 === $l35);
if ($t1294) { break 3; }
F813::run(($l11 + 4528) & 0xFFFFFFFF, $l35);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
continue 1;
}
} while (false);
if (($addr = $l11 + 12536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1295 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = ($l108 & 0xFFFFFFFF);
$l9 = ($t1295 + ((($l46 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 49) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1296 = \ord($__bloodpdfEngineM[$addr]);
$l57 = $t1296;
if (($addr = $l9 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1297 = \ord($__bloodpdfEngineM[$addr]);
$l84 = $t1297;
if (($addr = $l9 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1298 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t1298;
if (($addr = $l9 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1299 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t1299;
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t1300;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t1301;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l83 = $t1302;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = $t1303;
if (($addr = $l11 + 11976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1304 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t1304;
$l101 = 0;
do {
if (($addr = $l11 + 11992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1306 = ($t1305 !== 0);
if ($t1306) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l86);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l36);
F583::run(($l11 + 920) & 0xFFFFFFFF, $l86, $l86, 1731748763);
__storeI32($l11 + 11980, 0);
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1307;
__storeI64($l11 + 11992, $l35);
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l86 = $t1308;
__storeI64($l11 + 11984, $l86);
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1309 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t1309;
__storeI32($l11 + 11976, $l36);
$l101 = (int)(($l35 === 0));
} while (false);
$l67 = (\is_int($v64 = $l108 + 1) ? $v64 : __add64($l108, 1));
$l104 = (($l46 * 112) & 0xFFFFFFFF);
$l9 = ($l36 + $l104) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1310 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t1310;
__storeI328($l9, 0);
$t1311 = ($l6 === 0);
if ($t1311) { continue 14; }
__copy($__bloodpdfEngineM, ($l11 + 7792) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF, 104);
if (($addr = $l11 + 7880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1312 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l131 = $t1312;
F110::run(($l11 + 920) & 0xFFFFFFFF, $l131, $l68);
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1314 = !(($l44 ^ \PHP_INT_MIN) < ($t1313 ^ \PHP_INT_MIN));
if ($t1314) { break 1; }
if (($addr = $l11 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1315 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t1315;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1316 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t1316;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1317 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l132 = $t1317;
if (($addr = $l11 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1318 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1318;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1319 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1319;
$l60 = 0;
do {
$l90 = $l84 ^ 1;
$l117 = $l57 ^ 1;
$l87 = ($l90 & $l117) & 1;
$t1320 = ($l87 === 0);
if ($t1320) { break 1; }
F873::run(($l11 + 136) & 0xFFFFFFFF, $l19, $l49);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1322 = !(($l49 ^ \PHP_INT_MIN) < ($t1321 ^ \PHP_INT_MIN));
if ($t1322) { break 12; }
if (($addr = $l11 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1323;
if (($addr = $l11 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1324;
if (($addr = $l11 + 140) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1325 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1325;
if (($addr = $l11 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1326 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 4048, $t1326);
__storeI32($l11 + 4052, $l6);
__storeI64($l11 + 4056, $l56);
__storeI64($l11 + 4064, $l35);
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1327 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1328 = __loadI328U((((($t1327 + ((($l49 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t1329 = F1166::run(($l11 + 4048) & 0xFFFFFFFF, $t1328);
$l60 = $t1329;
$t1330 = ($l35 < 1);
if ($t1330) { break 1; }
F64::run(($l11 + 4048) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 11960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1331 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1332 = !(($l108 ^ \PHP_INT_MIN) < ($t1331 ^ \PHP_INT_MIN));
if ($t1332) { break 10; }
$l9 = ($l9 + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l11 + 11952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1333 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l96 = ($l46 << (3 & 31)) & 0xFFFFFFFF;
$t1334 = __loadF64((($t1333 + $l96) & 0xFFFFFFFF));
$l26 = $t1334;
$l18 = 0.0;
$l35 = 0;
$l98 = 0;
$l15 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1335 = ($l47 === $l35);
if ($t1335) { break 2; }
$l56 = (\is_int($v64 = $l59 + $l35) ? $v64 : __add64($l59, $l35));
$t1336 = (($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t1336) { break 11; }
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$t1337 = !(($l56 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t1337) { continue 1; }
$l6 = ($l56 & 0xFFFFFFFF);
$t1338 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1339 = $t1338;
if ($t1339) { continue 1; }
$t1340 = !(($l56 ^ \PHP_INT_MIN) < ($l92 ^ \PHP_INT_MIN));
if ($t1340) { break 10; }
$l98 = (\is_int($v64 = $l98 + 1) ? $v64 : __add64($l98, 1));
$l6 = ($l6 << (3 & 31)) & 0xFFFFFFFF;
$t1341 = __loadF64((($l122 + $l6) & 0xFFFFFFFF));
$l18 = $l18 + $t1341;
$t1342 = __loadF64((($l58 + $l6) & 0xFFFFFFFF));
$l15 = $l15 + $t1342;
continue 1;
}
} while (false);
do {
do {
if (($addr = $l9 + 3078) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1343 = \ord($__bloodpdfEngineM[$addr]);
$l105 = $t1343;
$t1344 = ($l105 !== 1);
if ($t1344) { break 1; }
$l57 = 1;
if (($addr = $l9 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1345 = \ord($__bloodpdfEngineM[$addr]);
$t1346 = (($t1345 & 30) === 6);
if ($t1346) { break 2; }
} while (false);
if (($addr = $l9 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1347 = \ord($__bloodpdfEngineM[$addr]);
$t1348 = F602::run($l31, $t1347);
$l57 = $t1348 & 255;
} while (false);
if (($addr = $l9 + 3092) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1349 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t1349;
$l24 = (($l6 === 7)) ? $l32 : $l6;
$t1350 = __loadI328U((($l9 + 1680) & 0xFFFFFFFF));
$l84 = $t1350;
$t1351 = __loadI328U((($l9 + 1656) & 0xFFFFFFFF));
$l79 = $t1351;
$t1352 = __loadI328U((($l9 + 1608) & 0xFFFFFFFF));
$l102 = $t1352;
$t1353 = __loadI328U((($l9 + 1488) & 0xFFFFFFFF));
$l33 = $t1353;
$l99 = $l60;
do {
$t1354 = __loadI328U((($l9 + 1632) & 0xFFFFFFFF));
$l100 = $t1354;
$t1355 = ($l100 === 0);
if ($t1355) { break 1; }
$l99 = $l60;
$t1356 = __loadI328U((($l9 + 1464) & 0xFFFFFFFF));
$t1357 = $t1356 & 255;
if ($t1357) { break 1; }
$l99 = $l60;
$t1358 = (($l84 & 255) === 0);
if ($t1358) { break 1; }
$l99 = ((int)((($l24 & 255) !== 1))) & $l60;
} while (false);
if (($addr = $l9 + 2984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1359 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l103 = $t1359;
if (($addr = $l9 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1360 = \ord($__bloodpdfEngineM[$addr]);
$l40 = $t1360;
$l107 = 0;
$l43 = 0;
$l6 = 0;
do {
$t1361 = ($l87 === 0);
if ($t1361) { break 1; }
$l43 = 0;
do {
if (($addr = $l9 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1362 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t1362 & 30;
$t1363 = ($l6 !== 6);
if ($t1363) { break 1; }
if (($addr = $l9 + 3077) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1364 = \ord($__bloodpdfEngineM[$addr]);
$l43 = $t1364;
} while (false);
$l6 = ((int)(($l6 === 6))) & $l105;
} while (false);
do {
$l30 = $l60 & 1;
$t1365 = $l30;
if ($t1365) { break 1; }
if (($addr = $l9 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1366 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1367 = ($t1366 > (0.001));
if ($t1367) { break 1; }
$l107 = 1;
} while (false);
$l105 = 1;
do {
$t1368 = ($l57 === 1);
if ($t1368) { break 1; }
$l105 = ((int)(($l57 === 0))) & $l107;
} while (false);
$l107 = 0;
do {
$t1369 = ($l87 === 0);
if ($t1369) { break 1; }
$t1370 = F1514::run($l9);
if (($addr = $l1 + 3572) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1371 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l107 = $t1370 & ((int)(($t1371 < 6)));
} while (false);
__storeI64($l11 + 7784, 0);
__storeI64($l11 + 7776, 0);
$l116 = 0;
do {
if (($addr = $l1 + 3661) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1372 = \ord($__bloodpdfEngineM[$addr]);
$l119 = ($l6 ^ 1) & $t1372;
$t1373 = $l119;
if ($t1373) { break 1; }
$t1374 = !(($l67 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t1374) { break 8; }
$t1375 = __loadI32((((($l93 + (__mul32((($l67 & 0xFFFFFFFF)), 88))) & 0xFFFFFFFF) + 80) & 0xFFFFFFFF));
$t1376 = __loadI32((((($l93 + ((($l46 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 80) & 0xFFFFFFFF));
$l116 = (int)(($t1375 !== $t1376));
} while (false);
$l15 = (((1 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN))) ? ($l15 + ($l125 * (__u64tof(((\is_int($v64 = $l98 + -1) ? $v64 : __add64($l98, -1))))))) : $l15;
$l27 = $l15 - $l18;
do {
$l102 = $l102 & 255;
$l79 = $l79 & 255;
$l87 = (((int)((($l33 & 255) === 0))) & ($l105 & (((int)(($l102 !== 0))) & ((int)(($l79 !== 0)))))) & $l90;
$t1377 = (($l6 | $l87) !== 1);
if ($t1377) { break 1; }
F142::run(($l11 + 920) & 0xFFFFFFFF, $l9, $l26);
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1378 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t1378;
if (($addr = $l11 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1379 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l133 = $t1379;
F143::run(($l11 + 920) & 0xFFFFFFFF, $l9);
do {
do {
if (($addr = $l11 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1380 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l134 = $t1380;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1381 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l135 = $t1381;
$l136 = (($l133 + $l18) + $l134) + $l135;
$l137 = (((($l6) ? $l27 : $l15) - $l4) - $l71) - $l136;
$t1382 = (((int)(($l137 >= (0.0)))) === 0);
if ($t1382) { break 1; }
$t1383 = ($l137 != (0.0));
if ($t1383) { break 2; }
} while (false);
$l137 = 0.0;
} while (false);
$t1384 = F1113::run($l9, $l137, $l15, $l133, $l18, $l134, $l135);
$l138 = $t1384;
$l60 = 1;
do {
if (($addr = $l11 + 7894) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1385 = \ord($__bloodpdfEngineM[$addr]);
$l105 = $t1385;
$t1386 = ($l105 === 6);
if ($t1386) { break 1; }
do {
do {
if (($addr = $l9 + 3040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1387 = \ord($__bloodpdfEngineM[$addr]);
$t1388 = $t1387;
if ($t1388 === 0) { break 1; } elseif ($t1388 === 1) { break 2; } elseif ($t1388 === 2) { break 3; } elseif ($t1388 === 3) { break 3; } else { break 2; }
} while (false);
if (($addr = $l9 + 3039) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1389 = \ord($__bloodpdfEngineM[$addr]);
$t1390 = (((($t1389 + 4294967295) & 0xFFFFFFFF) & 255) < 3);
if ($t1390) { break 2; }
} while (false);
$l60 = 0;
$t1391 = (($l47 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t1391) { break 1; }
if (($addr = $l9 + 3084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1392 = \ord($__bloodpdfEngineM[$addr]);
$l60 = (int)(($t1392 === 2));
} while (false);
do {
do {
$t1393 = $l30;
if ($t1393) { break 1; }
if (($addr = $l9 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1394 = \ord($__bloodpdfEngineM[$addr]);
$t1395 = ($t1394 === 0);
if ($t1395) { break 2; }
} while (false);
if (($addr = $l11 + 7816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1396 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1397 = F1113::run($l9, $t1396 - $l136, $l15, $l133, $l18, $l134, $l135);
$l18 = $l136 + $t1397;
break 15;
} while (false);
$t1398 = $l60;
if ($t1398) { break 13; }
$t1399 = !(($l108 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN));
if ($t1399) { break 7; }
$t1400 = __loadF64((($l123 + $l96) & 0xFFFFFFFF));
$l18 = $t1400;
break 14;
} while (false);
$l133 = 0.0;
$l105 = 1;
$l87 = 0;
$t1401 = ($l107 === 0);
if ($t1401) { break 14; }
if (($addr = $l11 + 11936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1402 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1403 = !(($l108 ^ \PHP_INT_MIN) < ($t1402 ^ \PHP_INT_MIN));
if ($t1403) { break 5; }
if (($addr = $l11 + 11928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1404 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1405 = __loadF64((($t1404 + $l96) & 0xFFFFFFFF));
$t1406 = (((int)(((\abs(($t1405 - $l15))) > (0.01)))) === 0);
if ($t1406) { break 14; }
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1408 = !(($l131 ^ \PHP_INT_MIN) < ($t1407 ^ \PHP_INT_MIN));
if ($t1408) { break 4; }
$l87 = 1;
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1409 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l105 = ($t1409 + ((($l131 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l11 + 7816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1410 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t1410;
$t1411 = F1515::run($l9, $l105, $l18, $l15);
$l136 = $t1411;
$l137 = \abs(($l136 - $l18));
$t1412 = F1515::run($l9, $l105, $l18, $l27);
$l133 = $t1412;
do {
$t1413 = ($l60 | $l116) & 1;
if ($t1413) { break 1; }
if (($addr = $l11 + 7894) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1414 = \ord($__bloodpdfEngineM[$addr]);
$l60 = $t1414;
$t1415 = ($l60 > 5);
if ($t1415) { break 1; }
$t1416 = ((((1 << ($l60 & 31)) & 0xFFFFFFFF) & 49) === 0);
if ($t1416) { break 1; }
do {
$t1417 = (($l60 & 14) !== 4);
if ($t1417) { break 1; }
$t1418 = ($l137 > (0.01));
if ($t1418) { break 2; }
$l87 = 1;
$t1419 = F1516::run($l9);
$t1420 = $t1419 & 1;
if ($t1420) { break 2; }
} while (false);
$t1421 = F1517::run($l1, $l49, 0);
$l87 = $t1421;
} while (false);
do {
$t1422 = (($l119 & $l87) !== 1);
if ($t1422) { break 1; }
if (($addr = $l1 + 3588) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1423 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t1423 + 1) & 0xFFFFFFFF;
$t1424 = ($l9 === 0);
if ($t1424) { break 4; }
__storeI32($l1 + 3588, $l9);
$l87 = 0;
} while (false);
$l105 = 0;
$t1425 = (((int)(($l137 > (0.01)))) === 0);
if ($t1425) { break 14; }
$t1426 = $l87 & 1;
if ($t1426) { break 14; }
F1518::run($l1, $l2, ($l11 + 7792) & 0xFFFFFFFF, $l136);
$l87 = 0;
$l105 = 0;
break 14;
} while (false);
F48::run(865874381, 4832);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l11 + 4536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1427 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t1427;
$l67 = (((1 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN))) ? $l47 : 1;
if (($addr = $l11 + 12536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1428 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1428;
if (($addr = $l11 + 4528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1429 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1429;
$l6 = $l7;
$l35 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t1430 = ($l35 === $l67);
if ($t1430) { break 1; }
$t1431 = __loadI64((($l7 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l48 = $t1431;
$t1432 = !(($l48 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN));
if ($t1432) { break 3; }
$l108 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$t1433 = __loadI64((($l9 + (__mul32((($l48 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF));
$l59 = $t1433;
$l14 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1434 = (((int)(($l35 === 0))) === 0);
if ($t1434) { break 1; }
$l35 = 0;
break 7;
} while (false);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1435 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1435;
$t1436 = !(($l56 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN));
if ($t1436) { break 3; }
$t1437 = __loadI64((($l9 + (__mul32((($l56 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF));
$t1438 = !(($l59 ^ \PHP_INT_MIN) < ($t1437 ^ \PHP_INT_MIN));
if ($t1438) { break 6; }
__storeI64((($l14 + 8) & 0xFFFFFFFF), $l56);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$l14 = ($l14 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l11 + 12552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1439 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1440 = ($t1439 === 0);
if ($t1440) { break 1; }
F85::run($l9);
} while (false);
$l14 = 0;
$l35 = 0;
do {
$t1441 = $l60;
if ($t1441) { break 1; }
F78::run(($l11 + 88) & 0xFFFFFFFF, 0, 0, 0, 104, $l62, 0, 1731748763);
if (($addr = $l11 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1442 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1442;
if (($addr = $l11 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1443 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1443;
} while (false);
__storeI64($l11 + 4520, $l35);
__storeI64($l11 + 4512, 0);
__storeI32($l11 + 4508, 0);
__storeI32($l11 + 4504, $l14);
$l60 = ($l11 + 4296) & 0xFFFFFFFF;
if (($addr = $l11 + 11980) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1444 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = $t1444;
if (($addr = $l11 + 11992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t1445;
if (($addr = $l11 + 11984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1446 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1446;
if (($addr = $l11 + 11976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1447 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1447;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t1448 = ($l47 === 0);
if ($t1448) { break 1; }
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1449 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1449;
$t1450 = (($l35 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN));
if ($t1450) { break 2; }
F48::run(865874381, 5941);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l11 + 11992, $l59);
__storeI64($l11 + 11984, $l56);
__storeI32($l11 + 11976, $l6);
__storeI32($l11 + 11980, $l46);
do {
if (($addr = $l11 + 4544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1451 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1452 = ($t1451 === 0);
if ($t1452) { break 1; }
$t1453 = __loadI6432U($l11 + 4528);
F85::run($t1453);
} while (false);
F600::run($l6, $l56, $l59);
if (($addr = $l11 + 22120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1454 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = $t1454;
if (($addr = $l11 + 22096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1455 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1456 = (((int)((($l62 | $t1455) === 0))) === 0);
if ($t1456) { break 3; }
do {
if (($addr = $l11 + 8008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1458 = ($t1457 === 0);
if ($t1458) { break 1; }
$t1459 = __loadI6432U($l11 + 7992);
F85::run($t1459);
} while (false);
do {
$t1460 = ($l95 === 0);
if ($t1460) { break 1; }
F85::run($l58);
} while (false);
do {
if (($addr = $l11 + 12016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1462 = ($t1461 === 0);
if ($t1462) { break 1; }
$t1463 = __loadI6432U($l11 + 12000);
F85::run($t1463);
} while (false);
do {
$t1464 = ($l74 === 0);
if ($t1464) { break 1; }
F85::run($l29);
} while (false);
do {
if (($addr = $l11 + 22104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1465 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1466 = ($t1465 === 0);
if ($t1466) { break 1; }
$t1467 = __loadI6432U($l11 + 22088);
F85::run($t1467);
} while (false);
do {
if (($addr = $l11 + 22128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1468 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1469 = ($t1468 === 0);
if ($t1469) { break 1; }
$t1470 = __loadI6432U($l11 + 22112);
F85::run($t1470);
} while (false);
if (($addr = $l11 + 22160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1471 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1519::run($t1471, $t1472, $t1473);
if (($addr = $l11 + 22232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1474 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1475 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t1474, $t1475, $t1476);
if (($addr = $l11 + 22256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1477 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1478 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t1477, $t1478, $t1479);
break 6;
} while (false);
$l14 = ($l35 & 0xFFFFFFFF);
do {
$t1480 = ($l59 !== 0);
if ($t1480) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l56);
$l46 = 0;
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l6);
F583::run(($l11 + 920) & 0xFFFFFFFF, $l56, $l56, 1731748763);
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1481 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t1481;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1482;
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1483 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1483;
} while (false);
$l14 = ($l6 + ((($l14 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1484 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t1484;
__copy($__bloodpdfEngineM, ($l11 + 4289) & 0xFFFFFFFF, ($l14 + 1) & 0xFFFFFFFF, 111);
__storeI328($l14, 0);
do {
$t1485 = ($l9 === 0);
if ($t1485) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 4400) & 0xFFFFFFFF, $l60, 104);
F113::run(($l11 + 4504) & 0xFFFFFFFF, ($l11 + 4400) & 0xFFFFFFFF);
} while (false);
$l47 = (\is_int($v64 = $l47 + -1) ? $v64 : __add64($l47, -1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1487 = !(($l13 ^ \PHP_INT_MIN) < ($t1486 ^ \PHP_INT_MIN));
if ($t1487) { break 1; }
do {
do {
$t1488 = ($l21 === 0);
if ($t1488) { break 1; }
if (($addr = $l11 + 22544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1489 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1489;
if (($addr = $l11 + 22528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1490 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1490;
if (($addr = $l11 + 22496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1491 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l135 = $t1491;
$l17 = $l23;
break 2;
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1492 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t1492 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1520::run(($l11 + 72) & 0xFFFFFFFF, $l14, $l126, $l5, $l20);
do {
if (($addr = $l11 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1493 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1494 = ($t1493 !== 1);
if ($t1494) { break 1; }
$t1495 = __loadI328U((($l14 + 3037) & 0xFFFFFFFF));
if (($addr = $l11 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1496 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1497 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1497;
if (($addr = $l11 + 22544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1498 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1498;
if (($addr = $l11 + 22496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1499 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l135 = $t1499;
if (($addr = $l11 + 22512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1500 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1500;
$t1501 = F1188::run($t1495, \unpack('e', \pack('q', $t1496))[1], $l15, $l4, $l135, $l16);
$t1502 = F1113::run($l14, $t1501, $l5, $l15, $l4, $l135, $l16);
$l17 = $t1502;
break 2;
} while (false);
if (($addr = $l11 + 22528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1503 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1503;
if (($addr = $l11 + 22544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1504 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1504;
if (($addr = $l11 + 22496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1505 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l135 = $t1505;
if (($addr = $l11 + 22512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1506 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1507 = F1113::run($l14, $l126, $l5, $l15, $l4, $l135, $t1506);
$l17 = $t1507;
} while (false);
if (($addr = $l11 + 22232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1508 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l87 = $t1508;
if (($addr = $l11 + 22240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1509 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l77 = $t1509;
$l99 = (($l77 === 0)) ? 1298688 : $l87;
if (($addr = $l11 + 22256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1510 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l68 = $t1510;
if (($addr = $l11 + 22264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1511 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l83 = $t1511;
$l19 = (($l83 === 0)) ? 1298688 : $l68;
if (($addr = $l11 + 22520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1512 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l134 = $t1512;
if (($addr = $l11 + 22504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1513 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l132 = $l22 - $t1513;
$l44 = $l28 & 255;
$l139 = ($l44) ? $l134 : $l132;
$l138 = ($l44) ? $l132 : $l134;
$l136 = ($l44) ? (1.0) : (0.0);
$l137 = ($l44) ? (0.0) : (1.0);
if (($addr = $l11 + 22552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1514 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $l134 + $t1514;
$l67 = (\is_int($v64 = $l45 + -1) ? $v64 : __add64($l45, -1));
$l93 = (int)((($l45 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)));
$l75 = __sub64($l61, (((int)(($l61 !== 0)))));
$l18 = $l135 + $l15;
$l140 = $l17 + $l18;
$l125 = $l140 + $l4;
$l38 = (\is_int($v64 = $l61 + -1) ? $v64 : __add64($l61, -1));
$l14 = ((($l38 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l101 = ($l58 + $l14) & 0xFFFFFFFF;
if (($addr = $l11 + 7992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1515 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l84 = $t1515;
$l104 = ($l84 + $l14) & 0xFFFFFFFF;
$l14 = ((($l67 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l100 = ($l29 + $l14) & 0xFFFFFFFF;
if (($addr = $l11 + 12000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1516 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t1516;
$l105 = ($l49 + $l14) & 0xFFFFFFFF;
if (($addr = $l11 + 8000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1517 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l81 = $t1517;
if (($addr = $l11 + 12008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1518 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l98 = $t1518;
if (($addr = $l11 + 22112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1519 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = $t1519;
if (($addr = $l11 + 22160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1520 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t1520;
if (($addr = $l11 + 22168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1521 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l106 = $t1521;
$l36 = $l34 & 1;
$l35 = 0;
do {
do {
do {
do {
do {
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
$t1522 = ($l35 === $l62);
if ($t1522) { break 1; }
$l14 = ($l35 & 0xFFFFFFFF);
$l48 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l35 = $l48;
$l9 = ($l46 + (($l14 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1523 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t1523;
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1524 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l108 = $t1524;
$t1525 = !(($l47 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t1525) { continue 9; }
$l14 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1526 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1527 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1527;
$t1528 = !(($l9 ^ \PHP_INT_MIN) < ($t1526 ^ \PHP_INT_MIN));
if ($t1528) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1529 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1530 = __loadI32((($t1529 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t1530;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1531 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1532 = !(($l14 ^ \PHP_INT_MIN) < ($t1531 ^ \PHP_INT_MIN));
if ($t1532) { break 2; }
$l4 = 0.5;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1533 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t1533 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14 + 3092) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1534 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t1534;
$t1535 = ((((($l9 === 7)) ? $l32 : $l9) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t1535 === 0) { break 5; } elseif ($t1535 === 1) { break 7; } elseif ($t1535 === 2) { break 6; } elseif ($t1535 === 3) { break 8; } else { break 4; }
} while (false);
do {
if (($addr = $l11 + 8008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1536 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1537 = ($t1536 === 0);
if ($t1537) { break 1; }
F85::run($l84);
} while (false);
do {
$t1538 = ($l95 === 0);
if ($t1538) { break 1; }
F85::run($l58);
} while (false);
do {
if (($addr = $l11 + 12016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1539 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1540 = ($t1539 === 0);
if ($t1540) { break 1; }
F85::run($l49);
} while (false);
do {
$t1541 = ($l74 === 0);
if ($t1541) { break 1; }
F85::run($l29);
} while (false);
do {
if (($addr = $l11 + 22128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1542 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1543 = ($t1542 === 0);
if ($t1543) { break 1; }
F85::run($l46);
} while (false);
if (($addr = $l11 + 22176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1544 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1519::run($l57, $l106, $t1544);
if (($addr = $l11 + 22248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1545 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($l87, $l77, $t1545);
if (($addr = $l11 + 22272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1546 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($l68, $l83, $t1546);
if (($addr = $l11 + 22096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1547 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1547;
if (($addr = $l11 + 22088) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1548 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1548;
$l14 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t1549 = ($l35 === 0);
if ($t1549) { break 1; }
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1550 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1550;
if (($addr = $l1 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1551 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t1551;
$t1552 = !(($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t1552) { break 7; }
$l9 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1553 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1554 = __loadI32((($l14 + 8) & 0xFFFFFFFF));
$l7 = $t1554;
$t1555 = !(($l7 ^ \PHP_INT_MIN) < ($t1553 ^ \PHP_INT_MIN));
if ($t1555) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1556 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1557 = __loadI32((($t1556 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t1557;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1558 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1559 = !(($l9 ^ \PHP_INT_MIN) < ($t1558 ^ \PHP_INT_MIN));
if ($t1559) { break 10; }
$l4 = 0.5;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1560 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t1560 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 3092) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1561 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t1561;
$t1562 = ((((($l7 === 7)) ? $l32 : $l7) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t1562 === 0) { break 4; } elseif ($t1562 === 1) { break 2; } elseif ($t1562 === 2) { break 3; } elseif ($t1562 === 3) { break 6; } else { break 5; }
} while (false);
if (($addr = $l11 + 22104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1563 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1564 = ($t1563 === 0);
if ($t1564) { break 24; }
F85::run($l6);
break 24;
} while (false);
$l4 = 0.0;
break 4;
} while (false);
$l4 = 1.0;
break 3;
} while (false);
$l4 = $l137;
break 2;
} while (false);
$l4 = $l136;
} while (false);
$l15 = 0.0;
do {
if (($addr = $l9 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1565 = \ord($__bloodpdfEngineM[$addr]);
$t1566 = F602::run($l31, $t1565);
$l9 = (($t1566 & 255) + 4294967293) & 0xFFFFFFFF;
$t1567 = ($l9 > 3);
if ($t1567) { break 1; }
$t1568 = __loadF64((($l9 << (3 & 31)) & 0xFFFFFFFF) + 1221056);
$l15 = $t1568;
} while (false);
$l16 = $l10 + ($l8 * $l4);
if (($addr = $l1 + 3200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1569 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1569;
do {
if (($addr = $l1 + 3216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1570 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1571 = ($t1570 !== 0);
if ($t1571) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l59);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l7);
F172::run(($l11 + 920) & 0xFFFFFFFF, $l59, $l59, 1731748763);
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1572 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1572;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1573 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t1573;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1574 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3216, $t1574);
__storeI64($l1 + 3208, $l59);
__storeI32($l1 + 3204, 0);
__storeI32($l1 + 3200, $l7);
} while (false);
$l9 = __mul32((($l56 & 0xFFFFFFFF)), 136);
__storeF64((((($l7 + $l9) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF), $l16);
if (($addr = $l50) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1575 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t1575 + $l9) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF), $l18 + ($l17 * $l15));
if (($addr = $l50) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1576 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t1576 + $l9) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF), $l4);
if (($addr = $l50) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1577 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t1577 + $l9) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF), $l15);
if (($addr = $l50) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1578 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328((((($t1578 + $l9) & 0xFFFFFFFF) + 133) & 0xFFFFFFFF), 1);
} while (false);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$l14 = ($l14 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(865874381, 6040);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6854);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l136;
break 4;
} while (false);
$l4 = $l137;
break 3;
} while (false);
$l4 = 1.0;
break 2;
} while (false);
$l4 = 0.0;
} while (false);
$l15 = 0.0;
do {
if (($addr = $l14 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1579 = \ord($__bloodpdfEngineM[$addr]);
$t1580 = F602::run($l31, $t1579);
$l9 = (($t1580 & 255) + 4294967293) & 0xFFFFFFFF;
$t1581 = ($l9 > 3);
if ($t1581) { break 1; }
$t1582 = __loadF64((($l9 << (3 & 31)) & 0xFFFFFFFF) + 1221056);
$l15 = $t1582;
} while (false);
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
do {
do {
$t1583 = ($l36 === 0);
if ($t1583) { break 1; }
do {
$t1584 = __loadI64((($l14 + 2208) & 0xFFFFFFFF));
$l35 = $t1584;
$t1585 = __loadI64((($l14 + 2200) & 0xFFFFFFFF));
$l6 = (int)(($l35 < -6917529027641081856));
$l59 = ($l6) ? (((($l35 >> 56) & 255)) & 31) : $t1585;
$t1586 = ($l59 === 0);
if ($t1586) { break 1; }
$l7 = ($l14 + 2192) & 0xFFFFFFFF;
$l60 = ($l59 & 0xFFFFFFFF);
$l35 = $l106;
$l14 = $l57;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1587 = ($l35 === 0);
if ($t1587) { break 3; }
do {
do {
$t1588 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$l56 = $t1588;
$t1589 = __loadI64((($l14 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l56 < -6917529027641081856));
$t1590 = ((($l9) ? (((($l56 >> 56) & 255)) & 31) : $t1589) !== $l59);
if ($t1590) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1591 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1592 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1593 = F21::run(($l9) ? $l14 : $t1591, ($l6) ? $l7 : $t1592, $l60);
$t1594 = ($t1593 === 0);
if ($t1594) { break 2; }
} while (false);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$l14 = ($l14 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l14 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1595 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1595;
$l35 = (\is_int($v64 = $l56 + $l66) ? $v64 : __add64($l56, $l66));
$t1596 = (($l35 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN));
if ($t1596) { break 5; }
$t1597 = $l93;
if ($t1597) { break 6; }
if (($addr = $l14 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1598 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t1598;
$l56 = (\is_int($v64 = $l59 + $l66) ? $v64 : __add64($l59, $l66));
$t1599 = !(($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t1599) { break 4; }
F45::run(865874381, 6132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l14 + 424) & 0xFFFFFFFF;
$t1600 = F1521::run($l7);
$l9 = $t1600;
$t1601 = $l9 & 1;
if ($t1601) { break 2; }
$l26 = $l132;
$l16 = $l134;
$t1602 = F1521::run(($l14 + 512) & 0xFFFFFFFF);
$t1603 = $t1602 & 1;
if ($t1603) { break 23; }
} while (false);
$l16 = $l10 + ($l8 * $l4);
if (($addr = $l1 + 3176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1604 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1604;
do {
if (($addr = $l1 + 3192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1605 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1606 = (((int)(($t1605 === 0))) === 0);
if ($t1606) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l108);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F172::run(($l11 + 920) & 0xFFFFFFFF, $l108, $l108, 1731748763);
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1607 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1607;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1608 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1608;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1609 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3192, $t1609);
__storeI64($l1 + 3184, $l35);
__storeI32($l1 + 3180, 0);
__storeI32($l1 + 3176, $l9);
} while (false);
$l14 = ($l47 & 0xFFFFFFFF);
__storeF64((((($l9 + ((($l14 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF), $l16);
$l16 = $l18 + ($l17 * $l15);
break 28;
} while (false);
$l26 = $l132;
$l16 = $l134;
$t1610 = ($l110 | ($l9 ^ 4294967295)) & 1;
if ($t1610) { break 21; }
$l60 = 1;
$l9 = 1;
do {
if (($addr = $l14 + 496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1611 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l72 = $t1611;
$t1612 = $l72;
if ($t1612) { break 1; }
$t1613 = __loadI64((($l14 + 440) & 0xFFFFFFFF));
$l35 = $t1613;
$t1614 = __loadI64((($l14 + 432) & 0xFFFFFFFF));
$l9 = (int)((((($l35 < -6917529027641081856)) ? (((($l35 >> 56) & 255)) & 31) : $t1614) !== 0));
} while (false);
do {
if (($addr = $l14 + 504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1615 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1616 = $t1615;
if ($t1616) { break 1; }
$t1617 = __loadI64((($l14 + 464) & 0xFFFFFFFF));
$l35 = $t1617;
$t1618 = __loadI64((($l14 + 456) & 0xFFFFFFFF));
$l60 = (int)((((($l35 < -6917529027641081856)) ? (((($l35 >> 56) & 255)) & 31) : $t1618) !== 0));
} while (false);
$l6 = 1;
do {
if (($addr = $l14 + 500) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1619 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1620 = ($t1619 > 1);
if ($t1620) { break 1; }
$t1621 = __loadI64((($l14 + 488) & 0xFFFFFFFF));
$l35 = $t1621;
$t1622 = __loadI64((($l14 + 480) & 0xFFFFFFFF));
$l6 = (int)((((($l35 < -6917529027641081856)) ? (((($l35 >> 56) & 255)) & 31) : $t1622) !== 0));
} while (false);
$l56 = 0;
do {
$t1623 = ($l9 === 0);
if ($t1623) { break 1; }
$t1624 = F1522::run($l72, $l7, $l64, $l19, $l83);
$l35 = $t1624;
$l56 = (\is_int($v64 = $l35 + $l66) ? $v64 : __add64($l35, $l66));
$t1625 = (((int)(($l66 < 0))) !== ((int)(($l56 < $l35))));
if ($t1625) { break 5; }
} while (false);
do {
do {
do {
$t1626 = ($l60 === 0);
if ($t1626) { break 1; }
$l60 = (int)(($l66 < 0));
if (($addr = $l14 + 504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1627 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1628 = F1522::run($t1627, ($l14 + 448) & 0xFFFFFFFF, $l64, $l19, $l83);
$l59 = $t1628;
$l35 = (\is_int($v64 = $l59 + $l66) ? $v64 : __add64($l59, $l66));
$t1629 = ($l60 === ((int)(($l35 < $l59))));
if ($t1629) { break 2; }
F45::run(865874381, 6313);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1630 = (($l9 & $l6) !== 1);
if ($t1630) { break 2; }
F1523::run(($l11 + 56) & 0xFFFFFFFF, $l7, $l64, $l19, $l83);
if (($addr = $l11 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1631 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1631;
$l59 = (\is_int($v64 = $l35 + $l66) ? $v64 : __add64($l35, $l66));
$t1632 = (((int)(($l66 < 0))) !== ((int)(($l59 < $l35))));
if ($t1632) { break 7; }
if (($addr = $l11 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1633 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1633;
$t1634 = (int)(($l35 < 0));
$l35 = (\is_int($v64 = $l59 + $l35) ? $v64 : __add64($l59, $l35));
$t1635 = ($t1634 !== ((int)(($l35 < $l59))));
if ($t1635) { break 8; }
break 11;
} while (false);
$t1636 = (($l6 & ($l9 ^ 1)) !== 1);
if ($t1636) { break 10; }
F1523::run(($l11 + 40) & 0xFFFFFFFF, $l7, $l64, $l19, $l83);
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1637 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t1637;
$l56 = (\is_int($v64 = $l59 + $l66) ? $v64 : __add64($l59, $l66));
$t1638 = ($l60 === ((int)(($l56 < $l59))));
if ($t1638) { break 11; }
F45::run(865874381, 6364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = $l138;
$l71 = $l139;
$t1639 = ($l9 === 0);
if ($t1639) { break 20; }
$l9 = 0;
$l35 = 0;
$l59 = $l56;
break 11;
} while (false);
if (($addr = $l14 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1640 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l108 = $t1640;
$l59 = (\is_int($v64 = $l108 + $l65) ? $v64 : __add64($l108, $l65));
$t1641 = (($l59 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t1641) { break 6; }
if (($addr = $l14 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1642 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l86 = $t1642;
$l108 = (\is_int($v64 = $l86 + $l65) ? $v64 : __add64($l86, $l65));
$t1643 = (($l108 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN));
if ($t1643) { break 7; }
$l35 = ((($l67 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l67 : $l35;
$l56 = ((($l67 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN))) ? $l67 : $l56;
$t1644 = $l44;
if ($t1644) { break 22; }
break 21;
} while (false);
F45::run(865874381, 6124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6339);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6338);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = $l138;
$t1645 = ($l9 === 0);
if ($t1645) { break 3; }
} while (false);
$l59 = (($l35 < $l56)) ? $l35 : $l56;
$l35 = (($l35 > $l56)) ? $l35 : $l56;
$l9 = 1;
} while (false);
$l26 = $l138;
do {
$t1646 = ($l59 < 0);
if ($t1646) { break 1; }
$l26 = $l138;
$t1647 = (($l45 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t1647) { break 1; }
do {
do {
do {
do {
do {
$t1648 = ($l59 !== $l45);
if ($t1648) { break 1; }
do {
do {
$t1649 = $l44;
if ($t1649) { break 1; }
$t1650 = !(($l67 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t1650) { break 2; }
$t1651 = !(($l67 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t1651) { break 4; }
if (($addr = $l105) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1652 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l100) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1653 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t1652 + $t1653;
break 8;
} while (false);
$t1654 = !(($l67 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t1654) { break 4; }
if (($addr = $l105) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1655 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t1655;
break 7;
} while (false);
F48::run(865874381, 6419);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1656 = $l44;
if ($t1656) { break 4; }
$t1657 = !(($l59 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t1657) { break 3; }
$t1658 = __loadF64((($l49 + (((($l59 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t1658;
break 5;
} while (false);
F48::run(865874381, 6424);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6413);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1659 = !(($l59 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t1659) { break 3; }
$t1660 = !(($l59 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t1660) { break 4; }
$l7 = ((($l59 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1661 = __loadF64((($l49 + $l7) & 0xFFFFFFFF));
$t1662 = __loadF64((($l29 + $l7) & 0xFFFFFFFF));
$l26 = $t1661 + $t1662;
} while (false);
$l71 = $l139;
$t1663 = ($l9 === 0);
if ($t1663) { break 9; }
} while (false);
$t1664 = ($l35 < 0);
if ($t1664) { break 7; }
$t1665 = (($l45 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t1665) { break 7; }
do {
do {
$t1666 = ($l35 !== 0);
if ($t1666) { break 1; }
do {
$t1667 = ($l44 === 0);
if ($t1667) { break 1; }
$t1668 = ($l98 === 0);
if ($t1668) { break 6; }
$t1669 = ($l73 === 0);
if ($t1669) { break 7; }
if (($addr = $l49) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1670 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l29) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1671 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t1670 + $t1671;
break 11;
} while (false);
$t1672 = (((int)(($l98 === 0))) === 0);
if ($t1672) { break 2; }
F48::run(865874381, 6478);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$t1673 = $l44;
if ($t1673) { break 6; }
$t1674 = (($l35 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t1674) { break 7; }
F48::run(865874381, 6490);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l49) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1675 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t1675;
break 8;
} while (false);
F48::run(865874381, 6432);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6436);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6472);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6475);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1676 = !(($l35 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t1676) { break 1; }
$t1677 = __loadF64((($l49 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l71 = $t1677;
break 4;
} while (false);
F48::run(865874381, 6483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1678 = !(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t1678) { break 1; }
$l9 = ((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1679 = __loadF64((($l49 + $l9) & 0xFFFFFFFF));
$t1680 = __loadF64((($l29 + $l9) & 0xFFFFFFFF));
$l71 = $t1679 + $t1680;
break 3;
} while (false);
F48::run(865874381, 6496);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l71 = $l139;
} while (false);
$l16 = $l26;
do {
$t1681 = ($l26 < $l71);
if ($t1681) { break 1; }
$l16 = $l26;
$t1682 = ($l71 != $l71);
if ($t1682) { break 1; }
$l16 = $l71;
$t1683 = ($l26 != $l71);
if ($t1683) { break 1; }
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) | (\unpack('q', \pack('e', $l26))[1]))))[1];
} while (false);
$t1684 = ($l26 > $l71);
if ($t1684) { break 1; }
$t1685 = ($l71 != $l71);
if ($t1685) { break 1; }
do {
$t1686 = ($l26 == $l71);
if ($t1686) { break 1; }
$l26 = $l71;
break 2;
} while (false);
$l26 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1];
} while (false);
$l7 = ($l14 + 512) & 0xFFFFFFFF;
$t1687 = F1521::run($l7);
$l9 = $t1687;
do {
$t1688 = $l111;
if ($t1688) { break 1; }
$t1689 = (($l9 & 1) === 0);
if ($t1689) { break 1; }
$l60 = 1;
$l9 = 1;
do {
if (($addr = $l14 + 584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1690 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l72 = $t1690;
$t1691 = $l72;
if ($t1691) { break 1; }
$t1692 = __loadI64((($l14 + 528) & 0xFFFFFFFF));
$l35 = $t1692;
$t1693 = __loadI64((($l14 + 520) & 0xFFFFFFFF));
$l9 = (int)((((($l35 < -6917529027641081856)) ? (((($l35 >> 56) & 255)) & 31) : $t1693) !== 0));
} while (false);
do {
if (($addr = $l14 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1694 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1695 = $t1694;
if ($t1695) { break 1; }
$t1696 = __loadI64((($l14 + 552) & 0xFFFFFFFF));
$l35 = $t1696;
$t1697 = __loadI64((($l14 + 544) & 0xFFFFFFFF));
$l60 = (int)((((($l35 < -6917529027641081856)) ? (((($l35 >> 56) & 255)) & 31) : $t1697) !== 0));
} while (false);
$l6 = 1;
do {
if (($addr = $l14 + 588) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1698 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1699 = ($t1698 > 1);
if ($t1699) { break 1; }
$t1700 = __loadI64((($l14 + 576) & 0xFFFFFFFF));
$l35 = $t1700;
$t1701 = __loadI64((($l14 + 568) & 0xFFFFFFFF));
$l6 = (int)((((($l35 < -6917529027641081856)) ? (((($l35 >> 56) & 255)) & 31) : $t1701) !== 0));
} while (false);
$l56 = 0;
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
$t1702 = ($l9 === 0);
if ($t1702) { break 1; }
$t1703 = F1522::run($l72, $l7, $l63, $l99, $l77);
$l35 = $t1703;
$l56 = (\is_int($v64 = $l35 + $l65) ? $v64 : __add64($l35, $l65));
$t1704 = (((int)(($l65 < 0))) !== ((int)(($l56 < $l35))));
if ($t1704) { break 2; }
} while (false);
do {
do {
do {
$t1705 = ($l60 === 0);
if ($t1705) { break 1; }
$l60 = (int)(($l65 < 0));
if (($addr = $l14 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1706 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1707 = F1522::run($t1706, ($l14 + 536) & 0xFFFFFFFF, $l63, $l99, $l77);
$l59 = $t1707;
$l35 = (\is_int($v64 = $l59 + $l65) ? $v64 : __add64($l59, $l65));
$t1708 = ($l60 === ((int)(($l35 < $l59))));
if ($t1708) { break 2; }
F45::run(865874381, 6584);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1709 = (($l9 & $l6) !== 1);
if ($t1709) { break 2; }
F1523::run(($l11 + 24) & 0xFFFFFFFF, $l7, $l63, $l99, $l77);
if (($addr = $l11 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1710 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1710;
$l59 = (\is_int($v64 = $l35 + $l65) ? $v64 : __add64($l35, $l65));
$t1711 = (((int)(($l65 < 0))) !== ((int)(($l59 < $l35))));
if ($t1711) { break 4; }
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1712 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1712;
$t1713 = (int)(($l35 < 0));
$l35 = (\is_int($v64 = $l59 + $l35) ? $v64 : __add64($l59, $l35));
$t1714 = ($t1713 !== ((int)(($l35 < $l59))));
if ($t1714) { break 5; }
break 6;
} while (false);
$t1715 = (($l6 & ($l9 ^ 1)) !== 1);
if ($t1715) { break 5; }
F1523::run(($l11 + 8) & 0xFFFFFFFF, $l7, $l63, $l99, $l77);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1716 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t1716;
$l56 = (\is_int($v64 = $l59 + $l65) ? $v64 : __add64($l59, $l65));
$t1717 = ($l60 === ((int)(($l56 < $l59))));
if ($t1717) { break 6; }
F45::run(865874381, 6635);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1718 = ($l9 === 0);
if ($t1718) { break 14; }
$l14 = 0;
$l35 = 0;
$l59 = $l56;
break 6;
} while (false);
F45::run(865874381, 6566);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6610);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6609);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l71 = $l135;
$t1719 = ($l9 === 0);
if ($t1719) { break 3; }
} while (false);
$l59 = (($l35 < $l56)) ? $l35 : $l56;
$l35 = (($l35 > $l56)) ? $l35 : $l56;
$l14 = 1;
} while (false);
$l71 = $l135;
do {
$t1720 = ($l59 < 0);
if ($t1720) { break 1; }
$l71 = $l135;
$t1721 = (($l61 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t1721) { break 1; }
do {
$t1722 = ($l59 !== $l61);
if ($t1722) { break 1; }
$t1723 = !(($l38 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t1723) { break 4; }
$t1724 = !(($l38 ^ \PHP_INT_MIN) < ($l92 ^ \PHP_INT_MIN));
if ($t1724) { break 5; }
if (($addr = $l104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1725 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l101) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1726 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t1725 + $t1726;
break 2;
} while (false);
$t1727 = !(($l59 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t1727) { break 5; }
$t1728 = __loadF64((($l84 + (((($l59 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l71 = $t1728;
} while (false);
$t1729 = ($l14 === 0);
if ($t1729) { break 7; }
} while (false);
$t1730 = ($l35 < 0);
if ($t1730) { break 6; }
$t1731 = (($l61 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t1731) { break 6; }
do {
do {
$t1732 = ($l35 === 0);
if ($t1732) { break 1; }
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$t1733 = !(($l35 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t1733) { break 2; }
$t1734 = !(($l35 ^ \PHP_INT_MIN) < ($l92 ^ \PHP_INT_MIN));
if ($t1734) { break 6; }
$l14 = ((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1735 = __loadF64((($l84 + $l14) & 0xFFFFFFFF));
$t1736 = __loadF64((($l58 + $l14) & 0xFFFFFFFF));
$l133 = $t1735 + $t1736;
break 14;
} while (false);
$t1737 = ($l81 === 0);
if ($t1737) { break 6; }
if (($addr = $l84) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1738 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l133 = $t1738;
break 13;
} while (false);
F48::run(865874381, 6727);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6683);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6688);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6695);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6733);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6721);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l133 = $l125;
break 6;
} while (false);
$l133 = $l125;
$l71 = $l135;
break 5;
} while (false);
$t1739 = (($l35 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t1739) { break 2; }
F48::run(865874381, 6185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t1740 = !(($l56 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t1740) { break 1; }
$t1741 = !(($l35 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t1741) { break 2; }
$l14 = (int)((($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)));
$l86 = $l35;
$l35 = $l56;
$t1742 = $l14;
if ($t1742) { break 4; }
F48::run(865874381, 6179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6170);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1743 = !(($l56 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t1743) { break 4; }
$l86 = $l56;
$t1744 = (($l56 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t1744) { break 1; }
F48::run(865874381, 6194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = ((($l86 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1745 = __loadF64((($l49 + $l14) & 0xFFFFFFFF));
$t1746 = __loadF64((($l29 + $l14) & 0xFFFFFFFF));
$l26 = $t1745 + $t1746;
$t1747 = __loadF64((($l49 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t1747;
do {
$t1748 = ($l111 === 0);
if ($t1748) { break 1; }
$l133 = $l140;
$l71 = $l18;
break 2;
} while (false);
$l56 = ((($l75 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN))) ? $l75 : $l59;
$t1749 = !(($l56 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t1749) { break 5; }
$l35 = ((($l75 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN))) ? $l75 : $l108;
$t1750 = !(($l35 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t1750) { break 6; }
$t1751 = !(($l35 ^ \PHP_INT_MIN) < ($l92 ^ \PHP_INT_MIN));
if ($t1751) { break 7; }
$t1752 = __loadF64((($l84 + (((($l56 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l71 = $t1752;
$l14 = ((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1753 = __loadF64((($l84 + $l14) & 0xFFFFFFFF));
$t1754 = __loadF64((($l58 + $l14) & 0xFFFFFFFF));
$l133 = $t1753 + $t1754;
} while (false);
$l27 = 0.0;
do {
$l26 = $l26 - $l16;
$t1755 = (((int)(($l26 >= (0.0)))) === 0);
if ($t1755) { break 1; }
$l27 = $l26;
$t1756 = ($l26 != (0.0));
if ($t1756) { break 1; }
$l27 = 0.0;
} while (false);
do {
do {
$l26 = $l133 - $l71;
$t1757 = (((int)(($l26 >= (0.0)))) === 0);
if ($t1757) { break 1; }
$t1758 = ($l26 != (0.0));
if ($t1758) { break 2; }
} while (false);
$l26 = 0.0;
} while (false);
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1759 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1759;
$t1760 = !(($l47 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t1760) { break 7; }
if (($addr = $l1 + 3176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1761 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1761;
do {
if (($addr = $l1 + 3192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1762 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1763 = ($t1762 !== 0);
if ($t1763) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l35);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F172::run(($l11 + 920) & 0xFFFFFFFF, $l35, $l35, 1731748763);
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1764 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1764;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1765 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1765;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1766 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3192, $t1766);
__storeI64($l1 + 3184, $l35);
__storeI32($l1 + 3180, 0);
__storeI32($l1 + 3176, $l9);
} while (false);
$l14 = ($l47 & 0xFFFFFFFF);
$l7 = (($l14 * 136) & 0xFFFFFFFF);
$l9 = ($l9 + $l7) & 0xFFFFFFFF;
__storeF64($l9 + 32, $l26);
__storeF64($l9 + 24, $l27);
__storeF64($l9 + 16, $l71);
__storeF64($l9 + 8, $l16);
__storeI328($l9, 1);
if (($addr = $l51) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1767 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t1767 + $l7) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF), $l16 + ($l4 * $l27));
$l16 = $l71 + ($l15 * $l26);
} while (false);
if (($addr = $l1 + 3176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1768 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t1768 + ((($l14 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF), $l16);
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1769 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1769;
$t1770 = !(($l47 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t1770) { break 7; }
if (($addr = $l1 + 3176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1771 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1771;
do {
if (($addr = $l1 + 3192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1772 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1773 = ($t1772 !== 0);
if ($t1773) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l35);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F172::run(($l11 + 920) & 0xFFFFFFFF, $l35, $l35, 1731748763);
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1774 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1774;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1775 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1775;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1776 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3192, $t1776);
__storeI64($l1 + 3184, $l35);
__storeI32($l1 + 3180, 0);
__storeI32($l1 + 3176, $l9);
} while (false);
$l14 = __mul32((($l47 & 0xFFFFFFFF)), 136);
__storeF64((((($l9 + $l14) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF), $l4);
if (($addr = $l51) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1777 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t1777 + $l14) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF), $l15);
if (($addr = $l51) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1778 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328((((($t1778 + $l14) & 0xFFFFFFFF) + 133) & 0xFFFFFFFF), 1);
$l35 = $l48;
continue 2;
} while (false);
break;
}
F48::run(865874381, 6191);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6213);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6760);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6817);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5955);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5897);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5883);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1779 = ($l25 === 0);
if ($t1779) { break 1; }
$l21 = 1;
$l23 = ($l121) ? $l120 : (0.0);
$t1780 = ($l23 > $l126);
if ($t1780) { break 1; }
$t1781 = ($l126 != $l126);
if ($t1781) { break 1; }
do {
$t1782 = ($l23 == $l126);
if ($t1782) { break 1; }
$l23 = $l126;
break 2;
} while (false);
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l126))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
} while (false);
if (($addr = $l11 + 4520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1783 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 936, $t1783);
if (($addr = $l11 + 4512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1784 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 928, $t1784);
if (($addr = $l11 + 4504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1785 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 920, $t1785);
F1524::run($l0, $l1, $l2, 5, $l3, $l12, ($l11 + 22528) & 0xFFFFFFFF, ($l11 + 22496) & 0xFFFFFFFF, ($l11 + 22464) & 0xFFFFFFFF, $l22, $l126, $l21, $l23, $l5, $l20, $l34, $l53, $l52, ($l11 + 22440) & 0xFFFFFFFF, ($l11 + 920) & 0xFFFFFFFF);
do {
if (($addr = $l11 + 22456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1786 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1787 = ($t1786 < 1);
if ($t1787) { break 1; }
F64::run(($l11 + 22440) & 0xFFFFFFFF);
} while (false);
F1356::run($l1, $l55);
F1525::run($l1, $l54);
__storeF64($l1 + 3512, $l114);
$__bloodpdfEngineG0 = ($l11 + 22560) & 0xFFFFFFFF;
return;
} while (false);
__storeI64((($l7 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l48);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l35 = $l108;
continue 1;
}
} while (false);
F45::run(865874381, 5390);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5307);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5089);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4897);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 4879);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4864);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4855);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l11 + 7816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1788 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t1788;
} while (false);
do {
do {
do {
do {
do {
$t1789 = ($l6 === 0);
if ($t1789) { break 1; }
$t1790 = !(($l108 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN));
if ($t1790) { break 3; }
$t1791 = __loadF64((($l123 + $l96) & 0xFFFFFFFF));
$l18 = $t1791;
$l133 = $l136 + $l137;
$t1792 = ($l18 > $l133);
if ($t1792) { break 2; }
$t1793 = ($l133 != $l133);
if ($t1793) { break 2; }
do {
$t1794 = ($l18 == $l133);
if ($t1794) { break 1; }
$l18 = $l133;
break 3;
} while (false);
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l133))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
break 2;
} while (false);
do {
$t1795 = ($l87 === 0);
if ($t1795) { break 1; }
$l133 = $l136 + $l138;
$t1796 = ($l18 > $l133);
if ($t1796) { break 2; }
$t1797 = ($l133 != $l133);
if ($t1797) { break 2; }
do {
$t1798 = ($l18 == $l133);
if ($t1798) { break 1; }
$l18 = $l133;
break 3;
} while (false);
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l133))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
break 2;
} while (false);
if (($addr = $l11 + 7816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1799 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t1799;
} while (false);
if (($addr = $l11 + 7816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1800 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l137 = \abs(($l18 - $t1800));
$l60 = 1;
if (($addr = $l1 + 3584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1801 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1802 = $l6 & ((int)(($t1801 < 10)));
if ($t1802) { break 3; }
do {
$t1803 = ($l137 > (0.01));
if ($t1803) { break 1; }
if (($addr = $l9 + 3108) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1804 = \ord($__bloodpdfEngineM[$addr]);
$l117 = ((int)(($t1804 === 2))) & $l117;
} while (false);
$t1805 = (($l117 & 1) === 0);
if ($t1805) { break 2; }
if (($addr = $l1 + 3572) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1806 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1807 = ($t1806 > 5);
if ($t1807) { break 2; }
$t1808 = (($l105 & 14) === 4);
if ($t1808) { break 3; }
$t1809 = F1517::run($l1, $l49, 0);
$l60 = $l116 | $t1809;
break 3;
} while (false);
F48::run(865874381, 5196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l60 = $l116;
} while (false);
do {
do {
do {
$t1810 = (($l119 & $l60) !== 1);
if ($t1810) { break 1; }
if (($addr = $l1 + 3588) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1811 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t1811 + 1) & 0xFFFFFFFF;
$t1812 = ($l9 === 0);
if ($t1812) { break 2; }
__storeI32($l1 + 3588, $l9);
break 3;
} while (false);
$t1813 = (($l60 & 1) === 0);
if ($t1813) { break 2; }
__storeF64($l11 + 7784, $l18);
__storeI64($l11 + 7776, 1);
$l133 = 0.0;
$l87 = 1;
$l105 = 1;
break 3;
} while (false);
F45::run(865874381, 5276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l133 = 0.0;
$l105 = 1;
$l87 = 0;
$t1814 = (((int)(($l137 > (0.01)))) === 0);
if ($t1814) { break 1; }
F1518::run($l1, $l2, ($l11 + 7792) & 0xFFFFFFFF, $l18);
} while (false);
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
$t1815 = !(($l108 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t1815) { break 1; }
$t1816 = !(($l67 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t1816) { break 2; }
$l9 = $l87 ^ 1;
F1526::run($l1, ($l11 + 7896) & 0xFFFFFFFF, ($l93 + ((($l46 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l93 + (__mul32((($l67 & 0xFFFFFFFF)), 88))) & 0xFFFFFFFF, $l9);
do {
$t1817 = $l9 & 1;
if ($t1817) { break 1; }
do {
$l46 = ($l43 | $l6) & 1;
$t1818 = ($l46 === 0);
if ($t1818) { break 1; }
F497::run(($l11 + 4648) & 0xFFFFFFFF, $l1, $l44);
do {
$t1819 = (($l43 & 1) === 0);
if ($t1819) { break 1; }
if (($addr = $l11 + 22256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1820 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1821 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1821;
F1527::run(($l11 + 4648) & 0xFFFFFFFF, $l109, $l73, $l72, $l48, (($l35 === 0)) ? 1298688 : $t1820, $l35, $l75, $l83, $l26, $l16, (int)((($l28 & 255) !== 0)));
} while (false);
do {
$t1822 = ($l6 === 0);
if ($t1822) { break 1; }
F142::run(($l11 + 4616) & 0xFFFFFFFF, ($l11 + 4648) & 0xFFFFFFFF, $l26);
F143::run(($l11 + 4584) & 0xFFFFFFFF, ($l11 + 4648) & 0xFFFFFFFF);
F507::run(($l11 + 4552) & 0xFFFFFFFF, ($l11 + 4648) & 0xFFFFFFFF, $l26);
do {
do {
if (($addr = $l11 + 7723) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1823 = \ord($__bloodpdfEngineM[$addr]);
$t1824 = ($t1823 !== 1);
if ($t1824) { break 1; }
if (($addr = $l11 + 7520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1825 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t1825;
break 2;
} while (false);
__storeI64($l11 + 7536, 0);
__storeF64($l11 + 7520, $l125);
$l18 = $l125;
} while (false);
if (($addr = $l11 + 7968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1826 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 7976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1827 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1827;
if (($addr = $l11 + 4552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1828 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1829 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1830 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1831 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1832 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1833 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1528::run(($l11 + 920) & 0xFFFFFFFF, (($l35 === 0)) ? 1298688 : $t1826, $l35, $l118, $l61, $l59, $l47, ($t1828 + $t1829) + $t1830, ($t1831 + $t1832) + $t1833, $l125, $l18);
do {
if (($addr = $l11 + 6736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1834 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1835 = ($t1834 === 0);
if ($t1835) { break 1; }
$t1836 = __loadI6432U($l11 + 6720);
F85::run($t1836);
} while (false);
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1837 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l130 + 16, $t1837);
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1838 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l130 + 8, $t1838);
if (($addr = $l11 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1839 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l130, $t1839);
if (($addr = $l11 + 22232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1840 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1841 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1841;
F1529::run(($l11 + 920) & 0xFFFFFFFF, (($l35 === 0)) ? 1298688 : $t1840, $l35, $l59, $l47);
if (($addr = $l11 + 6768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1842 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 6776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1843 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 6784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1844 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t1842, $t1843, $t1844);
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1845 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l129 + 16, $t1845);
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1846 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l129 + 8, $t1846);
if (($addr = $l11 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1847 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l129, $t1847);
__storeI328($l11 + 7726, 0);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 920) & 0xFFFFFFFF, ($l11 + 4648) & 0xFFFFFFFF, 3128);
$t1848 = F139::run($l1, ($l11 + 920) & 0xFFFFFFFF);
$l60 = $t1848;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1849 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1849;
$t1850 = !(($l49 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t1850) { break 5; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1851 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1851;
do {
if (($addr = $l1 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1852 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1853 = ($t1852 !== 0);
if ($t1853) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l35);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F527::run(($l11 + 920) & 0xFFFFFFFF, $l35, $l35, 1731748763);
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1854 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1854;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1855 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1855;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1856 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1432, $t1856);
__storeI64($l1 + 1424, $l35);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l49 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l60);
} while (false);
if (($addr = $l1 + 3584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1857 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1857;
$l60 = ($l9 + $l6) & 0xFFFFFFFF;
$t1858 = ($l60 < $l9);
if ($t1858) { break 5; }
__storeI32($l1 + 3584, $l60);
$l9 = $l99 & $l107;
if (($addr = $l11 + 7808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1859 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1009::run(($l11 + 920) & 0xFFFFFFFF, $l1, $l2, $l49, $l26, $l15, ($l11 + 22440) & 0xFFFFFFFF, $l9 ^ 1, ($l9) ? (0.0) : $t1859, ($l11 + 7776) & 0xFFFFFFFF, $l93, $l81, $l108);
if (($addr = $l11 + 7824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1860 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 7832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1861 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 7840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1862 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t1860, $t1861, $t1862);
__copy($__bloodpdfEngineM, ($l11 + 7792) & 0xFFFFFFFF, ($l11 + 920) & 0xFFFFFFFF, 104);
if (($addr = $l1 + 3584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1863 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1863;
$l6 = ($l9 - $l6) & 0xFFFFFFFF;
$t1864 = ($l6 > $l9);
if ($t1864) { break 6; }
__storeI32($l1 + 3584, $l6);
$t1865 = ($l46 === 0);
if ($t1865) { break 1; }
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1866 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1866;
$t1867 = !(($l49 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t1867) { break 7; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1868 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1868;
do {
if (($addr = $l1 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1869 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1870 = ($t1869 !== 0);
if ($t1870) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l35);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F527::run(($l11 + 920) & 0xFFFFFFFF, $l35, $l35, 1731748763);
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1871 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1871;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1872 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1872;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1873 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1432, $t1873);
__storeI64($l1 + 1424, $l35);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l49 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l44);
} while (false);
do {
do {
do {
$t1874 = ($l47 !== 1);
if ($t1874) { break 1; }
$t1875 = ($l57 !== 7);
if ($t1875) { break 1; }
$t1876 = ($l79 === 0);
if ($t1876) { break 1; }
$t1877 = $l102;
if ($t1877) { break 2; }
} while (false);
if (($addr = $l11 + 7816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1878 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1879 = F1530::run((int)(($l102 === 0)), (int)(($l79 === 0)), $l57, $l27, ($l105) ? $t1878 : $l133, $l4, $l71, 0, 0);
$l4 = $t1879;
break 2;
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1880 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1881 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t1881;
$t1882 = F87::run(($l11 + 7792) & 0xFFFFFFFF, $l71, $l115, (($l35 === 0)) ? 1298688 : $t1880, $l35);
$l15 = $t1882;
$t1883 = !(($l108 ^ \PHP_INT_MIN) < ($l106 ^ \PHP_INT_MIN));
if ($t1883) { break 8; }
$t1884 = !(($l59 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t1884) { break 9; }
do {
$t1885 = __loadF64((($l112 + $l96) & 0xFFFFFFFF));
$l18 = $t1885;
$t1886 = ($l18 > $l15);
if ($t1886) { break 1; }
$t1887 = ($l15 != $l15);
if ($t1887) { break 1; }
do {
$t1888 = ($l18 == $l15);
if ($t1888) { break 1; }
$l18 = $l15;
break 2;
} while (false);
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
} while (false);
$t1889 = __loadF64((($l37 + (((($l59 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t1889 - $l18;
$t1890 = ($l4 > $l15);
if ($t1890) { break 1; }
$t1891 = ($l15 != $l15);
if ($t1891) { break 1; }
do {
$t1892 = ($l4 == $l15);
if ($t1892) { break 1; }
$l4 = $l15;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
do {
do {
do {
$t1893 = ((($l84 | $l100) & 255) === 0);
if ($t1893) { break 1; }
do {
$t1894 = $l84 & 255;
if ($t1894) { break 1; }
if (($addr = $l11 + 7808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1895 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = ($l26 - $t1895) - $l132;
$l17 = ($l28 & 255) ? $l15 : ((($l15 >= (0.0))) ? $l15 : (0.0));
break 3;
} while (false);
do {
$t1896 = $l100;
if ($t1896) { break 1; }
if (($addr = $l11 + 7808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1897 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $l26 - $t1897;
$l17 = ($l28 & 255) ? (((($l15 - $l17) >= (0.0))) ? $l17 : $l15) : $l17;
break 3;
} while (false);
do {
do {
do {
do {
$t1898 = (($l24 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t1898 === 0) { break 3; } elseif ($t1898 === 1) { break 6; } elseif ($t1898 === 2) { break 2; } elseif ($t1898 === 3) { break 1; } else { break 4; }
} while (false);
if (($addr = $l11 + 7808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1899 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $l17 + (((($l26 - $t1899) - $l17) - $l132) * (0.5));
break 5;
} while (false);
if (($addr = $l11 + 7808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1900 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = ($l26 - $t1900) - $l132;
break 4;
} while (false);
$t1901 = $l28 & 255;
if ($t1901) { break 4; }
if (($addr = $l11 + 7808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1902 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = ($l26 - $t1902) - $l132;
break 16;
} while (false);
$t1903 = (($l28 & 255) === 0);
if ($t1903) { break 15; }
if (($addr = $l11 + 7808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1904 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = ($l26 - $t1904) - $l132;
break 3;
} while (false);
if (($addr = $l11 + 7808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1905 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $l26 - $t1905;
$l17 = (($l15 >= (0.0))) ? ($l15 * (0.5)) : (($l28 & 255) ? $l15 : (0.0));
} while (false);
$t1906 = (($l28 & 255) === 0);
if ($t1906) { break 13; }
} while (false);
$l35 = (\is_int($v64 = $l75 + $l83) ? $v64 : __add64($l75, $l83));
$t1907 = (($l35 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN));
if ($t1907) { break 9; }
$l75 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$t1908 = (($l35 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN));
if ($t1908) { break 10; }
if (($addr = $l11 + 12008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1909 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1910 = !(($l75 ^ \PHP_INT_MIN) < ($t1909 ^ \PHP_INT_MIN));
if ($t1910) { break 11; }
break 13;
} while (false);
F48::run(865874381, 5412);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5413);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5536);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 5567);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 5592);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5603);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5650);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5645);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 5795);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 5794);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5792);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l11 + 12008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1911 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1912 = (($l75 ^ \PHP_INT_MIN) < ($t1911 ^ \PHP_INT_MIN));
if ($t1912) { break 1; }
F48::run(865874381, 5801);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l11 + 8000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1913 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1914 = !(($l59 ^ \PHP_INT_MIN) < ($t1913 ^ \PHP_INT_MIN));
if ($t1914) { break 1; }
if (($addr = $l11 + 12000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1915 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1916 = __loadF64((($t1915 + (((($l75 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if (($addr = $l11 + 7792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1917 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 7992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1918 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1919 = __loadF64((($t1918 + (((($l59 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if (($addr = $l11 + 7800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1920 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l1, ($l11 + 7792) & 0xFFFFFFFF, ($l17 + $t1916) - $t1917, ($l4 + $t1919) - $t1920);
do {
$t1921 = $l40 & 255;
if ($t1921) { break 1; }
$t1922 = ($l103 === 2294967296);
if ($t1922) { break 1; }
$t1923 = F147::run(($l11 + 7792) & 0xFFFFFFFF, $l127);
$l35 = $t1923;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1924 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1924;
$t1925 = !(($l35 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN));
if ($t1925) { break 4; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1926 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1926;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1927 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1928 = ($t1927 !== 0);
if ($t1928) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l56);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F148::run(($l11 + 920) & 0xFFFFFFFF, $l56, $l56, 1731748763);
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1929 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1929;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1930 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1930;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1931 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t1931);
__storeI64($l1 + 3088, $l56);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l9);
} while (false);
__storeI32((((($l9 + (__mul32((($l35 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l103);
} while (false);
F926::run($l1, ($l11 + 7792) & 0xFFFFFFFF, $l8, $l10, (int)((($l28 & 255) !== 0)));
__copy($__bloodpdfEngineM, $l128, ($l11 + 7792) & 0xFFFFFFFF, 104);
$t1932 = !(($l108 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN));
if ($t1932) { break 4; }
do {
$t1933 = ($l101 === 0);
if ($t1933) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l86);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l36);
F583::run(($l11 + 920) & 0xFFFFFFFF, $l86, $l86, 1731748763);
__storeI32($l11 + 11980, 0);
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1934 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 11992, $t1934);
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1935 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 11984, $t1935);
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1936 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t1936;
__storeI32($l11 + 11976, $l36);
} while (false);
do {
$l9 = ($l36 + $l104) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1937 = \ord($__bloodpdfEngineM[$addr]);
$t1938 = ($t1937 !== 1);
if ($t1938) { break 1; }
F571::run($l9);
} while (false);
__storeI328($l9, 1);
__copy($__bloodpdfEngineM, ($l9 + 1) & 0xFFFFFFFF, ($l11 + 809) & 0xFFFFFFFF, 111);
continue 2;
} while (false);
break;
}
F48::run(865874381, 5808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5840);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5856);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4806);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4758);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4749);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1939 = $l103;
if ($t1939) { break 2; }
} while (false);
do {
$t1940 = $l99;
if ($t1940) { break 1; }
do {
$l87 = (int)((($l44 & 255) === 1));
$t1941 = $l87 | ($l21 ^ 1);
if ($t1941) { break 1; }
$t1942 = (($l44 & 6) !== 2);
if ($t1942) { break 2; }
break 3;
} while (false);
$t1943 = $l87;
if ($t1943) { break 2; }
} while (false);
do {
do {
do {
$t1944 = !(($l35 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN));
if ($t1944) { break 1; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1945 = \ord($__bloodpdfEngineM[$addr]);
$t1946 = ($t1945 === 0);
if ($t1946) { break 4; }
do {
$t1947 = !(($l35 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN));
if ($t1947) { break 1; }
$t1948 = !(($l56 ^ \PHP_INT_MIN) < ($l92 ^ \PHP_INT_MIN));
if ($t1948) { break 3; }
if (($addr = $l46) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1949 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = ($l57 << (3 & 31)) & 0xFFFFFFFF;
$l57 = ($l58 + $l44) & 0xFFFFFFFF;
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1950 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1531::run(($l11 + 184) & 0xFFFFFFFF, $l1, $l2, ($l11 + 8016) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, $t1949, $t1950, $l56, $l104, $l108, ($l11 + 22440) & 0xFFFFFFFF);
if (($addr = $l11 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1951 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1952 = ($t1951 !== 1);
if ($t1952) { break 5; }
if (($addr = $l11 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1953 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1953;
__storeI64($l36, $l56);
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1954 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = \unpack('e', \pack('q', $l56))[1];
$t1955 = (($t1954 + (0.01)) < $l4);
if ($t1955) { break 4; }
$t1956 = ((int)(($l15 < (0.0)))) & ((int)(($l4 > (0.0))));
if ($t1956) { break 4; }
break 5;
} while (false);
F48::run(865874381, 4558);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4548);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4561);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l57 = ($l101 + $l44) & 0xFFFFFFFF;
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1957 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t1957;
$t1958 = ($l26 > $l4);
if ($t1958) { break 1; }
$t1959 = ($l4 != $l4);
if ($t1959) { break 1; }
$t1960 = ($l26 != $l4);
if ($t1960) { break 2; }
$l4 = \unpack('e', \pack('q', ($l56 & (\unpack('q', \pack('e', $l26))[1]))))[1];
break 2;
} while (false);
$l4 = $l26;
} while (false);
__storeF64($l57, $l4);
$l100 = 1;
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l9 + 56) & 0xFFFFFFFF;
$l6 = ($l6 + 112) & 0xFFFFFFFF;
$l46 = ($l46 + 8) & 0xFFFFFFFF;
$l36 = ($l36 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
$t1961 = __loadI64((($l44 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l47 = $t1961;
$t1962 = !(($l47 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN));
if ($t1962) { break 1; }
$l67 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$t1963 = __loadI64((((($l6 + (__mul32((($l47 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF));
$l59 = $t1963;
$l9 = $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1964 = (((int)(($l35 === 0))) === 0);
if ($t1964) { break 1; }
$l35 = 0;
break 5;
} while (false);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1965 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1965;
$t1966 = !(($l56 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN));
if ($t1966) { break 3; }
$t1967 = __loadI64((((($l6 + (__mul32((($l56 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF));
$t1968 = !(($l59 ^ \PHP_INT_MIN) < ($t1967 ^ \PHP_INT_MIN));
if ($t1968) { break 4; }
__storeI64((($l9 + 8) & 0xFFFFFFFF), $l56);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$l9 = ($l9 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(865874381, 3607);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3621);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64((($l44 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l47);
$l46 = ($l46 + 8) & 0xFFFFFFFF;
$l35 = $l67;
continue 1;
}
} while (false);
F48::run(865874381, 3226);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3571);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3541);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3535);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3486);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3461);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3444);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3423);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3419);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3363);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 3193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1969 = __loadI6432U($l11 + 8192);
F85::run($t1969);
continue 1;
}
} while (false);
F48::run(865874381, 3039);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3033);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3022);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1970 = __loadF64((($l103 + $l6) & 0xFFFFFFFF));
$l17 = $l15 + $t1970;
} while (false);
$t1971 = !(($l35 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t1971) { break 4; }
do {
$l57 = ($l58 + $l6) & 0xFFFFFFFF;
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1972 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t1972;
$t1973 = ($l18 > $l17);
if ($t1973) { break 1; }
$t1974 = ($l17 != $l17);
if ($t1974) { break 1; }
do {
$t1975 = ($l18 == $l17);
if ($t1975) { break 1; }
$l18 = $l17;
break 2;
} while (false);
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
} while (false);
__storeF64($l57, $l18);
} while (false);
$l4 = $l15 + $l4;
do {
do {
$t1976 = __loadI328U((($l49 + $l9) & 0xFFFFFFFF));
$t1977 = $t1976;
if ($t1977) { break 1; }
$t1978 = !(($l35 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t1978) { break 6; }
$t1979 = __loadI328U((($l79 + $l9) & 0xFFFFFFFF));
$t1980 = F1509::run($t1979, $l21);
$t1981 = $t1980 & 1;
if ($t1981) { break 2; }
break 3;
} while (false);
$t1982 = __loadF64((($l90 + $l6) & 0xFFFFFFFF));
$l15 = $t1982;
$t1983 = ($l4 < $l15);
if ($t1983) { break 1; }
$t1984 = ($l15 != $l15);
if ($t1984) { break 1; }
do {
$t1985 = ($l4 == $l15);
if ($t1985) { break 1; }
$l4 = $l15;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
$t1986 = !(($l35 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t1986) { break 5; }
$l57 = ($l93 + $l6) & 0xFFFFFFFF;
do {
$l44 = ($l84 + $l9) & 0xFFFFFFFF;
if (($addr = $l44) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1987 = \ord($__bloodpdfEngineM[$addr]);
$t1988 = $t1987;
if ($t1988) { break 1; }
do {
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1989 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1989;
$t1990 = ($l15 > $l4);
if ($t1990) { break 1; }
$t1991 = ($l4 != $l4);
if ($t1991) { break 1; }
do {
$t1992 = ($l15 == $l4);
if ($t1992) { break 1; }
$l15 = $l4;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
__storeF64($l57, $l15);
break 2;
} while (false);
__storeF64($l57, $l4);
__storeI328($l44, 0);
} while (false);
do {
if (($addr = $l36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1993 = \ord($__bloodpdfEngineM[$addr]);
$t1994 = $t1993;
if ($t1994) { break 1; }
$t1995 = !(($l35 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t1995) { break 6; }
$t1996 = __loadI328U((($l84 + $l9) & 0xFFFFFFFF));
$t1997 = $t1996;
if ($t1997) { break 1; }
$l36 = ($l93 + $l6) & 0xFFFFFFFF;
if (($addr = $l36) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1998 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1999 = __loadF64((($l58 + $l6) & 0xFFFFFFFF));
$l4 = $t1999;
$t2000 = (((int)(($t1998 < $l4))) === 0);
if ($t2000) { break 1; }
__storeF64($l36, $l4);
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(865874381, 3064);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3077);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3091);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l44 = ($l46 + $l9) & 0xFFFFFFFF;
$t2001 = __loadI64((($l44 + 32) & 0xFFFFFFFF));
$t2002 = ($t2001 !== 1);
if ($t2002) { break 1; }
$t2003 = __loadI64((($l44 + 24) & 0xFFFFFFFF));
$l56 = $t2003;
$t2004 = !(($l56 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t2004) { break 1; }
$l99 = ($l56 & 0xFFFFFFFF);
$t2005 = __loadI328U((($l7 + $l99) & 0xFFFFFFFF));
$t2006 = $t2005;
if ($t2006) { break 1; }
do {
do {
do {
do {
$t2007 = !(($l35 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN));
if ($t2007) { break 1; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2008 = \ord($__bloodpdfEngineM[$addr]);
$t2009 = ($t2008 === 0);
if ($t2009) { break 5; }
$t2010 = __loadI328U((($l44 + 48) & 0xFFFFFFFF));
$l102 = $t2010;
$t2011 = __loadI32((($l44 + 44) & 0xFFFFFFFF));
$l44 = $t2011;
$t2012 = __loadI32((($l6 + 96) & 0xFFFFFFFF));
F110::run(($l11 + 920) & 0xFFFFFFFF, $t2012, $l68);
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2013 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t2013;
$t2014 = (($l44 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t2014) { break 1; }
F48::run(865874381, 2768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2015 = __loadF64((($l6 + 32) & 0xFFFFFFFF));
if (($addr = $l11 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2016 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2016;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2017 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t2017;
$l4 = ($t2015 + $l15) + $l17;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2018 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l107 = $t2018;
$l44 = ($l107 + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l43 = $l102 & 1;
$t2019 = $l43;
if ($t2019) { break 2; }
if (($addr = $l44 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2020 = \ord($__bloodpdfEngineM[$addr]);
$t2021 = F602::run($l31, $t2020);
$t2022 = (($t2021 & 255) !== 7);
if ($t2022) { break 4; }
do {
if (($addr = $l44 + 3078) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2023 = \ord($__bloodpdfEngineM[$addr]);
$t2024 = ($t2023 !== 1);
if ($t2024) { break 1; }
if (($addr = $l44 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2025 = \ord($__bloodpdfEngineM[$addr]);
$t2026 = (($t2025 & 30) === 6);
if ($t2026) { break 5; }
} while (false);
$t2027 = __loadI328U((($l44 + 1608) & 0xFFFFFFFF));
$t2028 = ($t2027 === 0);
if ($t2028) { break 4; }
$t2029 = __loadI328U((($l44 + 1656) & 0xFFFFFFFF));
$t2030 = ($t2029 === 0);
if ($t2030) { break 4; }
break 3;
} while (false);
F48::run(865874381, 2749);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2031 = ($l116 === 0);
if ($t2031) { break 2; }
} while (false);
$t2032 = F87::run(($l6 + 8) & 0xFFFFFFFF, $l17, $l115, $l107, $l59);
$l17 = $t2032;
__storeF64($l36, $l17);
do {
do {
$l102 = ($l99 << (3 & 31)) & 0xFFFFFFFF;
$l107 = ($l37 + $l102) & 0xFFFFFFFF;
if (($addr = $l107) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2033 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t2033;
$l17 = $l17 + $l15;
$t2034 = ($l18 > $l17);
if ($t2034) { break 1; }
$t2035 = ($l17 != $l17);
if ($t2035) { break 1; }
$l15 = $l17;
$t2036 = ($l18 != $l17);
if ($t2036) { break 2; }
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
break 2;
} while (false);
$l15 = $l18;
} while (false);
__storeF64($l107, $l15);
do {
do {
$l107 = ($l105 + $l102) & 0xFFFFFFFF;
if (($addr = $l107) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2037 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t2037;
$l15 = $l4 - $l17;
$t2038 = ($l18 > $l15);
if ($t2038) { break 1; }
$t2039 = ($l15 != $l15);
if ($t2039) { break 1; }
$l26 = $l15;
$t2040 = ($l18 != $l15);
if ($t2040) { break 2; }
$l26 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
break 2;
} while (false);
$l26 = $l18;
} while (false);
__storeF64($l107, $l26);
do {
do {
$t2041 = $l21;
if ($t2041) { break 1; }
$t2042 = __loadI328U((($l49 + $l99) & 0xFFFFFFFF));
$t2043 = ($t2042 !== 1);
if ($t2043) { break 2; }
} while (false);
$t2044 = !(($l56 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t2044) { break 4; }
$t2045 = __loadI328U((($l87 + $l99) & 0xFFFFFFFF));
$t2046 = $t2045;
if ($t2046) { break 1; }
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2047 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2047 - $l17;
} while (false);
do {
$l102 = ($l103 + $l102) & 0xFFFFFFFF;
if (($addr = $l102) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2048 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t2048;
$t2049 = ($l17 > $l15);
if ($t2049) { break 1; }
$t2050 = ($l15 != $l15);
if ($t2050) { break 1; }
do {
$t2051 = ($l17 == $l15);
if ($t2051) { break 1; }
$l17 = $l15;
break 2;
} while (false);
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
} while (false);
__storeF64($l102, $l17);
} while (false);
$t2052 = !(($l56 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN));
if ($t2052) { break 4; }
$t2053 = !(($l56 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t2053) { break 5; }
$t2054 = __loadI328U((($l79 + $l99) & 0xFFFFFFFF));
$l102 = $t2054;
do {
$t2055 = __loadI328U((($l87 + $l99) & 0xFFFFFFFF));
$l107 = $t2055;
$t2056 = F1509::run($l107, $l21);
$t2057 = (($t2056 & 1) === 0);
if ($t2057) { break 1; }
$l15 = $l4;
do {
$t2058 = $l107 & 255;
if ($t2058) { break 1; }
$t2059 = !(($l35 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN));
if ($t2059) { break 8; }
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2060 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2060;
$t2061 = __loadI328U((($l49 + $l99) & 0xFFFFFFFF));
$t2062 = $t2061;
if ($t2062) { break 1; }
$t2063 = !(($l56 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t2063) { break 9; }
$t2064 = __loadI328U((($l84 + $l99) & 0xFFFFFFFF));
$t2065 = $t2064;
if ($t2065) { break 1; }
do {
do {
$l107 = $l102 & 255;
$t2066 = ((int)(($l107 === 1))) | $l96;
if ($t2066) { break 1; }
$t2067 = (($l102 & 6) === 2);
if ($t2067) { break 2; }
break 3;
} while (false);
$t2068 = ($l107 !== 1);
if ($t2068) { break 2; }
} while (false);
do {
$t2069 = $l43;
if ($t2069) { break 1; }
$t2070 = __loadI328U((($l44 + 1560) & 0xFFFFFFFF));
$t2071 = $t2070;
if ($t2071) { break 2; }
} while (false);
$t2072 = __loadF64((($l93 + (($l99 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t2072;
$t2073 = ($l15 < $l17);
if ($t2073) { break 1; }
$t2074 = ($l17 != $l17);
if ($t2074) { break 1; }
do {
$t2075 = ($l15 == $l17);
if ($t2075) { break 1; }
$l15 = $l17;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
$t2076 = !(($l56 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t2076) { break 9; }
do {
$l44 = ($l58 + (($l99 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l44) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2077 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t2077;
$t2078 = ($l17 > $l15);
if ($t2078) { break 1; }
$t2079 = ($l15 != $l15);
if ($t2079) { break 1; }
do {
$t2080 = ($l17 == $l15);
if ($t2080) { break 1; }
$l17 = $l15;
break 2;
} while (false);
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
} while (false);
__storeF64($l44, $l17);
} while (false);
do {
do {
$t2081 = __loadI328U((($l49 + $l99) & 0xFFFFFFFF));
$t2082 = $t2081;
if ($t2082) { break 1; }
$t2083 = F1509::run($l102, $l21);
$t2084 = $t2083 & 1;
if ($t2084) { break 2; }
break 3;
} while (false);
$t2085 = __loadF64((($l90 + (($l99 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t2085;
$t2086 = ($l4 < $l15);
if ($t2086) { break 1; }
$t2087 = ($l15 != $l15);
if ($t2087) { break 1; }
do {
$t2088 = ($l4 == $l15);
if ($t2088) { break 1; }
$l4 = $l15;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
$t2089 = !(($l56 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t2089) { break 9; }
$l44 = ($l93 + (($l99 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$l99 = ($l84 + $l99) & 0xFFFFFFFF;
if (($addr = $l99) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2090 = \ord($__bloodpdfEngineM[$addr]);
$t2091 = $t2090;
if ($t2091) { break 1; }
do {
if (($addr = $l44) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2092 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2092;
$t2093 = ($l15 > $l4);
if ($t2093) { break 1; }
$t2094 = ($l4 != $l4);
if ($t2094) { break 1; }
do {
$t2095 = ($l15 == $l4);
if ($t2095) { break 1; }
$l15 = $l4;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
__storeF64($l44, $l15);
break 2;
} while (false);
__storeF64($l44, $l4);
__storeI328($l99, 0);
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l9 = ($l9 + 56) & 0xFFFFFFFF;
$l6 = ($l6 + 112) & 0xFFFFFFFF;
$l36 = ($l36 + 8) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(865874381, 2859);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2880);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2884);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2897);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2915);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2938);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2963);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2623);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t2096 = $l57 & 1;
if ($t2096) { break 1; }
$l57 = 0;
do {
$t2097 = $l87 & 1;
if ($t2097) { break 1; }
F873::run(($l11 + 200) & 0xFFFFFFFF, $l19, $l99);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2098 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2099 = !(($l99 ^ \PHP_INT_MIN) < ($t2098 ^ \PHP_INT_MIN));
if ($t2099) { break 3; }
if (($addr = $l11 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t2100;
if (($addr = $l11 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t2101;
if (($addr = $l11 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2102;
if (($addr = $l11 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 4072, $t2103);
__storeI32($l11 + 4076, $l9);
__storeI64($l11 + 4080, $l56);
__storeI64($l11 + 4088, $l35);
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2105 = __loadI328U((((($t2104 + ((($l99 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t2106 = F1166::run(($l11 + 4072) & 0xFFFFFFFF, $t2105);
$l57 = $t2106;
$t2107 = ($l35 < 1);
if ($t2107) { break 1; }
F64::run(($l11 + 4072) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2109 = !(($l44 ^ \PHP_INT_MIN) < ($t2108 ^ \PHP_INT_MIN));
if ($t2109) { break 4; }
if (($addr = $l68) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2110 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2110;
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t2111 + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 3078) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2112 = \ord($__bloodpdfEngineM[$addr]);
$t2113 = ($t2112 !== 1);
if ($t2113) { break 1; }
if (($addr = $l9 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2114 = \ord($__bloodpdfEngineM[$addr]);
$t2115 = (($t2114 & 30) === 6);
if ($t2115) { break 2; }
} while (false);
do {
do {
$t2116 = __loadI328U((($l9 + 1488) & 0xFFFFFFFF));
$l44 = $t2116;
$t2117 = $l44;
if ($t2117 === 0) { break 2; } elseif ($t2117 === 1) { break 1; } elseif ($t2117 === 2) { break 2; } else { break 1; }
} while (false);
$t2118 = ($l44 !== 3);
if ($t2118) { break 2; }
$t2119 = __loadF64((($l9 + 1480) & 0xFFFFFFFF));
$t2120 = ($t2119 == (0.0));
if ($t2120) { break 2; }
} while (false);
do {
$t2121 = __loadI328U((($l9 + 1560) & 0xFFFFFFFF));
$t2122 = ((int)(($t2121 !== 0))) | ($l36 ^ 1);
if ($t2122) { break 1; }
$t2123 = $l57 & 1;
if ($t2123) { break 2; }
$t2124 = F923::run($l9);
$t2125 = (($t2124 & 1) === 0);
if ($t2125) { break 2; }
} while (false);
$t2126 = F1113::run($l9, 0.0, -1.0, $l26, $l18, $l17, $l15);
$l15 = $l114 + ($l71 + (((($t2126 + $l26) + $l18) + $l17) + $l15));
$t2127 = ($l4 < $l15);
if ($t2127) { break 1; }
$t2128 = ($l15 != $l15);
if ($t2128) { break 1; }
do {
$t2129 = ($l4 == $l15);
if ($t2129) { break 1; }
$l4 = $l15;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
__storeF64((($l100 + $l6) & 0xFFFFFFFF), $l4);
continue 2;
} while (false);
break;
}
F48::run(865874381, 2695);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2704);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64((($l90 + $l6) & 0xFFFFFFFF), (($l59 === 0)) ? (1000000000.0) : (\unpack('e', \pack('q', $l47))[1]));
__storeI328((($l84 + $l9) & 0xFFFFFFFF), 1);
break 7;
} while (false);
F48::run(865874381, 2481);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1507::run(($l11 + 8312) & 0xFFFFFFFF, 0);
F1507::run(($l11 + 8288) & 0xFFFFFFFF, 0);
$t2130 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t2131 = $t2130;
if ($t2131) { break 5; }
do {
$t2132 = !(($l35 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN));
if ($t2132) { break 1; }
__storeI328((($l84 + $l9) & 0xFFFFFFFF), 1);
__storeI328((($l33 + $l9) & 0xFFFFFFFF), 1);
break 6;
} while (false);
F48::run(865874381, 2570);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l46 = $l46 & 255;
$t2133 = ($l46 === 4);
if ($t2133) { break 1; }
__storeI328((($l84 + $l9) & 0xFFFFFFFF), 1);
$t2134 = $l46;
if ($t2134) { break 5; }
__storeI328((($l33 + $l9) & 0xFFFFFFFF), 1);
break 5;
} while (false);
__storeI328((($l60 + $l9) & 0xFFFFFFFF), 1);
do {
do {
$t2135 = (((int)(($l4 >= (0.0)))) === 0);
if ($t2135) { break 1; }
$t2136 = ($l4 != (0.0));
if ($t2136) { break 2; }
} while (false);
$l4 = 0.0;
} while (false);
__storeF64((($l40 + $l6) & 0xFFFFFFFF), $l4);
__storeI328((($l84 + $l9) & 0xFFFFFFFF), 1);
break 4;
} while (false);
$t2137 = ($l4 != $l4);
if ($t2137) { break 1; }
$t2138 = ($l15 != $l4);
if ($t2138) { break 2; }
$l4 = \unpack('e', \pack('q', ($l47 & (\unpack('q', \pack('e', $l15))[1]))))[1];
break 2;
} while (false);
$l4 = $l15;
} while (false);
__storeF64((($l93 + $l6) & 0xFFFFFFFF), $l4);
} while (false);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t2139 = !(($l35 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN));
if ($t2139) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t2140 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F507::run(($l11 + 11768) & 0xFFFFFFFF, $l9, $l4);
$l15 = 0.0;
$l60 = 0;
do {
$t2141 = __loadI328U((($l9 + 1464) & 0xFFFFFFFF));
$t2142 = $t2141;
if ($t2142) { break 1; }
$t2143 = __loadI328U((($l9 + 1680) & 0xFFFFFFFF));
$t2144 = (($t2143 & 255) === 0);
if ($t2144) { break 1; }
$t2145 = __loadI328U((($l9 + 1632) & 0xFFFFFFFF));
$t2146 = (($t2145 & 255) === 0);
if ($t2146) { break 1; }
if (($addr = $l9 + 3092) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2147 = \ord($__bloodpdfEngineM[$addr]);
$l46 = $t2147;
$t2148 = ((((((($l46 === 7)) ? $l32 : $l46) + 4294967294) & 0xFFFFFFFF) & 255) < 5);
if ($t2148) { break 1; }
F142::run(($l11 + 920) & 0xFFFFFFFF, $l9, $l4);
if (($addr = $l11 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2149 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t2149;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2150 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t2150;
F143::run(($l11 + 920) & 0xFFFFFFFF, $l9);
do {
do {
if (($addr = $l11 + 11792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2151 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2152 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2153 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t2153;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2154 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t2154;
$l114 = (($l17 + $l18) + $l26) + $l71;
$l15 = (($l4 - $t2151) - $t2152) - $l114;
$t2155 = (((int)(($l15 >= (0.0)))) === 0);
if ($t2155) { break 1; }
$t2156 = ($l15 != (0.0));
if ($t2156) { break 2; }
} while (false);
$l15 = 0.0;
} while (false);
$t2157 = F510::run($l9, $l15, $l4, $l18, $l17, $l71, $l26);
$l15 = $l114 + $t2157;
$l60 = 1;
} while (false);
do {
do {
do {
$t2158 = (($l36 & 1) === 0);
if ($t2158) { break 1; }
__storeI32($l11 + 4268, 0);
if (($addr = $l11 + 18952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t2159;
$l9 = (int)(($l35 === 0));
__storeI64($l11 + 4280, ($l9) ? 0 : -5764607523034234880);
if (($addr = $l11 + 18936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = (int)(($l35 < -6917529027641081856));
__storeI32($l11 + 4264, ($l46) ? (($l11 + 18936) & 0xFFFFFFFF) : $t2160);
if (($addr = $l11 + 18944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 4272, ($l46) ? (((($l35 >> 56) & 255)) & 31) : $t2161);
$t2162 = ($l9 === 0);
if ($t2162) { break 2; }
break 3;
} while (false);
__storeI32($l11 + 4268, 0);
if (($addr = $l11 + 18928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t2163;
$l9 = (int)(($l35 === 0));
__storeI64($l11 + 4280, ($l9) ? 0 : -5764607523034234880);
if (($addr = $l11 + 18912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = (int)(($l35 < -6917529027641081856));
__storeI32($l11 + 4264, ($l46) ? (($l11 + 18912) & 0xFFFFFFFF) : $t2164);
if (($addr = $l11 + 18920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 4272, ($l46) ? (((($l35 >> 56) & 255)) & 31) : $t2165);
$t2166 = $l9;
if ($t2166) { break 2; }
} while (false);
F73::run(($l11 + 4264) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 4280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 11760, $t2167);
if (($addr = $l11 + 4272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 11752, $t2168);
if (($addr = $l11 + 4264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 11744, $t2169);
F1532::run(($l11 + 8336) & 0xFFFFFFFF, $l1, $l2, $l7, $l6, ($l11 + 11744) & 0xFFFFFFFF, $l4, $l10, ($l11 + 22440) & 0xFFFFFFFF, $l60, $l15, 0, 0.0);
$l15 = $l10;
if (($addr = $l11 + 11760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2171 = ($t2170 < 1);
if ($t2171) { break 3; }
F64::run(($l11 + 11744) & 0xFFFFFFFF);
$l15 = $l10;
break 3;
} while (false);
F48::run(865874381, 1744);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2172;
F873::run(($l11 + 368) & 0xFFFFFFFF, $l19, $l6);
do {
do {
do {
do {
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = $l6;
$t2174 = !(($l62 ^ \PHP_INT_MIN) < ($t2173 ^ \PHP_INT_MIN));
if ($t2174) { break 1; }
$l99 = (($l7 * 3128) & 0xFFFFFFFF);
$l9 = ($l9 + $l99) & 0xFFFFFFFF;
if (($addr = $l11 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t2175;
if (($addr = $l11 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l77 = $t2176;
if (($addr = $l11 + 372) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2177 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l60 = $t2177;
if (($addr = $l11 + 368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2178 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 4096, $t2178);
__storeI32($l11 + 4100, $l60);
__storeI64($l11 + 4104, $l77);
__storeI64($l11 + 4112, $l56);
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2179 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2180 = __loadI328U((((($t2179 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t2181 = F1166::run(($l11 + 4096) & 0xFFFFFFFF, $t2180);
$l60 = $t2181;
do {
$t2182 = ($l56 < 1);
if ($t2182) { break 1; }
F64::run(($l11 + 4096) & 0xFFFFFFFF);
} while (false);
F507::run(($l11 + 920) & 0xFFFFFFFF, $l9, $l4);
$l17 = 0.0;
$l44 = 0;
do {
$t2183 = __loadI328U((($l9 + 1464) & 0xFFFFFFFF));
$t2184 = ($t2183 === 0);
if ($t2184) { break 1; }
$l49 = 0;
break 5;
} while (false);
$l36 = ($l9 + 1632) & 0xFFFFFFFF;
$l58 = ($l9 + 1680) & 0xFFFFFFFF;
$l46 = 1;
$l84 = $l60;
do {
do {
do {
if (($addr = $l9 + 3092) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2185 = \ord($__bloodpdfEngineM[$addr]);
$l49 = $t2185;
$l49 = ((($l49 === 7)) ? $l32 : $l49) & 255;
$t2186 = $l49;
if ($t2186 === 0) { break 2; } elseif ($t2186 === 1) { break 3; } else { break 1; }
} while (false);
$l84 = $l60 | ((int)(($l49 !== 7)));
} while (false);
$l46 = $l84 ^ 1;
} while (false);
if (($addr = $l11 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2187 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t2187;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2188 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t2188;
if (($addr = $l36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2189 = \ord($__bloodpdfEngineM[$addr]);
$l49 = $t2189;
if (($addr = $l58) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2190 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t2190;
F142::run(($l11 + 920) & 0xFFFFFFFF, $l9, $l4);
if (($addr = $l11 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2191 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t2191;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2192 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l114 = $t2192;
F143::run(($l11 + 920) & 0xFFFFFFFF, $l9);
if (($addr = $l11 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2193 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l133 = $t2193;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2194 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l137 = $t2194;
do {
$t2195 = (($l46 & 1) === 0);
if ($t2195) { break 1; }
$t2196 = (($l36 & 255) === 0);
if ($t2196) { break 1; }
$t2197 = $l49 & 255;
if ($t2197) { break 3; }
} while (false);
$l49 = 0;
$t2198 = $l60 & 1;
if ($t2198) { break 4; }
F942::run(($l11 + 920) & 0xFFFFFFFF, $l1, $l2, $l6, 0);
$l17 = 0.0;
$l136 = 0.0;
do {
$t2199 = (((int)(($l18 >= (0.0)))) === 0);
if ($t2199) { break 1; }
$l136 = $l18;
$t2200 = ($l18 != (0.0));
if ($t2200) { break 1; }
$l136 = 0.0;
} while (false);
do {
$t2201 = (((int)(($l26 >= (0.0)))) === 0);
if ($t2201) { break 1; }
$l17 = $l26;
$t2202 = ($l26 != (0.0));
if ($t2202) { break 1; }
$l17 = 0.0;
} while (false);
$l15 = 0.0;
do {
if (($addr = $l11 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2203 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l134 = $l136 + $l17;
$l17 = $t2203 - $l134;
$t2204 = (((int)(($l17 >= (0.0)))) === 0);
if ($t2204) { break 1; }
$l15 = $l17;
$t2205 = ($l17 != (0.0));
if ($t2205) { break 1; }
$l15 = 0.0;
} while (false);
$l15 = (($l15 <= (0.0))) ? $l15 : ((\ceil((($l15 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
do {
do {
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2206 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t2206 - $l134;
$t2207 = (((int)(($l17 >= (0.0)))) === 0);
if ($t2207) { break 1; }
$t2208 = ($l17 != (0.0));
if ($t2208) { break 2; }
} while (false);
$l17 = 0.0;
} while (false);
$l136 = $l15;
do {
$l17 = (($l17 <= (0.0))) ? $l17 : ((\ceil((($l17 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
$t2209 = ($l15 > $l17);
if ($t2209) { break 1; }
do {
$t2210 = ($l15 == $l17);
if ($t2210) { break 1; }
$l136 = $l17;
break 2;
} while (false);
$l136 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
do {
do {
$l17 = $l4 - $l134;
$t2211 = (((int)(($l17 >= (0.0)))) === 0);
if ($t2211) { break 1; }
$t2212 = ($l17 != (0.0));
if ($t2212) { break 2; }
} while (false);
$l17 = 0.0;
} while (false);
do {
$t2213 = ($l15 > $l17);
if ($t2213) { break 1; }
do {
$t2214 = ($l15 == $l17);
if ($t2214) { break 1; }
$l15 = $l17;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
$t2215 = ($l15 < $l136);
if ($t2215) { break 3; }
$t2216 = ($l136 != $l136);
if ($t2216) { break 3; }
do {
$t2217 = ($l15 == $l136);
if ($t2217) { break 1; }
$l15 = $l136;
break 4;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l136))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
break 3;
} while (false);
F48::run(865874381, 1864);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = ($l4 - $l18) - $l26;
} while (false);
do {
do {
$l17 = (($l71 + $l114) + $l133) + $l137;
$l15 = $l15 - $l17;
$t2218 = (((int)(($l15 >= (0.0)))) === 0);
if ($t2218) { break 1; }
$t2219 = ($l15 != (0.0));
if ($t2219) { break 2; }
} while (false);
$l15 = 0.0;
} while (false);
$t2220 = F1533::run($l1, $l2, $l6, $l9, $l15, $l4, $l114, $l71, $l137, $l133, $l26, $l18);
$l17 = $l17 + $t2220;
$l49 = 1;
} while (false);
if (($addr = $l9 + 3108) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2221 = \ord($__bloodpdfEngineM[$addr]);
$l46 = $t2221;
$l58 = (int)(($l46 === 2));
do {
do {
$t2222 = F1514::run($l9);
$t2223 = $t2222 & 1;
if ($t2223) { break 1; }
$l36 = 0;
$l15 = $l10;
break 2;
} while (false);
$l36 = 0;
$l15 = $l10;
if (($addr = $l1 + 3572) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2224 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2225 = ($t2224 > 5);
if ($t2225) { break 1; }
if (($addr = $l11 + 22184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2226 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t2227;
F1505::run(($l11 + 11672) & 0xFFFFFFFF, $l98, $l65, $l57, $l38, (($l56 === 0)) ? 1298688 : $t2226, $l56);
$l15 = -1.0;
do {
$t2228 = ($l75 !== 1);
if ($t2228) { break 1; }
F1534::run(($l11 + 352) & 0xFFFFFFFF, ($l11 + 11672) & 0xFFFFFFFF, $l21, $l23);
if (($addr = $l11 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2229 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (($t2230 === 0)) ? (-1.0) : $t2229;
} while (false);
$l44 = (int)(($l15 < (0.0)));
$l58 = ((int)(($l46 === 2))) & $l44;
$l36 = $l60 & $l44;
} while (false);
$l60 = 0;
$l46 = 0;
do {
if (($addr = $l9 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2231 = \ord($__bloodpdfEngineM[$addr]);
$l84 = (int)((($t2231 & 30) !== 6));
$t2232 = $l84;
if ($t2232) { break 1; }
if (($addr = $l9 + 3077) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2233 = \ord($__bloodpdfEngineM[$addr]);
$l46 = $t2233;
} while (false);
do {
$t2234 = $l84;
if ($t2234) { break 1; }
if (($addr = $l9 + 3078) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2235 = \ord($__bloodpdfEngineM[$addr]);
$l60 = $t2235;
} while (false);
do {
$t2236 = (($l46 & 1) === 0);
if ($t2236) { break 1; }
F497::run(($l11 + 8544) & 0xFFFFFFFF, $l1, $l7);
if (($addr = $l11 + 22256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2237 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 22264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t2238;
F1527::run(($l11 + 8544) & 0xFFFFFFFF, $l109, $l73, $l72, $l48, (($l56 === 0)) ? 1298688 : $t2237, $l56, $l59, $l47, $l4, $l16, (int)((($l28 & 255) !== 0)));
__copy($__bloodpdfEngineM, ($l11 + 920) & 0xFFFFFFFF, ($l11 + 8544) & 0xFFFFFFFF, 3128);
$t2239 = F139::run($l1, ($l11 + 920) & 0xFFFFFFFF);
$l84 = $t2239;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t2240;
$t2241 = !(($l62 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN));
if ($t2241) { break 4; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2242 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2242;
do {
if (($addr = $l1 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2244 = ($t2243 !== 0);
if ($t2244) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l56);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F527::run(($l11 + 920) & 0xFFFFFFFF, $l56, $l56, 1731748763);
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2245 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2245;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t2246;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1432, $t2247);
__storeI64($l1 + 1424, $l56);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l84);
} while (false);
do {
$t2248 = ($l36 === 0);
if ($t2248) { break 1; }
$t2249 = F1535::run($l1, $l7, 1);
$l84 = $t2249;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t2250;
$t2251 = !(($l62 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN));
if ($t2251) { break 5; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2252 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2252;
do {
if (($addr = $l1 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2254 = ($t2253 !== 0);
if ($t2254) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l56);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F527::run(($l11 + 920) & 0xFFFFFFFF, $l56, $l56, 1731748763);
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2255 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2255;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t2256;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1432, $t2257);
__storeI64($l1 + 1424, $l56);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l84);
} while (false);
if (($addr = $l1 + 3661) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2258 = \ord($__bloodpdfEngineM[$addr]);
$l84 = $t2258;
do {
$t2259 = ($l44 === 0);
if ($t2259) { break 1; }
__storeI328($l1 + 3661, 1);
} while (false);
if (($addr = $l1 + 3572) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2260 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t2260 + 1) & 0xFFFFFFFF;
$t2261 = ($l9 === 0);
if ($t2261) { break 5; }
__storeI32($l1 + 3572, $l9);
if (($addr = $l1 + 3584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2262 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2262;
$l44 = ($l9 + $l60) & 0xFFFFFFFF;
$t2263 = ($l44 < $l9);
if ($t2263) { break 6; }
__storeI32($l1 + 3584, $l44);
F317::run(($l11 + 8440) & 0xFFFFFFFF, $l1, $l2, $l6, $l4, $l15, ($l11 + 22440) & 0xFFFFFFFF, $l49, $l17);
if (($addr = $l1 + 3584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2264 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2264;
$l60 = ($l9 - $l60) & 0xFFFFFFFF;
$t2265 = ($l60 > $l9);
if ($t2265) { break 7; }
__storeI32($l1 + 3584, $l60);
if (($addr = $l1 + 3572) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2266 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2266;
$l60 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t2267 = ($l60 > $l9);
if ($t2267) { break 8; }
__storeI328($l1 + 3661, $l84);
__storeI32($l1 + 3572, $l60);
do {
$t2268 = ((($l36 | $l46) & 1) === 0);
if ($t2268) { break 1; }
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t2269;
$t2270 = !(($l62 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN));
if ($t2270) { break 10; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2271 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2271;
do {
if (($addr = $l1 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2273 = ($t2272 !== 0);
if ($t2273) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l56);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F527::run(($l11 + 920) & 0xFFFFFFFF, $l56, $l56, 1731748763);
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2274 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2274;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t2275;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1432, $t2276);
__storeI64($l1 + 1424, $l56);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
} while (false);
do {
$t2277 = ($l58 === 0);
if ($t2277) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2279 = !(($l35 ^ \PHP_INT_MIN) < ($t2278 ^ \PHP_INT_MIN));
if ($t2279) { break 11; }
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2280 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2281 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2281;
$t2282 = !(($l9 ^ \PHP_INT_MIN) < ($t2280 ^ \PHP_INT_MIN));
if ($t2282) { break 12; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2283 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2284 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2285 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t2286 = F1536::run(($t2283 + $l99) & 0xFFFFFFFF, ($t2284 + ((($l9 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF, $t2285);
F1518::run($l1, $l2, ($l11 + 8440) & 0xFFFFFFFF, $t2286);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 8336) & 0xFFFFFFFF, ($l11 + 8440) & 0xFFFFFFFF, 104);
} while (false);
$t2287 = F280::run(($l11 + 11976) & 0xFFFFFFFF, 112, 1731748763);
$l9 = $t2287;
__storeI328($l9, 1);
__copy($__bloodpdfEngineM, ($l9 + 8) & 0xFFFFFFFF, ($l11 + 8336) & 0xFFFFFFFF, 104);
if (($addr = $l11 + 11984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = (\is_int($v64 = $t2288 + 1) ? $v64 : __add64($t2288, 1));
__storeI64($l11 + 11984, $l62);
F948::run(($l11 + 11928) & 0xFFFFFFFF, $l15);
continue 1;
}
} while (false);
F48::run(865874381, 2142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2158);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 2185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 2192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 2210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 2217);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2243);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2251);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$l14 = ($l14 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(865874381, 278);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 246);
throw new \RuntimeException('wasm trap: unreachable');
}
}
