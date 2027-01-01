<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F362 {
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
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0.0;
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
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0;
$l86 = 0.0;
$l87 = 0.0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0.0;
$l91 = 0.0;
$l92 = 0.0;
$l93 = 0.0;
$l94 = 0.0;
$l95 = 0.0;
$l96 = 0.0;
$l97 = 0.0;
$l98 = 0;
$l99 = 0.0;
$l100 = 0.0;
$l101 = 0;
$l102 = 0.0;
$l103 = 0.0;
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
$l114 = 0;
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
$l125 = 0;
$l126 = 0.0;
$l127 = 0;
$l128 = 0;
$l129 = 0;
$l130 = 0;
$l131 = 0;
$l132 = 0.0;
$l133 = 0;
$l134 = 0;
$l135 = 0;
$l136 = 0;
$l137 = 0;
$l138 = 0.0;
$l139 = 0.0;
$l140 = 0.0;
$l141 = 0.0;
$l142 = 0.0;
$l143 = 0;
$l144 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 12784) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__fill($__bloodpdfEngineM, ($l8 + 12552) & 0xFFFFFFFF, 0, 40);
F65::run(($l8 + 600) & 0xFFFFFFFF, $l1);
$l9 = 0;
__storeI64($l8 + 12740, 0);
$l10 = 1097352;
__storeI32($l8 + 12736, 1097352);
__storeI64($l8 + 12748, 0);
__storeI32($l8 + 12756, 0);
if (($addr = $l8 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t0;
__storeI64($l8 + 12776, $l11);
if (($addr = $l8 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t1;
__storeI64($l8 + 12768, $l12);
if (($addr = $l8 + 604) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12764, $t2);
if (($addr = $l8 + 600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t3;
__storeI32($l8 + 12760, $l13);
do {
do {
do {
$l14 = (int)(($l11 < -6917529027641081856));
$l12 = ($l14) ? (((($l11 >> 56) & 255)) & 31) : $l12;
$t4 = ($l12 === 0);
if ($t4) { break 1; }
$l15 = ($l14) ? (($l8 + 12760) & 0xFFFFFFFF) : $l13;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l9;
$l13 = ($l15 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l12 === $l9);
if ($t5) { break 6; }
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
do {
do {
do {
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t6;
$t7 = ($l17 + 4294967256) & 0xFFFFFFFF;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 2; } else { break 3; }
} while (false);
$l13 = ($l14 + 1) & 0xFFFFFFFF;
$t8 = (($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14));
if ($t8) { break 4; }
$l14 = $l13;
continue 7;
} while (false);
$l14 = ($l14 - ((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) > __s32(0))))) & 0xFFFFFFFF;
continue 6;
} while (false);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t9 = $l14;
if ($t9) { continue 1; }
break;
}
$l13 = ($l17 + 4294967283) & 0xFFFFFFFF;
$t10 = ($l13 > 31);
if ($t10) { break 2; }
$t11 = ((((1 << ($l13 & 31)) & 0xFFFFFFFF) & 2148007937) === 0);
if ($t11) { break 2; }
break 3;
} while (false);
F45::run(502621601, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = 0;
$t12 = ((($l17 + 4294967287) & 0xFFFFFFFF) >= 2);
if ($t12) { continue 2; }
} while (false);
break;
}
$t13 = !(($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
$l18 = 0;
$l10 = 1097352;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$t14 = ($l11 >= 1);
if ($t14) { break 3; }
break 4;
} while (false);
F1075::run(($l8 + 584) & 0xFFFFFFFF, ($l8 + 12760) & 0xFFFFFFFF, 1240840);
do {
do {
if (($addr = $l8 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 !== 0);
if ($t16) { break 1; }
if (($addr = $l8 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t17;
break 2;
} while (false);
if (($addr = $l8 + 12776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t18;
if (($addr = $l8 + 12768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t19;
} while (false);
$l19 = 0;
$l20 = 0;
$l18 = 0;
$l10 = 1097352;
do {
$t20 = ($l9 === 0);
if ($t20) { break 1; }
F67::run(($l8 + 560) & 0xFFFFFFFF, ($l8 + 12760) & 0xFFFFFFFF, 0, $l9);
if (($addr = $l8 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t21;
if (($addr = $l8 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t22;
if (($addr = $l8 + 564) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t23;
if (($addr = $l8 + 560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t24;
} while (false);
if (($addr = $l8 + 12776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t25;
if (($addr = $l8 + 12768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t26;
$l27 = ($l8 + 12568) & 0xFFFFFFFF;
$l15 = (($l8 + 12592) & 0xFFFFFFFF) | 4;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t27 = !(($l9 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t27) { break 1; }
do {
if (($addr = $l8 + 12760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 12776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t29;
$l13 = (((($l16 < -6917529027641081856)) ? (($l8 + 12760) & 0xFFFFFFFF) : $t28) + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = ($t30 === 58);
if ($t31) { break 1; }
$l26 = 0;
$t32 = ($l16 >= 1);
if ($t32) { break 7; }
break 8;
} while (false);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l14 = 0;
$l16 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l9 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t33 = ($l12 !== $l9);
if ($t33) { break 1; }
$l9 = $l12;
break 5;
} while (false);
do {
do {
do {
do {
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t34;
$t35 = ($l17 + 4294967256) & 0xFFFFFFFF;
if ($t35 === 0) { break 1; } elseif ($t35 === 1) { break 3; } else { break 2; }
} while (false);
$l17 = ($l14 + 1) & 0xFFFFFFFF;
$t36 = (($l17 >= 0x80000000 ? $l17 - 0x100000000 : $l17) < ($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14));
if ($t36) { break 6; }
$l14 = $l17;
break 3;
} while (false);
$t37 = ($l17 !== 58);
if ($t37) { break 2; }
$t38 = ($l14 === 0);
if ($t38) { break 6; }
break 2;
} while (false);
$l14 = ($l14 - ((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) > __s32(0))))) & 0xFFFFFFFF;
} while (false);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
} while (false);
$l26 = 1;
if (($addr = $l8 + 12776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 >= 1);
if ($t40) { break 5; }
break 6;
} while (false);
F45::run(1547257062, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F67::run(($l8 + 536) & 0xFFFFFFFF, ($l8 + 12760) & 0xFFFFFFFF, $l16, $l9);
if (($addr = $l8 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12728, $t41);
if (($addr = $l8 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12720, $t42);
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12712, $t43);
F670::run(($l8 + 512) & 0xFFFFFFFF, ($l8 + 12712) & 0xFFFFFFFF);
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t44;
__storeI64($l8 + 12704, $l16);
if (($addr = $l8 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12696, $t45);
if (($addr = $l8 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12688, $t46);
do {
do {
do {
do {
do {
do {
do {
do {
$t47 = F66::run(($l8 + 12688) & 0xFFFFFFFF, 1240696);
$t48 = (($t47 & 1) === 0);
if ($t48) { break 1; }
$t49 = F887::run(($l8 + 12688) & 0xFFFFFFFF, 1244328);
$t50 = (($t49 & 1) === 0);
if ($t50) { break 6; }
do {
$t51 = ($l16 < 1);
if ($t51) { break 1; }
F64::run(($l8 + 12688) & 0xFFFFFFFF);
} while (false);
if (($addr = $l8 + 12728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t52;
if (($addr = $l8 + 12720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = (($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t53;
$l11 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$t54 = (($l16 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t54) { break 5; }
F67::run(($l8 + 488) & 0xFFFFFFFF, ($l8 + 12712) & 0xFFFFFFFF, 4, $l11);
if (($addr = $l8 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t55;
if (($addr = $l8 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t56;
if (($addr = $l8 + 492) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t57;
if (($addr = $l8 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t58;
do {
if (($addr = $l8 + 12728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F64::run(($l8 + 12712) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 4600, $l16);
__storeI64($l8 + 4592, $l11);
__storeI32($l8 + 4588, $l13);
__storeI32($l8 + 4584, $l14);
F65::run(($l8 + 464) & 0xFFFFFFFF, ($l8 + 4584) & 0xFFFFFFFF);
if (($addr = $l8 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t61;
if (($addr = $l8 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t62;
if (($addr = $l8 + 468) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t63;
if (($addr = $l8 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t64;
do {
if (($addr = $l8 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t66 = ($t65 < 1);
if ($t66) { break 1; }
F64::run(($l8 + 4584) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 12680, $l16);
__storeI64($l8 + 12672, $l11);
__storeI32($l8 + 12668, $l13);
__storeI32($l8 + 12664, $l14);
F670::run(($l8 + 440) & 0xFFFFFFFF, ($l8 + 12664) & 0xFFFFFFFF);
if (($addr = $l8 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t67;
__storeI64($l8 + 12656, $l28);
if (($addr = $l8 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t68;
__storeI64($l8 + 12648, $l11);
if (($addr = $l8 + 444) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12644, $t69);
if (($addr = $l8 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t70;
__storeI32($l8 + 12640, $l13);
if (($addr = $l8 + 12680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t71;
__storeI64($l8 + 4432, $l16);
if (($addr = $l8 + 12664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4416, $t72);
if (($addr = $l8 + 12672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4424, $t73);
do {
do {
$t74 = ($l16 > 0);
if ($t74) { break 1; }
$t75 = ($l16 !== -5764607523034234880);
if ($t75) { break 2; }
} while (false);
F73::run(($l8 + 4416) & 0xFFFFFFFF);
} while (false);
__storeI64($l15, 0);
__storeI64($l15 + 8, 0);
__storeI32($l15 + 16, 0);
if (($addr = $l8 + 4432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12632, $t76);
if (($addr = $l8 + 4424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12624, $t77);
if (($addr = $l8 + 4416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12616, $t78);
__storeI32($l8 + 12592, 1097352);
$l16 = 1;
$l14 = (int)(($l28 < -6917529027641081856));
$l11 = ($l14) ? (((($l28 >> 56) & 255)) & 31) : $l11;
$l29 = (((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : 1;
$l13 = ($l14) ? (($l8 + 12640) & 0xFFFFFFFF) : $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = ($l29 === $l16);
if ($t79) { break 3; }
do {
$l30 = (\is_int($v64 = $l16 + 2) ? $v64 : __add64($l16, 2));
$t80 = !(($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t80) { break 1; }
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$l14 = ($t81 + 4294967287) & 0xFFFFFFFF;
$t82 = ($l14 > 23);
if ($t82) { break 1; }
$t83 = ((((1 << ($l14 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t83) { break 1; }
$t84 = __loadI328U((($l13 + 1) & 0xFFFFFFFF));
$t85 = ($t84 !== 111);
if ($t85) { break 1; }
$t86 = __loadI328U((($l13 + 2) & 0xFFFFFFFF));
$t87 = ($t86 !== 102);
if ($t87) { break 1; }
$t88 = __loadI328U((($l13 + 3) & 0xFFFFFFFF));
$l14 = ($t88 + 4294967287) & 0xFFFFFFFF;
$t89 = ($l14 > 23);
if ($t89) { break 1; }
$t90 = ((1 << ($l14 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t90) { break 5; }
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l8 + 12728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t92 = ($t91 < 1);
if ($t92) { break 7; }
break 6;
} while (false);
do {
$t93 = ($l28 < 1);
if ($t93) { break 1; }
F64::run(($l8 + 12640) & 0xFFFFFFFF);
} while (false);
$l31 = 1;
if (($addr = $l8 + 12680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = ($t94 < 1);
if ($t95) { break 2; }
F64::run(($l8 + 12664) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t96 = ($l28 < 1);
if ($t96) { break 1; }
F64::run(($l8 + 12640) & 0xFFFFFFFF);
} while (false);
F67::run(($l8 + 416) & 0xFFFFFFFF, ($l8 + 12664) & 0xFFFFFFFF, 0, $l16);
if (($addr = $l8 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4576, $t97);
if (($addr = $l8 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4568, $t98);
if (($addr = $l8 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4560, $t99);
F65::run(($l8 + 392) & 0xFFFFFFFF, ($l8 + 4560) & 0xFFFFFFFF);
if (($addr = $l8 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t100;
if (($addr = $l8 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t101;
if (($addr = $l8 + 396) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t102;
if (($addr = $l8 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t103;
do {
if (($addr = $l8 + 4576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = ($t104 < 1);
if ($t105) { break 1; }
F64::run(($l8 + 4560) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l8 + 12632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = ($t106 < 1);
if ($t107) { break 1; }
F64::run(($l8 + 12616) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 12632, $l16);
__storeI64($l8 + 12624, $l29);
__storeI32($l8 + 12620, $l13);
__storeI32($l8 + 12616, $l14);
F67::run(($l8 + 368) & 0xFFFFFFFF, ($l8 + 12664) & 0xFFFFFFFF, $l30, $l11);
if (($addr = $l8 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t108;
if (($addr = $l8 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t109;
if (($addr = $l8 + 372) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t110;
if (($addr = $l8 + 368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t111;
do {
if (($addr = $l8 + 12680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t113 = ($t112 < 1);
if ($t113) { break 1; }
F64::run(($l8 + 12664) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 4552, $l16);
__storeI64($l8 + 4544, $l11);
__storeI32($l8 + 4540, $l13);
__storeI32($l8 + 4536, $l14);
F65::run(($l8 + 344) & 0xFFFFFFFF, ($l8 + 4536) & 0xFFFFFFFF);
if (($addr = $l8 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t114;
if (($addr = $l8 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t115;
if (($addr = $l8 + 348) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t116;
if (($addr = $l8 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t117;
do {
if (($addr = $l8 + 4552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t119 = ($t118 < 1);
if ($t119) { break 1; }
F64::run(($l8 + 4536) & 0xFFFFFFFF);
} while (false);
__storeI32($l8 + 12596, $l14);
__storeI32($l8 + 12592, $l13);
__storeI64($l8 + 12608, $l11);
__storeI64($l8 + 12600, $l16);
do {
do {
$l14 = (int)(($l11 < -6917529027641081856));
$l16 = ($l14) ? (((($l11 >> 56) & 255)) & 31) : $l16;
$t120 = ($l16 === 0);
if ($t120) { break 1; }
$l13 = ($l14) ? (($l8 + 12592) & 0xFFFFFFFF) : $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t121 = ($l16 === 0);
if ($t121) { break 3; }
do {
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t122 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t122;
$l17 = ($l14 + 4294967287) & 0xFFFFFFFF;
$t123 = ($l17 > 23);
if ($t123) { break 1; }
$t124 = ((1 << ($l17 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t124) { break 3; }
} while (false);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t125 = (($l14 & 254) !== 40);
if ($t125) { continue 1; }
break;
}
} while (false);
do {
$t126 = ($l11 < 1);
if ($t126) { break 1; }
F64::run(($l8 + 12592) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l8 + 12632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t128 = ($t127 < 1);
if ($t128) { break 1; }
F64::run(($l8 + 12616) & 0xFFFFFFFF);
} while (false);
$l26 = 0;
if (($addr = $l8 + 12776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t130 = ($t129 >= 1);
if ($t130) { break 9; }
break 10;
} while (false);
$l31 = (int)(($l11 < 1));
} while (false);
F2089::run(($l8 + 12552) & 0xFFFFFFFF, ($l8 + 12616) & 0xFFFFFFFF, 0);
do {
if (($addr = $l8 + 12632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t132 = ($t131 < 1);
if ($t132) { break 1; }
F64::run(($l8 + 12616) & 0xFFFFFFFF);
} while (false);
do {
do {
if (($addr = $l8 + 12552) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t133 = \ord($__bloodpdfEngineM[$addr]);
$t134 = ($t133 !== 1);
if ($t134) { break 1; }
if (($addr = $l8 + 12568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t135;
__storeI64($l27, 0);
if (($addr = $l8 + 12576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t136;
__storeI64($l27 + 8, 0);
if (($addr = $l8 + 12584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t137;
__storeI64($l27 + 16, 0);
if (($addr = $l8 + 12564) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t138;
if (($addr = $l8 + 12560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t139;
F2098::run($l13, $l16, $l11);
$t140 = (((int)(($l16 === 0))) === 0);
if ($t140) { break 2; }
do {
if (($addr = $l8 + 12752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t142 = ($t141 < 1);
if ($t142) { break 1; }
F64::run(($l8 + 12736) & 0xFFFFFFFF);
} while (false);
if (($addr = $l8 + 12608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12752, $t143);
if (($addr = $l8 + 12600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12744, $t144);
if (($addr = $l8 + 12592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12736, $t145);
$l23 = 1;
$l21 = $l14;
$l22 = $l17;
continue 7;
} while (false);
do {
$t146 = $l31;
if ($t146) { break 1; }
F64::run(($l8 + 12592) & 0xFFFFFFFF);
} while (false);
$l26 = 0;
if (($addr = $l8 + 12776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t148 = ($t147 >= 1);
if ($t148) { break 8; }
break 9;
} while (false);
do {
$t149 = $l31;
if ($t149) { break 1; }
F64::run(($l8 + 12592) & 0xFFFFFFFF);
} while (false);
$l26 = 0;
if (($addr = $l8 + 12776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t151 = ($t150 >= 1);
if ($t151) { break 7; }
break 8;
} while (false);
F45::run(1547257062, 159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l8 + 12728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t153 = ($t152 < 1);
if ($t153) { break 2; }
} while (false);
F64::run(($l8 + 12712) & 0xFFFFFFFF);
} while (false);
$t154 = F63::run(1240864, ($l8 + 12688) & 0xFFFFFFFF);
$l13 = $t154;
do {
$t155 = ($l16 < 1);
if ($t155) { break 1; }
F64::run(($l8 + 12688) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t156 = $l13;
if ($t156 === 0) { break 1; } elseif ($t156 === 1) { break 2; } elseif ($t156 === 2) { break 3; } elseif ($t156 === 3) { break 4; } else { break 5; }
} while (false);
$l24 = 1;
$l25 = $l25 | 1;
continue 5;
} while (false);
$l24 = ($l24 & 255) ? $l24 : 4;
$l25 = $l25 | 2;
continue 4;
} while (false);
$l24 = ($l24 & 255) ? $l24 : 2;
$l25 = $l25 | 4;
continue 3;
} while (false);
$l24 = ($l24 & 255) ? $l24 : 3;
$l25 = $l25 | 8;
continue 2;
} while (false);
break;
}
$l26 = 0;
if (($addr = $l8 + 12776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t158 = ($t157 < 1);
if ($t158) { break 3; }
break 2;
} while (false);
$l26 = 1;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$t159 = ($l11 < 1);
if ($t159) { break 2; }
} while (false);
F64::run(($l8 + 12760) & 0xFFFFFFFF);
} while (false);
$l32 = ($l0 + 736) & 0xFFFFFFFF;
$l33 = ($l0 + 712) & 0xFFFFFFFF;
$l34 = ($l0 + 864) & 0xFFFFFFFF;
$l35 = ($l0 + 848) & 0xFFFFFFFF;
$l36 = ($l0 + 832) & 0xFFFFFFFF;
$l37 = ($l0 + 816) & 0xFFFFFFFF;
__storeI64($l8 + 12464, 0);
__storeI64($l8 + 12456, 0);
__storeI64($l8 + 12448, 0);
__storeI64($l8 + 12200, 0);
__storeI64($l8 + 12207, 0);
__storeI64($l8 + 12184, 0);
__storeI64($l8 + 12191, 0);
__storeI64($l8 + 12168, 0);
__storeI64($l8 + 12175, 0);
__storeI64($l8 + 12152, 0);
__storeI64($l8 + 12159, 0);
__storeI64($l8 + 12128, 0);
__storeI64($l8 + 12136, 0);
__storeI64($l8 + 12144, 0);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t160;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = (int)(($l9 < -6917529027641081856));
$l12 = ($l13) ? (((($l9 >> 56) & 255)) & 31) : $t161;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = ($l13) ? $l2 : $t162;
$l38 = ((($l8 + 4616) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l39 = ((($l8 + 4648) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l40 = ((($l8 + 4672) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l41 = ((($l8 + 4696) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l42 = ((($l8 + 4720) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l43 = ((($l8 + 4744) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l44 = ((($l8 + 4768) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l45 = ((($l8 + 4792) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l46 = ((($l8 + 4816) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l47 = ($l8 + 8949) & 0xFFFFFFFF;
$l48 = ($l8 + 8849) & 0xFFFFFFFF;
$l49 = ($l8 + 8825) & 0xFFFFFFFF;
$l50 = ($l8 + 8801) & 0xFFFFFFFF;
$l51 = ($l8 + 8777) & 0xFFFFFFFF;
$l52 = ($l8 + 8753) & 0xFFFFFFFF;
$l53 = ($l8 + 8729) & 0xFFFFFFFF;
$l54 = ($l8 + 8705) & 0xFFFFFFFF;
$l55 = ($l8 + 8681) & 0xFFFFFFFF;
$l56 = ($l8 + 8657) & 0xFFFFFFFF;
$l31 = ($l8 + 8856) & 0xFFFFFFFF;
$l29 = 0;
$l57 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t163 = !(($l29 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t163) { break 1; }
$l13 = ($l27 + (($l29 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t164 = ($l12 === $l9);
if ($t164) { break 2; }
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t165 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t165;
$l14 = ($l17 + 4294967287) & 0xFFFFFFFF;
$t166 = ($l14 > 23);
if ($t166) { break 3; }
$t167 = ((((1 << ($l14 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t167) { break 3; }
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
} while (false);
if (($addr = $l8 + 12128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t168;
if (($addr = $l8 + 12136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t169;
F639::run(($l8 + 152) & 0xFFFFFFFF, (($l9 === 0)) ? 1298688 : $l13, $l9);
if (($addr = $l8 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t170;
__storeI64($l8 + 4480, $l9);
if (($addr = $l8 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4472, $t171);
if (($addr = $l8 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4464, $t172);
do {
if (($addr = $l8 + 12144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t174 = ($t173 === 0);
if ($t174) { break 1; }
F85::run($l13);
} while (false);
F702::run(($l8 + 1288) & 0xFFFFFFFF, ($l8 + 4464) & 0xFFFFFFFF);
do {
$t175 = ($l9 < 1);
if ($t175) { break 1; }
F64::run(($l8 + 4464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l8 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t176;
if (($addr = $l8 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t177;
if (($addr = $l8 + 1288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t178;
do {
$t179 = ($l4 === 0);
if ($t179) { break 1; }
$l13 = ($l17 + 24) & 0xFFFFFFFF;
$l9 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t180 = ($l9 === 0);
if ($t180) { break 2; }
do {
$t181 = F1393::run($l13);
$t182 = (($t181 & 1) === 0);
if ($t182) { break 1; }
F2477::run(($l8 + 128) & 0xFFFFFFFF, $l13, $l3, $l4);
if (($addr = $l8 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t183;
if (($addr = $l8 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t184;
if (($addr = $l8 + 132) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t185;
if (($addr = $l8 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t186;
do {
$l27 = ($l13 + 16) & 0xFFFFFFFF;
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t188 = ($t187 < 1);
if ($t188) { break 1; }
F64::run($l13);
} while (false);
__storeI32($l13, $l15);
__storeI64($l27, $l16);
__storeI64((($l13 + 8) & 0xFFFFFFFF), $l11);
__storeI32((($l13 + 4) & 0xFFFFFFFF), $l14);
} while (false);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l8 + 8552, 0);
__storeI64($l8 + 8544, 0);
__storeI64($l8 + 8536, 0);
__storeI64($l8 + 8480, 0);
__storeF64($l8 + 8464, $l5);
__storeF64($l8 + 8456, $l7);
__storeF64($l8 + 8448, $l6);
__storeF64($l8 + 8440, $l5);
__storeF64($l8 + 8432, $l5);
__storeI64($l8 + 8488, 0);
__storeI64($l8 + 8512, 0);
__storeI64($l8 + 8504, 4624971637328130867);
__storeI64($l8 + 8496, 4624971637328130867);
__storeI64($l8 + 8520, 0);
$l27 = 0;
__storeI328($l8 + 8528, 0);
__storeF64($l8 + 8472, $l5 * (0.5));
$l3 = 255;
$l9 = $l12;
$l13 = $l17;
$l31 = 0;
$l48 = 0;
$l59 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t189 = ($l9 === 0);
if ($t189) { break 2; }
do {
$t190 = F383::run(1241152, $l13);
$t191 = (($t190 & 1) === 0);
if ($t191) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 624) & 0xFFFFFFFF, $l13, 56);
F986::run(($l8 + 624) & 0xFFFFFFFF);
$t192 = F74::run(($l8 + 8536) & 0xFFFFFFFF, 56, 3094514125);
__copy($__bloodpdfEngineM, $t192, ($l8 + 624) & 0xFFFFFFFF, 56);
} while (false);
do {
$t193 = __loadI64((($l13 + 16) & 0xFFFFFFFF));
$l16 = $t193;
$t194 = __loadI64((($l13 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l16 < -6917529027641081856));
$l16 = __add64((($l14) ? (((($l16 >> 56) & 255)) & 31) : $t194), -4);
$t195 = ((5 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t195) { break 1; }
do {
do {
do {
$t196 = ($l16 & 0xFFFFFFFF);
if ($t196 === 0) { break 3; } elseif ($t196 === 1) { break 2; } elseif ($t196 === 2) { break 4; } elseif ($t196 === 3) { break 4; } elseif ($t196 === 4) { break 4; } elseif ($t196 === 5) { break 1; } else { break 3; }
} while (false);
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t198 = F21::run(($l14) ? $l13 : $t197, 1057087, 9);
$t199 = $t198;
if ($t199) { break 3; }
F693::run(($l8 + 112) & 0xFFFFFFFF, ($l13 + 24) & 0xFFFFFFFF, ($l8 + 8432) & 0xFFFFFFFF);
if (($addr = $l8 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t201 = ($t200 !== 1);
if ($t201) { break 3; }
if (($addr = $l8 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = \unpack('e', \pack('q', $t202))[1];
break 3;
} while (false);
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t204 = F21::run(($l14) ? $l13 : $t203, 1053372, 5);
$t205 = $t204;
if ($t205) { break 2; }
$t206 = F2402::run(($l13 + 24) & 0xFFFFFFFF);
$l16 = $t206;
$t207 = (($l16 & 255) !== 1);
if ($t207) { break 2; }
$l3 = (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l27 = (((($l16 >> 24) & 1099511627775)) & 0xFFFFFFFF);
$l31 = (((($l16 >> 16) & 281474976710655)) & 0xFFFFFFFF);
$l48 = (((($l16 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t209 = __loadI32((($l14) ? $l13 : $t208));
$t210 = ($t209 !== 1953394534);
if ($t210) { break 1; }
F842::run(($l8 + 5304) & 0xFFFFFFFF);
__storeF64($l8 + 8112, $l5);
do {
$t211 = F1022::run(($l8 + 5304) & 0xFFFFFFFF, ($l13 + 24) & 0xFFFFFFFF, ($l8 + 8432) & 0xFFFFFFFF, 400);
$t212 = (($t211 & 1) === 0);
if ($t212) { break 1; }
if (($addr = $l8 + 8112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t213;
F865::run(($l8 + 5304) & 0xFFFFFFFF);
break 2;
} while (false);
F865::run(($l8 + 5304) & 0xFFFFFFFF);
} while (false);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l8 + 5248, 0);
__storeF64($l8 + 5232, $l5);
__storeF64($l8 + 5224, $l7);
__storeF64($l8 + 5216, $l6);
__storeF64($l8 + 5208, $l5);
__storeI64($l8 + 5256, 0);
__storeI64($l8 + 5280, 0);
__storeI64($l8 + 5272, 4624971637328130867);
__storeI64($l8 + 5264, 4624971637328130867);
__storeI64($l8 + 5288, 0);
__storeI328($l8 + 5296, 0);
__storeF64($l8 + 5200, $l59);
__storeF64($l8 + 5240, $l59 * (0.5));
$l60 = 2;
$l9 = 0;
$l28 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __mul32((($l9 & 0xFFFFFFFF)), 56);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t214 = ($l12 === $l9);
if ($t214) { break 2; }
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
do {
do {
$l14 = ($l17 + $l13) & 0xFFFFFFFF;
$t215 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$l16 = $t215;
$t216 = __loadI64((($l14 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l16 < -6917529027641081856));
$t217 = ((($l15) ? (((($l16 >> 56) & 255)) & 31) : $t216) !== 4);
if ($t217) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t219 = __loadI32((($l15) ? $l14 : $t218));
$t220 = ($t219 === 1702521203);
if ($t220) { break 2; }
} while (false);
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__storeI64($l8 + 5192, 0);
__storeI64($l8 + 5184, 0);
__storeI64($l8 + 5176, 0);
F704::run(($l8 + 5152) & 0xFFFFFFFF, ($l14 + 24) & 0xFFFFFFFF);
if (($addr = $l8 + 5160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t221;
$l16 = $l64;
if (($addr = $l8 + 5152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t222;
$l13 = $l15;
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
$t223 = ($l16 === 0);
if ($t223) { break 1; }
F670::run(($l8 + 88) & 0xFFFFFFFF, $l13);
if (($addr = $l8 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t224;
__storeI64($l8 + 5144, $l11);
if (($addr = $l8 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 5136, $t225);
if (($addr = $l8 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 5128, $t226);
$t227 = F63::run(1240600, ($l8 + 5128) & 0xFFFFFFFF);
$l14 = $t227;
do {
$t228 = ($l11 < 1);
if ($t228) { break 1; }
F64::run(($l8 + 5128) & 0xFFFFFFFF);
} while (false);
$l11 = 4648447354073241354;
$l4 = 4650616558573448069;
$l30 = 1;
$l29 = 1;
$t229 = $l14;
if ($t229 === 0) { break 20; } elseif ($t229 === 1) { break 2; } elseif ($t229 === 2) { break 3; } elseif ($t229 === 3) { break 4; } elseif ($t229 === 4) { break 5; } elseif ($t229 === 5) { break 6; } elseif ($t229 === 6) { break 7; } elseif ($t229 === 7) { break 8; } elseif ($t229 === 8) { break 9; } elseif ($t229 === 9) { break 10; } elseif ($t229 === 10) { break 11; } elseif ($t229 === 11) { break 12; } else { break 13; }
} while (false);
if (($addr = $l8 + 5168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l15, $l64, $t230);
if (($addr = $l8 + 5184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t231;
$t232 = ((1 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t232) { break 14; }
$t233 = ($l16 & 0xFFFFFFFF);
if ($t233 === 0) { break 15; } elseif ($t233 === 1) { break 13; } else { break 15; }
} while (false);
$l11 = 4648594424748572672;
$l4 = 4650177721492570112;
$l29 = 1;
break 18;
} while (false);
$l11 = 4648594424748572672;
$l4 = 4652077677585367040;
$l29 = 1;
break 17;
} while (false);
$l11 = 4650616558573448069;
$l4 = 4652950909720146739;
$l29 = 1;
break 16;
} while (false);
$l11 = 4646088066002824724;
$l4 = 4648447354073241354;
$l29 = 1;
break 15;
} while (false);
$l11 = 4647484316252825036;
$l4 = 4649444667567002794;
$l29 = 1;
break 14;
} while (false);
$l11 = 4649444667567002794;
$l4 = 4652012849687187618;
$l29 = 1;
break 13;
} while (false);
$l11 = 4647749168691540968;
$l4 = 4649619204215947393;
$l29 = 1;
break 12;
} while (false);
$l11 = 4649619204215947393;
$l4 = 4652252768318911464;
$l29 = 1;
break 11;
} while (false);
$l11 = 4650177721492570112;
$l4 = 4653098024375943168;
$l29 = 1;
break 10;
} while (false);
$l60 = 1;
break 8;
} while (false);
$l60 = 0;
break 7;
} while (false);
F1074::run(($l8 + 72) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
if (($addr = $l8 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t235 = ($t234 === 1);
if ($t235) { break 5; }
break 6;
} while (false);
$l28 = 1;
$l62 = 1;
if (($addr = $l8 + 5176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t236;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l61 = $t237;
$l63 = $l61;
if (($addr = $l8 + 5192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t239 = ($t238 === 0);
if ($t239) { continue 9; }
break 3;
} while (false);
if (($addr = $l8 + 5176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t240;
$t241 = __loadI64((($l13 + 8) & 0xFFFFFFFF));
$l61 = $t241;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t242;
$l28 = 1;
$l62 = 1;
if (($addr = $l8 + 5192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t244 = ($t243 === 0);
if ($t244) { continue 8; }
break 2;
} while (false);
if (($addr = $l8 + 5192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t246 = ($t245 === 0);
if ($t246) { continue 7; }
if (($addr = $l8 + 5176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t247;
} while (false);
F85::run($l13);
continue 6;
} while (false);
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t248;
$t249 = F74::run(($l8 + 5176) & 0xFFFFFFFF, 8, 3094514125);
__storeI64($t249, $l11);
} while (false);
$l30 = $l28;
$l4 = $l61;
$l29 = $l62;
$l11 = $l63;
} while (false);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l13 = ($l13 + 24) & 0xFFFFFFFF;
$l63 = $l11;
$l62 = $l29;
$l61 = $l4;
$l28 = $l30;
continue 1;
}
} while (false);
break;
}
$l3 = (((($l3 << (24 & 31)) & 0xFFFFFFFF) | ((($l27 & 255) << (16 & 31)) & 0xFFFFFFFF)) | ((($l31 & 255) << (8 & 31)) & 0xFFFFFFFF)) | ($l48 & 255);
$l48 = ($l8 + 1385) & 0xFFFFFFFF;
$l49 = ($l8 + 1361) & 0xFFFFFFFF;
$l50 = ($l8 + 1337) & 0xFFFFFFFF;
$l27 = ($l8 + 1313) & 0xFFFFFFFF;
$l65 = ((($l8 + 5008) & 0xFFFFFFFF) + 17) & 0xFFFFFFFF;
$l66 = ((($l8 + 5040) & 0xFFFFFFFF) + 17) & 0xFFFFFFFF;
$l67 = ((($l8 + 4896) & 0xFFFFFFFF) + 17) & 0xFFFFFFFF;
$l68 = ((($l8 + 4928) & 0xFFFFFFFF) + 17) & 0xFFFFFFFF;
$l9 = 0;
$l31 = 0;
$l15 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 2;
$l72 = 0;
$l73 = 0;
$l46 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l54 = 0;
$l38 = 0;
$l77 = 0;
$l78 = 0;
$l55 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t250 = ($l9 === $l12);
if ($t250) { break 1; }
$l13 = ($l17 + (__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
F2387::run(($l8 + 48) & 0xFFFFFFFF, $l13, 0, 0);
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t251;
__storeI64($l8 + 5120, $l16);
if (($addr = $l8 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 5112, $t252);
if (($addr = $l8 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 5104, $t253);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l13 = ($l13 + 24) & 0xFFFFFFFF;
$t254 = F66::run(($l8 + 5104) & 0xFFFFFFFF, 1241056);
$t255 = (($t254 & 1) === 0);
if ($t255) { break 2; }
$t256 = F1047::run(($l8 + 12200) & 0xFFFFFFFF, ($l8 + 12184) & 0xFFFFFFFF, ($l8 + 12168) & 0xFFFFFFFF, ($l8 + 12152) & 0xFFFFFFFF, ($l8 + 5104) & 0xFFFFFFFF, $l13, $l3, ($l8 + 5200) & 0xFFFFFFFF, 0);
$t257 = (($t256 & 1) === 0);
if ($t257) { break 2; }
$l31 = 1;
$t258 = ($l16 < 1);
if ($t258) { continue 3; }
F64::run(($l8 + 5104) & 0xFFFFFFFF);
continue 3;
} while (false);
F251::run($l17, $l12, $l58);
if (($addr = $l8 + 12208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37 + 8, $t259);
if (($addr = $l8 + 12200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37, $t260);
if (($addr = $l8 + 12184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36, $t261);
if (($addr = $l8 + 12192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36 + 8, $t262);
if (($addr = $l8 + 12168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35, $t263);
if (($addr = $l8 + 12176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 8, $t264);
if (($addr = $l8 + 12152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34, $t265);
if (($addr = $l8 + 12160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34 + 8, $t266);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 16, $t267);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 8, $t268);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33, $t269);
$l9 = $l69 & 255;
$l12 = $l70 << (8 & 63);
do {
do {
if (($addr = $l0 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t270;
$t271 = ($l16 > 0);
if ($t271) { break 1; }
$t272 = ($l16 !== -5764607523034234880);
if ($t272) { break 2; }
} while (false);
F73::run($l33);
} while (false);
$l9 = $l12 | $l9;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l32 + 16, $t273);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l32 + 8, $t274);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l32, $t275);
do {
do {
if (($addr = $l0 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t276;
$t277 = ($l12 > 0);
if ($t277) { break 1; }
$t278 = ($l12 !== -5764607523034234880);
if ($t278) { break 2; }
} while (false);
F73::run($l32);
} while (false);
__storeF64($l0 + 328, $l79);
__storeF64($l0 + 360, $l80);
__storeI328($l0 + 902, $l60);
__storeI64($l0 + 808, $l61);
__storeI64($l0 + 800, $l28);
__storeI64($l0 + 792, $l63);
__storeI64($l0 + 784, $l62);
__storeI328($l0 + 901, $l24);
__storeI328($l0 + 344, $l40);
__storeI328($l0 + 320, $l53);
if (($addr = $l8 + 12544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 345, $t279);
if (($addr = $l8 + 12547) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 348, $t280);
__storeI328($l0 + 376, $l39);
__storeI328($l0 + 352, $l52);
if (($addr = $l8 + 12536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 377, $t281);
if (($addr = $l8 + 12539) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 380, $t282);
__storeF64($l0 + 336, $l81);
__storeF64($l0 + 368, $l82);
__storeI648((($l0 + 900) & 0xFFFFFFFF), (($l9 >> 32) & 4294967295));
__storeI6432($l0 + 896, $l9);
__storeF64($l0 + 400, $l83);
__storeF64($l0 + 392, $l84);
__storeI328($l0 + 408, $l85);
__storeI328($l0 + 384, $l51);
__storeI328($l0 + 440, $l41);
__storeF64($l0 + 432, $l86);
__storeF64($l0 + 424, $l87);
__storeI328($l0 + 416, $l55);
if (($addr = $l8 + 12528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 409, $t283);
if (($addr = $l8 + 12531) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 412, $t284);
if (($addr = $l8 + 12520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 441, $t285);
if (($addr = $l8 + 12523) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 444, $t286);
if (($addr = $l8 + 12464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 656, $t287);
if (($addr = $l8 + 12456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 648, $t288);
if (($addr = $l8 + 12448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 640, $t289);
__storeI328($l0 + 903, $l31 & 1);
__storeI64($l0 + 680, $l19);
__storeI64($l0 + 672, $l20);
__storeI32($l0 + 668, $l18);
__storeI32($l0 + 664, $l10);
__storeI328($l0 + 912, $l25);
__storeF64($l0 + 880, $l5);
__storeI328($l0 + 904, $l26);
__storeF64($l0 + 456, $l88);
__storeF64($l0 + 464, $l89);
__storeI328($l0 + 472, $l45);
__storeI328($l0 + 448, $l76);
if (($addr = $l8 + 8536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 688, $t290);
if (($addr = $l8 + 8544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 696, $t291);
if (($addr = $l8 + 8552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 704, $t292);
if (($addr = $l8 + 12515) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 476, $t293);
if (($addr = $l8 + 12512) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 473, $t294);
__storeF64($l0 + 496, $l90);
__storeF64($l0 + 488, $l91);
__storeI328($l0 + 504, $l44);
__storeI328($l0 + 480, $l75);
if (($addr = $l8 + 12507) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 508, $t295);
if (($addr = $l8 + 12504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 505, $t296);
__storeF64($l0 + 528, $l92);
__storeF64($l0 + 520, $l93);
__storeI328($l0 + 536, $l43);
__storeI328($l0 + 512, $l74);
if (($addr = $l8 + 12499) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 540, $t297);
if (($addr = $l8 + 12496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 537, $t298);
__storeF64($l0 + 560, $l94);
__storeF64($l0 + 552, $l95);
__storeI328($l0 + 568, $l42);
__storeI328($l0 + 544, $l46);
if (($addr = $l8 + 12491) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 572, $t299);
if (($addr = $l8 + 12488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 569, $t300);
__storeF64($l0 + 592, $l96);
__storeF64($l0 + 584, $l97);
__storeI328($l0 + 600, $l98);
__storeI328($l0 + 576, $l73);
if (($addr = $l8 + 12483) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 604, $t301);
if (($addr = $l8 + 12480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 601, $t302);
__storeF64($l0 + 624, $l99);
__storeF64($l0 + 616, $l100);
__storeI328($l0 + 632, $l101);
__storeI328($l0 + 608, $l72);
if (($addr = $l8 + 12475) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 636, $t303);
if (($addr = $l8 + 12472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 633, $t304);
__storeI328($l0 + 909, $l54 & 1);
__storeI328($l0 + 908, $l38 & 1);
__storeI328($l0 + 907, $l77 & 1);
__storeI328($l0 + 906, $l78 & 1);
__storeI328($l0 + 905, $l71);
__storeF64($l0 + 16, $l102);
__storeF64($l0 + 8, $l103);
__storeI328($l0 + 24, $l104);
__storeI328($l0, $l57);
if (($addr = $l8 + 12439) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t305);
if (($addr = $l8 + 12432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 33, $t306);
if (($addr = $l8 + 12424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 25, $t307);
__storeI328($l0 + 48, $l105);
if (($addr = $l8 + 12415) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t308);
if (($addr = $l8 + 12408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 57, $t309);
if (($addr = $l8 + 12400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 49, $t310);
__storeI328($l0 + 72, $l106);
if (($addr = $l8 + 12391) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 88, $t311);
if (($addr = $l8 + 12384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 81, $t312);
if (($addr = $l8 + 12376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 73, $t313);
__storeI328($l0 + 96, $l107);
if (($addr = $l8 + 12367) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 112, $t314);
if (($addr = $l8 + 12360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 105, $t315);
if (($addr = $l8 + 12352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 97, $t316);
__storeI328($l0 + 120, $l108);
if (($addr = $l8 + 12343) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 136, $t317);
if (($addr = $l8 + 12336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 129, $t318);
if (($addr = $l8 + 12328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 121, $t319);
__storeI328($l0 + 144, $l109);
if (($addr = $l8 + 12319) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 160, $t320);
if (($addr = $l8 + 12312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 153, $t321);
if (($addr = $l8 + 12304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 145, $t322);
__storeI328($l0 + 168, $l110);
if (($addr = $l8 + 12295) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 184, $t323);
if (($addr = $l8 + 12288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 177, $t324);
if (($addr = $l8 + 12280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 169, $t325);
__storeI328($l0 + 192, $l111);
if (($addr = $l8 + 12271) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 208, $t326);
if (($addr = $l8 + 12264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 201, $t327);
if (($addr = $l8 + 12256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 193, $t328);
__storeI328($l0 + 216, $l112);
if (($addr = $l8 + 12247) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 240, $t329);
if (($addr = $l8 + 12240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 233, $t330);
if (($addr = $l8 + 12232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 225, $t331);
if (($addr = $l8 + 12224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 217, $t332);
__storeI328($l0 + 316, $l113);
__storeI32($l0 + 312, $l114);
__storeI328($l0 + 311, $l115);
__storeI328($l0 + 310, $l116);
__storeI328($l0 + 309, $l117);
__storeI328($l0 + 308, $l118);
__storeI32($l0 + 304, $l119);
__storeF64($l0 + 296, $l120);
__storeI328($l0 + 295, $l121);
__storeI328($l0 + 294, $l122);
__storeI328($l0 + 293, $l123);
__storeI328($l0 + 292, $l124);
__storeI32($l0 + 288, $l125);
__storeF64($l0 + 280, $l126);
__storeI328($l0 + 279, $l127);
__storeI328($l0 + 278, $l128);
__storeI328($l0 + 277, $l129);
__storeI328($l0 + 276, $l130);
__storeI32($l0 + 272, $l131);
__storeF64($l0 + 264, $l132);
__storeI328($l0 + 263, $l133);
__storeI328($l0 + 262, $l134);
__storeI328($l0 + 261, $l135);
__storeI328($l0 + 260, $l136);
__storeI32($l0 + 256, $l137);
__storeF64($l0 + 248, $l138);
__storeI328($l0 + 911, $l23 & 1);
__storeI328($l0 + 910, $l15 & 1);
__storeI32($l0 + 888, $l22);
__storeI32($l0 + 892, $l21);
if (($addr = $l8 + 12222) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t333 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 319, $t333);
if (($addr = $l8 + 12220) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l0 + 317, $t334);
if (($addr = $l8 + 12736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 760, $t335);
if (($addr = $l8 + 12744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 768, $t336);
if (($addr = $l8 + 12752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 776, $t337);
do {
if (($addr = $l8 + 12552) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t338 = \ord($__bloodpdfEngineM[$addr]);
$t339 = ($t338 !== 1);
if ($t339) { break 1; }
if (($addr = $l8 + 12568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 12576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 12584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2478::run(1, $t340, $t341, $t342);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 12784) & 0xFFFFFFFF;
return;
} while (false);
$t343 = F1043::run(($l8 + 5104) & 0xFFFFFFFF);
$l14 = $t343;
do {
$t344 = ($l16 < 1);
if ($t344) { break 1; }
F64::run(($l8 + 5104) & 0xFFFFFFFF);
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
$t345 = ($l14 + 4294967283) & 0xFFFFFFFF;
if ($t345 === 0) { break 8; } elseif ($t345 === 1) { break 8; } elseif ($t345 === 2) { continue 13; } elseif ($t345 === 3) { continue 13; } elseif ($t345 === 4) { continue 13; } elseif ($t345 === 5) { continue 13; } elseif ($t345 === 6) { break 2; } elseif ($t345 === 7) { break 4; } elseif ($t345 === 8) { break 4; } elseif ($t345 === 9) { break 4; } elseif ($t345 === 10) { break 4; } elseif ($t345 === 11) { break 6; } elseif ($t345 === 12) { break 8; } elseif ($t345 === 13) { break 8; } elseif ($t345 === 14) { break 8; } elseif ($t345 === 15) { break 8; } elseif ($t345 === 16) { continue 13; } elseif ($t345 === 17) { continue 13; } elseif ($t345 === 18) { continue 13; } elseif ($t345 === 19) { continue 13; } elseif ($t345 === 20) { continue 13; } elseif ($t345 === 21) { break 5; } elseif ($t345 === 22) { continue 13; } elseif ($t345 === 23) { continue 13; } elseif ($t345 === 24) { continue 13; } elseif ($t345 === 25) { continue 13; } elseif ($t345 === 26) { break 5; } else { break 1; }
} while (false);
do {
$t346 = ($l14 + 4294967150) & 0xFFFFFFFF;
if ($t346 === 0) { break 3; } elseif ($t346 === 1) { break 3; } elseif ($t346 === 2) { break 7; } elseif ($t346 === 3) { break 7; } else { break 1; }
} while (false);
$t347 = ($l14 === 2);
if ($t347) { break 8; }
$t348 = ($l14 !== 132);
if ($t348) { continue 12; }
F704::run(($l8 + 4840) & 0xFFFFFFFF, $l13);
if (($addr = $l8 + 4848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t349;
$l16 = $l11;
if (($addr = $l8 + 4840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t350;
$l13 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t351 = ($l16 === 0);
if ($t351) { break 10; }
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$t352 = F299::run($l13, 1240792);
$l15 = $t352 | $l15;
$l13 = ($l13 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1053::run(($l8 + 1288) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 5096, $t353);
if (($addr = $l27 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 5099, $t354);
if (($addr = $l50) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 5088, $t355);
if (($addr = $l50 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 5091, $t356);
if (($addr = $l49 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 5083, $t357);
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 5080, $t358);
if (($addr = $l8 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t359;
if (($addr = $l8 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t360;
if (($addr = $l8 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l139 = $t361;
if (($addr = $l8 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l140 = $t362;
if (($addr = $l8 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l141 = $t363;
if (($addr = $l8 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l142 = $t364;
if (($addr = $l8 + 1312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t365 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t365;
if (($addr = $l8 + 1336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t366 = \ord($__bloodpdfEngineM[$addr]);
$l56 = $t366;
if (($addr = $l8 + 1360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t367 = \ord($__bloodpdfEngineM[$addr]);
$l143 = $t367;
if (($addr = $l8 + 1288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t368 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t368;
if (($addr = $l48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 5072, $t369);
if (($addr = $l48 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 5075, $t370);
$t371 = ($l13 !== 1);
if ($t371) { continue 11; }
$l52 = 0;
$l53 = 0;
do {
$l13 = $l14 & 255;
$t372 = ($l13 === 0);
if ($t372) { break 1; }
if (($addr = $l8 + 5099) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12547, $t373);
if (($addr = $l8 + 5096) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12544, $t374);
$l53 = 1;
$l79 = $l7;
$l81 = $l59;
$l40 = $l14;
} while (false);
do {
$l14 = $l56 & 255;
$t375 = ($l14 === 0);
if ($t375) { break 1; }
if (($addr = $l8 + 5091) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12539, $t376);
if (($addr = $l8 + 5088) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12536, $t377);
$l52 = 1;
$l80 = $l140;
$l82 = $l139;
$l39 = $l56;
} while (false);
$l55 = 0;
$l51 = 0;
do {
$l54 = $l143 & 255;
$t378 = ($l54 === 0);
if ($t378) { break 1; }
if (($addr = $l8 + 5083) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12531, $t379);
if (($addr = $l8 + 5080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12528, $t380);
$l51 = 1;
$l84 = $l142;
$l83 = $l141;
$l85 = $l143;
} while (false);
if (($addr = $l8 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t381;
if (($addr = $l8 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t382;
$l78 = (int)(($l13 === 0));
$l77 = (int)(($l14 === 0));
$l38 = (int)(($l54 === 0));
$l54 = 1;
if (($addr = $l8 + 1384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t383 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t383;
$t384 = (($l13 & 255) === 0);
if ($t384) { continue 11; }
if (($addr = $l8 + 5075) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12523, $t385);
if (($addr = $l8 + 5072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12520, $t386);
$l55 = 1;
$l54 = 0;
$l87 = $l7;
$l86 = $l59;
$l41 = $l13;
continue 11;
} while (false);
__storeI328($l8 + 5056, 0);
__storeI64($l8 + 5048, 0);
__storeI64($l8 + 5040, 0);
__storeI64($l8 + 5008, 0);
__storeI64($l8 + 5016, 0);
__storeI328($l8 + 5024, 0);
F2476::run(($l8 + 5040) & 0xFFFFFFFF, ($l8 + 5008) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
if (($addr = $l8 + 5056) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t387 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t387;
$l56 = (int)(($l13 === 0));
do {
$t388 = ($l14 !== 147);
if ($t388) { break 1; }
$l51 = 0;
$l53 = 0;
do {
$t389 = ($l13 === 0);
if ($t389) { break 1; }
if (($addr = $l66) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12544, $t390);
if (($addr = $l66 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12547, $t391);
if (($addr = $l8 + 5048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l81 = $t392;
if (($addr = $l8 + 5040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l79 = $t393;
$l53 = 1;
$l40 = $l13;
} while (false);
$l38 = 1;
$l78 = $l56;
if (($addr = $l8 + 5024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t394 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t394;
$t395 = ($l13 === 0);
if ($t395) { continue 11; }
if (($addr = $l65) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12528, $t396);
if (($addr = $l65 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12531, $t397);
if (($addr = $l8 + 5016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l83 = $t398;
if (($addr = $l8 + 5008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l84 = $t399;
$l51 = 1;
$l38 = 0;
$l85 = $l13;
$l78 = $l56;
continue 11;
} while (false);
$l52 = 0;
$l55 = 0;
do {
$t400 = ($l13 === 0);
if ($t400) { break 1; }
if (($addr = $l66) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12520, $t401);
if (($addr = $l66 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12523, $t402);
if (($addr = $l8 + 5048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l86 = $t403;
if (($addr = $l8 + 5040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l87 = $t404;
$l55 = 1;
$l41 = $l13;
} while (false);
$l77 = 1;
$l54 = $l56;
if (($addr = $l8 + 5024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t405 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t405;
$t406 = ($l13 === 0);
if ($t406) { continue 10; }
if (($addr = $l65) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12536, $t407);
if (($addr = $l65 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12539, $t408);
if (($addr = $l8 + 5016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l82 = $t409;
if (($addr = $l8 + 5008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l80 = $t410;
$l52 = 1;
$l77 = 0;
$l39 = $l13;
$l54 = $l56;
continue 10;
} while (false);
F891::run(($l8 + 1288) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
if (($addr = $l8 + 1288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t411 = \ord($__bloodpdfEngineM[$addr]);
$t412 = ($t411 !== 1);
if ($t412) { continue 9; }
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 5000, $t413);
if (($addr = $l27 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 5003, $t414);
do {
do {
if (($addr = $l8 + 1312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t415 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t415;
$t416 = $l13;
if ($t416) { break 1; }
$l56 = 0;
break 2;
} while (false);
if (($addr = $l8 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t417 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l144 = $t417;
if (($addr = $l8 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t418;
if (($addr = $l8 + 5003) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 4995, $t419);
if (($addr = $l8 + 5000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 4992, $t420);
$l56 = 1;
$l47 = $l13;
} while (false);
$l13 = (int)(($l13 === 0));
do {
do {
do {
do {
$t421 = ($l14 + 4294967276) & 0xFFFFFFFF;
if ($t421 === 0) { break 1; } elseif ($t421 === 1) { break 2; } elseif ($t421 === 2) { break 3; } else { break 4; }
} while (false);
if (($addr = $l8 + 4995) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12547, $t422);
if (($addr = $l8 + 4992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12544, $t423);
$l79 = $l6;
$l81 = $l144;
$l40 = $l47;
$l78 = $l13;
$l53 = $l56;
continue 12;
} while (false);
if (($addr = $l8 + 4995) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12539, $t424);
if (($addr = $l8 + 4992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12536, $t425);
$l80 = $l6;
$l82 = $l144;
$l39 = $l47;
$l77 = $l13;
$l52 = $l56;
continue 11;
} while (false);
if (($addr = $l8 + 4995) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12531, $t426);
if (($addr = $l8 + 4992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12528, $t427);
$l84 = $l6;
$l83 = $l144;
$l85 = $l47;
$l38 = $l13;
$l51 = $l56;
continue 10;
} while (false);
if (($addr = $l8 + 4995) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12523, $t428);
if (($addr = $l8 + 4992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12520, $t429);
$l87 = $l6;
$l86 = $l144;
$l41 = $l47;
$l54 = $l13;
$l55 = $l56;
continue 9;
} while (false);
$t430 = F2402::run($l13);
$l16 = $t430;
$t431 = (($l16 & 255) !== 1);
if ($t431) { continue 8; }
$l70 = (((($l16 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
$l69 = 1;
continue 8;
} while (false);
F1053::run(($l8 + 1288) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 4984, $t432);
if (($addr = $l27 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 4987, $t433);
if (($addr = $l50) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 4976, $t434);
if (($addr = $l50 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t435 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 4979, $t435);
if (($addr = $l49 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 4971, $t436);
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 4968, $t437);
if (($addr = $l8 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t438;
if (($addr = $l8 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t439;
if (($addr = $l8 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l139 = $t440;
if (($addr = $l8 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l140 = $t441;
if (($addr = $l8 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l141 = $t442;
if (($addr = $l8 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l142 = $t443;
if (($addr = $l8 + 1312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t444 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t444;
if (($addr = $l8 + 1336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t445 = \ord($__bloodpdfEngineM[$addr]);
$l56 = $t445;
if (($addr = $l8 + 1360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t446 = \ord($__bloodpdfEngineM[$addr]);
$l143 = $t446;
if (($addr = $l8 + 1288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t447 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t447;
if (($addr = $l48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 4960, $t448);
if (($addr = $l48 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 4963, $t449);
$t450 = ($l13 !== 1);
if ($t450) { continue 7; }
do {
$t451 = (($l14 & 255) === 0);
if ($t451) { break 1; }
if (($addr = $l8 + 4987) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12515, $t452);
if (($addr = $l8 + 4984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12512, $t453);
$l76 = 1;
$l88 = $l7;
$l89 = $l59;
$l45 = $l14;
} while (false);
do {
$t454 = (($l56 & 255) === 0);
if ($t454) { break 1; }
if (($addr = $l8 + 4979) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12507, $t455);
if (($addr = $l8 + 4976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12504, $t456);
$l75 = 1;
$l91 = $l140;
$l90 = $l139;
$l44 = $l56;
} while (false);
do {
$t457 = (($l143 & 255) === 0);
if ($t457) { break 1; }
if (($addr = $l8 + 4971) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12499, $t458);
if (($addr = $l8 + 4968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12496, $t459);
$l74 = 1;
$l93 = $l142;
$l92 = $l141;
$l43 = $l143;
} while (false);
if (($addr = $l8 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t460;
if (($addr = $l8 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t461;
if (($addr = $l8 + 1384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t462 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t462;
$t463 = (($l13 & 255) === 0);
if ($t463) { continue 7; }
if (($addr = $l8 + 4963) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12491, $t464);
if (($addr = $l8 + 4960) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12488, $t465);
$l46 = 1;
$l95 = $l7;
$l94 = $l59;
$l42 = $l13;
continue 7;
} while (false);
__storeI328($l8 + 4944, 0);
__storeI64($l8 + 4936, 0);
__storeI64($l8 + 4928, 0);
__storeI64($l8 + 4896, 0);
__storeI64($l8 + 4904, 0);
__storeI328($l8 + 4912, 0);
F2476::run(($l8 + 4928) & 0xFFFFFFFF, ($l8 + 4896) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
if (($addr = $l8 + 4944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t466 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t466;
do {
$t467 = ($l14 !== 149);
if ($t467) { break 1; }
do {
$t468 = (($l13 & 255) === 0);
if ($t468) { break 1; }
if (($addr = $l68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12512, $t469);
if (($addr = $l68 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12515, $t470);
if (($addr = $l8 + 4936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l89 = $t471;
if (($addr = $l8 + 4928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l88 = $t472;
$l76 = 1;
$l45 = $l13;
} while (false);
if (($addr = $l8 + 4912) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t473 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t473;
$t474 = ($l13 === 0);
if ($t474) { continue 7; }
if (($addr = $l67) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12496, $t475);
if (($addr = $l67 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12499, $t476);
if (($addr = $l8 + 4904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l92 = $t477;
if (($addr = $l8 + 4896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l93 = $t478;
$l74 = 1;
$l43 = $l13;
continue 7;
} while (false);
do {
$t479 = (($l13 & 255) === 0);
if ($t479) { break 1; }
if (($addr = $l68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12488, $t480);
if (($addr = $l68 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12491, $t481);
if (($addr = $l8 + 4936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l94 = $t482;
if (($addr = $l8 + 4928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l95 = $t483;
$l46 = 1;
$l42 = $l13;
} while (false);
if (($addr = $l8 + 4912) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t484 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t484;
$t485 = ($l13 === 0);
if ($t485) { continue 6; }
if (($addr = $l67) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12504, $t486);
if (($addr = $l67 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12507, $t487);
if (($addr = $l8 + 4904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l90 = $t488;
if (($addr = $l8 + 4896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l91 = $t489;
$l75 = 1;
$l44 = $l13;
continue 6;
} while (false);
F891::run(($l8 + 1288) & 0xFFFFFFFF, $l13, ($l8 + 5200) & 0xFFFFFFFF);
if (($addr = $l8 + 1288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t490 = \ord($__bloodpdfEngineM[$addr]);
$t491 = ($t490 !== 1);
if ($t491) { continue 5; }
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 4888, $t492);
if (($addr = $l27 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 4891, $t493);
if (($addr = $l8 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t494;
if (($addr = $l8 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t495;
if (($addr = $l8 + 1312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t496 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t496;
$t497 = ($l13 === 0);
if ($t497) { continue 5; }
do {
do {
do {
do {
do {
$t498 = ($l14 + 4294967271) & 0xFFFFFFFF;
if ($t498 === 0) { break 1; } elseif ($t498 === 1) { break 2; } elseif ($t498 === 2) { break 3; } elseif ($t498 === 3) { break 4; } else { break 5; }
} while (false);
if (($addr = $l8 + 4891) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12515, $t499);
if (($addr = $l8 + 4888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12512, $t500);
$l76 = 1;
$l88 = $l7;
$l89 = $l59;
$l45 = $l13;
continue 9;
} while (false);
if (($addr = $l8 + 4891) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12507, $t501);
if (($addr = $l8 + 4888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12504, $t502);
$l75 = 1;
$l91 = $l7;
$l90 = $l59;
$l44 = $l13;
continue 8;
} while (false);
if (($addr = $l8 + 4891) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t503 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12499, $t503);
if (($addr = $l8 + 4888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12496, $t504);
$l74 = 1;
$l93 = $l7;
$l92 = $l59;
$l43 = $l13;
continue 7;
} while (false);
if (($addr = $l8 + 4891) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12491, $t505);
if (($addr = $l8 + 4888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12488, $t506);
$l46 = 1;
$l95 = $l7;
$l94 = $l59;
$l42 = $l13;
continue 6;
} while (false);
$t507 = ($l14 === 13);
if ($t507) { break 4; }
if (($addr = $l8 + 4891) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t508 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12475, $t508);
if (($addr = $l8 + 4888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t509 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12472, $t509);
$l72 = 1;
$l100 = $l7;
$l99 = $l59;
$l101 = $l13;
continue 5;
} while (false);
F65::run(($l8 + 24) & 0xFFFFFFFF, $l13);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t510 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t510;
__storeI64($l8 + 4456, $l4);
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4448, $t511);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t512 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4440, $t512);
F670::run($l8, ($l8 + 4440) & 0xFFFFFFFF);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t513;
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t514;
if (($addr = $l8 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t515;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t516;
do {
$t517 = ($l4 < 1);
if ($t517) { break 1; }
F64::run(($l8 + 4440) & 0xFFFFFFFF);
} while (false);
__storeI32($l8 + 4868, $l14);
__storeI32($l8 + 4864, $l13);
__storeI64($l8 + 4880, $l16);
__storeI64($l8 + 4872, $l11);
$l14 = (int)(($l16 < -6917529027641081856));
$l11 = __add64((($l14) ? (((($l16 >> 56) & 255)) & 31) : $l11), -10);
$t518 = ((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t518) { break 2; }
do {
do {
$t519 = ($l11 & 0xFFFFFFFF);
if ($t519 === 0) { break 2; } elseif ($t519 === 1) { break 1; } else { break 2; }
} while (false);
$t520 = F21::run(($l14) ? (($l8 + 4864) & 0xFFFFFFFF) : $l13, 1050246, 11);
$l71 = ($t520) ? $l71 : 0;
break 3;
} while (false);
$t521 = F21::run(($l14) ? (($l8 + 4864) & 0xFFFFFFFF) : $l13, 1050258, 10);
$t522 = $t521;
if ($t522) { break 2; }
$l71 = 1;
$t523 = ($l16 < 1);
if ($t523) { continue 4; }
F64::run(($l8 + 4864) & 0xFFFFFFFF);
continue 4;
} while (false);
if (($addr = $l8 + 4856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l14, $l11, $t524);
continue 3;
} while (false);
$t525 = ($l16 < 1);
if ($t525) { continue 2; }
F64::run(($l8 + 4864) & 0xFFFFFFFF);
continue 2;
} while (false);
if (($addr = $l8 + 4891) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t526 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12483, $t526);
if (($addr = $l8 + 4888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t527 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 12480, $t527);
$l73 = 1;
$l97 = $l7;
$l96 = $l59;
$l98 = $l13;
continue 1;
}
} while (false);
$l16 = $l9;
do {
do {
do {
do {
$t528 = ($l17 === 64);
if ($t528) { break 1; }
$l17 = 0;
$l29 = $l9;
break 2;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t529 = (($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t529) { break 1; }
$l11 = $l12;
break 3;
} while (false);
do {
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t530 = \ord($__bloodpdfEngineM[$addr]);
$t531 = (($t530 | 64) === 123);
if ($t531) { break 1; }
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
continue 2;
} while (false);
break;
}
$l11 = $l16;
} while (false);
F67::run(($l8 + 320) & 0xFFFFFFFF, $l2, $l9, $l11);
if (($addr = $l8 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t532 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4528, $t532);
if (($addr = $l8 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t533 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4520, $t533);
if (($addr = $l8 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t534 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4512, $t534);
F65::run(($l8 + 296) & 0xFFFFFFFF, ($l8 + 4512) & 0xFFFFFFFF);
if (($addr = $l8 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t535 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t535;
if (($addr = $l8 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t536 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t536;
if (($addr = $l8 + 300) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t537 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t537;
if (($addr = $l8 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t538 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t538;
do {
if (($addr = $l8 + 4528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t540 = ($t539 < 1);
if ($t540) { break 1; }
F64::run(($l8 + 4512) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 4496, $l9);
__storeI32($l8 + 4492, $l13);
__storeI32($l8 + 4488, $l14);
__storeI64($l8 + 4504, $l29);
F670::run(($l8 + 272) & 0xFFFFFFFF, ($l8 + 4488) & 0xFFFFFFFF);
if (($addr = $l8 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t541;
if (($addr = $l8 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t542;
if (($addr = $l8 + 276) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t543;
if (($addr = $l8 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t544 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t544;
do {
$t545 = ($l29 < 1);
if ($t545) { break 1; }
F64::run(($l8 + 4488) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 12120, $l9);
__storeI64($l8 + 12112, $l30);
__storeI32($l8 + 12108, $l14);
__storeI32($l8 + 12104, $l13);
do {
do {
do {
do {
do {
do {
do {
$l14 = (int)((($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)));
$t546 = ($l14 === 0);
if ($t546) { break 1; }
$t547 = __loadI328U((($l27 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t548 = ($t547 !== 123);
if ($t548) { break 2; }
$t549 = F696::run($l2, $l11);
$l29 = $t549;
F67::run(($l8 + 248) & 0xFFFFFFFF, $l2, (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1)), $l29);
if (($addr = $l8 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t550 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t550;
__storeI64($l8 + 12096, $l16);
if (($addr = $l8 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t551 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12088, $t551);
if (($addr = $l8 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t552 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12080, $t552);
$t553 = F63::run(1241080, ($l8 + 12104) & 0xFFFFFFFF);
$l74 = $t553;
$t554 = ($l74 >= 16);
if ($t554) { break 3; }
do {
$t555 = ($l9 < 1);
if ($t555) { break 1; }
F64::run(($l8 + 12104) & 0xFFFFFFFF);
} while (false);
F702::run(($l8 + 1288) & 0xFFFFFFFF, ($l8 + 12080) & 0xFFFFFFFF);
do {
$t556 = ($l16 < 1);
if ($t556) { break 1; }
F64::run(($l8 + 12080) & 0xFFFFFFFF);
} while (false);
if (($addr = $l8 + 1288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l75 = $t557;
$l13 = ($l75 + 24) & 0xFFFFFFFF;
if (($addr = $l8 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t558;
if (($addr = $l8 + 1292) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l76 = $t559;
if (($addr = $l8 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t560 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t560;
$l9 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t561 = ($l9 === 0);
if ($t561) { break 5; }
do {
$t562 = F1393::run($l13);
$t563 = (($t562 & 1) === 0);
if ($t563) { break 1; }
F2477::run(($l8 + 200) & 0xFFFFFFFF, $l13, $l3, $l4);
if (($addr = $l8 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t564 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t564;
if (($addr = $l8 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t565;
if (($addr = $l8 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t566;
if (($addr = $l8 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t567 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t567;
do {
$l15 = ($l13 + 16) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t568 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t569 = ($t568 < 1);
if ($t569) { break 1; }
F64::run($l13);
} while (false);
__storeI32($l13, $l17);
__storeI64($l15, $l16);
__storeI64((($l13 + 8) & 0xFFFFFFFF), $l11);
__storeI32((($l13 + 4) & 0xFFFFFFFF), $l14);
} while (false);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t570 = ($l9 < 1);
if ($t570) { break 9; }
break 8;
} while (false);
$t571 = ($l9 >= 1);
if ($t571) { break 7; }
break 8;
} while (false);
$l14 = 0;
do {
$l17 = (int)(($l9 < -6917529027641081856));
$t572 = ((($l17) ? (((($l9 >> 56) & 255)) & 31) : $l30) !== 9);
if ($t572) { break 1; }
$t573 = F21::run(($l17) ? (($l8 + 12104) & 0xFFFFFFFF) : $l13, 1057668, 9);
$l14 = (int)(($t573 === 0));
} while (false);
do {
$t574 = ($l9 < 1);
if ($t574) { break 1; }
F64::run(($l8 + 12104) & 0xFFFFFFFF);
} while (false);
$t575 = ($l14 === 0);
if ($t575) { break 2; }
F702::run(($l8 + 1288) & 0xFFFFFFFF, ($l8 + 12080) & 0xFFFFFFFF);
do {
$t576 = ($l16 < 1);
if ($t576) { break 1; }
F64::run(($l8 + 12080) & 0xFFFFFFFF);
} while (false);
if (($addr = $l8 + 1288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l74 = $t577;
$l13 = ($l74 + 24) & 0xFFFFFFFF;
if (($addr = $l8 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t578;
if (($addr = $l8 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t579;
$l9 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t580 = ($l9 === 0);
if ($t580) { break 4; }
do {
$t581 = F1393::run($l13);
$t582 = (($t581 & 1) === 0);
if ($t582) { break 1; }
F2477::run(($l8 + 224) & 0xFFFFFFFF, $l13, $l3, $l4);
if (($addr = $l8 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t583 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t583;
if (($addr = $l8 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t584;
if (($addr = $l8 + 228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t585;
if (($addr = $l8 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t586 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t586;
do {
$l15 = ($l13 + 16) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t588 = ($t587 < 1);
if ($t588) { break 1; }
F64::run($l13);
} while (false);
__storeI32($l13, $l17);
__storeI64($l15, $l16);
__storeI64((($l13 + 8) & 0xFFFFFFFF), $l11);
__storeI32((($l13 + 4) & 0xFFFFFFFF), $l14);
} while (false);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F842::run(($l8 + 1288) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l8 + 8952) & 0xFFFFFFFF, ($l8 + 1288) & 0xFFFFFFFF, 3128);
__storeF64($l8 + 11760, $l5);
__storeI64($l8 + 1304, $l30);
__storeI64($l8 + 1296, $l28);
__storeI32($l8 + 1292, $l76);
__storeI32($l8 + 1288, $l75);
F1650::run(($l8 + 680) & 0xFFFFFFFF, $l74, ($l8 + 1288) & 0xFFFFFFFF, ($l8 + 8952) & 0xFFFFFFFF, $l5, $l6, $l7);
F865::run(($l8 + 8952) & 0xFFFFFFFF);
$t589 = F68::run(($l8 + 12448) & 0xFFFFFFFF, 608, 3094514125);
__copy($__bloodpdfEngineM, $t589, ($l8 + 680) & 0xFFFFFFFF, 608);
break 3;
} while (false);
$t590 = ($l16 < 1);
if ($t590) { break 2; }
F64::run(($l8 + 12080) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t591 = (($l57 & 255) !== 1);
if ($t591) { break 1; }
if (($addr = $l8 + 12439) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t592 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4831, $t592);
if (($addr = $l8 + 12432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4824, $t593);
if (($addr = $l8 + 12424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4816, $t594);
if (($addr = $l8 + 12400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4792, $t595);
if (($addr = $l8 + 12408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4800, $t596);
if (($addr = $l8 + 12415) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4807, $t597);
if (($addr = $l8 + 12376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4768, $t598);
if (($addr = $l8 + 12384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4776, $t599);
if (($addr = $l8 + 12391) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t600 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4783, $t600);
if (($addr = $l8 + 12367) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t601 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4759, $t601);
if (($addr = $l8 + 12360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t602 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4752, $t602);
if (($addr = $l8 + 12352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4744, $t603);
if (($addr = $l8 + 12343) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4735, $t604);
if (($addr = $l8 + 12336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t605 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4728, $t605);
if (($addr = $l8 + 12328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t606 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4720, $t606);
if (($addr = $l8 + 12319) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t607 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4711, $t607);
if (($addr = $l8 + 12312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t608 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4704, $t608);
if (($addr = $l8 + 12304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t609 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4696, $t609);
if (($addr = $l8 + 12295) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t610 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4687, $t610);
if (($addr = $l8 + 12288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t611 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4680, $t611);
if (($addr = $l8 + 12280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4672, $t612);
if (($addr = $l8 + 12271) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t613 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4663, $t613);
if (($addr = $l8 + 12264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4656, $t614);
if (($addr = $l8 + 12256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4648, $t615);
if (($addr = $l8 + 12247) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4639, $t616);
if (($addr = $l8 + 12240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4632, $t617);
if (($addr = $l8 + 12232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4624, $t618);
if (($addr = $l8 + 12224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 4616, $t619);
if (($addr = $l8 + 12222) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t620 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l8 + 4614, $t620);
if (($addr = $l8 + 12220) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t621 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l8 + 4612, $t621);
$l77 = $l133;
$l78 = $l127;
$l60 = $l121;
$l85 = $l115;
break 2;
} while (false);
__storeI64($l46 + 8, 0);
__storeI64($l46, 0);
__storeI64($l45, 0);
__storeI64($l45 + 8, 0);
__storeI64($l44, 0);
__storeI64($l44 + 8, 0);
__storeI64($l43, 0);
__storeI64($l43 + 8, 0);
__storeI64($l42, 0);
__storeI64($l42 + 8, 0);
__storeI64($l41, 0);
__storeI64($l41 + 8, 0);
__storeI64($l40, 0);
__storeI64($l40 + 8, 0);
__storeI64($l39 + 8, 0);
__storeI64($l39, 0);
__storeI64($l38 + 16, 0);
__storeI64($l38 + 8, 0);
__storeI64($l38, 0);
$l103 = 0.0;
$l112 = 4;
$l114 = 0;
$l113 = 1;
$l102 = 0.0;
$l116 = 0;
$l117 = 0;
$l118 = 0;
$l119 = 0;
$l120 = 0.0;
$l122 = 0;
$l123 = 0;
$l124 = 0;
$l125 = 0;
$l126 = 0.0;
$l128 = 0;
$l129 = 0;
$l130 = 0;
$l131 = 0;
$l132 = 0.0;
$l134 = 0;
$l135 = 0;
$l136 = 0;
$l137 = 0;
$l138 = 0.0;
$l111 = 1;
$l110 = 1;
$l109 = 1;
$l108 = 1;
$l107 = 1;
$l106 = 1;
$l105 = 1;
$l104 = 1;
} while (false);
if (($addr = $l8 + 4816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56, $t622);
if (($addr = $l8 + 4824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t623 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56 + 8, $t623);
if (($addr = $l8 + 4831) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t624 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56 + 15, $t624);
if (($addr = $l8 + 4792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t625 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l55, $t625);
if (($addr = $l8 + 4800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t626 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l55 + 8, $t626);
if (($addr = $l8 + 4807) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t627 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l55 + 15, $t627);
if (($addr = $l8 + 4768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t628 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l54, $t628);
if (($addr = $l8 + 4776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t629 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l54 + 8, $t629);
if (($addr = $l8 + 4783) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t630 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l54 + 15, $t630);
__storeF64($l8 + 8640, $l103);
__storeI328($l8 + 8656, $l104);
__storeI328($l8 + 8680, $l105);
__storeI328($l8 + 8704, $l106);
__storeF64($l8 + 8648, $l102);
if (($addr = $l8 + 4744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53, $t631);
if (($addr = $l8 + 4752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t632 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53 + 8, $t632);
if (($addr = $l8 + 4759) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53 + 15, $t633);
if (($addr = $l8 + 4720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52, $t634);
if (($addr = $l8 + 4728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t635 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 8, $t635);
if (($addr = $l8 + 4735) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t636 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 15, $t636);
if (($addr = $l8 + 4696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t637 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l51, $t637);
if (($addr = $l8 + 4704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t638 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l51 + 8, $t638);
if (($addr = $l8 + 4711) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t639 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l51 + 15, $t639);
__storeI328($l8 + 8728, $l107);
__storeI328($l8 + 8752, $l108);
__storeI328($l8 + 8776, $l109);
if (($addr = $l8 + 4672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t640 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l50, $t640);
if (($addr = $l8 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t641 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l50 + 8, $t641);
if (($addr = $l8 + 4687) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t642 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l50 + 15, $t642);
if (($addr = $l8 + 4648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t643 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49, $t643);
if (($addr = $l8 + 4656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 8, $t644);
if (($addr = $l8 + 4663) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t645 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 15, $t645);
if (($addr = $l8 + 4616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t646 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l48, $t646);
if (($addr = $l8 + 4624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t647 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l48 + 8, $t647);
if (($addr = $l8 + 4632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t648 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l48 + 16, $t648);
if (($addr = $l8 + 4639) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l48 + 23, $t649);
__storeI328($l8 + 8800, $l110);
__storeI328($l8 + 8824, $l111);
__storeI328($l8 + 8848, $l112);
__storeI328($l8 + 8948, $l113);
__storeI32($l8 + 8944, $l114);
__storeI328($l8 + 8943, $l85);
__storeI328($l8 + 8942, $l116);
__storeI328($l8 + 8941, $l117);
__storeI328($l8 + 8940, $l118);
__storeI32($l8 + 8936, $l119);
__storeF64($l8 + 8928, $l120);
__storeI328($l8 + 8927, $l60);
__storeI328($l8 + 8926, $l122);
__storeI328($l8 + 8925, $l123);
__storeI328($l8 + 8924, $l124);
__storeI32($l8 + 8920, $l125);
__storeF64($l8 + 8912, $l126);
__storeI328($l8 + 8911, $l78);
__storeI328($l8 + 8910, $l128);
__storeI328($l8 + 8909, $l129);
__storeI328($l8 + 8908, $l130);
__storeI32($l8 + 8904, $l131);
__storeF64($l8 + 8896, $l132);
__storeI328($l8 + 8895, $l77);
__storeI328($l8 + 8894, $l134);
__storeI328($l8 + 8893, $l135);
__storeI328($l8 + 8892, $l136);
__storeI32($l8 + 8888, $l137);
__storeF64($l8 + 8880, $l138);
if (($addr = $l8 + 4614) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t650 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l47 + 2, $t650);
if (($addr = $l8 + 4612) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l47, $t651);
F1679::run(($l8 + 8640) & 0xFFFFFFFF, (($l30 === 0)) ? 1298688 : $l74, $l30, $l5, $l6, $l7);
$l9 = $l30;
$l13 = $l74;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t652 = ($l9 === 0);
if ($t652) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 8584) & 0xFFFFFFFF, $l13, 56);
$t653 = F74::run($l31, 56, 3094514125);
__copy($__bloodpdfEngineM, $t653, ($l8 + 8584) & 0xFFFFFFFF, 56);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t654 = __loadI64(0 + 1298456);
$l9 = $t654;
$l16 = $l9 & 4294967295;
__storeI64(0 + 1298456, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1)))) | ($l9 & -4294967296));
F251::run($l74, ($l74) ? ((($l28 === 0)) ? $l30 : 0) : $l30, $l28);
__storeI6432(0 + 1298456, $l9);
if (($addr = $l56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t655 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12424, $t655);
if (($addr = $l56 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t656 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12432, $t656);
if (($addr = $l56 + 15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t657 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12439, $t657);
if (($addr = $l55) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t658 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12400, $t658);
if (($addr = $l55 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t659 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12408, $t659);
if (($addr = $l55 + 15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12415, $t660);
if (($addr = $l54) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12376, $t661);
if (($addr = $l54 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t662 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12384, $t662);
if (($addr = $l54 + 15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t663 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12391, $t663);
if (($addr = $l8 + 8648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t664 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l102 = $t664;
if (($addr = $l8 + 8640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t665 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l103 = $t665;
if (($addr = $l8 + 8656) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t666 = \ord($__bloodpdfEngineM[$addr]);
$l104 = $t666;
if (($addr = $l8 + 8680) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t667 = \ord($__bloodpdfEngineM[$addr]);
$l105 = $t667;
if (($addr = $l8 + 8704) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t668 = \ord($__bloodpdfEngineM[$addr]);
$l106 = $t668;
if (($addr = $l53) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t669 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12352, $t669);
if (($addr = $l53 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t670 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12360, $t670);
if (($addr = $l53 + 15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t671 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12367, $t671);
if (($addr = $l52) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t672 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12328, $t672);
if (($addr = $l52 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t673 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12336, $t673);
if (($addr = $l52 + 15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t674 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12343, $t674);
if (($addr = $l51) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t675 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12304, $t675);
if (($addr = $l51 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t676 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12312, $t676);
if (($addr = $l51 + 15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t677 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12319, $t677);
if (($addr = $l8 + 8728) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t678 = \ord($__bloodpdfEngineM[$addr]);
$l107 = $t678;
if (($addr = $l8 + 8752) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t679 = \ord($__bloodpdfEngineM[$addr]);
$l108 = $t679;
if (($addr = $l8 + 8776) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t680 = \ord($__bloodpdfEngineM[$addr]);
$l109 = $t680;
if (($addr = $l50) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t681 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12280, $t681);
if (($addr = $l50 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t682 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12288, $t682);
if (($addr = $l50 + 15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t683 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12295, $t683);
if (($addr = $l49) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t684 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12256, $t684);
if (($addr = $l49 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t685 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12264, $t685);
if (($addr = $l49 + 15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t686 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12271, $t686);
if (($addr = $l48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12224, $t687);
if (($addr = $l48 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t688 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12232, $t688);
if (($addr = $l48 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t689 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12240, $t689);
if (($addr = $l48 + 23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t690 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 12247, $t690);
if (($addr = $l8 + 8800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t691 = \ord($__bloodpdfEngineM[$addr]);
$l110 = $t691;
if (($addr = $l8 + 8824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t692 = \ord($__bloodpdfEngineM[$addr]);
$l111 = $t692;
if (($addr = $l8 + 8848) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t693 = \ord($__bloodpdfEngineM[$addr]);
$l112 = $t693;
if (($addr = $l8 + 8948) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t694 = \ord($__bloodpdfEngineM[$addr]);
$l113 = $t694;
if (($addr = $l8 + 8944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t695 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l114 = $t695;
if (($addr = $l8 + 8943) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t696 = \ord($__bloodpdfEngineM[$addr]);
$l115 = $t696;
if (($addr = $l8 + 8942) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t697 = \ord($__bloodpdfEngineM[$addr]);
$l116 = $t697;
if (($addr = $l8 + 8941) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t698 = \ord($__bloodpdfEngineM[$addr]);
$l117 = $t698;
if (($addr = $l8 + 8940) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t699 = \ord($__bloodpdfEngineM[$addr]);
$l118 = $t699;
if (($addr = $l8 + 8936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t700 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l119 = $t700;
if (($addr = $l8 + 8928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t701 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l120 = $t701;
if (($addr = $l8 + 8927) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t702 = \ord($__bloodpdfEngineM[$addr]);
$l121 = $t702;
if (($addr = $l8 + 8926) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t703 = \ord($__bloodpdfEngineM[$addr]);
$l122 = $t703;
if (($addr = $l8 + 8925) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t704 = \ord($__bloodpdfEngineM[$addr]);
$l123 = $t704;
if (($addr = $l8 + 8924) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t705 = \ord($__bloodpdfEngineM[$addr]);
$l124 = $t705;
if (($addr = $l8 + 8920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t706 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l125 = $t706;
if (($addr = $l8 + 8912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t707 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l126 = $t707;
if (($addr = $l8 + 8911) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t708 = \ord($__bloodpdfEngineM[$addr]);
$l127 = $t708;
if (($addr = $l8 + 8910) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t709 = \ord($__bloodpdfEngineM[$addr]);
$l128 = $t709;
if (($addr = $l8 + 8909) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t710 = \ord($__bloodpdfEngineM[$addr]);
$l129 = $t710;
if (($addr = $l8 + 8908) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t711 = \ord($__bloodpdfEngineM[$addr]);
$l130 = $t711;
if (($addr = $l8 + 8904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t712 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l131 = $t712;
if (($addr = $l8 + 8896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t713 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l132 = $t713;
if (($addr = $l8 + 8895) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t714 = \ord($__bloodpdfEngineM[$addr]);
$l133 = $t714;
if (($addr = $l8 + 8894) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t715 = \ord($__bloodpdfEngineM[$addr]);
$l134 = $t715;
if (($addr = $l8 + 8893) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t716 = \ord($__bloodpdfEngineM[$addr]);
$l135 = $t716;
if (($addr = $l8 + 8892) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t717 = \ord($__bloodpdfEngineM[$addr]);
$l136 = $t717;
if (($addr = $l8 + 8888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t718 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l137 = $t718;
if (($addr = $l8 + 8880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t719 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l138 = $t719;
if (($addr = $l47 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t720 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l8 + 12222, $t720);
if (($addr = $l47) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t721 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l8 + 12220, $t721);
$l57 = 1;
} while (false);
$l29 = ((($l29 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1))) : $l12;
continue 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l27 + (($l29 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = $l29;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t722 = (($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t722) { break 1; }
$l29 = $l16;
break 4;
} while (false);
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t723 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t723;
$l15 = $l17 & 255;
$t724 = ($l15 === 0);
if ($t724) { break 2; }
$l11 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
do {
$t725 = ($l14 !== 92);
if ($t725) { break 1; }
$t726 = !(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t726) { break 1; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 2) ? $v64 : __add64($l16, 2));
continue 2;
} while (false);
break;
}
$l17 = (($l14 === $l15)) ? 0 : $l17;
$l29 = $l11;
continue 6;
} while (false);
$t727 = ($l14 === 34);
if ($t727) { break 3; }
$t728 = ($l14 === 39);
if ($t728) { break 3; }
$t729 = ($l14 === 64);
if ($t729) { break 1; }
$t730 = ($l14 !== 59);
if ($t730) { break 2; }
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
} while (false);
F67::run(($l8 + 176) & 0xFFFFFFFF, $l2, $l9, $l29);
if (($addr = $l8 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t731 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t731;
__storeI64($l8 + 8576, $l9);
if (($addr = $l8 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t732 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t732;
__storeI64($l8 + 8568, $l16);
if (($addr = $l8 + 180) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t733 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 8564, $t733);
if (($addr = $l8 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t734 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t734;
__storeI32($l8 + 8560, $l13);
$l14 = (int)(($l9 < -6917529027641081856));
F98::run(($l8 + 12128) & 0xFFFFFFFF, ($l14) ? (($l8 + 8560) & 0xFFFFFFFF) : $l13, ($l14) ? (((($l9 >> 56) & 255)) & 31) : $l16);
do {
if (($addr = $l8 + 8576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t736 = ($t735 < 1);
if ($t736) { break 1; }
F64::run(($l8 + 8560) & 0xFFFFFFFF);
} while (false);
F99::run(($l8 + 12128) & 0xFFFFFFFF, 59);
continue 7;
} while (false);
$l17 = 0;
break 2;
} while (false);
$l17 = $l14;
} while (false);
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
continue 1;
}
} while (false);
F64::run(($l8 + 12104) & 0xFFFFFFFF);
} while (false);
$l29 = (\is_int($v64 = $l11 + $l14) ? $v64 : __add64($l11, $l14));
continue 1;
}
}
}
