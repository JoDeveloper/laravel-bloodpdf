<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1798 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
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
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0.0;
$l75 = 0.0;
$l76 = 0;
$l77 = 0;
$l78 = 0.0;
$l79 = 0.0;
$l80 = 0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0.0;
$l87 = 0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0.0;
$l91 = 0.0;
$l92 = 0;
$l93 = 0;
$l94 = 0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0.0;
$l100 = 0;
$l101 = 0;
$l102 = 0;
$l103 = 0;
$l104 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 11952) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
__storeI64($l11 + 4688, 0);
__storeI64($l11 + 4680, 0);
__storeI64($l11 + 4672, 0);
__storeI64($l11 + 4664, 0);
$l12 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $l3;
$t1 = !(($l13 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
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
$l14 = $l12;
$t5 = !(($l14 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t6 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l11 + 11920) & 0xFFFFFFFF, $l15, $l4);
F143::run(($l11 + 11888) & 0xFFFFFFFF, $l15);
F507::run(($l11 + 11856) & 0xFFFFFFFF, $l15, $l4);
if (($addr = $l11 + 11904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t7;
if (($addr = $l11 + 11888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t8;
if (($addr = $l11 + 11936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t9;
if (($addr = $l11 + 11920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t10;
$l20 = ($l1 + 1472) & 0xFFFFFFFF;
F937::run(($l11 + 560) & 0xFFFFFFFF, $l20, $l3, $l6);
if (($addr = $l11 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 11848, $t11);
if (($addr = $l11 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 11840, $t12);
if (($addr = $l11 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 11832, $t13);
F1480::run(($l11 + 544) & 0xFFFFFFFF, $l1, $l2, $l3, $l15, ($l11 + 11920) & 0xFFFFFFFF, ($l11 + 11888) & 0xFFFFFFFF, $l4, $l5, $l7, $l8, ($l11 + 11856) & 0xFFFFFFFF);
$l21 = $l16 + ($l17 + ($l19 + $l18));
$l22 = 1;
if (($addr = $l11 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t14;
if (($addr = $l11 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t15;
do {
do {
$t16 = (($l9 & 255) !== 1);
if ($t16) { break 1; }
$l25 = 0.0;
$l26 = 0;
$l27 = $l10 - $l21;
$t17 = (((int)(($l27 >= (0.0)))) === 0);
if ($t17) { break 4; }
$l25 = 0.0;
$l22 = 1;
$t18 = ($l27 == (0.0));
if ($t18) { break 4; }
break 2;
} while (false);
F508::run(($l11 + 528) & 0xFFFFFFFF, ($l15 + 1472) & 0xFFFFFFFF, $l5);
do {
if (($addr = $l11 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$l22 = 1;
$l26 = 0;
$t21 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
if (($addr = $l11 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = F1188::run($t21, \unpack('e', \pack('q', $t22))[1], $l19, $l18, $l17, $l16);
$t24 = F1113::run($l15, $t23, $l5, $l19, $l18, $l17, $l16);
$l27 = $t24;
break 2;
} while (false);
if (($addr = $l11 + 11928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1481::run(($l11 + 512) & 0xFFFFFFFF, $l15, $l24, $t25, $t26, $t27, $t28);
do {
if (($addr = $l11 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 === 1);
if ($t30) { break 1; }
$l25 = 0.0;
$l22 = 0;
$l26 = 1;
$l27 = -1.0;
break 5;
} while (false);
$l22 = 1;
$l26 = 0;
$t31 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
if (($addr = $l11 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = F1188::run($t31, \unpack('e', \pack('q', $t32))[1], $l19, $l18, $l17, $l16);
$t34 = F1113::run($l15, $t33, $l5, $l19, $l18, $l17, $l16);
$l27 = $t34;
} while (false);
$l25 = $l27;
break 3;
} while (false);
F48::run(269434734, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = 0.0;
} while (false);
do {
do {
do {
do {
if (($addr = $l15 + 3070) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t35;
$t36 = $l9;
if ($t36) { break 1; }
if (($addr = $l15 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t37;
break 2;
} while (false);
if (($addr = $l15 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t38;
$t39 = ($l9 !== 1);
if ($t39) { break 2; }
} while (false);
$l29 = $l28 ^ ((int)(($l9 !== 0)));
$l6 = 1;
break 2;
} while (false);
$l29 = (int)(($l9 === 3));
$l6 = 0;
} while (false);
if (($addr = $l15 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t40 + ($l24 * (__fdiv($t41, (100.0))));
do {
do {
$t42 = ($l22 === 0);
if ($t42) { break 1; }
if (($addr = $l15 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t43 + ($l25 * (__fdiv($t44, (100.0))));
break 2;
} while (false);
if (($addr = $l15 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t45;
} while (false);
$l30 = 0;
$t46 = F619::run(($l6) ? $l4 : $l16);
$l31 = $t46;
$t47 = F619::run(($l6) ? $l16 : $l4);
$l32 = $t47;
do {
do {
$t48 = ($l26 === 0);
if ($t48) { break 1; }
if (($addr = $l15 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$t50 = $t49;
if ($t50) { break 1; }
F508::run(($l11 + 496) & 0xFFFFFFFF, ($l15 + 1568) & 0xFFFFFFFF, $l5);
if (($addr = $l11 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = (int)(($t51 !== 0));
$t52 = $l6 | $l33;
if ($t52) { break 2; }
F508::run(($l11 + 480) & 0xFFFFFFFF, ($l15 + 1544) & 0xFFFFFFFF, $l5);
if (($addr = $l11 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = (int)(($t53 === 0));
$l33 = 0;
break 2;
} while (false);
$l33 = 1;
} while (false);
if (($addr = $l15 + 3072) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t54;
if (($addr = $l15 + 3090) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
$l35 = $t55;
if (($addr = $l15 + 3073) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t56;
if (($addr = $l15 + 3071) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$l37 = $t57;
$t58 = F154::run($l15);
$l38 = $t58;
__storeI64($l11 + 11824, 0);
__storeI64($l11 + 11816, 0);
__storeI64($l11 + 11808, 0);
__storeI64($l11 + 11784, 0);
__storeI64($l11 + 11792, 0);
__storeI64($l11 + 11800, 0);
__storeI64($l11 + 11760, 0);
__storeI64($l11 + 11768, 0);
__storeI64($l11 + 11776, 0);
__storeI64($l11 + 11752, 0);
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = !(($l14 ^ \PHP_INT_MIN) < ($t59 ^ \PHP_INT_MIN));
if ($t60) { break 1; }
$l39 = ($l11 + 816) & 0xFFFFFFFF;
$l8 = ($l6) ? $l24 : $l25;
$l40 = ($l1 + 3200) & 0xFFFFFFFF;
$l41 = ($l1 + 3176) & 0xFFFFFFFF;
$l42 = $l6 ^ 1;
if (($addr = $l1 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = $t61;
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t62;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l45 = (($l12 * 3128) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 8624) & 0xFFFFFFFF, ($t63 + $l45) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 8624) & 0xFFFFFFFF);
$t64 = F1487::run($l1, $l3, ($l11 + 8624) & 0xFFFFFFFF, $l24, $l22, $l25);
$l46 = $t64;
$t65 = F1354::run($l1, ($l11 + 8624) & 0xFFFFFFFF, $l3);
$l47 = $t65;
F865::run(($l11 + 8624) & 0xFFFFFFFF);
F1795::run($l1, $l2, $l3, 1, $l6, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, ($l11 + 11752) & 0xFFFFFFFF, ($l11 + 11808) & 0xFFFFFFFF);
F1490::run(($l11 + 8600) & 0xFFFFFFFF, $l1, $l3);
$l17 = (($l24 < (1.0))) ? (1.0) : ((($l24 != $l24)) ? (1.0) : $l24);
$l48 = $l30 ^ 1;
$l49 = ($l1 + 1752) & 0xFFFFFFFF;
$l50 = ($l1 + 3080) & 0xFFFFFFFF;
$l51 = ((int)((($l37 & 255) === 0))) & $l22;
$l52 = \unpack('q', \pack('e', $l24))[1];
$l53 = ($l11 + 872) & 0xFFFFFFFF;
$l54 = ((($l11 + 776) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF;
$l55 = ($l11 + 844) & 0xFFFFFFFF;
$l56 = (($l11 + 776) & 0xFFFFFFFF) | 4;
$l57 = ($l11 + 6784) & 0xFFFFFFFF;
$l58 = ($l11 + 6808) & 0xFFFFFFFF;
$l59 = ($l11 + 5096) & 0xFFFFFFFF;
$l60 = ($l11 + 6736) & 0xFFFFFFFF;
$l61 = ($l11 + 6856) & 0xFFFFFFFF;
$l62 = ($l11 + 6832) & 0xFFFFFFFF;
$l63 = ($l11 + 6760) & 0xFFFFFFFF;
$l64 = ($l11 + 7312) & 0xFFFFFFFF;
if (($addr = $l11 + 8608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t66;
$l66 = ($l11 + 6896) & 0xFFFFFFFF;
$l67 = ($l11 + 6968) & 0xFFFFFFFF;
$l15 = 0;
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
do {
$t67 = ($l65 === 0);
if ($t67) { break 1; }
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t70 = __loadI32((($t69 + $l15) & 0xFFFFFFFF));
$l9 = $t70;
$l68 = $l9;
$t71 = (($l68 ^ \PHP_INT_MIN) < ($t68 ^ \PHP_INT_MIN));
if ($t71) { break 2; }
F48::run(269434734, 280);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l11 + 8616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t73 = ($t72 === 0);
if ($t73) { break 1; }
$t74 = __loadI6432U($l11 + 8600);
F85::run($t74);
} while (false);
$l54 = 0;
F1795::run($l1, $l2, $l3, 0, $l6, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, ($l11 + 11752) & 0xFFFFFFFF, ($l11 + 11808) & 0xFFFFFFFF);
if (($addr = $l11 + 11808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = $t75;
if (($addr = $l11 + 11816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t76;
$t77 = ($l30 === 0);
if ($t77) { break 3; }
$l4 = (((1 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN))) ? ($l31 * (__u64tof(((\is_int($v64 = $l70 + -1) ? $v64 : __add64($l70, -1)))))) : (0.0);
$l15 = ($l69 + 104) & 0xFFFFFFFF;
$l65 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t78 = ($l65 === 0);
if ($t78) { break 3; }
$t79 = __loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t80 = __loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $l4 + (($t79 + $t80) + $t81);
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : __add64($l65, -1));
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t82 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t83 = \ord($__bloodpdfEngineM[$addr]);
$l69 = $t83;
$t84 = ($l69 + 4294967294) & 0xFFFFFFFF;
if ($t84 === 0) { break 1; } elseif ($t84 === 1) { break 18; } else { break 2; }
} while (false);
F471::run(($l11 + 456) & 0xFFFFFFFF, $l20, $l9);
if (($addr = $l11 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t85;
__storeI64($l11 + 8592, $l68);
if (($addr = $l11 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8584, $t86);
if (($addr = $l11 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8576, $t87);
do {
$t88 = F1491::run(($l11 + 8576) & 0xFFFFFFFF);
$t89 = (($t88 & 1) === 0);
if ($t89) { break 1; }
$t90 = ($l68 < 1);
if ($t90) { break 18; }
F64::run(($l11 + 8576) & 0xFFFFFFFF);
break 18;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t92 = !(($l14 ^ \PHP_INT_MIN) < ($t91 ^ \PHP_INT_MIN));
if ($t92) { break 7; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t93 + $l45) & 0xFFFFFFFF;
if (($addr = $l7 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t94 = \ord($__bloodpdfEngineM[$addr]);
F1488::run(($l11 + 432) & 0xFFFFFFFF, ($l11 + 8576) & 0xFFFFFFFF, $t94);
if (($addr = $l11 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t95;
if (($addr = $l11 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t96;
if (($addr = $l11 + 436) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = $t97;
if (($addr = $l11 + 432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l72 = $t98;
do {
if (($addr = $l11 + 8592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t100 = ($t99 < 1);
if ($t100) { break 1; }
F64::run(($l11 + 8576) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 8568, $l68);
__storeI64($l11 + 8560, $l71);
__storeI32($l11 + 8556, $l69);
__storeI32($l11 + 8552, $l72);
do {
do {
$t101 = ($l6 === 0);
if ($t101) { break 1; }
F1541::run(($l11 + 776) & 0xFFFFFFFF, $l2, ($l11 + 8552) & 0xFFFFFFFF, $l7);
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t102;
break 2;
} while (false);
__storeI64($l11 + 8544, 0);
__storeI64($l11 + 8536, 0);
__storeI64($l11 + 8528, 0);
F1212::run(($l11 + 8528) & 0xFFFFFFFF, $l2, ($l11 + 8552) & 0xFFFFFFFF, $l7, $l12, 0, ($l11 + 11832) & 0xFFFFFFFF);
if (($addr = $l1 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8520, $t103);
if (($addr = $l1 + 1880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8512, $t104);
if (($addr = $l1 + 1856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8504, $t105);
if (($addr = $l1 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8496, $t106);
if (($addr = $l1 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8488, $t107);
if (($addr = $l1 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8480, $t108);
if (($addr = $l1 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8472, $t109);
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t110;
if (($addr = $l11 + 8544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 792, $t111);
if (($addr = $l11 + 8536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 784, $t112);
if (($addr = $l11 + 8528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 776, $t113);
F1187::run(($l11 + 8440) & 0xFFFFFFFF, $l1, $l2, ($l11 + 776) & 0xFFFFFFFF, 0.0, 0.0, $l17, $l12);
if (($addr = $l11 + 8464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t114;
if (($addr = $l11 + 8440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2314::run($t115, $t116, $t117);
F457::run($l49, ($l11 + 8472) & 0xFFFFFFFF);
F458::run($l50, $l68);
} while (false);
$l16 = 0.0;
$t118 = F1492::run($l1, $l12);
$l7 = $t118;
do {
$t119 = (((int)(($l4 >= (0.0)))) === 0);
if ($t119) { break 1; }
$l16 = $l4;
$t120 = ($l4 != (0.0));
if ($t120) { break 1; }
$l16 = 0.0;
} while (false);
__storeI64($l54, 0);
__storeI64($l54 + 8, 0);
__storeI32($l54 + 16, 0);
if (($addr = $l11 + 8568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 792, $t121);
if (($addr = $l11 + 8560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 784, $t122);
if (($addr = $l11 + 8552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 776, $t123);
__storeI32($l11 + 912, $l9);
__storeI32($l11 + 800, 1097352);
__storeI32($l11 + 916, $l7);
__storeI64($l11 + 920, 4294967296);
__storeI64($l11 + 864, 4741671816366391296);
__storeI64($l11 + 856, 0);
__storeF64($l11 + 848, $l4);
__storeF64($l11 + 840, $l16);
__storeF64($l11 + 832, $l4);
if (($addr = $l11 + 11752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t124;
__storeI64($l11 + 824, $l68);
__storeI64($l53 + 16, 0);
__storeI64($l53 + 8, 0);
__storeI64($l53, 0);
__storeI3216($l11 + 928, 0);
__storeI64($l11 + 896, 4607182418800017408);
__storeI64($l11 + 904, 0);
F1796::run(($l11 + 11808) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF);
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
$t125 = ($l68 === 0);
if ($t125) { break 6; }
__storeI64($l11 + 11752, $l68);
break 17;
} while (false);
if (($addr = $l7 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t126 = \ord($__bloodpdfEngineM[$addr]);
$l72 = $t126;
F873::run(($l11 + 408) & 0xFFFFFFFF, $l20, $l9);
if (($addr = $l11 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t127;
__storeI64($l11 + 8432, $l71);
if (($addr = $l11 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8424, $t128);
if (($addr = $l11 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8416, $t129);
do {
do {
$t130 = ($l69 !== 1);
if ($t130) { break 1; }
$t131 = F1353::run(($l11 + 8416) & 0xFFFFFFFF);
$t132 = (($t131 & 1) === 0);
if ($t132) { break 2; }
} while (false);
$t133 = ($l71 < 1);
if ($t133) { break 17; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
break 17;
} while (false);
$l7 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t135 = !(($l68 ^ \PHP_INT_MIN) < ($t134 ^ \PHP_INT_MIN));
if ($t135) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t137 = __loadI32((($t136 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t137;
} while (false);
do {
$t138 = F1001::run($l1, $l7, $l24, $l27, $l42);
$l69 = $t138;
$t139 = ($l69 === $l7);
if ($t139) { break 1; }
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t140;
$t141 = !(($l68 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t141) { break 5; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t142;
do {
if (($addr = $l1 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t144 = ($t143 !== 0);
if ($t144) { break 1; }
__storeI64($l11 + 792, 0);
__storeI64($l11 + 784, $l73);
__storeI32($l11 + 780, 0);
__storeI32($l11 + 776, $l7);
F527::run(($l11 + 776) & 0xFFFFFFFF, $l73, $l73, 538869469);
if (($addr = $l11 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t145;
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t146;
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1432, $t147);
__storeI64($l1 + 1424, $l68);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l7);
} while (false);
__storeI32((($l7 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l69);
$l7 = $l69;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $l7;
$t149 = !(($l68 ^ \PHP_INT_MIN) < ($t148 ^ \PHP_INT_MIN));
if ($t149) { break 3; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = (($l7 * 3128) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 776) & 0xFFFFFFFF, ($t150 + $l69) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 776) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 5288) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF, 3128);
do {
if (($addr = $l11 + 8323) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t151 = \ord($__bloodpdfEngineM[$addr]);
$t152 = ($t151 !== 20);
if ($t152) { break 1; }
F865::run(($l11 + 5288) & 0xFFFFFFFF);
$t153 = ($l71 < 1);
if ($t153) { break 17; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
break 17;
} while (false);
do {
do {
do {
if (($addr = $l11 + 8324) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t154 = \ord($__bloodpdfEngineM[$addr]);
$t155 = ($t154 + 4294967294) & 0xFFFFFFFF;
if ($t155 === 0) { break 2; } elseif ($t155 === 1) { break 1; } else { break 3; }
} while (false);
F865::run(($l11 + 5288) & 0xFFFFFFFF);
do {
$t156 = ($l71 < 1);
if ($t156) { break 1; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t157;
if (($addr = $l11 + 11848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 16, $t158);
if (($addr = $l11 + 11832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39, $t159);
if (($addr = $l11 + 11840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 8, $t160);
__storeI328($l11 + 776, 0);
do {
do {
if (($addr = $l11 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t161;
$t162 = ($l71 > 0);
if ($t162) { break 1; }
$t163 = ($l71 !== -5764607523034234880);
if ($t163) { break 2; }
} while (false);
F73::run($l39);
} while (false);
__storeI32($l11 + 896, $l9);
__storeI3216($l11 + 908, 0);
__storeI32($l11 + 840, 1097352);
__storeI64($l11 + 900, 0);
__fill($__bloodpdfEngineM, $l55, 0, 52);
F485::run($l40, ($l11 + 776) & 0xFFFFFFFF);
$t164 = F74::run(($l11 + 11760) & 0xFFFFFFFF, 16, 538869469);
$l7 = $t164;
__storeI32($l7 + 8, $l9);
__storeI64($l7, $l68);
break 18;
} while (false);
F865::run(($l11 + 5288) & 0xFFFFFFFF);
do {
$t165 = ($l71 < 1);
if ($t165) { break 1; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t166;
if (($addr = $l11 + 11848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 16, $t167);
if (($addr = $l11 + 11832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39, $t168);
if (($addr = $l11 + 11840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 8, $t169);
__storeI328($l11 + 776, 0);
do {
do {
if (($addr = $l11 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t170;
$t171 = ($l71 > 0);
if ($t171) { break 1; }
$t172 = ($l71 !== -5764607523034234880);
if ($t172) { break 2; }
} while (false);
F73::run($l39);
} while (false);
__storeI32($l11 + 896, $l9);
__storeI3216($l11 + 908, 0);
__storeI32($l11 + 840, 1097352);
__storeI64($l11 + 900, 0);
__fill($__bloodpdfEngineM, $l55, 0, 52);
F485::run($l41, ($l11 + 776) & 0xFFFFFFFF);
$t173 = F74::run(($l11 + 11784) & 0xFFFFFFFF, 16, 538869469);
$l7 = $t173;
__storeI32($l7 + 8, $l9);
__storeI64($l7, $l68);
break 17;
} while (false);
F142::run(($l11 + 5256) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF, $l24);
F143::run(($l11 + 5224) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF);
F507::run(($l11 + 776) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF, $l24);
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = $t174;
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l75 = $t175;
$l76 = $l6 & 1;
$t176 = __loadI328U((((($l11 + 5288) & 0xFFFFFFFF) + (($l76) ? 1632 : 1656)) & 0xFFFFFFFF));
$l77 = $t176;
if (($addr = $l11 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l78 = $t177;
if (($addr = $l11 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l79 = $t178;
$t179 = __loadI328U((($l76) ? $l67 : $l66));
$l80 = $t179;
if (($addr = $l11 + 5256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l81 = $t180;
if (($addr = $l11 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l82 = $t181;
if (($addr = $l11 + 5224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l83 = $t182;
if (($addr = $l11 + 5240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l84 = $t183;
$l10 = (($l81 + $l82) + $l83) + $l84;
if (($addr = $l11 + 8152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l85 = $t184;
if (($addr = $l11 + 8144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l86 = $t185;
if (($addr = $l11 + 8280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l87 = $t186;
do {
do {
do {
do {
do {
do {
do {
do {
$t187 = ($l6 === 0);
if ($t187) { break 1; }
if (($addr = $l11 + 5280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l88 = $t188;
if (($addr = $l11 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l89 = $t189;
$l4 = $l88 + $l89;
if (($addr = $l11 + 5248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l90 = $t190;
if (($addr = $l11 + 5232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l91 = $t191;
$t192 = F483::run($l20, $l9, 1233192);
$t193 = $t192 & 1;
if ($t193) { break 2; }
$t194 = F1225::run(($l11 + 8416) & 0xFFFFFFFF, $l72);
$t195 = (($t194 & 1) === 0);
if ($t195) { break 19; }
if (($addr = $l11 + 6752) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t196 = \ord($__bloodpdfEngineM[$addr]);
$t197 = (($t196 & 255) === 0);
if ($t197) { break 3; }
break 19;
} while (false);
do {
$t198 = ($l71 < 1);
if ($t198) { break 1; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 8325) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t199 = \ord($__bloodpdfEngineM[$addr]);
$l92 = $t199;
F508::run(($l11 + 392) & 0xFFFFFFFF, $l64, $l27);
if (($addr = $l11 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t200;
if (($addr = $l11 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l93 = $t201;
if (($addr = $l11 + 7328) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t202 = \ord($__bloodpdfEngineM[$addr]);
$l94 = $t202;
F508::run(($l11 + 376) & 0xFFFFFFFF, $l63, $l27);
if (($addr = $l11 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l95 = $t203;
if (($addr = $l11 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t204;
F508::run(($l11 + 360) & 0xFFFFFFFF, $l62, $l27);
if (($addr = $l11 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t205;
if (($addr = $l11 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l96 = $t206;
F508::run(($l11 + 344) & 0xFFFFFFFF, $l61, $l27);
if (($addr = $l11 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l97 = $t207;
if (($addr = $l11 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t208;
if (($addr = $l11 + 6848) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t209 = \ord($__bloodpdfEngineM[$addr]);
$t210 = $t209;
if ($t210) { break 3; }
$t211 = F923::run(($l11 + 5288) & 0xFFFFFFFF);
$t212 = $t211 & 1;
if ($t212) { break 3; }
$t213 = ($l93 === 0);
if ($t213) { break 4; }
$l98 = 1;
break 15;
} while (false);
if (($addr = $l11 + 6752) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t214 = \ord($__bloodpdfEngineM[$addr]);
$t215 = $t214;
if ($t215) { break 17; }
} while (false);
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t216;
do {
do {
$t217 = F483::run($l20, $l9, 1233192);
$t218 = (($t217 & 1) === 0);
if ($t218) { break 1; }
F1227::run(($l11 + 5120) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, $l27, 1244976, 0, 0.0);
break 2;
} while (false);
F1226::run(($l11 + 5120) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, $l27, 1244976, 0, 0.0);
} while (false);
F458::run($l50, $l68);
$l16 = 0.0;
$l18 = 0.0;
do {
$t219 = (((int)(($l79 >= (0.0)))) === 0);
if ($t219) { break 1; }
$l18 = $l79;
$t220 = ($l79 != (0.0));
if ($t220) { break 1; }
$l18 = 0.0;
} while (false);
if (($addr = $l11 + 5136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t221;
if (($addr = $l11 + 5152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 5160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 5168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t222, $t223, $t224);
$l18 = $l18 + $l19;
do {
$t225 = (((int)(($l75 >= (0.0)))) === 0);
if ($t225) { break 1; }
$l16 = $l75;
$t226 = ($l75 != (0.0));
if ($t226) { break 1; }
$l16 = 0.0;
} while (false);
__storeI64($l59, 0);
__storeI64($l59 + 8, 0);
__storeI328($l59 + 16, 0);
$l16 = $l18 + $l16;
__storeF64($l11 + 5088, $l16);
__storeF64($l11 + 5080, $l16);
break 17;
} while (false);
$t227 = (($l94 & 255) !== 9);
if ($t227) { break 2; }
$l98 = 0;
break 12;
} while (false);
$l98 = $l33 & ((int)(($l85 > (0.0))));
$t228 = (($l94 & 255) === 9);
if ($t228) { break 3; }
$t229 = $l98;
if ($t229) { break 3; }
$t230 = ($l71 === 0);
if ($t230) { break 2; }
break 10;
} while (false);
$t231 = (((int)((($l93 | $l71) === 0))) === 0);
if ($t231) { break 9; }
} while (false);
$l98 = 0;
} while (false);
$t232 = $l98 | $l48;
if ($t232) { break 8; }
$t233 = (($l94 & 255) === 9);
if ($t233) { break 8; }
$l98 = 0;
$t234 = ($l73 !== 0);
if ($t234) { break 8; }
$t235 = ($l70 !== 0);
if ($t235) { break 8; }
if (($addr = $l11 + 5624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t236 = \ord($__bloodpdfEngineM[$addr]);
$t237 = $t236 & 255;
if ($t237) { break 8; }
if (($addr = $l11 + 8216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t238;
F865::run(($l11 + 5288) & 0xFFFFFFFF);
$l72 = 1;
$l98 = 0;
$l16 = $l10;
$t239 = ($l18 <= (0.001));
if ($t239) { break 10; }
break 9;
} while (false);
$t240 = (((int)(($l4 < (0.0)))) === 0);
if ($t240) { break 1; }
$l15 = ($l69 + 153) & 0xFFFFFFFF;
$l65 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t241 = ($l65 === 0);
if ($t241) { break 2; }
do {
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t242 = \ord($__bloodpdfEngineM[$addr]);
$t243 = ($t242 !== 1);
if ($t243) { break 1; }
$l9 = ($l15 + 4294967199) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t244;
$t245 = __loadI32((($l15 + 4294967279) & 0xFFFFFFFF));
$t246 = F2101::run($l1, $l2, $t245, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF);
$l4 = $t246;
__storeF64($l9, $l4);
do {
do {
$l17 = $l4 - $l16;
$t247 = (((int)(($l17 >= (0.0)))) === 0);
if ($t247) { break 1; }
$t248 = ($l17 != (0.0));
if ($t248) { break 2; }
} while (false);
$l17 = 0.0;
} while (false);
__storeF64((($l15 + 4294967207) & 0xFFFFFFFF), $l17);
do {
$t249 = ($l16 > $l4);
if ($t249) { break 1; }
$t250 = ($l4 != $l4);
if ($t250) { break 1; }
do {
$t251 = ($l16 == $l4);
if ($t251) { break 1; }
$l16 = $l4;
break 2;
} while (false);
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
__storeF64((($l15 + 4294967215) & 0xFFFFFFFF), $l16);
} while (false);
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : __add64($l65, -1));
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l73 = (((1 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN))) ? $l70 : 1;
$l71 = -1;
$l68 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t252 = ($l68 === $l73);
if ($t252) { break 1; }
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
$l65 = $l71;
$l9 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t253 = ($l65 === 0);
if ($t253) { break 3; }
$l15 = ($l69 + $l9) & 0xFFFFFFFF;
$t254 = __loadI32((($l15 + 144) & 0xFFFFFFFF));
$t255 = __loadI32((($l15 + 304) & 0xFFFFFFFF));
$t256 = (($t254 >= 0x80000000 ? $t254 - 0x100000000 : $t254) <= ($t255 >= 0x80000000 ? $t255 - 0x100000000 : $t255));
if ($t256) { break 3; }
$l7 = ($l15 + 160) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l11 + 4888) & 0xFFFFFFFF, $l7, 160);
F2315::run(($l11 + 4888) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 616) & 0xFFFFFFFF, $l15, 160);
F2315::run(($l11 + 616) & 0xFFFFFFFF);
F2316::run($l7);
__copy($__bloodpdfEngineM, $l7, ($l11 + 616) & 0xFFFFFFFF, 160);
F2316::run($l15);
__copy($__bloodpdfEngineM, $l15, ($l11 + 4888) & 0xFFFFFFFF, 160);
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
$l9 = ($l9 + 4294967136) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
$t257 = ($l6 === 0);
if ($t257) { break 1; }
$l99 = $l25;
$l25 = $l24;
break 2;
} while (false);
do {
$t258 = $l26;
if ($t258) { break 1; }
$l99 = $l25;
break 2;
} while (false);
$l4 = (((1 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN))) ? ($l31 * (__u64tof(((\is_int($v64 = $l70 + -1) ? $v64 : __add64($l70, -1)))))) : (0.0);
$l15 = ($l69 + 104) & 0xFFFFFFFF;
$l65 = $l70;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t259 = ($l65 === 0);
if ($t259) { break 2; }
$t260 = __loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t261 = __loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $l4 + (($t260 + $t261) + $t262);
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : __add64($l65, -1));
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t264 = !(($l14 ^ \PHP_INT_MIN) < ($t263 ^ \PHP_INT_MIN));
if ($t264) { break 2; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t265 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1520::run(($l11 + 216) & 0xFFFFFFFF, $l15, $l4, $l5, $l21);
if (($addr = $l11 + 11904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t266;
if (($addr = $l11 + 11888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t267;
if (($addr = $l11 + 11936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t268;
if (($addr = $l11 + 11920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t269;
$l10 = $l4;
do {
if (($addr = $l11 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t270;
$t271 = ($l65 !== 1);
if ($t271) { break 1; }
$t272 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
if (($addr = $l11 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t274 = F1188::run($t272, \unpack('e', \pack('q', $t273))[1], $l19, $l18, $l17, $l16);
$l10 = $t274;
} while (false);
$t275 = F1113::run($l15, $l10, $l5, $l19, $l18, $l17, $l16);
$l99 = $t275;
do {
$t276 = ($l65 !== 0);
if ($t276) { break 1; }
$t277 = ($l99 != $l4);
if ($t277) { break 1; }
$l99 = $l25;
$l25 = $l8;
break 2;
} while (false);
$l27 = (($l65 === 0)) ? $l27 : $l99;
$l22 = 1;
$l25 = $l99;
} while (false);
__storeI64($l11 + 4880, 0);
__storeI64($l11 + 4872, 0);
__storeI64($l11 + 4864, 0);
$t278 = ($l70 === 0);
if ($t278) { break 3; }
do {
$t279 = (($l37 & 255) === 0);
if ($t279) { break 1; }
$t280 = (($l22 | $l6) === 0);
if ($t280) { break 1; }
$l7 = ($l69 + 104) & 0xFFFFFFFF;
$l17 = $l25 + (0.01);
$l68 = 0;
$l4 = 0.0;
$l71 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l73 = ((($l70 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))) ? $l68 : $l70;
$l15 = ($l7 + (__mul32((($l68 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l65 = $l68;
$t281 = ($l70 === $l65);
if ($t281) { break 1; }
$t282 = ($l73 === $l65);
if ($t282) { break 2; }
$l68 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
$t283 = __loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t284 = __loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = ($t283 + $t284) + $t285;
$l9 = (int)((($l71 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN)));
$t286 = ($l9 === 0);
if ($t286) { break 3; }
$t287 = (((int)(((($l31 + $l4) + $l16) > $l17))) === 0);
if ($t287) { break 3; }
__storeI64($l11 + 4032, $l65);
__storeI64($l11 + 4024, $l71);
F1017::run(($l11 + 4864) & 0xFFFFFFFF, ($l11 + 4024) & 0xFFFFFFFF);
$l4 = $l16;
$l71 = $l65;
continue 5;
} while (false);
$t288 = !(($l71 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t288) { break 8; }
__storeI64($l11 + 4008, $l71);
$l15 = ($l11 + 4008) & 0xFFFFFFFF;
break 7;
} while (false);
F48::run(269434734, 1589);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
$l4 = ($l4 + (($l9) ? $l31 : (0.0))) + $l16;
continue 1;
}
break;
}
} while (false);
__storeI64($l11 + 4040, 0);
$l15 = ($l11 + 4040) & 0xFFFFFFFF;
break 2;
} while (false);
F48::run(269434734, 1500);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l15 + 8, $l70);
F1017::run(($l11 + 4864) & 0xFFFFFFFF, $l15);
} while (false);
$l15 = $l37 & 255;
if (($addr = $l11 + 11920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t289;
if (($addr = $l11 + 11888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t290;
if (($addr = $l11 + 11944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t291;
if (($addr = $l11 + 11912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t292;
do {
do {
do {
if (($addr = $l11 + 4872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l100 = $t293;
$t294 = ($l100 !== 1);
if ($t294) { break 1; }
$l30 = ((int)(($l15 === 0))) | ((int)(($l35 < 2)));
break 2;
} while (false);
$l30 = 0;
$t295 = (((int)(($l100 === 0))) === 0);
if ($t295) { break 1; }
$l65 = 0;
$l58 = 1;
$l7 = 0;
break 2;
} while (false);
$l58 = 0;
F78::run(($l11 + 192) & 0xFFFFFFFF, 0, 0, 0, 24, $l100, 0, 538869469);
if (($addr = $l11 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t296;
if (($addr = $l11 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t297;
} while (false);
__storeI64($l11 + 4856, $l65);
$l65 = 0;
__storeI64($l11 + 4848, 0);
$l9 = 0;
__storeI32($l11 + 4844, 0);
__storeI32($l11 + 4840, $l7);
$l7 = 0;
$l68 = 0;
do {
$t298 = $l58;
if ($t298) { break 1; }
F78::run(($l11 + 168) & 0xFFFFFFFF, 0, 0, 0, 8, $l100, 0, 538869469);
if (($addr = $l11 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t299;
if (($addr = $l11 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t300;
} while (false);
__storeI64($l11 + 4832, $l68);
__storeI64($l11 + 4824, 0);
__storeI32($l11 + 4820, 0);
__storeI32($l11 + 4816, $l7);
do {
$t301 = $l58;
if ($t301) { break 1; }
F78::run(($l11 + 144) & 0xFFFFFFFF, 0, 0, 0, 8, $l100, 0, 538869469);
if (($addr = $l11 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t302;
if (($addr = $l11 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t303;
} while (false);
__storeI64($l11 + 4808, $l65);
$l65 = 0;
__storeI64($l11 + 4800, 0);
$l7 = 0;
__storeI32($l11 + 4796, 0);
__storeI32($l11 + 4792, $l9);
$l9 = 0;
$l68 = 0;
do {
$t304 = $l58;
if ($t304) { break 1; }
F78::run(($l11 + 120) & 0xFFFFFFFF, 0, 0, 0, 8, $l100, 0, 538869469);
if (($addr = $l11 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t305;
if (($addr = $l11 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t306;
} while (false);
$l63 = $l28 & $l42;
$l15 = (int)(($l15 === 2));
__storeI64($l11 + 4784, $l68);
__storeI64($l11 + 4776, 0);
__storeI32($l11 + 4772, 0);
__storeI32($l11 + 4768, $l9);
do {
$t307 = $l58;
if ($t307) { break 1; }
F78::run(($l11 + 96) & 0xFFFFFFFF, 0, 0, 0, 8, $l100, 0, 538869469);
if (($addr = $l11 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t308;
if (($addr = $l11 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t309;
} while (false);
$l67 = $l63 ^ $l15;
$l85 = $l16 + $l4;
$l74 = $l18 + $l17;
__storeI64($l11 + 4760, $l65);
__storeI64($l11 + 4752, 0);
__storeI32($l11 + 4748, 0);
__storeI32($l11 + 4744, $l7);
$l66 = $l22 & $l30;
$l57 = $l6 | $l22;
$l53 = ($l1 + 2000) & 0xFFFFFFFF;
$l26 = $l36 & 255;
$l64 = $l30 & ((int)(($l26 === 0)));
$l72 = (($l12 * 3128) & 0xFFFFFFFF);
$l101 = 0;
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
do {
do {
do {
do {
do {
do {
do {
$t310 = ($l101 === $l100);
if ($t310) { break 1; }
if (($addr = $l11 + 4872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t312 = !(($l101 ^ \PHP_INT_MIN) < ($t311 ^ \PHP_INT_MIN));
if ($t312) { break 2; }
if (($addr = $l11 + 4864) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t313 + (((($l101 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t314;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t315;
$l96 = (\is_int($v64 = $l65 - $l71) ? $v64 : __sub64($l65, $l71));
$t316 = (($l65 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN));
if ($t316) { break 3; }
$l101 = (\is_int($v64 = $l101 + 1) ? $v64 : __add64($l101, 1));
$l68 = ((($l65 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN))) ? $l71 : $l65;
$l65 = $l68;
if (($addr = $l11 + 11816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l97 = $t317;
$l73 = ((($l97 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN))) ? $l71 : $l97;
$l70 = $l73;
if (($addr = $l11 + 11808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t318;
$l45 = ($l71 & 0xFFFFFFFF);
$l7 = (($l45 * 160) & 0xFFFFFFFF);
$l9 = ($l54 + $l7) & 0xFFFFFFFF;
$l15 = $l9;
$l10 = (((1 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN))) ? ($l31 * (__u64tof(((\is_int($v64 = $l96 + -1) ? $v64 : __add64($l96, -1)))))) : (0.0);
$l4 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t319 = ($l71 === $l65);
if ($t319) { break 2; }
$t320 = ($l71 === $l70);
if ($t320) { break 6; }
__storeI328((($l15 + 152) & 0xFFFFFFFF), 0);
$t321 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$t322 = __loadF64((($l15 + 96) & 0xFFFFFFFF));
$t323 = __loadF64((($l15 + 104) & 0xFFFFFFFF));
$l4 = (($l4 + $t321) + $t322) + $t323;
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : __add64($l65, -1));
$l70 = (\is_int($v64 = $l70 + -1) ? $v64 : __add64($l70, -1));
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l17 = $l25 - $l4;
$l15 = $l45;
$l65 = $l71;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t324 = ($l68 === $l65);
if ($t324) { break 2; }
do {
do {
do {
$t325 = (((int)(($l17 > (0.01)))) === 0);
if ($t325) { break 1; }
$t326 = !(($l65 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN));
if ($t326) { break 10; }
$l69 = ($l65 & 0xFFFFFFFF);
$t327 = __loadF64((($l9 + 112) & 0xFFFFFFFF));
$t328 = ($t327 <= (0.0));
if ($t328) { break 2; }
$t329 = __loadF64((($l9 + 56) & 0xFFFFFFFF));
$t330 = __loadF64((($l9 + 72) & 0xFFFFFFFF));
$t331 = ($t329 > $t330);
if ($t331) { break 2; }
break 3;
} while (false);
$t332 = !(($l65 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN));
if ($t332) { break 10; }
$l69 = $l15;
$t333 = __loadF64((($l9 + 120) & 0xFFFFFFFF));
$t334 = ($t333 <= (0.0));
if ($t334) { break 1; }
$l69 = $l15;
$t335 = __loadF64((($l9 + 56) & 0xFFFFFFFF));
$t336 = __loadF64((($l9 + 72) & 0xFFFFFFFF));
$t337 = (((int)(($t335 < $t336))) === 0);
if ($t337) { break 2; }
} while (false);
__storeI328((((($l54 + ((($l69 * 160) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF), 1);
} while (false);
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
$l9 = ($l9 + 160) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t338 = ($l57 === 0);
if ($t338) { break 19; }
$l18 = 0.0;
$l65 = $l71;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l54 + (__mul32((($l65 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t339 = ($l68 === $l65);
if ($t339) { break 2; }
$t340 = ($l73 === $l65);
if ($t340) { break 10; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
$t341 = __loadF64((($l15 + 96) & 0xFFFFFFFF));
$t342 = __loadF64((($l15 + 104) & 0xFFFFFFFF));
$l16 = $t341 + $t342;
do {
$t343 = __loadI328U((($l15 + 152) & 0xFFFFFFFF));
$t344 = ($t343 !== 1);
if ($t344) { break 1; }
$t345 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$l4 = $l16 + ($l4 + $t345);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l15 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $l16 + ($l18 + $t346);
continue 2;
} while (false);
break;
}
$l102 = (\is_int($v64 = $l96 + 2) ? $v64 : __add64($l96, 2));
$t347 = (($l102 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN));
if ($t347) { break 8; }
$l4 = ($l25 - $l4) - $l18;
$l91 = (($l4 < (0.0))) ? (-$l4) : (0.0);
$l90 = (($l4 > (0.0))) ? $l4 : (0.0);
$l55 = ($l54 + 152) & 0xFFFFFFFF;
$l103 = 0;
$l93 = (\is_int($v64 = 0 - $l68) ? $v64 : __sub64(0, $l68));
$l59 = (0 - (($l45 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t348 = ($l103 === $l102);
if ($t348) { break 20; }
$l103 = (\is_int($v64 = $l103 + 1) ? $v64 : __add64($l103, 1));
$l70 = 0;
$l8 = 0.0;
$l65 = $l71;
$l75 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l54 + (__mul32((($l65 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t349 = ($l68 === $l65);
if ($t349) { break 2; }
$t350 = ($l73 === $l65);
if ($t350) { break 13; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
$t351 = __loadF64((($l15 + 96) & 0xFFFFFFFF));
$t352 = __loadF64((($l15 + 104) & 0xFFFFFFFF));
$l16 = $t351 + $t352;
do {
$t353 = __loadI328U((($l15 + 152) & 0xFFFFFFFF));
$t354 = ($t353 !== 1);
if ($t354) { break 1; }
$t355 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$l4 = $l16 + ($l4 + $t355);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l70 = (\is_int($v64 = $l70 + 1) ? $v64 : __add64($l70, 1));
if (($addr = $l15 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l79 = $t356;
$l75 = $l75 + $l79;
if (($addr = $l15 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $l18 + $t357;
if (($addr = $l15 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $l8 + ($l79 * $t358);
if (($addr = $l15 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $l16 + ($l19 + $t359);
continue 2;
} while (false);
break;
}
$t360 = ($l70 === 0);
if ($t360) { break 20; }
do {
do {
$l56 = (int)(($l96 === 0));
$t361 = ($l56 === 0);
if ($t361) { break 1; }
$l45 = 0;
break 2;
} while (false);
$t362 = F267::run($l96, 8, 538869469);
$l45 = ($t362 & 0xFFFFFFFF);
} while (false);
$l16 = ($l25 - $l4) - $l19;
do {
do {
$t363 = (((int)(($l17 > (0.01)))) === 0);
if ($t363) { break 1; }
do {
$t364 = (((int)(($l16 > (0.01)))) === 0);
if ($t364) { break 1; }
$t365 = (((int)(($l18 > (0.0)))) === 0);
if ($t365) { break 1; }
do {
$t366 = (((int)(($l18 < (1.0)))) === 0);
if ($t366) { break 1; }
$l4 = $l18 * $l90;
$t367 = ($l16 < $l4);
if ($t367) { break 1; }
do {
$t368 = ($l16 == $l4);
if ($t368) { break 1; }
$l16 = $l4;
break 2;
} while (false);
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
$l4 = 0.0;
$l65 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l70 = (\is_int($v64 = $l65 + -1) ? $v64 : __add64($l65, -1));
$l95 = __sub64(0, (((($l97 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN))) ? $l65 : $l97));
$l9 = ($l55 + (__mul32((($l65 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l9;
$l65 = $l70;
$t369 = (((\is_int($v64 = $l93 + $l65) ? $v64 : __add64($l93, $l65))) === -1);
if ($t369) { break 5; }
$t370 = (((\is_int($v64 = $l95 + $l65) ? $v64 : __add64($l95, $l65))) === -1);
if ($t370) { break 16; }
$l9 = ($l15 + 160) & 0xFFFFFFFF;
$l70 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t371 = \ord($__bloodpdfEngineM[$addr]);
$t372 = $t371;
if ($t372) { continue 1; }
break;
}
$l15 = ($l15 + 4294967144) & 0xFFFFFFFF;
if (($addr = $l15 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l79 = $t373 + ($l16 * (__fdiv($t374, $l18)));
if (($addr = $l15 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t375;
$l75 = $l19;
do {
if (($addr = $l15 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t376;
$t377 = ($l19 > $l8);
if ($t377) { break 1; }
$l75 = $l19;
$t378 = ($l8 != $l8);
if ($t378) { break 1; }
do {
$t379 = ($l19 == $l8);
if ($t379) { break 1; }
$l75 = $l8;
break 2;
} while (false);
$l75 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
} while (false);
$l65 = (\is_int($v64 = $l65 + 2) ? $v64 : __add64($l65, 2));
$t380 = F372::run($l79, $l19, $l75);
$l19 = $t380;
__storeF64((($l15 + 72) & 0xFFFFFFFF), $l19);
$l19 = $l19 - $l79;
__storeF64((($l45 + ((((((\is_int($v64 = $l70 - $l71) ? $v64 : __sub64($l70, $l71))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l19);
$l4 = $l4 + $l19;
continue 1;
}
} while (false);
$t381 = ($l56 === 0);
if ($t381) { break 24; }
break 26;
} while (false);
$t382 = (((int)(($l16 < (-0.01)))) === 0);
if ($t382) { break 22; }
$t383 = (((int)(($l8 > (0.0)))) === 0);
if ($t383) { break 22; }
$l79 = -$l16;
do {
$t384 = (((int)(($l75 < (1.0)))) === 0);
if ($t384) { break 1; }
$l4 = $l75 * $l91;
$t385 = ($l4 > $l79);
if ($t385) { break 1; }
$t386 = ($l4 != $l4);
if ($t386) { break 1; }
do {
$t387 = ($l4 == $l79);
if ($t387) { break 1; }
$l79 = $l4;
break 2;
} while (false);
$l79 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l79))[1]))))[1];
} while (false);
$l4 = 0.0;
$l65 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l70 = (\is_int($v64 = $l65 + -1) ? $v64 : __add64($l65, -1));
$l95 = __sub64(0, (((($l97 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN))) ? $l65 : $l97));
$l9 = ($l55 + (__mul32((($l65 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l9;
$l65 = $l70;
$t388 = (((\is_int($v64 = $l93 + $l65) ? $v64 : __add64($l93, $l65))) === -1);
if ($t388) { break 3; }
$t389 = (((\is_int($v64 = $l95 + $l65) ? $v64 : __add64($l95, $l65))) === -1);
if ($t389) { break 15; }
$l9 = ($l15 + 160) & 0xFFFFFFFF;
$l70 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t390 = \ord($__bloodpdfEngineM[$addr]);
$t391 = $t390;
if ($t391) { continue 1; }
break;
}
$l15 = ($l15 + 4294967144) & 0xFFFFFFFF;
if (($addr = $l15 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l75 = $t392 - ($l79 * (__fdiv(($t393 * $t394), $l8)));
if (($addr = $l15 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t395;
$l19 = $l16;
do {
if (($addr = $l15 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t396;
$t397 = ($l16 > $l18);
if ($t397) { break 1; }
$l19 = $l16;
$t398 = ($l18 != $l18);
if ($t398) { break 1; }
do {
$t399 = ($l16 == $l18);
if ($t399) { break 1; }
$l19 = $l18;
break 2;
} while (false);
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
$l65 = (\is_int($v64 = $l65 + 2) ? $v64 : __add64($l65, 2));
$t400 = F372::run($l75, $l16, $l19);
$l16 = $t400;
__storeF64((($l15 + 72) & 0xFFFFFFFF), $l16);
$l16 = $l16 - $l75;
__storeF64((($l45 + ((((((\is_int($v64 = $l70 - $l71) ? $v64 : __sub64($l70, $l71))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
$l4 = $l4 + $l16;
continue 1;
}
} while (false);
$t401 = ((\abs($l4)) < (0.01));
if ($t401) { break 21; }
$l42 = ($l45 + $l59) & 0xFFFFFFFF;
$l39 = 0;
$l65 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l70 = ((($l97 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN))) ? $l65 : $l97;
$l9 = ($l65 & 0xFFFFFFFF);
$l15 = ($l54 + ((($l9 * 160) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = ($l42 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t402 = ($l68 === $l65);
if ($t402) { break 1; }
$t403 = ($l70 !== $l65);
if ($t403) { break 2; }
F48::run(269434734, 2192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t404 = $l56;
if ($t404) { break 1; }
F85::run($l45);
} while (false);
$t405 = $l39 & 1;
if ($t405) { continue 4; }
break 23;
} while (false);
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
do {
do {
$l69 = ($l15 + 152) & 0xFFFFFFFF;
if (($addr = $l69) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t406 = \ord($__bloodpdfEngineM[$addr]);
$t407 = $t406;
if ($t407) { break 1; }
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t408;
$t409 = ((int)(($l4 > (0.0)))) & ((int)(($l16 > (0.01))));
if ($t409) { break 2; }
$t410 = ((int)(($l4 < (0.0)))) & ((int)(($l16 < (-0.01))));
if ($t410) { break 2; }
} while (false);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l39 = 1;
__storeI328($l69, 1);
continue 1;
}
break;
}
} while (false);
$l17 = __u64tof(((\is_int($v64 = $l100 + -1) ? $v64 : __add64($l100, -1))));
$l4 = (((1 ^ \PHP_INT_MIN) < ($l100 ^ \PHP_INT_MIN))) ? ($l32 * $l17) : (0.0);
$l65 = 0;
if (($addr = $l11 + 4824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t411;
if (($addr = $l11 + 4816) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t412;
$l15 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t413 = ($l100 === $l65);
if ($t413) { break 2; }
$t414 = ($l71 === $l65);
if ($t414) { break 13; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $l4 + $t415;
$l15 = ($l15 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t416 = ($l6 === 0);
if ($t416) { break 1; }
do {
$t417 = $l22;
if ($t417) { break 1; }
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t419 = !(($l14 ^ \PHP_INT_MIN) < ($t418 ^ \PHP_INT_MIN));
if ($t419) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t420 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F508::run(($l11 + 16) & 0xFFFFFFFF, ($l15 + 1544) & 0xFFFFFFFF, $l5);
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t422 = ($t421 === 1);
if ($t422) { break 2; }
break 20;
} while (false);
F48::run(269434734, 3201);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l84 = 0.0;
$t423 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
if (($addr = $l11 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t429 = F1188::run($t423, \unpack('e', \pack('q', $t424))[1], $t425, $t426, $t427, $t428);
$l18 = $t429;
$l15 = (int)(($l18 > $l4));
$l16 = ($l15) ? $l18 : (0.0);
$t430 = ($l100 !== 1);
if ($t430) { break 17; }
$l15 = $l22;
$l104 = 0.0;
$t431 = ($l18 > $l4);
if ($t431) { break 3; }
break 20;
} while (false);
$l15 = 1;
$l16 = $l99;
$t432 = ($l100 !== 1);
if ($t432) { break 16; }
$l16 = $l99;
$l15 = $l22;
break 2;
} while (false);
$l15 = 1;
$l16 = $l24;
$t433 = ($l100 !== 1);
if ($t433) { break 15; }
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
$t434 = ($l15 === 0);
if ($t434) { break 1; }
$t435 = (($l37 & 255) === 0);
if ($t435) { break 2; }
} while (false);
$t436 = (($l37 & 255) === 0);
if ($t436) { break 3; }
$t437 = ($l35 < 2);
if ($t437) { break 3; }
$t438 = (((int)(($l71 === 0))) === 0);
if ($t438) { break 2; }
F48::run(269434734, 3285);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t439 = ($l71 === 0);
if ($t439) { break 21; }
__storeF64($l9, $l16);
break 24;
} while (false);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $l16 - $t440;
$t441 = ($l35 + 4294967294) & 0xFFFFFFFF;
if ($t441 === 0) { break 3; } elseif ($t441 === 1) { break 4; } elseif ($t441 === 2) { break 5; } elseif ($t441 === 3) { break 6; } elseif ($t441 === 4) { break 7; } elseif ($t441 === 5) { break 8; } elseif ($t441 === 6) { break 2; } elseif ($t441 === 7) { break 2; } else { break 3; }
} while (false);
$t442 = ($l71 === 0);
if ($t442) { break 20; }
do {
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t443;
$t444 = ($l4 > $l16);
if ($t444) { break 1; }
$t445 = ($l16 != $l16);
if ($t445) { break 1; }
do {
$t446 = ($l4 == $l16);
if ($t446) { break 1; }
$l4 = $l16;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
__storeF64($l9, $l4);
break 22;
} while (false);
$l84 = 0.0;
do {
$t447 = (((int)(($l4 > (0.0)))) === 0);
if ($t447) { break 1; }
$l104 = $l4 * (0.5);
break 24;
} while (false);
$l104 = ($l67) ? ((($l4 < (0.0))) ? $l4 : (0.0)) : (0.0);
break 23;
} while (false);
$l84 = 0.0;
$l104 = ($l67) ? $l4 : (0.0);
break 22;
} while (false);
$l84 = 0.0;
$l104 = ($l67) ? (0.0) : $l4;
break 21;
} while (false);
$l84 = 0.0;
$l104 = ($l63) ? $l4 : (0.0);
break 20;
} while (false);
$l84 = 0.0;
$l104 = ($l63) ? (0.0) : $l4;
break 19;
} while (false);
$l104 = $l4 * (0.5);
$l84 = 0.0;
break 18;
} while (false);
$l84 = 0.0;
$l104 = ($l67) ? ((($l4 < (0.0))) ? $l4 : (0.0)) : (0.0);
break 17;
} while (false);
F48::run(269434734, 1716);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269434734, 1720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 1742);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 1782);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 1801);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 1837);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269434734, 1877);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 1901);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 2017);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 2108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3256);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3278);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l84 = 0.0;
$t448 = (($l100 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t448) { break 2; }
$l104 = 0.0;
$t449 = ($l15 === 0);
if ($t449) { break 3; }
$l18 = 0.0;
do {
$l4 = $l16 - $l4;
$t450 = (((int)(($l4 >= (0.0)))) === 0);
if ($t450) { break 1; }
$l18 = $l4;
$t451 = ($l4 != (0.0));
if ($t451) { break 1; }
$l18 = 0.0;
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
$t452 = $l35;
if ($t452 === 0) { break 1; } elseif ($t452 === 1) { break 1; } elseif ($t452 === 2) { break 2; } elseif ($t452 === 3) { break 3; } elseif ($t452 === 4) { break 4; } elseif ($t452 === 5) { break 5; } elseif ($t452 === 6) { break 6; } elseif ($t452 === 7) { break 7; } elseif ($t452 === 8) { break 8; } elseif ($t452 === 9) { break 9; } else { break 1; }
} while (false);
$l84 = 0.0;
$t453 = (((int)(($l18 > (0.0)))) === 0);
if ($t453) { break 10; }
$l4 = __fdiv($l18, (__u64tof($l100)));
$l65 = $l100;
$l68 = $l71;
$l15 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t454 = ($l65 === 0);
if ($t454) { break 12; }
$t455 = ($l68 === 0);
if ($t455) { break 10; }
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l15, $l4 + $t456);
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : __add64($l65, -1));
$l68 = (\is_int($v64 = $l68 + -1) ? $v64 : __add64($l68, -1));
$l15 = ($l15 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l84 = 0.0;
break 9;
} while (false);
$l84 = 0.0;
$l104 = ($l67) ? (0.0) : $l4;
break 11;
} while (false);
$l84 = 0.0;
$l104 = ($l63) ? $l4 : (0.0);
break 10;
} while (false);
$l84 = 0.0;
$l104 = ($l63) ? (0.0) : $l4;
break 9;
} while (false);
$l104 = $l4 * (0.5);
$l84 = 0.0;
break 8;
} while (false);
$l84 = 0.0;
$t457 = (((int)(($l4 > (0.0)))) === 0);
if ($t457) { break 4; }
$l84 = __fdiv($l18, $l17);
break 6;
} while (false);
$l84 = 0.0;
$t458 = (((int)(($l4 > (0.0)))) === 0);
if ($t458) { break 3; }
$l84 = __fdiv($l18, (__u64tof($l100)));
$l104 = $l84 * (0.5);
break 6;
} while (false);
$l84 = 0.0;
$t459 = (((int)(($l4 > (0.0)))) === 0);
if ($t459) { break 2; }
$l84 = __fdiv($l18, (__u64tof(((\is_int($v64 = $l100 + 1) ? $v64 : __add64($l100, 1))))));
$l104 = $l84;
break 5;
} while (false);
F48::run(269434734, 3384);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l104 = ($l67) ? $l4 : $l84;
break 3;
} while (false);
$l84 = 0.0;
} while (false);
$l104 = 0.0;
} while (false);
do {
do {
$t460 = ($l58 === 0);
if ($t460) { break 1; }
$l33 = 1;
$l59 = 0;
break 2;
} while (false);
$t461 = F267::run($l100, 8, 538869469);
$l59 = ($t461 & 0xFFFFFFFF);
$l33 = (int)(($l100 === 0));
} while (false);
$l65 = (\is_int($v64 = $l100 + -1) ? $v64 : __add64($l100, -1));
$l68 = 0;
$l78 = $l104;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t462 = ($l65 === -1);
if ($t462) { break 2; }
$l73 = ($l67) ? $l65 : $l68;
$l15 = ((($l73 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
__storeF64((($l59 + $l15) & 0xFFFFFFFF), $l78);
$t463 = !(($l73 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN));
if ($t463) { break 3; }
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : __add64($l65, -1));
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
$t464 = __loadF64((($l9 + $l15) & 0xFFFFFFFF));
$l78 = $l84 + ($l32 + ($l78 + $t464));
continue 1;
}
} while (false);
__storeI64($l11 + 4280, 0);
__storeI64($l11 + 4272, 0);
__storeI64($l11 + 4264, 0);
$l75 = ($l22) ? $l99 : (-1.0);
$l20 = ($l6) ? 24 : 32;
$l62 = $l6 & $l28;
$l61 = (($l3 * 28) & 0xFFFFFFFF);
$l73 = 0;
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
$t465 = ($l73 === $l100);
if ($t465) { break 1; }
if (($addr = $l11 + 4872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t467 = (($l73 ^ \PHP_INT_MIN) < ($t466 ^ \PHP_INT_MIN));
if ($t467) { break 2; }
F48::run(269434734, 3534);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t468 = $l33;
if ($t468) { break 1; }
F85::run($l59);
} while (false);
do {
if (($addr = $l11 + 4760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t470 = ($t469 === 0);
if ($t470) { break 1; }
$t471 = __loadI6432U($l11 + 4744);
F85::run($t471);
} while (false);
do {
if (($addr = $l11 + 4784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t473 = ($t472 === 0);
if ($t473) { break 1; }
$t474 = __loadI6432U($l11 + 4768);
F85::run($t474);
} while (false);
do {
if (($addr = $l11 + 4808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t476 = ($t475 === 0);
if ($t476) { break 1; }
$t477 = __loadI6432U($l11 + 4792);
F85::run($t477);
} while (false);
do {
if (($addr = $l11 + 4832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t479 = ($t478 === 0);
if ($t479) { break 1; }
$t480 = __loadI6432U($l11 + 4816);
F85::run($t480);
} while (false);
if (($addr = $l11 + 4840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2317::run($t481, $t482, $t483);
do {
if (($addr = $l11 + 4880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t485 = ($t484 === 0);
if ($t485) { break 1; }
$t486 = __loadI6432U($l11 + 4864);
F85::run($t486);
} while (false);
if (($addr = $l11 + 11808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2318::run($t487, $t488, $t489);
$t490 = ($l6 === 0);
if ($t490) { break 2; }
$l27 = ($l58) ? $l104 : (($l78 - $l32) - $l84);
break 3;
} while (false);
if (($addr = $l11 + 4864) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l73 & 0xFFFFFFFF);
$l15 = ($t491 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l96 = $t492;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t493;
$l65 = (\is_int($v64 = $l96 - $l70) ? $v64 : __sub64($l96, $l70));
$t494 = (($l96 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN));
if ($t494) { break 6; }
if (($addr = $l11 + 4824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t496 = !(($l73 ^ \PHP_INT_MIN) < ($t495 ^ \PHP_INT_MIN));
if ($t496) { break 5; }
if (($addr = $l11 + 4776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t497 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t498 = !(($l73 ^ \PHP_INT_MIN) < ($t497 ^ \PHP_INT_MIN));
if ($t498) { break 4; }
if (($addr = $l11 + 4752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t500 = !(($l73 ^ \PHP_INT_MIN) < ($t499 ^ \PHP_INT_MIN));
if ($t500) { break 3; }
if (($addr = $l11 + 4744) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t502 = __loadI64((($t501 + $l15) & 0xFFFFFFFF));
$l68 = $t502;
do {
do {
do {
do {
$t503 = ($l57 === 0);
if ($t503) { break 1; }
if (($addr = $l11 + 4768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t505 = __loadF64((($t504 + $l15) & 0xFFFFFFFF));
$l4 = $l25 - $t505;
$t506 = (((int)(($l68 === 0))) === 0);
if ($t506) { break 2; }
$l16 = 0.0;
$l7 = 1;
break 4;
} while (false);
$l4 = 0.0;
do {
$t507 = ($l68 === 0);
if ($t507) { break 1; }
$l16 = 0.0;
break 3;
} while (false);
$l7 = 1;
$l16 = 0.0;
break 3;
} while (false);
$l16 = 0.0;
$t508 = (((int)(($l4 >= (0.0)))) === 0);
if ($t508) { break 1; }
$t509 = ($l4 == (0.0));
if ($t509) { break 1; }
$l16 = $l4;
} while (false);
$l16 = __fdiv($l16, (__u64tof($l68)));
$l7 = 0;
} while (false);
$l69 = ($l59 + $l15) & 0xFFFFFFFF;
if (($addr = $l11 + 4816) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t510 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = ($t510 + $l15) & 0xFFFFFFFF;
$l18 = 0.0;
do {
$l17 = ($l7) ? $l4 : ((($l4 > (0.0))) ? (0.0) : $l4);
$t511 = (((int)(($l17 >= (0.0)))) === 0);
if ($t511) { break 1; }
$l18 = $l17;
$t512 = ($l17 != (0.0));
if ($t512) { break 1; }
$l18 = 0.0;
} while (false);
if (($addr = $l69) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l90 = $t513;
if (($addr = $l54) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t514;
do {
$t515 = ($l7 ^ 4294967295) & ((int)(($l4 <= (0.0))));
if ($t515) { break 1; }
$l4 = 0.0;
$l8 = 0.0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t516 = $l34;
if ($t516 === 0) { break 7; } elseif ($t516 === 1) { break 7; } elseif ($t516 === 2) { break 7; } elseif ($t516 === 3) { break 1; } elseif ($t516 === 4) { break 2; } elseif ($t516 === 5) { break 3; } elseif ($t516 === 6) { break 22; } elseif ($t516 === 7) { break 4; } elseif ($t516 === 8) { break 5; } elseif ($t516 === 9) { break 6; } elseif ($t516 === 10) { break 8; } elseif ($t516 === 11) { break 9; } else { break 7; }
} while (false);
$l8 = 0.0;
$l4 = ($l29) ? (0.0) : $l17;
break 21;
} while (false);
$l8 = 0.0;
$l4 = ($l62) ? $l17 : (0.0);
break 20;
} while (false);
$l8 = 0.0;
$l4 = ($l62) ? (0.0) : $l17;
break 19;
} while (false);
$l8 = 0.0;
$l4 = ($l6) ? $l17 : (0.0);
break 18;
} while (false);
$l4 = $l17 * (0.5);
$l8 = 0.0;
break 17;
} while (false);
$t517 = (($l65 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t517) { break 1; }
$t518 = ($l18 > (0.0));
if ($t518) { break 15; }
} while (false);
$l8 = 0.0;
$l4 = ($l29) ? $l17 : (0.0);
break 15;
} while (false);
do {
$t519 = ($l65 === 0);
if ($t519) { break 1; }
$t520 = ($l18 > (0.0));
if ($t520) { break 13; }
} while (false);
$l8 = 0.0;
$l4 = ($l29) ? ((($l17 < (0.0))) ? $l17 : (0.0)) : (0.0);
break 14;
} while (false);
$t521 = ($l18 > (0.0));
if ($t521) { break 10; }
$l8 = 0.0;
$l4 = ($l29) ? ((($l17 < (0.0))) ? $l17 : (0.0)) : (0.0);
break 13;
} while (false);
$l8 = 0.0;
$l4 = ($l29) ? $l4 : (0.0);
break 12;
} while (false);
if (($addr = $l11 + 4264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t522 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = ($t522 + 88) & 0xFFFFFFFF;
$l65 = 0;
if (($addr = $l11 + 4272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t523 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t523;
$l16 = $l85;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l69 + (__mul32((($l65 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t524 = ($l68 === $l65);
if ($t524) { break 2; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t525 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l11 + 776) & 0xFFFFFFFF, $t525, $l53);
$l9 = ($l15 + 4294967232) & 0xFFFFFFFF;
$l7 = ($l15 + 4294967216) & 0xFFFFFFFF;
$l15 = ($l15 + 104) & 0xFFFFFFFF;
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t526 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t527 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t528 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t526 + $t527) + $t528;
$t529 = ($l16 > $l4);
if ($t529) { continue 1; }
$t530 = ($l4 != $l4);
if ($t530) { continue 1; }
break;
}
$l16 = (($l16 == $l4)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1]) : $l4;
continue 2;
} while (false);
break;
}
$l27 = 0.0;
$l4 = $l16 - $l85;
$t531 = (((int)(($l4 >= (0.0)))) === 0);
if ($t531) { break 1; }
$l27 = $l4;
$t532 = ($l4 != (0.0));
if ($t532) { break 1; }
$l27 = 0.0;
} while (false);
do {
do {
do {
do {
if (($addr = $l11 + 11792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t533 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t533;
if (($addr = $l11 + 11768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t534 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t535 = (($l65 | $t534) === 0);
if ($t535) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t536 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t537 = !(($l14 ^ \PHP_INT_MIN) < ($t536 ^ \PHP_INT_MIN));
if ($t537) { break 4; }
$l18 = $l99;
$t538 = $l22;
if ($t538) { break 3; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t539 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1520::run($l11, $l15, $l27, $l5, $l21);
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t540 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t541 = ($t540 !== 1);
if ($t541) { break 2; }
$t542 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t544 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t544;
if (($addr = $l11 + 11936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t545 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t545;
if (($addr = $l11 + 11888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t546 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t546;
if (($addr = $l11 + 11904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t547;
$t548 = F1188::run($t542, \unpack('e', \pack('q', $t543))[1], $l4, $l16, $l17, $l18);
$t549 = F1113::run($l15, $t548, $l5, $l4, $l16, $l17, $l18);
$l18 = $t549;
break 3;
} while (false);
do {
if (($addr = $l11 + 11776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t550 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t551 = ($t550 === 0);
if ($t551) { break 1; }
$t552 = __loadI6432U($l11 + 11760);
F85::run($t552);
} while (false);
if (($addr = $l11 + 11800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t554 = ($t553 === 0);
if ($t554) { break 9; }
if (($addr = $l11 + 11784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = $t555;
break 8;
} while (false);
if (($addr = $l11 + 11920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t556 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 11904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t560 = F1113::run($l15, $l27, $l5, $t556, $t557, $t558, $t559);
$l18 = $t560;
} while (false);
$l4 = 0.5;
do {
do {
do {
do {
do {
do {
do {
$t561 = ($l34 + 4294967293) & 0xFFFFFFFF;
if ($t561 === 0) { break 1; } elseif ($t561 === 1) { break 3; } elseif ($t561 === 2) { break 2; } elseif ($t561 === 3) { break 4; } elseif ($t561 === 4) { break 5; } elseif ($t561 === 5) { break 7; } elseif ($t561 === 6) { break 6; } elseif ($t561 === 7) { break 7; } elseif ($t561 === 8) { break 7; } else { break 6; }
} while (false);
$l4 = ($l29) ? (0.0) : (1.0);
break 6;
} while (false);
$l4 = ($l62) ? (0.0) : (1.0);
break 5;
} while (false);
$l4 = ($l62) ? (1.0) : (0.0);
break 4;
} while (false);
$l4 = 0.0;
break 3;
} while (false);
$l4 = ($l6) ? (1.0) : (0.0);
break 2;
} while (false);
$l4 = ($l29) ? (1.0) : (0.0);
} while (false);
$l79 = ($l67) ? (1.0) : (0.0);
$l8 = ($l67) ? (0.0) : (1.0);
$l10 = ($l63) ? (1.0) : (0.0);
$l75 = ($l63) ? (0.0) : (1.0);
if (($addr = $l11 + 11784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t562 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = $t562;
$l15 = $l69;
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
$t563 = ($l65 === 0);
if ($t563) { break 1; }
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t564 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t564;
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t565;
$t566 = !(($l68 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN));
if ($t566) { break 9; }
$l9 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t567 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t568 = __loadI32((($l15 + 8) & 0xFFFFFFFF));
$l7 = $t568;
$t569 = !(($l7 ^ \PHP_INT_MIN) < ($t567 ^ \PHP_INT_MIN));
if ($t569) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t570 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t571 = __loadI32((($t570 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t571;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t572 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t573 = !(($l9 ^ \PHP_INT_MIN) < ($t572 ^ \PHP_INT_MIN));
if ($t573) { break 2; }
$l16 = 0.5;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t574 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t575 = __loadI328U((((($t574 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3074) & 0xFFFFFFFF));
$t576 = F602::run($l36, $t575);
$t577 = (($t576 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t577 === 0) { break 7; } elseif ($t577 === 1) { break 6; } elseif ($t577 === 2) { break 5; } elseif ($t577 === 3) { break 8; } else { break 4; }
} while (false);
do {
if (($addr = $l11 + 11800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t579 = ($t578 === 0);
if ($t579) { break 1; }
F85::run($l69);
} while (false);
if (($addr = $l11 + 11768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t580 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t580;
if (($addr = $l11 + 11760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = $t581;
$l15 = $l69;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t582 = ($l65 === 0);
if ($t582) { break 2; }
do {
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t583 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t583;
if (($addr = $l1 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t584;
$t585 = !(($l68 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN));
if ($t585) { break 1; }
$l9 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t586 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t587 = __loadI32((($l15 + 8) & 0xFFFFFFFF));
$l7 = $t587;
$t588 = !(($l7 ^ \PHP_INT_MIN) < ($t586 ^ \PHP_INT_MIN));
if ($t588) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t590 = __loadI32((($t589 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t590;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t591 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t592 = !(($l9 ^ \PHP_INT_MIN) < ($t591 ^ \PHP_INT_MIN));
if ($t592) { break 5; }
$l16 = 0.5;
do {
do {
do {
do {
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t594 = __loadI328U((((($t593 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3074) & 0xFFFFFFFF));
$t595 = F602::run($l36, $t594);
$t596 = (($t595 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t596 === 0) { break 1; } elseif ($t596 === 1) { break 2; } elseif ($t596 === 2) { break 3; } elseif ($t596 === 3) { break 5; } else { break 4; }
} while (false);
$l16 = $l8;
break 4;
} while (false);
$l16 = $l10;
break 3;
} while (false);
$l16 = $l75;
break 2;
} while (false);
$l16 = $l79;
} while (false);
$l17 = ($l6) ? $l16 : $l4;
$l16 = ($l6) ? $l4 : $l16;
$l19 = $l74 + ($l24 * $l16);
if (($addr = $l1 + 3200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t597;
do {
if (($addr = $l1 + 3216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t599 = ($t598 !== 0);
if ($t599) { break 1; }
__storeI64($l11 + 792, 0);
__storeI64($l11 + 784, $l71);
__storeI32($l11 + 780, 0);
__storeI32($l11 + 776, $l7);
F172::run(($l11 + 776) & 0xFFFFFFFF, $l71, $l71, 538869469);
if (($addr = $l11 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t600 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t600;
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t601 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t601;
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t602 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3216, $t602);
__storeI64($l1 + 3208, $l71);
__storeI32($l1 + 3204, 0);
__storeI32($l1 + 3200, $l7);
} while (false);
$l9 = __mul32((($l68 & 0xFFFFFFFF)), 136);
__storeF64((((($l7 + $l9) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF), $l19);
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t603 + $l9) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF), $l85 + ($l18 * $l17));
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t604 + $l9) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF), $l16);
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t605 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t605 + $l9) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF), $l17);
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t606 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328((((($t606 + $l9) & 0xFFFFFFFF) + 133) & 0xFFFFFFFF), 1);
} while (false);
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : __add64($l65, -1));
$l15 = ($l15 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l11 + 11776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t607 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t608 = ($t607 === 0);
if ($t608) { break 16; }
break 15;
} while (false);
F48::run(269434734, 4488);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 4593);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = $l79;
break 4;
} while (false);
$l16 = $l75;
break 3;
} while (false);
$l16 = $l10;
break 2;
} while (false);
$l16 = $l8;
} while (false);
$l17 = ($l6) ? $l16 : $l4;
$l16 = ($l6) ? $l4 : $l16;
$l19 = $l74 + ($l24 * $l16);
if (($addr = $l1 + 3176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t609 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t609;
do {
if (($addr = $l1 + 3192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t610 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t611 = ($t610 !== 0);
if ($t611) { break 1; }
__storeI64($l11 + 792, 0);
__storeI64($l11 + 784, $l71);
__storeI32($l11 + 780, 0);
__storeI32($l11 + 776, $l7);
F172::run(($l11 + 776) & 0xFFFFFFFF, $l71, $l71, 538869469);
if (($addr = $l11 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t612;
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t613 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t613;
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3192, $t614);
__storeI64($l1 + 3184, $l71);
__storeI32($l1 + 3180, 0);
__storeI32($l1 + 3176, $l7);
} while (false);
$l9 = __mul32((($l68 & 0xFFFFFFFF)), 136);
__storeF64((((($l7 + $l9) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF), $l19);
if (($addr = $l41) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t615 + $l9) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF), $l85 + ($l18 * $l17));
if (($addr = $l41) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t616 + $l9) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF), $l16);
if (($addr = $l41) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t617 + $l9) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF), $l17);
if (($addr = $l41) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328((((($t618 + $l9) & 0xFFFFFFFF) + 133) & 0xFFFFFFFF), 1);
} while (false);
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : __add64($l65, -1));
$l15 = ($l15 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(269434734, 4406);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3554);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3550);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3542);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269434734, 3538);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l69);
} while (false);
if (($addr = $l11 + 4280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 792, $t619);
if (($addr = $l11 + 4272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 784, $t620);
if (($addr = $l11 + 4264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t621 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 776, $t621);
F1524::run($l0, $l1, $l2, 4, $l3, $l12, ($l11 + 11920) & 0xFFFFFFFF, ($l11 + 11888) & 0xFFFFFFFF, ($l11 + 11856) & 0xFFFFFFFF, $l23, $l27, $l22, $l99, $l5, $l21, $l38, $l44, $l43, ($l11 + 11832) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF);
do {
if (($addr = $l11 + 11848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t623 = ($t622 < 1);
if ($t623) { break 1; }
F64::run(($l11 + 11832) & 0xFFFFFFFF);
} while (false);
F1356::run($l1, $l47);
F1525::run($l1, $l46);
$__bloodpdfEngineG0 = ($l11 + 11952) & 0xFFFFFFFF;
return;
} while (false);
do {
$l68 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
$t624 = ($l68 === 0);
if ($t624) { break 1; }
$l8 = __fdiv($l18, (__u64tof($l68)));
$l4 = $l8;
break 4;
} while (false);
F45::run(269434734, 3722);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __fdiv($l18, (__u64tof($l65)));
$l4 = $l8 * (0.5);
break 2;
} while (false);
$l8 = __fdiv($l18, (__u64tof(((\is_int($v64 = $l65 + -1) ? $v64 : __add64($l65, -1))))));
} while (false);
if (($addr = $l11 + 4800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t625 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t626 = !(($l73 ^ \PHP_INT_MIN) < ($t625 ^ \PHP_INT_MIN));
if ($t626) { break 4; }
if (($addr = $l11 + 4792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t627 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t628 = __loadF64((($t627 + $l15) & 0xFFFFFFFF));
$l83 = $t628;
do {
do {
$l37 = (int)(($l65 === 0));
$t629 = ($l37 === 0);
if ($t629) { break 1; }
$l26 = 0;
break 2;
} while (false);
$t630 = F267::run($l65, 8, 538869469);
$l26 = ($t630 & 0xFFFFFFFF);
} while (false);
$l103 = (\is_int($v64 = $l73 + 1) ? $v64 : __add64($l73, 1));
$l65 = __add64(($l70 ^ -1), $l96);
if (($addr = $l11 + 4840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l72 = $t631;
$l45 = (($l9 * 24) & 0xFFFFFFFF);
$l9 = ($l72 + $l45) & 0xFFFFFFFF;
$l68 = 0;
if (($addr = $l11 + 4848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t632 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l93 = $t632;
if (($addr = $l11 + 11808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t633;
if (($addr = $l11 + 11816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l95 = $t634;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t635 = ($l65 !== -1);
if ($t635) { break 1; }
$l71 = (\is_int($v64 = $l70 - $l96) ? $v64 : __sub64($l70, $l96));
$l79 = $l85 + $l90;
$l90 = $l74 + $l90;
$l69 = __mul32((($l70 & 0xFFFFFFFF)), 160);
$l65 = 0;
$l7 = 8;
if (($addr = $l11 + 4844) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t636 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t636;
if (($addr = $l11 + 4856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t637 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l97 = $t637;
$l54 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t638 = (((\is_int($v64 = $l71 + $l65) ? $v64 : __add64($l71, $l65))) === 0);
if ($t638) { break 1; }
if (($addr = $l11 + 11816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t639 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t640 = __ltu64(((\is_int($v64 = $l70 + $l65) ? $v64 : __add64($l70, $l65))), $t639);
if ($t640) { break 2; }
F48::run(269434734, 3835);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l11 + 4856, $l97);
__storeI64($l11 + 4848, $l93);
__storeI32($l11 + 4840, $l72);
__storeI32($l11 + 4844, $l35);
$l73 = $l103;
$t641 = $l37;
if ($t641) { continue 5; }
F85::run($l26);
$l73 = $l103;
continue 5;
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
$t642 = !(($l73 ^ \PHP_INT_MIN) < ($l93 ^ \PHP_INT_MIN));
if ($t642) { break 1; }
$t643 = __loadI64((((($l72 + $l45) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l68 = $t643;
$t644 = !(($l65 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t644) { break 2; }
if (($addr = $l11 + 11808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t645 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t645;
do {
$t646 = ($l97 !== 0);
if ($t646) { break 1; }
__storeI64($l11 + 792, 0);
__storeI64($l11 + 784, $l93);
$l35 = 0;
__storeI32($l11 + 780, 0);
__storeI32($l11 + 776, $l72);
F2319::run(($l11 + 776) & 0xFFFFFFFF, $l93, $l93);
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t647 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l97 = $t647;
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t648 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l93 = $t648;
if (($addr = $l11 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l72 = $t649;
$t650 = __loadI64((($l72 + $l45) & 0xFFFFFFFF) + 8);
$l68 = $t650;
} while (false);
$t651 = !(($l65 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t651) { break 3; }
$l15 = ($l72 + $l45) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t652 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t652;
do {
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t653 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t654 = ($t653 !== 0);
if ($t654) { break 1; }
__storeI64($l11 + 792, 0);
__storeI64($l11 + 784, $l68);
__storeI32($l11 + 780, 0);
__storeI32($l11 + 776, $l9);
F583::run(($l11 + 776) & 0xFFFFFFFF, $l68, $l68, 538869469);
if (($addr = $l11 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t655 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t655;
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t656 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t656;
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t657 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t657);
__storeI64($l15 + 8, $l68);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l9);
} while (false);
$l39 = ($l9 + $l7) & 0xFFFFFFFF;
$l15 = ($l39 + 4294967288) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t658 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t658;
__storeI328($l15, 0);
$t659 = ($l9 === 0);
if ($t659) { break 10; }
__copy($__bloodpdfEngineM, ($l11 + 4160) & 0xFFFFFFFF, $l39, 104);
if (($addr = $l11 + 4248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l11 + 776) & 0xFFFFFFFF, $t660, $l53);
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l42 + $l69) & 0xFFFFFFFF;
$l56 = ($l9 + 140) & 0xFFFFFFFF;
if (($addr = $l56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t662 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t662;
$t663 = !(($l15 ^ \PHP_INT_MIN) < ($t661 ^ \PHP_INT_MIN));
if ($t663) { break 1; }
if (($addr = $l11 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t664 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t664;
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t665 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t665;
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t666 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t666;
if (($addr = $l11 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t667 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t667;
$t668 = __loadF64((($l9 + 96) & 0xFFFFFFFF));
$t669 = __loadI328U((($l9 + 150) & 0xFFFFFFFF));
$l17 = $t668 + (($t669) ? $l16 : (0.0));
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t670 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t670 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l15 + 2984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t671 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l39 = $t671;
if (($addr = $l15 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t672 = \ord($__bloodpdfEngineM[$addr]);
$l30 = $t672;
if (($addr = $l15 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t673 = \ord($__bloodpdfEngineM[$addr]);
$t674 = F602::run($l36, $t673);
$l42 = $t674 & 255;
do {
do {
do {
do {
do {
do {
$t675 = ($l6 === 0);
if ($t675) { break 1; }
$l55 = ($l15 + 1656) & 0xFFFFFFFF;
$t676 = __loadI328U((($l15 + 1608) & 0xFFFFFFFF));
$l56 = $t676;
$l66 = 0;
do {
$t677 = __loadI328U((($l9 + 148) & 0xFFFFFFFF));
$l64 = $t677;
$t678 = $l64;
if ($t678) { break 1; }
$t679 = __loadI328U((($l9 + 149) & 0xFFFFFFFF));
$t680 = $t679;
if ($t680) { break 1; }
if (($addr = $l11 + 4262) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t681 = \ord($__bloodpdfEngineM[$addr]);
$t682 = (($t681 & 255) !== 4);
if ($t682) { break 1; }
$t683 = $l22;
if ($t683) { break 1; }
if (($addr = $l15 + 3070) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t684 = \ord($__bloodpdfEngineM[$addr]);
$l66 = (int)(($t684 > 1));
} while (false);
if (($addr = $l55) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t685 = \ord($__bloodpdfEngineM[$addr]);
$l55 = $t685;
$l56 = $l56 & 255;
$t686 = ($l56 === 0);
if ($t686) { break 14; }
$t687 = (($l55 & 255) === 0);
if ($t687) { break 14; }
$t688 = __loadI328U((($l15 + 1488) & 0xFFFFFFFF));
$t689 = ($t688 | ((($l42 === 1)) ? 0 : $l42)) & 255;
if ($t689) { break 13; }
F142::run(($l11 + 776) & 0xFFFFFFFF, $l15, $l24);
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t690 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l86 = $t690;
if (($addr = $l11 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t691 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l88 = $t691;
F143::run(($l11 + 776) & 0xFFFFFFFF, $l15);
do {
do {
if (($addr = $l11 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t692 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l89 = $t692;
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t693 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l81 = $t693;
$l82 = (($l88 + $l86) + $l89) + $l81;
$l91 = (($l10 - $l4) - $l18) - $l82;
$t694 = (((int)(($l91 >= (0.0)))) === 0);
if ($t694) { break 1; }
$t695 = ($l91 != (0.0));
if ($t695) { break 2; }
} while (false);
$l91 = 0.0;
} while (false);
if (($addr = $l11 + 4184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t696 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t696;
$l8 = $l19;
$t697 = F1113::run($l15, $l91, $l27, $l88, $l86, $l89, $l81);
$l91 = $l82 + $t697;
$t698 = ($l19 > $l91);
if ($t698) { break 3; }
$l8 = $l19;
$t699 = ($l91 != $l91);
if ($t699) { break 3; }
$t700 = ($l19 == $l91);
if ($t700) { break 2; }
$l8 = $l91;
break 3;
} while (false);
$t701 = __loadI328U((($l15 + 1680) & 0xFFFFFFFF));
$l55 = $t701;
$t702 = __loadI328U((($l15 + 1632) & 0xFFFFFFFF));
$l66 = $t702;
$t703 = ($l66 === 0);
if ($t703) { break 5; }
$t704 = ($l42 > 1);
if ($t704) { break 5; }
$t705 = (($l55 & 255) === 0);
if ($t705) { break 5; }
$t706 = __loadI328U((($l15 + 1464) & 0xFFFFFFFF));
$t707 = $t706;
if ($t707) { break 5; }
$t708 = __loadI328U((($l9 + 148) & 0xFFFFFFFF));
$t709 = $t708;
if ($t709) { break 5; }
F142::run(($l11 + 776) & 0xFFFFFFFF, $l15, $l24);
if (($addr = $l11 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t710 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t710;
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t711 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l91 = $t711;
F143::run(($l11 + 776) & 0xFFFFFFFF, $l15);
do {
do {
if (($addr = $l11 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t712 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l86 = $t712;
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t713 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l88 = $t713;
$l89 = (($l18 + $l91) + $l86) + $l88;
$l4 = (($l10 - $l19) - $l8) - $l89;
$t714 = (((int)(($l4 >= (0.0)))) === 0);
if ($t714) { break 1; }
$t715 = ($l4 != (0.0));
if ($t715) { break 2; }
} while (false);
$l4 = 0.0;
} while (false);
$l64 = ($l9 + 149) & 0xFFFFFFFF;
if (($addr = $l64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t716 = \ord($__bloodpdfEngineM[$addr]);
$t717 = ($t716 !== 1);
if ($t717) { break 3; }
$t718 = F510::run($l15, $l4, $l24, $l91, $l18, $l88, $l86);
$l4 = $t718;
break 4;
} while (false);
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l91))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
} while (false);
$t719 = $l64;
if ($t719) { break 9; }
$t720 = __loadI328U((($l9 + 149) & 0xFFFFFFFF));
$t721 = $t720;
if ($t721) { break 9; }
do {
$t722 = $l66;
if ($t722) { break 1; }
do {
if (($addr = $l11 + 4262) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t723 = \ord($__bloodpdfEngineM[$addr]);
$l66 = $t723;
$t724 = ($l66 !== 5);
if ($t724) { break 1; }
if (($addr = $l15 + 1584) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t725 = \ord($__bloodpdfEngineM[$addr]);
$t726 = ($t725 !== 4);
if ($t726) { break 2; }
} while (false);
$t727 = (((int)(($l8 > ($l19 + (0.01))))) === 0);
if ($t727) { break 10; }
$t728 = ((($l66 + 4294967292) & 0xFFFFFFFF) < 3);
if ($t728) { break 1; }
$t729 = __loadI32((($l9 + 136) & 0xFFFFFFFF));
$t730 = F2320::run($l1, $t729, 0);
$t731 = (($t730 & 1) === 0);
if ($t731) { break 10; }
} while (false);
__storeF64($l11 + 3928, $l8);
__storeI64($l11 + 3920, 1);
$t732 = __loadI32((($l9 + 136) & 0xFFFFFFFF));
$t733 = __loadF64((($l9 + 72) & 0xFFFFFFFF));
F512::run(($l11 + 776) & 0xFFFFFFFF, $l1, $l2, $t732, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, 1, $t733, ($l11 + 3920) & 0xFFFFFFFF);
if (($addr = $l11 + 4192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t734 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t736 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t734, $t735, $t736);
__copy($__bloodpdfEngineM, ($l11 + 4160) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF, 104);
break 10;
} while (false);
$t737 = __loadI32((($l9 + 136) & 0xFFFFFFFF));
$t738 = F1533::run($l1, $l2, $t737, $l15, $l4, $l24, $l91, $l18, $l88, $l86, $l8, $l19);
$l4 = $t738;
} while (false);
$l4 = $l89 + $l4;
if (($addr = $l11 + 4176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t739 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t740 = (((int)(((\abs(($l4 - $t739))) > (0.01)))) === 0);
if ($t740) { break 1; }
if (($addr = $l11 + 4184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t741 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t741;
do {
if (($addr = $l64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t742 = \ord($__bloodpdfEngineM[$addr]);
$t743 = ($t742 !== 1);
if ($t743) { break 1; }
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t744 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t745 = !(($l13 ^ \PHP_INT_MIN) < ($t744 ^ \PHP_INT_MIN));
if ($t745) { break 7; }
if (($addr = $l56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t746 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t747 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t748 = __loadI32((((($t747 + $l61) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1114::run(($l11 + 776) & 0xFFFFFFFF, $l1, $l2, $t746, $t748, ($l9 + 24) & 0xFFFFFFFF, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, 1, $l4, 1, $l18);
if (($addr = $l11 + 4192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t749 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t750 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t751 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t749, $t750, $t751);
__copy($__bloodpdfEngineM, ($l11 + 4160) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF, 104);
break 2;
} while (false);
__storeF64($l11 + 3912, $l18);
__storeI64($l11 + 3904, 1);
$t752 = __loadI32((($l9 + 136) & 0xFFFFFFFF));
F512::run(($l11 + 776) & 0xFFFFFFFF, $l1, $l2, $t752, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, 1, $l4, ($l11 + 3904) & 0xFFFFFFFF);
if (($addr = $l11 + 4192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t753 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t754 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t755 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t753, $t754, $t755);
__copy($__bloodpdfEngineM, ($l11 + 4160) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF, 104);
} while (false);
if (($addr = $l11 + 4176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t756 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t757 = F1530::run((int)((($l55 & 255) === 0)), (int)(($l66 === 0)), $l42, $l10, $t756, $l19, $l8, $l67, $l63);
$l18 = $l90 + $t757;
if (($addr = $l54) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t758 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $l17 + ($l85 + $t758);
break 10;
} while (false);
F48::run(269434734, 3852);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3844);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3844);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3839);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 4219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t759 = (((int)(($l8 > ($l19 + (0.01))))) === 0);
if ($t759) { break 1; }
F1518::run($l1, $l2, ($l11 + 4160) & 0xFFFFFFFF, $l8);
} while (false);
$t760 = ($l42 !== 7);
if ($t760) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t761 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t762 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t762;
$t763 = F87::run(($l11 + 4160) & 0xFFFFFFFF, $l18, $l49, (($l68 === 0)) ? 1298688 : $t761, $l68);
$l18 = $l83 - $t763;
$t764 = ($l4 > $l18);
if ($t764) { break 2; }
$t765 = ($l18 != $l18);
if ($t765) { break 2; }
do {
$t766 = ($l4 == $l18);
if ($t766) { break 1; }
$l4 = $l18;
break 3;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
break 2;
} while (false);
if (($addr = $l11 + 4184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t767 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t768 = F1530::run((int)(($l56 === 0)), (int)((($l55 & 255) === 0)), $l42, $l10, $t767, $l4, $l18, $l67, $l63);
$l4 = $t768;
} while (false);
$l4 = $l79 + $l4;
if (($addr = $l54) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t769 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $l17 + ($l74 + $t769);
} while (false);
if (($addr = $l11 + 4160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t770 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t771 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l1, ($l11 + 4160) & 0xFFFFFFFF, $l18 - $t770, $l4 - $t771);
do {
$t772 = $l30 & 255;
if ($t772) { break 1; }
$t773 = ($l39 === 2294967296);
if ($t773) { break 1; }
$t774 = F147::run(($l11 + 4160) & 0xFFFFFFFF, $l50);
$l68 = $t774;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t775 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l95 = $t775;
$t776 = !(($l68 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN));
if ($t776) { break 3; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t777 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t777;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t778 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t779 = ($t778 !== 0);
if ($t779) { break 1; }
__storeI64($l11 + 792, 0);
__storeI64($l11 + 784, $l95);
__storeI32($l11 + 780, 0);
__storeI32($l11 + 776, $l15);
F148::run(($l11 + 776) & 0xFFFFFFFF, $l95, $l95, 538869469);
if (($addr = $l11 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t780 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t780;
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t781 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l95 = $t781;
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t782 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t782);
__storeI64($l1 + 3088, $l95);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l15);
} while (false);
__storeI32((((($l15 + (__mul32((($l68 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l39);
} while (false);
do {
if (($addr = $l11 + 4184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t783 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t783;
$t784 = __loadF64((($l9 + 128) & 0xFFFFFFFF));
$l4 = $t784;
$t785 = ($l17 > $l4);
if ($t785) { break 1; }
$t786 = ($l4 != $l4);
if ($t786) { break 1; }
do {
$t787 = ($l17 == $l4);
if ($t787) { break 1; }
$l17 = $l4;
break 2;
} while (false);
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
} while (false);
__storeF64($l11 + 4184, $l17);
F926::run($l1, ($l11 + 4160) & 0xFFFFFFFF, $l24, $l75, $l28);
F113::run(($l11 + 4264) & 0xFFFFFFFF, ($l11 + 4160) & 0xFFFFFFFF);
} while (false);
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
$l69 = ($l69 + 160) & 0xFFFFFFFF;
$l7 = ($l7 + 112) & 0xFFFFFFFF;
$l54 = ($l54 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(269434734, 4317);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l71 = ($l29) ? $l65 : $l68;
$l97 = (\is_int($v64 = $l71 + $l70) ? $v64 : __add64($l71, $l70));
$t788 = !(($l97 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN));
if ($t788) { break 1; }
$l15 = ($l54 + (__mul32((($l97 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
if (($addr = $l15 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t789 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t789;
if (($addr = $l15 + 150) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t790 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t790;
if (($addr = $l15 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t791 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t791;
if (($addr = $l15 + 151) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t792 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t792;
$l69 = ($l71 & 0xFFFFFFFF);
__storeF64((($l26 + (($l69 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
$t793 = !(($l73 ^ \PHP_INT_MIN) < ($l93 ^ \PHP_INT_MIN));
if ($t793) { break 4; }
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t794 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t795 = !(($l71 ^ \PHP_INT_MIN) < ($t794 ^ \PHP_INT_MIN));
if ($t795) { break 5; }
$l18 = $l18 + (($l15) ? $l16 : (0.0));
$l17 = $l17 + (($l7) ? $l16 : (0.0));
do {
do {
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t796 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t796 + ((($l69 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t797 = \ord($__bloodpdfEngineM[$addr]);
$t798 = $t797;
if ($t798) { break 1; }
$l19 = 0.0;
break 2;
} while (false);
$t799 = __loadF64((($l15 + $l20) & 0xFFFFFFFF));
$l19 = $t799;
} while (false);
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : __add64($l65, -1));
$l4 = $l8 + ($l31 + ($l18 + (($l4 + $l17) + $l19)));
continue 2;
} while (false);
break;
}
break;
}
F48::run(269434734, 3770);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3743);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3522);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t800 = ($l96 === 0);
if ($t800) { break 4; }
break 3;
} while (false);
$t801 = $l56;
if ($t801) { break 3; }
} while (false);
F85::run($l45);
} while (false);
F78::run(($l11 + 72) & 0xFFFFFFFF, 0, 0, 0, 112, $l96, 0, 538869469);
if (($addr = $l11 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t802 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t802;
if (($addr = $l11 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t803 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t803;
break 2;
} while (false);
$l65 = 0;
$l15 = 0;
} while (false);
__storeI64($l11 + 4736, $l65);
$l65 = 0;
__storeI64($l11 + 4728, 0);
__storeI32($l11 + 4724, 0);
__storeI32($l11 + 4720, $l15);
$l91 = 0.0;
$l90 = 0.0;
$l17 = 0.0;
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
do {
do {
do {
do {
$t804 = ($l68 === $l71);
if ($t804) { break 1; }
if (($addr = $l11 + 11816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t805 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t806 = !(($l71 ^ \PHP_INT_MIN) < ($t805 ^ \PHP_INT_MIN));
if ($t806) { break 2; }
do {
if (($addr = $l11 + 11808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t807 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = $t807;
$l15 = ($l69 + $l7) & 0xFFFFFFFF;
$t808 = __loadI328U((($l15 + 150) & 0xFFFFFFFF));
$t809 = ($t808 !== 1);
if ($t809) { break 1; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
$t810 = ($l65 === 0);
if ($t810) { break 4; }
} while (false);
do {
$t811 = __loadI328U((($l15 + 151) & 0xFFFFFFFF));
$t812 = ($t811 !== 1);
if ($t812) { break 1; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
$t813 = ($l65 === 0);
if ($t813) { break 5; }
} while (false);
do {
$l54 = ($l15 + 148) & 0xFFFFFFFF;
if (($addr = $l54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t814 = \ord($__bloodpdfEngineM[$addr]);
$t815 = ($t814 !== 1);
if ($t815) { break 1; }
__storeI64($l11 + 4712, 0);
__storeI64($l11 + 4704, 0);
__storeI64($l11 + 4696, 0);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t816 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t817 = !(($l14 ^ \PHP_INT_MIN) < ($t816 ^ \PHP_INT_MIN));
if ($t817) { break 6; }
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t818 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t819 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$l9 = $t819;
$t820 = !(($l9 ^ \PHP_INT_MIN) < ($t818 ^ \PHP_INT_MIN));
if ($t820) { break 7; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t821 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t822 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t823 = __loadI32((((($t822 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1212::run(($l11 + 4696) & 0xFFFFFFFF, $l2, $l15, ($t821 + $l72) & 0xFFFFFFFF, $l12, $t823, ($l11 + 11832) & 0xFFFFFFFF);
do {
do {
$t824 = ($l6 === 0);
if ($t824) { break 1; }
$t825 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$l4 = $t825;
break 2;
} while (false);
do {
do {
$t826 = ($l26 === 1);
if ($t826) { break 1; }
$l4 = $l24;
$t827 = ($l64 === 0);
if ($t827) { break 2; }
break 3;
} while (false);
$l4 = $l24;
$t828 = $l30;
if ($t828) { break 2; }
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t829 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t830 = !(($l14 ^ \PHP_INT_MIN) < ($t829 ^ \PHP_INT_MIN));
if ($t830) { break 9; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t831 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1541::run(($l11 + 776) & 0xFFFFFFFF, $l2, $l15, ($t831 + $l72) & 0xFFFFFFFF);
$l16 = $l24;
do {
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t832 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t832;
$t833 = ($l24 < $l4);
if ($t833) { break 1; }
$l16 = $l24;
$t834 = ($l4 != $l4);
if ($t834) { break 1; }
do {
$t835 = ($l24 == $l4);
if ($t835) { break 1; }
$l16 = $l4;
break 2;
} while (false);
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | $l52)))[1];
} while (false);
if (($addr = $l11 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t836 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t836;
$t837 = ($l4 > $l16);
if ($t837) { break 1; }
$t838 = ($l16 != $l16);
if ($t838) { break 1; }
do {
$t839 = ($l4 == $l16);
if ($t839) { break 1; }
$l4 = $l16;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
if (($addr = $l11 + 4712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t840 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 792, $t840);
if (($addr = $l11 + 4704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t841 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 784, $t841);
if (($addr = $l11 + 4696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t842 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 776, $t842);
$l16 = 1.0;
do {
$t843 = ($l4 < (1.0));
if ($t843) { break 1; }
$t844 = ($l4 != $l4);
if ($t844) { break 1; }
$l16 = $l4;
$t845 = ($l4 != (1.0));
if ($t845) { break 1; }
$l16 = 1.0;
} while (false);
$l19 = 0.0;
F1187::run(($l11 + 4664) & 0xFFFFFFFF, $l1, $l2, ($l11 + 776) & 0xFFFFFFFF, 0.0, 0.0, $l16, $l12);
__storeI64($l11 + 3976, 0);
__storeI64($l11 + 3984, 0);
__storeF64($l11 + 3992, $l4);
if (($addr = $l11 + 4664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t846 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t846;
__storeI64($l11 + 4664, 0);
__storeI64($l11 + 4640, $l73);
if (($addr = $l11 + 4672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t847 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t847;
__storeI64($l11 + 4672, 0);
__storeI64($l11 + 4648, $l73);
if (($addr = $l11 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t848 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t848;
__storeI64($l11 + 4680, 0);
__storeI64($l11 + 4656, $l73);
if (($addr = $l11 + 4688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t849 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 4000, $t849);
$t850 = __loadI32((($l15 + 140) & 0xFFFFFFFF));
F145::run(($l11 + 4056) & 0xFFFFFFFF, 14, ($l11 + 3976) & 0xFFFFFFFF, $t850, 0, 0, 0, ($l11 + 4640) & 0xFFFFFFFF);
break 22;
} while (false);
$t851 = __loadI32((($l15 + 140) & 0xFFFFFFFF));
$l9 = $t851;
$l73 = $l9;
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t852 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t852;
$l42 = ($l15 + 149) & 0xFFFFFFFF;
if (($addr = $l42) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t853 = \ord($__bloodpdfEngineM[$addr]);
$t854 = $t853;
if ($t854) { break 20; }
do {
do {
$t855 = $l6;
if ($t855) { break 1; }
$t856 = (($l73 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t856) { break 2; }
F48::run(269434734, 2614);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t857 = !(($l73 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t857) { break 9; }
$l19 = 0.0;
$l73 = 0;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t858 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t858 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t859 = \ord($__bloodpdfEngineM[$addr]);
$t860 = F602::run($l36, $t859);
$t861 = ((((int)((($t860 & 255) < 2))) & $l66) === 0);
if ($t861) { break 19; }
$t862 = __loadI328U((($l9 + 1488) & 0xFFFFFFFF));
$t863 = $t862;
if ($t863) { break 19; }
$t864 = __loadI328U((($l9 + 1608) & 0xFFFFFFFF));
$t865 = ($t864 === 0);
if ($t865) { break 19; }
$l4 = 0.0;
$t866 = __loadI328U((($l9 + 1656) & 0xFFFFFFFF));
$t867 = ($t866 === 0);
if ($t867) { break 20; }
F507::run(($l11 + 776) & 0xFFFFFFFF, $l9, $l24);
F142::run(($l11 + 584) & 0xFFFFFFFF, $l9, $l24);
if (($addr = $l11 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t868 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t868;
if (($addr = $l11 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t869 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t869;
F143::run(($l11 + 584) & 0xFFFFFFFF, $l9);
do {
do {
if (($addr = $l11 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t870 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t871 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t872 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t872;
if (($addr = $l11 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t873 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l75 = $t873;
$l79 = (($l18 + $l16) + $l8) + $l75;
$l4 = (($l99 - $t870) - $t871) - $l79;
$t874 = (((int)(($l4 >= (0.0)))) === 0);
if ($t874) { break 1; }
$t875 = ($l4 != (0.0));
if ($t875) { break 2; }
} while (false);
$l4 = 0.0;
} while (false);
$t876 = F1113::run($l9, $l4, $l99, $l18, $l16, $l8, $l75);
$l4 = $l79 + $t876;
$l73 = 1;
break 20;
} while (false);
$l18 = 0.0;
$l45 = 0;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t877 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t877 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t878 = __loadI328U((($l9 + 1464) & 0xFFFFFFFF));
$t879 = $t878;
if ($t879) { break 12; }
if (($addr = $l9 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t880 = \ord($__bloodpdfEngineM[$addr]);
$t881 = F602::run($l36, $t880);
$l39 = $t881;
F507::run(($l11 + 776) & 0xFFFFFFFF, $l9, $l24);
if (($addr = $l11 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t882 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t882;
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t883 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t883;
F142::run(($l11 + 4592) & 0xFFFFFFFF, $l9, $l24);
F143::run(($l11 + 4560) & 0xFFFFFFFF, $l9);
if (($addr = $l11 + 4616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t884 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t884;
if (($addr = $l11 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t885 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l75 = $t885;
if (($addr = $l11 + 4584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t886 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l79 = $t886;
if (($addr = $l11 + 4568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t887 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l78 = $t887;
$l19 = (($l8 + $l75) + $l79) + $l78;
do {
$l39 = $l39 & 255;
$t888 = ($l39 === 1);
if ($t888) { break 1; }
$t889 = (($l30 & ((int)(($l39 === 0)))) === 0);
if ($t889) { break 11; }
break 10;
} while (false);
$t890 = $l30;
if ($t890) { break 9; }
break 10;
} while (false);
do {
$t891 = ($l6 === 0);
if ($t891) { break 1; }
do {
$t892 = ($l90 > (0.0));
if ($t892) { break 1; }
$t893 = (((int)(($l91 > (0.0)))) === 0);
if ($t893) { break 2; }
} while (false);
$l4 = $l91 + $l90;
$t894 = ($l17 > $l4);
if ($t894) { break 1; }
$t895 = ($l4 != $l4);
if ($t895) { break 1; }
do {
$t896 = ($l17 == $l4);
if ($t896) { break 1; }
$l17 = $l4;
break 2;
} while (false);
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
} while (false);
$t897 = F74::run(($l11 + 4840) & 0xFFFFFFFF, 24, 538869469);
$l15 = $t897;
if (($addr = $l11 + 4736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t898 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t898);
if (($addr = $l11 + 4728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t899 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t899);
if (($addr = $l11 + 4720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t900 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t900);
F948::run(($l11 + 4816) & 0xFFFFFFFF, $l17);
F948::run(($l11 + 4792) & 0xFFFFFFFF, $l90);
F948::run(($l11 + 4768) & 0xFFFFFFFF, $l10);
F813::run(($l11 + 4744) & 0xFFFFFFFF, $l65);
continue 22;
} while (false);
F48::run(269434734, 2255);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269434734, 2266);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269434734, 2275);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 2291);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 2299);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 2321);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 2520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t901 = __loadI328U((($l9 + 1680) & 0xFFFFFFFF));
$t902 = ($t901 === 0);
if ($t902) { break 1; }
$t903 = __loadI328U((($l9 + 1632) & 0xFFFFFFFF));
$t904 = ($t903 === 0);
if ($t904) { break 1; }
do {
do {
$l18 = (($l24 - $l4) - $l16) - $l19;
$t905 = (((int)(($l18 >= (0.0)))) === 0);
if ($t905) { break 1; }
$t906 = ($l18 != (0.0));
if ($t906) { break 2; }
} while (false);
$l18 = 0.0;
} while (false);
$t907 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$t908 = F1533::run($l1, $l2, $t907, $l9, $l18, $l24, $l75, $l8, $l78, $l79, $l16, $l4);
$l18 = $l19 + $t908;
break 2;
} while (false);
$l55 = ($l15 + 136) & 0xFFFFFFFF;
if (($addr = $l55) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t909 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l39 = $t909;
$t910 = F483::run($l20, $l39, 1233192);
$t911 = $t910 & 1;
if ($t911) { break 2; }
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t912 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t913 = !(($l39 ^ \PHP_INT_MIN) < ($t912 ^ \PHP_INT_MIN));
if ($t913) { break 3; }
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t914 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = ($t914 + ((($l39 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l56 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t915 = \ord($__bloodpdfEngineM[$addr]);
$t916 = ($t915 !== 1);
if ($t916) { break 1; }
if (($addr = $l56 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t917 = \ord($__bloodpdfEngineM[$addr]);
$l56 = $t917;
F873::run(($l11 + 48) & 0xFFFFFFFF, $l20, $l39);
if (($addr = $l11 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t918 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t918;
__storeI64($l11 + 600, $l73);
if (($addr = $l11 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t919 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 592, $t919);
if (($addr = $l11 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t920 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 584, $t920);
$t921 = F1225::run(($l11 + 584) & 0xFFFFFFFF, $l56);
$l56 = $t921;
do {
$t922 = ($l73 < 1);
if ($t922) { break 1; }
F64::run(($l11 + 584) & 0xFFFFFFFF);
} while (false);
$t923 = (($l56 & 1) === 0);
if ($t923) { break 1; }
F1385::run(($l11 + 776) & 0xFFFFFFFF, $l20, $l39, 0);
do {
if (($addr = $l11 + 2282) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t924 = \ord($__bloodpdfEngineM[$addr]);
$t925 = ($t924 !== 1);
if ($t925) { break 1; }
if (($addr = $l11 + 2280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t926 = \ord($__bloodpdfEngineM[$addr]);
$t927 = $t926 & 1;
if ($t927) { break 1; }
if (($addr = $l11 + 2281) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t928 = \ord($__bloodpdfEngineM[$addr]);
$l39 = $t928;
F1386::run(($l11 + 776) & 0xFFFFFFFF);
$t929 = $l39;
if ($t929) { break 2; }
$t930 = __loadI328U((($l9 + 1488) & 0xFFFFFFFF));
$t931 = $t930;
if ($t931) { break 2; }
if (($addr = $l9 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t932 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t933 = (((int)(($t932 <= (0.001)))) === 0);
if ($t933) { break 2; }
break 4;
} while (false);
F1386::run(($l11 + 776) & 0xFFFFFFFF);
} while (false);
do {
do {
if (($addr = $l9 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t934 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t935 = (((int)(($t934 > (0.001)))) === 0);
if ($t935) { break 1; }
$t936 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$l18 = $t936;
do {
if (($addr = $l9 + 3037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t937 = \ord($__bloodpdfEngineM[$addr]);
$t938 = $t937;
if ($t938) { break 1; }
do {
if (($addr = $l11 + 4592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t939 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t940 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t941 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t942 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = ((($l18 - $t939) - $t940) - $t941) - $t942;
$t943 = (((int)(($l18 >= (0.0)))) === 0);
if ($t943) { break 1; }
$t944 = ($l18 != (0.0));
if ($t944) { break 2; }
} while (false);
$l18 = 0.0;
} while (false);
if (($addr = $l55) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t945 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t946 = F1034::run($l9, $l18, ($l11 + 4592) & 0xFFFFFFFF, ($l11 + 4560) & 0xFFFFFFFF);
$t947 = F1533::run($l1, $l2, $t945, $l9, $t946, $l24, $l75, $l8, $l78, $l79, $l16, $l4);
$l4 = $t947;
break 2;
} while (false);
if (($addr = $l55) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t948 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F942::run(($l11 + 776) & 0xFFFFFFFF, $l1, $l2, $t948, 0);
$l86 = 0.0;
$l88 = 0.0;
do {
$t949 = (((int)(($l4 >= (0.0)))) === 0);
if ($t949) { break 1; }
$l88 = $l4;
$t950 = ($l4 != (0.0));
if ($t950) { break 1; }
$l88 = 0.0;
} while (false);
do {
$t951 = (((int)(($l16 >= (0.0)))) === 0);
if ($t951) { break 1; }
$l86 = $l16;
$t952 = ($l16 != (0.0));
if ($t952) { break 1; }
$l86 = 0.0;
} while (false);
$l18 = 0.0;
do {
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t953 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l86 = $l88 + $l86;
$l88 = $t953 - $l86;
$t954 = (((int)(($l88 >= (0.0)))) === 0);
if ($t954) { break 1; }
$l18 = $l88;
$t955 = ($l88 != (0.0));
if ($t955) { break 1; }
$l18 = 0.0;
} while (false);
do {
do {
$l86 = $l24 - $l86;
$t956 = (((int)(($l86 >= (0.0)))) === 0);
if ($t956) { break 1; }
$t957 = ($l86 != (0.0));
if ($t957) { break 2; }
} while (false);
$l86 = 0.0;
} while (false);
do {
$t958 = ($l18 < $l86);
if ($t958) { break 1; }
do {
$t959 = ($l18 == $l86);
if ($t959) { break 1; }
$l18 = $l86;
break 2;
} while (false);
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l86))[1]) | (\unpack('q', \pack('e', $l18))[1]))))[1];
} while (false);
if (($addr = $l55) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t960 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l45 = $t960;
do {
do {
$l18 = $l18 - $l19;
$t961 = (((int)(($l18 >= (0.0)))) === 0);
if ($t961) { break 1; }
$t962 = ($l18 != (0.0));
if ($t962) { break 2; }
} while (false);
$l18 = 0.0;
} while (false);
$t963 = F1533::run($l1, $l2, $l45, $l9, $l18, $l24, $l75, $l8, $l78, $l79, $l16, $l4);
$l4 = $t963;
} while (false);
$l18 = $l19 + $l4;
} while (false);
$l45 = 1;
} while (false);
$l39 = ($l69 + (__mul32((($l71 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
F508::run(($l11 + 32) & 0xFFFFFFFF, ($l9 + 2024) & 0xFFFFFFFF, $l27);
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t964 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t965 = ($t964 !== 0);
if ($t965) { break 2; }
$l55 = ($l15 + 72) & 0xFFFFFFFF;
if (($addr = $l55) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t966 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t967 = __loadF64((($l15 + 56) & 0xFFFFFFFF));
$t968 = ((\abs(($t966 - $t967))) > (0.001));
if ($t968) { break 2; }
do {
$t969 = __loadF64((($l15 + 112) & 0xFFFFFFFF));
$t970 = ($t969 > (0.0));
if ($t970) { break 1; }
$t971 = __loadF64((($l15 + 120) & 0xFFFFFFFF));
$t972 = ($t971 > (0.0));
if ($t972) { break 1; }
do {
if (($addr = $l9 + 1584) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t973 = \ord($__bloodpdfEngineM[$addr]);
$t974 = ($t973 === 4);
if ($t974) { break 1; }
$t975 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$t976 = F2035::run($l1, $t975, 0);
$t977 = $t976 & 1;
if ($t977) { break 2; }
} while (false);
if (($addr = $l1 + 3636) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t978 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = $t978;
$t979 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$l56 = $t979;
__storeI32($l1 + 3636, $l56);
$l39 = ($l39 + 136) & 0xFFFFFFFF;
break 5;
} while (false);
if (($addr = $l1 + 3636) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t980 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = $t980;
$l39 = ($l15 + 136) & 0xFFFFFFFF;
if (($addr = $l39) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t981 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t981;
__storeI32($l1 + 3636, $l56);
$t982 = ($l22 === 0);
if ($t982) { break 4; }
break 3;
} while (false);
F48::run(1303717084, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 3636) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t983 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = $t983;
$t984 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
__storeI32($l1 + 3636, $t984);
$l39 = ($l39 + 136) & 0xFFFFFFFF;
} while (false);
F142::run(($l11 + 4528) & 0xFFFFFFFF, $l9, $l24);
F143::run(($l11 + 4496) & 0xFFFFFFFF, $l9);
$l42 = ($l15 + 72) & 0xFFFFFFFF;
if (($addr = $l42) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t985 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t985;
do {
if (($addr = $l9 + 3037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t986 = \ord($__bloodpdfEngineM[$addr]);
$t987 = $t986;
if ($t987) { break 1; }
if (($addr = $l11 + 4528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t988 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t989 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t990 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 4512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t991 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = ((($l4 - $t988) - $t989) - $t990) - $t991;
} while (false);
$t992 = F2100::run($l1, $l15, $l27);
$l54 = $t992;
if (($addr = $l39) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t993 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t993;
do {
$t994 = (($l54 & 1) === 0);
if ($t994) { break 1; }
__storeI64($l11 + 3960, 1);
$t995 = __loadI64((($l15 + 56) & 0xFFFFFFFF));
__storeI64($l11 + 3968, $t995);
F512::run(($l11 + 4392) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, $l45, $l18, ($l11 + 3960) & 0xFFFFFFFF);
if (($addr = $l11 + 4416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t996 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t996;
if (($addr = $l42) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t997 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 4416, $t997);
if (($addr = $l11 + 4494) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t998 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t998;
__copy($__bloodpdfEngineM, ($l11 + 4056) & 0xFFFFFFFF, ($l11 + 4392) & 0xFFFFFFFF, 104);
$l19 = ($l9) ? $l4 : (0.0);
break 3;
} while (false);
$l19 = 0.0;
$l16 = 0.0;
do {
$t999 = (((int)(($l4 >= (0.0)))) === 0);
if ($t999) { break 1; }
$l16 = $l4;
$t1000 = ($l4 != (0.0));
if ($t1000) { break 1; }
$l16 = 0.0;
} while (false);
__storeI328($l11 + 3952, 1);
__storeI64($l11 + 3944, 0);
__storeF64($l11 + 3936, $l16);
F918::run(($l11 + 4056) & 0xFFFFFFFF, $l1, $l2, $l9, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, $l45, $l18, ($l11 + 3936) & 0xFFFFFFFF);
break 2;
} while (false);
F317::run(($l11 + 4288) & 0xFFFFFFFF, $l1, $l2, $l56, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, $l45, $l18);
$l19 = 0.0;
do {
$t1001 = (((int)(($l27 < (0.0)))) === 0);
if ($t1001) { break 1; }
$t1002 = __loadI328U((($l15 + 153) & 0xFFFFFFFF));
$t1003 = $t1002;
if ($t1003) { break 1; }
if (($addr = $l42) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1004 = \ord($__bloodpdfEngineM[$addr]);
$t1005 = $t1004;
if ($t1005) { break 1; }
if (($addr = $l54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1006 = \ord($__bloodpdfEngineM[$addr]);
$t1007 = $t1006;
if ($t1007) { break 1; }
if (($addr = $l11 + 4312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1008 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1008;
if (($addr = $l55) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1009 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1010 = (((int)(($l4 > ($t1009 + (0.01))))) === 0);
if ($t1010) { break 1; }
if (($addr = $l39) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1011 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1012 = F2035::run($l1, $t1011, 0);
$t1013 = (($t1012 & 1) === 0);
if ($t1013) { break 1; }
if (($addr = $l55) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1014 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 4312, $t1014);
$l19 = $l4;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 4056) & 0xFFFFFFFF, ($l11 + 4288) & 0xFFFFFFFF, 104);
} while (false);
__storeI32($l1 + 3636, $l69);
break 4;
} while (false);
$l4 = 0.0;
} while (false);
__storeF64($l11 + 4632, $l4);
__storeI64($l11 + 4624, $l73);
$t1015 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$t1016 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
F512::run(($l11 + 4056) & 0xFFFFFFFF, $l1, $l2, $t1015, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, 1, $t1016, ($l11 + 4624) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t1017 = !(($l73 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t1017) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1018 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = ($t1018 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l69 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1019 = \ord($__bloodpdfEngineM[$addr]);
$t1020 = F602::run($l36, $t1019);
$l54 = $t1020 & 255;
do {
do {
do {
$t1021 = ($l6 === 0);
if ($t1021) { break 1; }
$l19 = 0.0;
$l45 = 0;
$t1022 = ((int)(($l54 < 2))) & $l66;
if ($t1022) { break 2; }
break 7;
} while (false);
$l19 = 0.0;
$l45 = 0;
$t1023 = __loadI328U((($l69 + 1464) & 0xFFFFFFFF));
$t1024 = ($t1023 === 0);
if ($t1024) { break 2; }
break 4;
} while (false);
$t1025 = __loadI328U((($l69 + 1488) & 0xFFFFFFFF));
$t1026 = $t1025;
if ($t1026) { break 5; }
$t1027 = __loadI328U((($l69 + 1608) & 0xFFFFFFFF));
$t1028 = ($t1027 === 0);
if ($t1028) { break 5; }
$l4 = 0.0;
$t1029 = __loadI328U((($l69 + 1656) & 0xFFFFFFFF));
$t1030 = ($t1029 === 0);
if ($t1030) { break 6; }
F507::run(($l11 + 776) & 0xFFFFFFFF, $l69, $l24);
F142::run(($l11 + 584) & 0xFFFFFFFF, $l69, $l24);
if (($addr = $l11 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1031 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1031;
if (($addr = $l11 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1032 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t1032;
F143::run(($l11 + 584) & 0xFFFFFFFF, $l69);
do {
do {
if (($addr = $l11 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1033 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1034 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1035 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1035;
if (($addr = $l11 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1036 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l75 = $t1036;
$l79 = (($l18 + $l16) + $l8) + $l75;
$l4 = (($l99 - $t1033) - $t1034) - $l79;
$t1037 = (((int)(($l4 >= (0.0)))) === 0);
if ($t1037) { break 1; }
$t1038 = ($l4 != (0.0));
if ($t1038) { break 2; }
} while (false);
$l4 = 0.0;
} while (false);
$t1039 = F1113::run($l69, $l4, $l99, $l18, $l16, $l8, $l75);
$l4 = $l79 + $t1039;
$l45 = 1;
break 6;
} while (false);
do {
do {
$t1040 = ($l54 === 1);
if ($t1040) { break 1; }
$t1041 = (($l30 & ((int)(($l54 === 0)))) === 0);
if ($t1041) { break 4; }
break 2;
} while (false);
$t1042 = ($l30 === 0);
if ($t1042) { break 3; }
} while (false);
$t1043 = __loadI328U((($l69 + 1680) & 0xFFFFFFFF));
$t1044 = ($t1043 === 0);
if ($t1044) { break 2; }
$l4 = 0.0;
$t1045 = __loadI328U((($l69 + 1632) & 0xFFFFFFFF));
$t1046 = ($t1045 === 0);
if ($t1046) { break 3; }
F507::run(($l11 + 776) & 0xFFFFFFFF, $l69, $l24);
$l4 = 0.0;
$l45 = 1;
if (($addr = $l11 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1047 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1048 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = ($l24 - $t1047) - $t1048;
$t1049 = (((int)(($l16 >= (0.0)))) === 0);
if ($t1049) { break 3; }
$t1050 = ($l16 == (0.0));
if ($t1050) { break 3; }
$l4 = $l16;
break 3;
} while (false);
F48::run(269434734, 2367);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0.0;
} while (false);
$t1051 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$t1052 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
F1532::run(($l11 + 4056) & 0xFFFFFFFF, $l1, $l2, $l9, $t1051, ($l15 + 24) & 0xFFFFFFFF, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, $l45, $l4, 1, $t1052);
break 3;
} while (false);
$l4 = 0.0;
} while (false);
$t1053 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$t1054 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
F1532::run(($l11 + 4056) & 0xFFFFFFFF, $l1, $l2, $l9, $t1053, ($l15 + 24) & 0xFFFFFFFF, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF, 1, $t1054, $l45, $l4);
} while (false);
if (($addr = $l11 + 4080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1055 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t1055;
if (($addr = $l11 + 4072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1056 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1056;
if (($addr = $l11 + 4144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1057 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l11 + 776) & 0xFFFFFFFF, $t1057, $l53);
do {
do {
if (($addr = $l11 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1058 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l75 = $t1058;
if (($addr = $l11 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1059 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l79 = $t1059;
if (($addr = $l11 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1060 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1061 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l6) ? (($l18 + $l75) + $l79) : (($l16 + $t1060) + $t1061);
$t1062 = ($l17 > $l4);
if ($t1062) { break 1; }
$t1063 = ($l4 != $l4);
if ($t1063) { break 1; }
$l8 = $l4;
$t1064 = ($l17 != $l4);
if ($t1064) { break 2; }
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
break 2;
} while (false);
$l8 = $l17;
} while (false);
do {
do {
$t1065 = $l6;
if ($t1065) { break 1; }
$l16 = $l18;
break 2;
} while (false);
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1066 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t1066;
$t1067 = __loadI32((($l15 + 140) & 0xFFFFFFFF));
$l9 = $t1067;
$t1068 = !(($l9 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t1068) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1069 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = $t1069;
$l9 = ($l69 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1070 = \ord($__bloodpdfEngineM[$addr]);
$t1071 = F602::run($l36, $t1070);
$t1072 = (($t1071 & 255) !== 7);
if ($t1072) { break 4; }
$t1073 = __loadI328U((($l9 + 1608) & 0xFFFFFFFF));
$t1074 = ($t1073 === 0);
if ($t1074) { break 4; }
$t1075 = __loadI328U((($l9 + 1656) & 0xFFFFFFFF));
$t1076 = ($t1075 === 0);
if ($t1076) { break 4; }
$t1077 = F87::run(($l11 + 4056) & 0xFFFFFFFF, $l79, $l49, $l69, $l73);
$l17 = $t1077 + $l75;
$t1078 = ($l90 > $l17);
if ($t1078) { break 2; }
$t1079 = ($l17 != $l17);
if ($t1079) { break 2; }
$l18 = $l17;
$t1080 = ($l90 != $l17);
if ($t1080) { break 3; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l90))[1]))))[1];
break 3;
} while (false);
F48::run(269434734, 3042);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = $l90;
} while (false);
do {
$l4 = $l4 - $l17;
$t1081 = ($l91 > $l4);
if ($t1081) { break 1; }
$t1082 = ($l4 != $l4);
if ($t1082) { break 1; }
do {
$t1083 = ($l91 == $l4);
if ($t1083) { break 1; }
$l91 = $l4;
break 2;
} while (false);
$l91 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
} while (false);
$l90 = $l18;
} while (false);
$t1084 = __loadF64((($l15 + 96) & 0xFFFFFFFF));
$l4 = $t1084 + ($l10 + $l16);
$t1085 = __loadF64((($l15 + 104) & 0xFFFFFFFF));
$l16 = $t1085;
do {
$t1086 = (((int)(($l19 > (0.0)))) === 0);
if ($t1086) { break 1; }
if (($addr = $l11 + 11808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1087 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t1087 + $l7) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF), $l19);
} while (false);
$l10 = $l16 + $l4;
$t1088 = F280::run(($l11 + 4720) & 0xFFFFFFFF, 112, 538869469);
$l15 = $t1088;
__copy($__bloodpdfEngineM, ($l15 + 8) & 0xFFFFFFFF, ($l11 + 4056) & 0xFFFFFFFF, 104);
__storeI328($l15, 1);
if (($addr = $l11 + 4728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1089 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 4728, (\is_int($v64 = $t1089 + 1) ? $v64 : __add64($t1089, 1)));
$l71 = (\is_int($v64 = $l71 + 1) ? $v64 : __add64($l71, 1));
$l7 = ($l7 + 160) & 0xFFFFFFFF;
$l17 = $l8;
continue 1;
}
break;
}
} while (false);
$l71 = (\is_int($v64 = $l71 + -1) ? $v64 : __add64($l71, -1));
$l54 = ($l54 + 160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(269434734, 453);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269434734, 400);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F865::run(($l11 + 5288) & 0xFFFFFFFF);
$l72 = 0;
$l98 = 0;
$l16 = $l10;
break 3;
} while (false);
F865::run(($l11 + 5288) & 0xFFFFFFFF);
} while (false);
$l72 = 0;
$t1090 = F2101::run($l1, $l2, $l9, $l24, $l27, ($l11 + 11832) & 0xFFFFFFFF);
$l16 = $t1090;
} while (false);
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1091 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1092 = !(($l68 ^ \PHP_INT_MIN) < ($t1091 ^ \PHP_INT_MIN));
if ($t1092) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1093 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l69 = ($t1093 + $l69) & 0xFFFFFFFF;
do {
do {
$t1094 = ($l71 === 1);
if ($t1094) { break 1; }
F1520::run(($l11 + 328) & 0xFFFFFFFF, $l69, $l16 - $l10, $l27, $l10);
$l18 = $l16;
if (($addr = $l11 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1095 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1096 = ($t1095 !== 1);
if ($t1096) { break 2; }
if (($addr = $l11 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1097 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l95 = $t1097;
} while (false);
$t1098 = __loadI328U((($l69 + 3037) & 0xFFFFFFFF));
$t1099 = F1188::run($t1098, \unpack('e', \pack('q', $l95))[1], $l81, $l82, $l83, $l84);
$l18 = $l10 + $t1099;
} while (false);
$l19 = $l16;
do {
$t1100 = (($l94 & 255) === 9);
if ($t1100) { break 1; }
$l19 = $l18;
$t1101 = ($l93 !== 1);
if ($t1101) { break 1; }
$t1102 = __loadI328U((($l69 + 3037) & 0xFFFFFFFF));
$t1103 = F1188::run($t1102, $l4, $l81, $l82, $l83, $l84);
$l19 = $l10 + $t1103;
} while (false);
$l4 = $l10;
$t1104 = ($l98 === 0);
if ($t1104) { break 3; }
$t1105 = ($l16 < $l18);
if ($t1105) { break 2; }
$t1106 = ($l18 != $l18);
if ($t1106) { break 2; }
do {
$t1107 = ($l16 == $l18);
if ($t1107) { break 1; }
$l4 = $l18;
break 4;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
break 3;
} while (false);
F48::run(269434734, 1158);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l16;
} while (false);
$l16 = \unpack('e', \pack('q', $l97))[1];
do {
do {
do {
do {
do {
do {
$t1108 = ($l73 !== 1);
if ($t1108) { break 1; }
$l4 = \unpack('e', \pack('q', $l96))[1];
$t1109 = (($l92 & 255) === 0);
if ($t1109) { break 2; }
$t1110 = ($l10 < $l4);
if ($t1110) { break 1; }
$t1111 = ($l10 != $l10);
if ($t1111) { break 1; }
$l94 = (int)(($l10 != $l4));
$l4 = $l10;
$t1112 = $l94;
if ($t1112) { break 1; }
$l4 = \unpack('e', \pack('q', ($l96 & (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
$t1113 = ($l70 === 1);
if ($t1113) { break 2; }
break 4;
} while (false);
$l4 = $l10 + $l4;
$t1114 = ($l70 !== 1);
if ($t1114) { break 3; }
break 2;
} while (false);
$t1115 = (($l92 & 255) === 0);
if ($t1115) { break 1; }
$t1116 = ($l10 < $l16);
if ($t1116) { break 3; }
$t1117 = ($l10 != $l10);
if ($t1117) { break 3; }
do {
$t1118 = ($l10 == $l16);
if ($t1118) { break 1; }
$l16 = $l10;
break 4;
} while (false);
$l16 = \unpack('e', \pack('q', ($l97 & (\unpack('q', \pack('e', $l10))[1]))))[1];
break 3;
} while (false);
$l16 = $l10 + $l16;
break 2;
} while (false);
$l16 = 1000000000.0;
} while (false);
do {
$t1119 = __loadI328U((($l69 + 1560) & 0xFFFFFFFF));
$t1120 = $t1119;
if ($t1120) { break 1; }
$t1121 = ($l4 < $l16);
if ($t1121) { break 1; }
$t1122 = ($l16 != $l16);
if ($t1122) { break 1; }
do {
$t1123 = ($l4 == $l16);
if ($t1123) { break 1; }
$l18 = $l10;
break 5;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
$l18 = $l10;
break 5;
} while (false);
F1625::run(($l11 + 5080) & 0xFFFFFFFF, $l1, $l2, $l9, 0, 1);
} while (false);
$l4 = $l4 + $l90;
F507::run(($l11 + 776) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF, 0.0);
$l19 = 0.0;
do {
if (($addr = $l11 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1124 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1124;
$t1125 = (((int)(($l16 >= (0.0)))) === 0);
if ($t1125) { break 1; }
$l19 = $l16;
$t1126 = ($l16 != (0.0));
if ($t1126) { break 1; }
$l19 = 0.0;
} while (false);
$l18 = $l4 + $l91;
do {
do {
if (($addr = $l11 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1127 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1127;
$t1128 = (((int)(($l4 >= (0.0)))) === 0);
if ($t1128) { break 1; }
$t1129 = ($l4 != (0.0));
if ($t1129) { break 2; }
} while (false);
$l4 = 0.0;
} while (false);
$l16 = $l18;
do {
if (($addr = $l11 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1130 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $l19 + $l4;
$l4 = $t1130 - $l19;
$t1131 = ($l18 > $l4);
if ($t1131) { break 1; }
$l16 = $l18;
$t1132 = ($l4 != $l4);
if ($t1132) { break 1; }
do {
$t1133 = ($l18 == $l4);
if ($t1133) { break 1; }
$l16 = $l4;
break 2;
} while (false);
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
} while (false);
$l4 = $l16;
do {
if (($addr = $l11 + 5088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1134 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1134 - $l19;
$t1135 = ($l16 > $l19);
if ($t1135) { break 1; }
$l4 = $l16;
$t1136 = ($l19 != $l19);
if ($t1136) { break 1; }
do {
$t1137 = ($l16 == $l19);
if ($t1137) { break 1; }
$l4 = $l19;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
do {
if (($addr = $l11 + 7240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1138 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 7248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8300) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1140 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8337) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1141 = \ord($__bloodpdfEngineM[$addr]);
$t1142 = F1173::run($l2, $t1138, $t1139, $t1140, $t1141, 100.0);
$l69 = $t1142;
$t1143 = ($l69 < 14);
if ($t1143) { break 1; }
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1145 = !__ltu64(((($l69 + 4294967282) & 0xFFFFFFFF)), $t1144);
if ($t1145) { break 1; }
$l4 = (($l4 <= (0.0))) ? $l4 : ((\ceil((($l4 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
} while (false);
$l98 = 0;
$l99 = 0.0;
do {
do {
if (($addr = $l11 + 8216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1146 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l69 = (int)(($t1146 > (0.001)));
$t1147 = ($l69 === 0);
if ($t1147) { break 1; }
F508::run(($l11 + 312) & 0xFFFFFFFF, $l63, $l27);
do {
do {
if (($addr = $l11 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1149 = ($t1148 !== 1);
if ($t1149) { break 1; }
if (($addr = $l11 + 8325) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1150 = \ord($__bloodpdfEngineM[$addr]);
$l94 = $t1150;
if (($addr = $l11 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1152 = F1188::run($l94, \unpack('e', \pack('q', $t1151))[1], $l81, $l82, $l83, $l84);
$t1153 = F1113::run(($l11 + 5288) & 0xFFFFFFFF, $t1152, $l27, $l81, $l82, $l83, $l84);
$l19 = $t1153;
break 2;
} while (false);
$t1154 = ($l51 === 0);
if ($t1154) { break 2; }
if (($addr = $l11 + 8362) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1155 = \ord($__bloodpdfEngineM[$addr]);
$t1156 = F602::run($l36, $t1155);
$t1157 = (($t1156 & 255) > 1);
if ($t1157) { break 2; }
if (($addr = $l11 + 6896) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1158 = \ord($__bloodpdfEngineM[$addr]);
$t1159 = ($t1158 === 0);
if ($t1159) { break 2; }
$l19 = $l4;
if (($addr = $l11 + 6944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1160 = \ord($__bloodpdfEngineM[$addr]);
$t1161 = (($t1160 & 255) === 0);
if ($t1161) { break 3; }
do {
do {
$l19 = (($l25 - $l78) - $l74) - $l10;
$t1162 = (((int)(($l19 >= (0.0)))) === 0);
if ($t1162) { break 1; }
$t1163 = ($l19 != (0.0));
if ($t1163) { break 2; }
} while (false);
$l19 = 0.0;
} while (false);
$t1164 = F1113::run(($l11 + 5288) & 0xFFFFFFFF, $l19, $l25, $l81, $l82, $l83, $l84);
$l19 = $t1164;
if (($addr = $l11 + 8325) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1165 = \ord($__bloodpdfEngineM[$addr]);
$l94 = $t1165;
} while (false);
$l98 = 1;
$t1166 = F1034::run(($l11 + 5288) & 0xFFFFFFFF, ($l94 & 255) ? ($l10 + $l19) : $l19, ($l11 + 5256) & 0xFFFFFFFF, ($l11 + 5224) & 0xFFFFFFFF);
$l99 = $l18 + $t1166;
$l19 = $l99;
break 2;
} while (false);
$l19 = $l4;
} while (false);
do {
if (($addr = $l11 + 7328) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1167 = \ord($__bloodpdfEngineM[$addr]);
$t1168 = ($t1167 === 9);
if ($t1168) { break 1; }
F1633::run(($l11 + 296) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l64, $l24, $l89, $l88, $l91, $l90, $l75, $l79);
do {
if (($addr = $l11 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1170 = ($t1169 !== 1);
if ($t1170) { break 1; }
if (($addr = $l11 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1172 = F619::run($l18 + (\unpack('e', \pack('q', $t1171))[1]));
$l19 = $t1172;
break 2;
} while (false);
F1633::run(($l11 + 280) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l60, $l24, $l89, $l88, $l91, $l90, $l75, $l79);
do {
if (($addr = $l11 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1174 = ($t1173 !== 1);
if ($t1174) { break 1; }
if (($addr = $l11 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1176 = F619::run($l18 + (\unpack('e', \pack('q', $t1175))[1]));
$l19 = $t1176;
break 2;
} while (false);
$l19 = $l99;
$t1177 = $l98;
if ($t1177) { break 1; }
$t1178 = F1369::run($l2, ($l11 + 5288) & 0xFFFFFFFF);
$l94 = $t1178;
do {
do {
$l10 = $l4 - $l18;
$t1179 = (((int)(($l10 >= (0.0)))) === 0);
if ($t1179) { break 1; }
$t1180 = ($l10 != (0.0));
if ($t1180) { break 2; }
} while (false);
$l10 = 0.0;
} while (false);
do {
$t1181 = ($l94 < 14);
if ($t1181) { break 1; }
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1183 = !__ltu64(((($l94 + 4294967282) & 0xFFFFFFFF)), $t1182);
if ($t1183) { break 1; }
$l19 = $l4;
$t1184 = (((int)(($l10 > (0.0)))) === 0);
if ($t1184) { break 2; }
$l19 = $l18 + ((\ceil((($l10 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
break 2;
} while (false);
$l19 = $l4;
} while (false);
F1633::run(($l11 + 264) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l58, $l24, $l89, $l88, $l91, $l90, $l75, $l79);
if (($addr = $l11 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1185 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1185;
if (($addr = $l11 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t1186;
F1633::run(($l11 + 248) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l57, $l24, $l89, $l88, $l91, $l90, $l75, $l79);
$l94 = (int)(($l68 === 1));
$l10 = $l18 + $l4;
do {
do {
if (($addr = $l11 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1188 = ($t1187 !== 1);
if ($t1188) { break 1; }
if (($addr = $l11 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1189 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1189;
do {
$t1190 = ($l71 < 1);
if ($t1190) { break 1; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
} while (false);
$l4 = $l18 + $l4;
break 2;
} while (false);
do {
$t1191 = F923::run(($l11 + 5288) & 0xFFFFFFFF);
$t1192 = (($t1191 & 1) === 0);
if ($t1192) { break 1; }
$l4 = $l18;
$t1193 = ($l71 < 1);
if ($t1193) { break 2; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
$l4 = $l18;
break 2;
} while (false);
$t1194 = F1225::run(($l11 + 8416) & 0xFFFFFFFF, $l72);
$l72 = $t1194;
do {
$t1195 = ($l71 < 1);
if ($t1195) { break 1; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
} while (false);
$l4 = $l18;
if (($addr = $l11 + 8326) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1196 = \ord($__bloodpdfEngineM[$addr]);
$t1197 = $l72 & ((int)(($t1196 !== 0)));
if ($t1197) { break 1; }
F1633::run(($l11 + 232) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l60, $l24, $l89, $l88, $l91, $l90, $l75, $l79);
do {
do {
if (($addr = $l11 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1199 = ($t1198 !== 1);
if ($t1199) { break 1; }
if (($addr = $l11 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $l18 + (\unpack('e', \pack('q', $t1200))[1]);
$t1201 = ($l16 < $l4);
if ($t1201) { break 2; }
$t1202 = ($l4 != $l4);
if ($t1202) { break 2; }
$t1203 = ($l16 != $l4);
if ($t1203) { break 3; }
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
break 3;
} while (false);
$t1204 = ($l98 === 0);
if ($t1204) { break 1; }
$t1205 = ($l16 < $l99);
if ($t1205) { break 1; }
$t1206 = ($l99 != $l99);
if ($t1206) { break 1; }
do {
$t1207 = ($l16 == $l99);
if ($t1207) { break 1; }
$l4 = $l99;
break 3;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l99))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
break 2;
} while (false);
$l4 = $l16;
} while (false);
$l16 = ($l94) ? $l10 : (1000000000.0);
do {
$t1208 = ($l69 === 0);
if ($t1208) { break 1; }
if (($addr = $l11 + 6752) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1209 = \ord($__bloodpdfEngineM[$addr]);
$t1210 = $t1209 & 255;
if ($t1210) { break 1; }
if (($addr = $l11 + 6776) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1211 = \ord($__bloodpdfEngineM[$addr]);
$t1212 = $t1211 & 255;
if ($t1212) { break 1; }
F1033::run(($l11 + 5048) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF, $l24, $l27, ($l11 + 5256) & 0xFFFFFFFF, ($l11 + 5224) & 0xFFFFFFFF);
do {
if (($addr = $l11 + 5064) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1213 = \ord($__bloodpdfEngineM[$addr]);
$t1214 = ($t1213 !== 1);
if ($t1214) { break 1; }
if (($addr = $l11 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1215 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $l18 + $t1215;
$t1216 = ($l16 < $l10);
if ($t1216) { break 1; }
$t1217 = ($l10 != $l10);
if ($t1217) { break 1; }
do {
$t1218 = ($l16 == $l10);
if ($t1218) { break 1; }
$l16 = $l10;
break 2;
} while (false);
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
if (($addr = $l11 + 5048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1219 = \ord($__bloodpdfEngineM[$addr]);
$t1220 = (($t1219 & 255) !== 1);
if ($t1220) { break 1; }
if (($addr = $l11 + 5056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1221 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $l18 + $t1221;
$t1222 = ($l4 > $l10);
if ($t1222) { break 1; }
$t1223 = ($l10 != $l10);
if ($t1223) { break 1; }
do {
$t1224 = ($l4 == $l10);
if ($t1224) { break 1; }
$l4 = $l10;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
if (($addr = $l11 + 6800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1225 = \ord($__bloodpdfEngineM[$addr]);
$l69 = $t1225;
F865::run(($l11 + 5288) & 0xFFFFFFFF);
$l72 = 0;
$t1226 = $l69;
if ($t1226) { break 3; }
$t1227 = ($l4 < $l16);
if ($t1227) { break 3; }
$t1228 = ($l16 != $l16);
if ($t1228) { break 3; }
$t1229 = ($l4 == $l16);
if ($t1229) { break 2; }
} while (false);
$l4 = $l16;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
$l75 = ($l76) ? $l75 : $l74;
$l79 = ($l76) ? $l79 : $l78;
do {
do {
$l10 = $l19 - $l18;
$t1230 = (((int)(($l10 >= (0.0)))) === 0);
if ($t1230) { break 1; }
$t1231 = ($l10 != (0.0));
if ($t1231) { break 2; }
} while (false);
$l10 = 0.0;
} while (false);
$l75 = ($l77) ? $l75 : (0.0);
$l79 = ($l80) ? $l79 : (0.0);
$l69 = (int)(($l77 === 0));
$l76 = (int)(($l80 === 0));
$l18 = $l4;
do {
$t1232 = ($l4 > $l16);
if ($t1232) { break 1; }
$l18 = $l4;
$t1233 = ($l16 != $l16);
if ($t1233) { break 1; }
$l18 = $l16;
$t1234 = ($l4 != $l16);
if ($t1234) { break 1; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
$t1235 = F372::run($l19, $l4, $l18);
$l18 = $t1235;
if (($addr = $l11 + 11752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t1236;
__storeI64($l56, 0);
__storeI64($l56 + 8, 0);
__storeI32($l56 + 16, 0);
__storeI64($l54, 0);
__storeI64($l54 + 8, 0);
__storeI32($l54 + 16, 0);
__storeI32($l11 + 912, $l9);
__storeI3216($l11 + 924, 0);
__storeI32($l11 + 776, 1097352);
__storeI32($l11 + 800, 1097352);
__storeI32($l11 + 920, $l87);
__storeI32($l11 + 916, $l7);
__storeI328($l11 + 927, $l69);
__storeI328($l11 + 926, $l76);
__storeF64($l11 + 880, $l75);
__storeF64($l11 + 872, $l79);
__storeF64($l11 + 864, $l16);
__storeF64($l11 + 856, $l4);
__storeF64($l11 + 848, $l18);
__storeF64($l11 + 840, $l10);
__storeF64($l11 + 832, $l19);
__storeI64($l11 + 824, $l68);
__storeI328($l11 + 929, $l72);
__storeI328($l11 + 928, 0);
__storeF64($l11 + 896, $l85);
__storeF64($l11 + 888, $l86);
__storeI64($l11 + 904, 0);
F1796::run(($l11 + 11808) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF);
do {
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
$t1237 = ($l68 === 0);
if ($t1237) { break 1; }
__storeI64($l11 + 11752, $l68);
break 2;
} while (false);
F45::run(269434734, 1303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l65 = (\is_int($v64 = $l65 + -1) ? $v64 : __add64($l65, -1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(269434734, 234);
throw new \RuntimeException('wasm trap: unreachable');
}
}
