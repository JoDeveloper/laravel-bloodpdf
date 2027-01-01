<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F254 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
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
$l55 = 0.0;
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
$l2 = ($__bloodpdfEngineG0 - 1968) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI32($l2 + 1528, 0);
__storeI64($l2 + 1520, 0);
__storeI64($l2 + 1512, 0);
__storeI64($l2 + 1488, 0);
__storeI64($l2 + 1496, 0);
__storeI32($l2 + 1504, 0);
__storeI64($l2 + 1320, 0);
__storeI64($l2 + 1328, 0);
__storeI64($l2 + 1336, 0);
__storeI64($l2 + 1272, 0);
__storeI64($l2 + 1280, 0);
__storeI64($l2 + 1288, 0);
__fill($__bloodpdfEngineM, ($l2 + 1176) & 0xFFFFFFFF, 0, 48);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
do {
do {
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = (($l4 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
do {
do {
do {
$t3 = F255::run($l3, $l4, 0);
$l5 = $t3;
$t4 = ($l5 === 2001684018);
if ($t4) { break 1; }
do {
$t5 = ($l5 === 2001684038);
if ($t5) { break 1; }
$l6 = $l3;
break 5;
} while (false);
$l7 = 0;
$l8 = 0;
do {
$t6 = !(($l4 ^ \PHP_INT_MIN) < (44 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
$l5 = 1050701;
$l9 = 19;
break 4;
} while (false);
do {
$t7 = F255::run($l3, $l4, 4);
$l10 = $t7;
$t8 = ($l10 === 65536);
if ($t8) { break 1; }
do {
$t9 = ($l10 !== 1330926671);
if ($t9) { break 1; }
$l5 = 1089259;
$l9 = 79;
break 5;
} while (false);
$t10 = ($l10 === 1953658213);
if ($t10) { break 1; }
$t11 = ($l10 !== 1953784678);
if ($t11) { break 3; }
$l5 = 1059619;
$l9 = 52;
break 4;
} while (false);
do {
$t12 = F255::run($l3, $l4, 8);
$t13 = ($l4 === $t12);
if ($t13) { break 1; }
$l5 = 1057253;
$l9 = 36;
break 4;
} while (false);
do {
$t14 = F256::run($l3, $l4, 12);
$l11 = $t14;
$t15 = (((($l11 + 4294967039) & 0xFFFFFFFF) & 65535) >= 65280);
if ($t15) { break 1; }
$l5 = 1050973;
$l9 = 24;
break 4;
} while (false);
do {
$t16 = F256::run($l3, $l4, 14);
$t17 = (($t16 & 65535) === 0);
if ($t17) { break 1; }
$l5 = 1059414;
$l9 = 27;
break 4;
} while (false);
do {
$l12 = $l11 & 65535;
$l13 = (\is_int($v64 = $l12 * 20) ? $v64 : __mul64($l12, 20));
$l14 = (\is_int($v64 = $l13 + 44) ? $v64 : __add64($l13, 44));
$t18 = !(($l4 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
$l5 = 1049911;
$l9 = 30;
break 4;
} while (false);
do {
$t19 = F255::run($l3, $l4, 16);
$l15 = $t19;
$t20 = ($l15 <= 67108864);
if ($t20) { break 1; }
$l5 = 1051475;
$l9 = 39;
break 4;
} while (false);
$t21 = F255::run($l3, $l4, 24);
$l16 = $t21;
$l9 = 28;
$t22 = F255::run($l3, $l4, 28);
$l6 = $t22;
$t23 = F255::run($l3, $l4, 32);
$l5 = $t23;
do {
do {
$t24 = $l16;
if ($t24) { break 1; }
$t25 = (($l5 | $l6) === 0);
if ($t25) { break 2; }
$l5 = 1053873;
break 5;
} while (false);
$l5 = 1053124;
$l9 = 33;
$l17 = $l16;
$t26 = (($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t26) { break 4; }
$t27 = ($l6 === 0);
if ($t27) { break 4; }
$t28 = (($l4 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t28) { break 4; }
$t29 = __ltu64(((\is_int($v64 = $l4 - $l17) ? $v64 : __sub64($l4, $l17))), $l6);
if ($t29) { break 4; }
} while (false);
$t30 = F255::run($l3, $l4, 36);
$l16 = $t30;
$t31 = F255::run($l3, $l4, 40);
$l6 = $t31;
do {
do {
$t32 = $l16;
if ($t32) { break 1; }
$t33 = ($l6 === 0);
if ($t33) { break 2; }
$l5 = 1053809;
$l9 = 33;
break 5;
} while (false);
$l5 = 1053091;
$l9 = 32;
$l17 = $l16;
$t34 = (($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t34) { break 4; }
$t35 = ($l6 === 0);
if ($t35) { break 4; }
$t36 = (($l4 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t36) { break 4; }
$t37 = __ltu64(((\is_int($v64 = $l4 - $l17) ? $v64 : __sub64($l4, $l17))), $l6);
if ($t37) { break 4; }
} while (false);
$l18 = $l15;
$l6 = 0;
$l17 = 0;
$l19 = ($l12 << (4 & 63)) | 12;
$l20 = $l19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l13 === $l17);
if ($t38) { break 2; }
$l7 = 0;
$l8 = 0;
$t39 = F255::run($l3, $l4, (\is_int($v64 = $l17 + 44) ? $v64 : __add64($l17, 44)));
$l16 = $t39;
do {
$t40 = ($l17 === 0);
if ($t40) { break 1; }
$t41 = ($l16 > $l6);
if ($t41) { break 1; }
$l5 = 1059567;
$l9 = 51;
break 6;
} while (false);
$t42 = F255::run($l3, $l4, (\is_int($v64 = $l17 + 48) ? $v64 : __add64($l17, 48)));
$l6 = $t42;
do {
$t43 = F255::run($l3, $l4, (\is_int($v64 = $l17 + 52) ? $v64 : __add64($l17, 52)));
$l15 = $t43;
$t44 = F255::run($l3, $l4, (\is_int($v64 = $l17 + 56) ? $v64 : __add64($l17, 56)));
$l21 = $t44;
$t45 = ($l15 <= $l21);
if ($t45) { break 1; }
$l5 = 1056294;
$l9 = 49;
break 6;
} while (false);
$l5 = 1059462;
$l9 = 32;
$l22 = $l6;
$t46 = (($l22 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t46) { break 5; }
$l8 = 0;
$t47 = (($l22 & 3) !== 0);
if ($t47) { break 5; }
$t48 = (($l4 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t48) { break 5; }
$t49 = __ltu64(((\is_int($v64 = $l4 - $l22) ? $v64 : __sub64($l4, $l22))), $l15);
if ($t49) { break 5; }
$l5 = 1051515;
$l9 = 43;
$l22 = ((\is_int($v64 = $l21 + 3) ? $v64 : __add64($l21, 3))) & 8589934588;
$t50 = ((67108864 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t50) { break 5; }
$l17 = (\is_int($v64 = $l17 + 20) ? $v64 : __add64($l17, 20));
$l6 = $l16;
$l20 = (\is_int($v64 = $l20 + $l22) ? $v64 : __add64($l20, $l22));
$t51 = !((67108864 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t51) { continue 1; }
break 5;
}
} while (false);
do {
$t52 = ($l20 === $l18);
if ($t52) { break 1; }
$l5 = 1056659;
$l7 = 0;
$l8 = 0;
$l9 = 27;
break 4;
} while (false);
$l5 = 0;
$l6 = $l11 & 65535;
$l7 = 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ($l7 << (1 & 31)) & 0xFFFFFFFF;
$t53 = (($l16 & 65534) > $l6);
if ($t53) { break 2; }
$l5 = (($l5 & 65535) + 1) & 0xFFFFFFFF;
$t54 = (($l5 & 65535) !== $l5);
if ($t54) { break 3; }
$l7 = $l16;
continue 1;
}
} while (false);
do {
$t55 = (($l7 & 65535) >= 4096);
if ($t55) { break 1; }
do {
$l16 = ($l7 << (4 & 31)) & 0xFFFFFFFF;
$l7 = (((($l11 << (4 & 31)) & 0xFFFFFFFF) & 65520) - ($l16 & 65520)) & 0xFFFFFFFF;
$t56 = (($l7 & 65520) !== $l7);
if ($t56) { break 1; }
F97::run(($l2 + 1936) & 0xFFFFFFFF, $l18);
F257::run(($l2 + 1936) & 0xFFFFFFFF, $l10);
F258::run(($l2 + 1936) & 0xFFFFFFFF, $l11);
F258::run(($l2 + 1936) & 0xFFFFFFFF, $l16);
F258::run(($l2 + 1936) & 0xFFFFFFFF, $l5);
F258::run(($l2 + 1936) & 0xFFFFFFFF, $l7);
$l17 = (\is_int($v64 = $l12 * 20) ? $v64 : __mul64($l12, 20));
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t57 = ($l17 !== $l9);
if ($t57) { break 1; }
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t58 = ($l9 === $l12);
if ($t58) { break 1; }
$l8 = (\is_int($v64 = $l9 * 20) ? $v64 : __mul64($l9, 20));
$t59 = F255::run($l3, $l4, (\is_int($v64 = $l8 + 48) ? $v64 : __add64($l8, 48)));
$l5 = $t59;
$t60 = F255::run($l3, $l4, (\is_int($v64 = $l8 + 52) ? $v64 : __add64($l8, 52)));
$l7 = $t60;
$t61 = F255::run($l3, $l4, (\is_int($v64 = $l8 + 56) ? $v64 : __add64($l8, 56)));
$l10 = $t61;
$l8 = $l7;
$t62 = __ltu64($l4, ((\is_int($v64 = $l8 + $l5) ? $v64 : __add64($l8, $l5))));
if ($t62) { break 2; }
$l5 = ($l3 + $l5) & 0xFFFFFFFF;
$t63 = ($l7 >= $l10);
if ($t63) { break 3; }
$l17 = $l10;
F259::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l8, $l17);
if (($addr = $l2 + 1696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t64;
do {
do {
if (($addr = $l2 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
$t66 = $t65;
if ($t66) { break 1; }
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t67;
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = ($t68 === $l17);
if ($t69) { break 2; }
do {
$t70 = ($l8 === 0);
if ($t70) { break 1; }
F85::run($l5);
} while (false);
$l5 = 1056621;
$l7 = 0;
$l9 = 37;
$l8 = 0;
if (($addr = $l2 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t72 = ($t71 === 0);
if ($t72) { break 15; }
$t73 = __loadI6432U($l2 + 1936);
F85::run($t73);
break 15;
} while (false);
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t74;
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t75;
if (($addr = $l2 + 1700) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t76;
if (($addr = $l2 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t78 = ($t77 === 0);
if ($t78) { break 14; }
$t79 = __loadI6432U($l2 + 1936);
F85::run($t79);
break 14;
} while (false);
F212::run(($l2 + 1936) & 0xFFFFFFFF, $l5, $l17);
$t80 = ($l8 === 0);
if ($t80) { break 4; }
F85::run($l5);
break 4;
} while (false);
if (($addr = $l2 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t81;
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t82;
if (($addr = $l2 + 1940) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t83;
if (($addr = $l2 + 1936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t84;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t86 = ($t85 === 0);
if ($t86) { break 1; }
F85::run($l3);
} while (false);
__storeI64($l1 + 16, $l9);
__storeI64($l1 + 8, $l4);
__storeI32($l1 + 4, $l5);
__storeI32($l1, $l6);
break 13;
} while (false);
F48::run(100968852, 493);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F212::run(($l2 + 1936) & 0xFFFFFFFF, $l5, $l8);
} while (false);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l2 + 1944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t87 = \ord($__bloodpdfEngineM[$addr]);
$t88 = (($t87 & 3) === 0);
if ($t88) { continue 2; }
F99::run(($l2 + 1936) & 0xFFFFFFFF, 0);
continue 1;
}
break;
}
} while (false);
$t89 = F255::run($l3, $l4, (\is_int($v64 = $l9 + 44) ? $v64 : __add64($l9, 44)));
$l7 = $t89;
$t90 = F255::run($l3, $l4, (\is_int($v64 = $l9 + 56) ? $v64 : __add64($l9, 56)));
$l5 = $t90;
$t91 = F255::run($l3, $l4, (\is_int($v64 = $l9 + 60) ? $v64 : __add64($l9, 60)));
$l10 = $t91;
F257::run(($l2 + 1936) & 0xFFFFFFFF, $l7);
F257::run(($l2 + 1936) & 0xFFFFFFFF, $l10);
F257::run(($l2 + 1936) & 0xFFFFFFFF, ($l19 & 0xFFFFFFFF));
F257::run(($l2 + 1936) & 0xFFFFFFFF, $l5);
do {
$l8 = __add64($l19, (((\is_int($v64 = $l5 + 3) ? $v64 : __add64($l5, 3))) & 8589934588));
$t92 = (($l8 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t92) { break 1; }
$l9 = (\is_int($v64 = $l9 + 20) ? $v64 : __add64($l9, 20));
$l19 = $l8;
continue 2;
} while (false);
break;
}
F45::run(100968852, 454);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(100968852, 382);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(100968852, 378);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(100968852, 371);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t94 = ($t93 === 0);
if ($t94) { break 1; }
F85::run($l3);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 65);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1089012);
$l5 = 1;
break 6;
} while (false);
$l5 = 1089187;
$l9 = 43;
} while (false);
__storeI64($l0 + 24, $l8);
__storeI64($l0 + 16, $l9);
__storeI32($l0 + 12, $l7);
__storeI32($l0 + 8, $l5);
$l5 = 1;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t96 = ($t95 === 0);
if ($t96) { break 4; }
F85::run($l3);
break 4;
} while (false);
$t97 = ((11 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t97) { break 2; }
$l3 = $l6;
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t99 = ($t98 === 0);
if ($t99) { break 1; }
F85::run($l3);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 18);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1050682);
$l5 = 1;
break 2;
} while (false);
do {
$t100 = F255::run($l6, $l4, 0);
$l3 = $t100;
$t101 = ($l3 === 65536);
if ($t101) { break 1; }
$t102 = ($l3 === 1953658213);
if ($t102) { break 1; }
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t104 = ($t103 === 0);
if ($t104) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 49);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1089137);
$l5 = 1;
break 2;
} while (false);
do {
$t105 = F256::run($l6, $l4, 4);
$l3 = $t105;
$l8 = $l3 & 65535;
$l17 = $l8 << (4 & 63);
$t106 = !__ltu64($l4, ($l17 | 12));
if ($t106) { break 1; }
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = ($t107 === 0);
if ($t108) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 29);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1049881);
$l5 = 1;
break 2;
} while (false);
$l7 = (int)(($l4 === 0));
$l9 = 0;
$l5 = 0;
$l14 = 0;
do {
$t109 = (($l3 & 65535) === 0);
if ($t109) { break 1; }
F78::run(($l2 + 264) & 0xFFFFFFFF, 0, 0, 0, 16, $l8, 0, 2977779443);
if (($addr = $l2 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t110;
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t111;
} while (false);
$l15 = ($l0 + 8) & 0xFFFFFFFF;
$l23 = ($l2 + 496) & 0xFFFFFFFF;
$l24 = ($l2 + 472) & 0xFFFFFFFF;
$l25 = ($l2 + 448) & 0xFFFFFFFF;
$l26 = ($l2 + 616) & 0xFFFFFFFF;
$l27 = ($l2 + 1064) & 0xFFFFFFFF;
$l21 = ($l2 + 688) & 0xFFFFFFFF;
$l3 = ($l7) ? 1298688 : $l6;
__storeI64($l2 + 1656, $l14);
__storeI64($l2 + 1648, 0);
__storeI32($l2 + 1644, 0);
__storeI32($l2 + 1640, $l5);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t112 = ($l17 === $l9);
if ($t112) { break 2; }
$t113 = F255::run($l3, $l4, (\is_int($v64 = $l9 + 12) ? $v64 : __add64($l9, 12)));
$l10 = $t113;
$l8 = (\is_int($v64 = $l9 + 16) ? $v64 : __add64($l9, 16));
$t114 = F255::run($l3, $l4, $l8);
$l11 = $t114;
$t115 = F255::run($l3, $l4, (\is_int($v64 = $l9 + 20) ? $v64 : __add64($l9, 20)));
$l7 = $t115;
do {
$t116 = F255::run($l3, $l4, (\is_int($v64 = $l9 + 24) ? $v64 : __add64($l9, 24)));
$l16 = $t116;
$t117 = !__ltu64($l4, ((\is_int($v64 = $l16 + $l7) ? $v64 : __add64($l16, $l7))));
if ($t117) { break 1; }
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t119 = ($t118 === 0);
if ($t119) { break 1; }
$t120 = __loadI6432U($l2 + 1640);
F85::run($t120);
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t122 = ($t121 === 0);
if ($t122) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 41);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1057211);
$l5 = 1;
break 4;
} while (false);
$t123 = F74::run(($l2 + 1640) & 0xFFFFFFFF, 16, 2977779443);
$l5 = $t123;
__storeI32($l5 + 12, $l16);
__storeI32($l5 + 8, $l7);
__storeI32($l5 + 4, $l11);
__storeI32($l5, $l10);
$l9 = $l8;
continue 1;
}
} while (false);
if (($addr = $l2 + 1640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t124;
if (($addr = $l2 + 1648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t125;
$l5 = (($l9 === 0)) ? 1298688 : $l10;
F260::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1751474532);
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l2 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t126 = \ord($__bloodpdfEngineM[$addr]);
$t127 = $t126;
if ($t127) { break 1; }
if (($addr = $l2 + 1708) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t128;
$t129 = __loadI6432U($l2 + 1704);
$l8 = $t129;
F260::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1751672161);
if (($addr = $l2 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t130 = \ord($__bloodpdfEngineM[$addr]);
$t131 = $t130;
if ($t131) { break 2; }
if (($addr = $l2 + 1708) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t132;
$t133 = __loadI6432U($l2 + 1704);
$l17 = $t133;
F260::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1835104368);
if (($addr = $l2 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t134 = \ord($__bloodpdfEngineM[$addr]);
$t135 = $t134;
if ($t135) { break 3; }
if (($addr = $l2 + 1708) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t136;
$t137 = __loadI6432U($l2 + 1704);
$l14 = $t137;
F260::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1752003704);
if (($addr = $l2 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t138 = \ord($__bloodpdfEngineM[$addr]);
$t139 = $t138;
if ($t139) { break 4; }
if (($addr = $l2 + 1708) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t140;
if (($addr = $l2 + 1704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = $t141;
F260::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1668112752);
if (($addr = $l2 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t142 = \ord($__bloodpdfEngineM[$addr]);
$t143 = $t142;
if ($t143) { break 5; }
if (($addr = $l2 + 1708) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t144;
$t145 = __loadI6432U($l2 + 1704);
$l13 = $t145;
F260::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1819239265);
if (($addr = $l2 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t146 = \ord($__bloodpdfEngineM[$addr]);
$t147 = $t146;
if ($t147) { break 6; }
if (($addr = $l2 + 1708) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t148;
if (($addr = $l2 + 1704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t149;
F260::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1735162214);
if (($addr = $l2 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t150 = \ord($__bloodpdfEngineM[$addr]);
$t151 = $t150;
if ($t151) { break 7; }
$t152 = ($l7 < 54);
if ($t152) { break 8; }
$t153 = __ltu64($l4, ((\is_int($v64 = $l8 + 54) ? $v64 : __add64($l8, 54))));
if ($t153) { break 8; }
if (($addr = $l2 + 1708) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t154;
if (($addr = $l2 + 1704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t155;
$t156 = F256::run($l6, $l4, (\is_int($v64 = $l8 + 18) ? $v64 : __add64($l8, 18)));
$l35 = $t156;
$t157 = $l35 & 65535;
if ($t157) { break 9; }
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t159 = ($t158 === 0);
if ($t159) { break 1; }
F85::run($l10);
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t161 = ($t160 === 0);
if ($t161) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1088528);
$l5 = 1;
break 10;
} while (false);
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t162);
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t163);
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t164);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t166 = ($t165 === 0);
if ($t166) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t168 = ($t167 === 0);
if ($t168) { break 9; }
F85::run($l6);
break 9;
} while (false);
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t169);
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t170);
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t171);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = ($t172 === 0);
if ($t173) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t175 = ($t174 === 0);
if ($t175) { break 8; }
F85::run($l6);
break 8;
} while (false);
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t176);
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t177);
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t178);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t180 = ($t179 === 0);
if ($t180) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t182 = ($t181 === 0);
if ($t182) { break 7; }
F85::run($l6);
break 7;
} while (false);
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t183);
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t184);
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t185);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t187 = ($t186 === 0);
if ($t187) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t189 = ($t188 === 0);
if ($t189) { break 6; }
F85::run($l6);
break 6;
} while (false);
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t190);
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t191);
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t192);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t194 = ($t193 === 0);
if ($t194) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t196 = ($t195 === 0);
if ($t196) { break 5; }
F85::run($l6);
break 5;
} while (false);
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t197);
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t198);
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t199);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t201 = ($t200 === 0);
if ($t201) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t203 = ($t202 === 0);
if ($t203) { break 4; }
F85::run($l6);
break 4;
} while (false);
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t204);
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t205);
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t206);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t208 = ($t207 === 0);
if ($t208) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t210 = ($t209 === 0);
if ($t210) { break 3; }
F85::run($l6);
break 3;
} while (false);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t212 = ($t211 === 0);
if ($t212) { break 1; }
F85::run($l10);
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t214 = ($t213 === 0);
if ($t214) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1058651);
$l5 = 1;
break 2;
} while (false);
$t215 = F261::run($l6, $l4, (\is_int($v64 = $l8 + 36) ? $v64 : __add64($l8, 36)));
$l36 = $t215;
$t216 = F261::run($l6, $l4, (\is_int($v64 = $l8 + 38) ? $v64 : __add64($l8, 38)));
$l37 = $t216;
$t217 = F261::run($l6, $l4, (\is_int($v64 = $l8 + 40) ? $v64 : __add64($l8, 40)));
$l38 = $t217;
$t218 = F261::run($l6, $l4, (\is_int($v64 = $l8 + 42) ? $v64 : __add64($l8, 42)));
$l39 = $t218;
$t219 = F256::run($l6, $l4, (\is_int($v64 = $l8 + 44) ? $v64 : __add64($l8, 44)));
$l7 = $t219;
do {
$t220 = F261::run($l6, $l4, (\is_int($v64 = $l8 + 50) ? $v64 : __add64($l8, 50)));
$l40 = $t220;
$t221 = (($l40 & 65535) < 2);
if ($t221) { break 1; }
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t223 = ($t222 === 0);
if ($t223) { break 1; }
F85::run($l10);
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t225 = ($t224 === 0);
if ($t225) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 28);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1052143);
$l5 = 1;
break 2;
} while (false);
do {
do {
do {
$t226 = ($l11 < 36);
if ($t226) { break 1; }
$t227 = __ltu64($l4, ((\is_int($v64 = $l17 + 36) ? $v64 : __add64($l17, 36))));
if ($t227) { break 1; }
$t228 = F261::run($l6, $l4, (\is_int($v64 = $l17 + 4) ? $v64 : __add64($l17, 4)));
$l41 = $t228;
$t229 = F261::run($l6, $l4, (\is_int($v64 = $l17 + 6) ? $v64 : __add64($l17, 6)));
$l42 = $t229;
$t230 = F261::run($l6, $l4, (\is_int($v64 = $l17 + 8) ? $v64 : __add64($l17, 8)));
$l43 = $t230;
$t231 = F256::run($l6, $l4, (\is_int($v64 = $l17 + 34) ? $v64 : __add64($l17, 34)));
$l44 = $t231;
$t232 = ($l16 < 6);
if ($t232) { break 2; }
$t233 = __ltu64($l4, ((\is_int($v64 = $l14 + 6) ? $v64 : __add64($l14, 6))));
if ($t233) { break 2; }
$t234 = F256::run($l6, $l4, (\is_int($v64 = $l14 + 4) ? $v64 : __add64($l14, 4)));
$l45 = $t234;
$t235 = $l45 & 65535;
if ($t235) { break 3; }
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t237 = ($t236 === 0);
if ($t237) { break 1; }
F85::run($l10);
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t239 = ($t238 === 0);
if ($t239) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 16);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1052895);
$l5 = 1;
break 4;
} while (false);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t241 = ($t240 === 0);
if ($t241) { break 1; }
F85::run($l10);
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t243 = ($t242 === 0);
if ($t243) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1058678);
$l5 = 1;
break 3;
} while (false);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t245 = ($t244 === 0);
if ($t245) { break 1; }
F85::run($l10);
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t247 = ($t246 === 0);
if ($t247) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1058624);
$l5 = 1;
break 2;
} while (false);
F262::run(($l2 + 1620) & 0xFFFFFFFF, $l5, $l9, 1330851634);
$l11 = $l7 & 1;
$l46 = ($l11) ? 130 : 80;
$l47 = ($l11) ? 700 : 400;
$l48 = $l7 & 2;
$l7 = __s16_32($l41 & 65535);
$l49 = __divs32($l7, 2);
$l50 = __divs32(((($l7 * 7) & 0xFFFFFFFF)), 10);
do {
if (($addr = $l2 + 1620) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t248 = \ord($__bloodpdfEngineM[$addr]);
$t249 = ($t248 !== 1);
if ($t249) { break 1; }
if (($addr = $l2 + 1636) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t250;
$t251 = ($l7 < 78);
if ($t251) { break 1; }
$t252 = __loadI6432U($l2 + 1632);
$l8 = $t252;
$t253 = __ltu64($l4, ((\is_int($v64 = $l8 + $l7) ? $v64 : __add64($l8, $l7))));
if ($t253) { break 1; }
$t254 = F256::run($l6, $l4, $l8);
$l51 = $t254;
$t255 = F256::run($l6, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : __add64($l8, 4)));
$l11 = $t255;
$l11 = ((((($l11 + 4294967196) & 0xFFFFFFFF) & 65535) < 901)) ? $l11 : $l47;
$l16 = $l11 & 65535;
$t256 = F256::run($l6, $l4, (\is_int($v64 = $l8 + 62) ? $v64 : __add64($l8, 62)));
$l52 = $t256;
$l47 = (($l52 & 32) >> (5 & 31)) ? ((($l16 < 600)) ? 700 : $l11) : $l11;
$l46 = (($l16 > 599)) ? 135 : $l46;
$l48 = ($l52 & 1) | $l48;
$t257 = ($l7 < 90);
if ($t257) { break 1; }
$t258 = (($l51 & 65535) < 2);
if ($t258) { break 1; }
$t259 = F261::run($l6, $l4, (\is_int($v64 = $l8 + 86) ? $v64 : __add64($l8, 86)));
$l7 = $t259;
$l49 = ((__s32((__s16_32($l7 & 65535))) > __s32(0))) ? $l7 : $l49;
$t260 = F261::run($l6, $l4, (\is_int($v64 = $l8 + 88) ? $v64 : __add64($l8, 88)));
$l7 = $t260;
$l50 = ((__s32((__s16_32($l7 & 65535))) > __s32(0))) ? $l7 : $l50;
} while (false);
F262::run(($l2 + 1600) & 0xFFFFFFFF, $l5, $l9, 1886352244);
$l7 = $l35 & 65535;
$l53 = __divu(((($l7 * 6) & 0xFFFFFFFF)), 100);
$l54 = (0 - (__divu($l7, 10))) & 0xFFFFFFFF;
$l55 = 0.0;
$l56 = 32;
do {
if (($addr = $l2 + 1600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t261 = \ord($__bloodpdfEngineM[$addr]);
$t262 = ($t261 !== 1);
if ($t262) { break 1; }
if (($addr = $l2 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t264 = ($t263 < 16);
if ($t264) { break 1; }
$t265 = __loadI6432U($l2 + 1612);
$l8 = $t265;
$t266 = __ltu64($l4, ((\is_int($v64 = $l8 + 16) ? $v64 : __add64($l8, 16))));
if ($t266) { break 1; }
$t267 = F255::run($l6, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : __add64($l8, 4)));
$l7 = $t267;
$t268 = F261::run($l6, $l4, (\is_int($v64 = $l8 + 8) ? $v64 : __add64($l8, 8)));
$l11 = $t268;
$l54 = ($l11 & 65535) ? $l11 : $l54;
$t269 = F261::run($l6, $l4, (\is_int($v64 = $l8 + 10) ? $v64 : __add64($l8, 10)));
$l11 = $t269;
$l53 = ((__s32((__s16_32($l11 & 65535))) > __s32(0))) ? $l11 : $l53;
$t270 = F255::run($l6, $l4, (\is_int($v64 = $l8 + 12) ? $v64 : __add64($l8, 12)));
$l56 = ($t270) ? 33 : 32;
$l55 = ((float)($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7)) * (1.52587890625E-5);
} while (false);
__storeI64($l2 + 1580, 0);
__storeI32($l2 + 1576, 1097352);
__storeI64($l2 + 1588, 0);
__storeI32($l2 + 1596, 0);
__storeI64($l2 + 1556, 0);
__storeI32($l2 + 1552, 1097352);
__storeI64($l2 + 1564, 0);
__storeI32($l2 + 1572, 0);
F262::run(($l2 + 1532) & 0xFFFFFFFF, $l5, $l9, 1851878757);
do {
if (($addr = $l2 + 1532) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t271 = \ord($__bloodpdfEngineM[$addr]);
$t272 = ($t271 !== 1);
if ($t272) { break 1; }
$l57 = (($l2 + 1552) & 0xFFFFFFFF) | 4;
$l58 = (($l2 + 1576) & 0xFFFFFFFF) | 4;
do {
do {
$t273 = __loadI6432U($l2 + 1548);
$l17 = $t273;
$t274 = (($l17 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN));
if ($t274) { break 1; }
if (($addr = $l2 + 1544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t275;
$l8 = $l11;
$l22 = (\is_int($v64 = $l17 + $l8) ? $v64 : __add64($l17, $l8));
$t276 = (($l4 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t276) { break 1; }
$t277 = F256::run($l6, $l4, (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2)));
$l16 = $t277;
$t278 = F256::run($l6, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : __add64($l8, 4)));
$l7 = $t278;
__storeI64($l2 + 1692, 0);
__storeI32($l2 + 1688, 1097352);
__storeI64($l2 + 1700, 0);
__storeI32($l2 + 1708, 0);
__storeI64($l2 + 1940, 0);
__storeI32($l2 + 1936, 1097352);
__storeI64($l2 + 1948, 0);
__storeI32($l2 + 1956, 0);
$l19 = (\is_int($v64 = $l8 + 6) ? $v64 : __add64($l8, 6));
$l12 = $l16 & 65535;
$l59 = ($l6 + (($l11 + ($l7 & 65535)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l20 = __add64(($l7 & 65535), $l8);
$l60 = (($l2 + 1888) & 0xFFFFFFFF) | 4;
$l61 = (($l2 + 1936) & 0xFFFFFFFF) | 4;
$l62 = (($l2 + 1688) & 0xFFFFFFFF) | 4;
$l17 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t279 = ($l17 === $l12);
if ($t279) { break 2; }
$l8 = __add64($l19, ((\is_int($v64 = $l17 * 12) ? $v64 : __mul64($l17, 12))));
$t280 = __ltu64($l22, ((\is_int($v64 = $l8 + 12) ? $v64 : __add64($l8, 12))));
if ($t280) { break 2; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
$t281 = F256::run($l6, $l4, $l8);
$l16 = $t281;
$t282 = F256::run($l6, $l4, (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2)));
$l52 = $t282;
$t283 = F256::run($l6, $l4, (\is_int($v64 = $l8 + 6) ? $v64 : __add64($l8, 6)));
$l11 = $t283;
$t284 = F256::run($l6, $l4, (\is_int($v64 = $l8 + 8) ? $v64 : __add64($l8, 8)));
$l7 = $t284;
$t285 = F256::run($l6, $l4, (\is_int($v64 = $l8 + 10) ? $v64 : __add64($l8, 10)));
$l51 = $t285;
$l14 = __add64($l20, ($l51 & 65535));
$l8 = $l7 & 65535;
$t286 = __ltu64($l4, ((\is_int($v64 = $l14 + $l8) ? $v64 : __add64($l14, $l8))));
if ($t286) { continue 1; }
do {
$l63 = $l11 & 65535;
$l64 = (int)(($l63 === 6));
$t287 = $l64;
if ($t287) { break 1; }
$t288 = ($l63 !== 1);
if ($t288) { continue 2; }
} while (false);
do {
do {
do {
do {
do {
$l7 = $l16 & 65535;
$l16 = (int)(($l7 === 3));
$t289 = $l16;
if ($t289) { break 1; }
$t290 = $l7;
if ($t290) { break 2; }
F263::run(($l2 + 216) & 0xFFFFFFFF, $l6, $l4, $l14, $l8);
__storeI32($l2 + 1892, 0);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t291;
__storeI64($l2 + 1904, $l8);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t292;
__storeI64($l2 + 1896, $l14);
if (($addr = $l2 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 1888, $t293);
break 5;
} while (false);
do {
$l7 = $l52 & 65535;
$t294 = ($l7 === 10);
if ($t294) { break 1; }
$t295 = ($l7 !== 1);
if ($t295) { break 3; }
} while (false);
F263::run(($l2 + 192) & 0xFFFFFFFF, $l6, $l4, $l14, $l8);
__storeI32($l2 + 1892, 0);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t296;
__storeI64($l2 + 1904, $l8);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t297;
__storeI64($l2 + 1896, $l14);
if (($addr = $l2 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 1888, $t298);
break 4;
} while (false);
$t299 = ($l7 !== 1);
if ($t299) { break 1; }
$t300 = (($l52 & 65535) === 0);
if ($t300) { break 2; }
} while (false);
__storeI64($l60, 0);
__storeI64($l60 + 8, 0);
__storeI32($l60 + 16, 0);
__storeI32($l2 + 1888, 1097352);
continue 3;
} while (false);
F97::run(($l2 + 1664) & 0xFFFFFFFF, $l8);
$l7 = ($l59 + ($l51 & 65535)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t301 = ($l8 === 0);
if ($t301) { break 2; }
do {
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t302 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t302;
$t303 = (((($l11 + 4294967264) & 0xFFFFFFFF) & 255) > 94);
if ($t303) { break 1; }
F99::run(($l2 + 1664) & 0xFFFFFFFF, $l11);
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F264::run(($l2 + 240) & 0xFFFFFFFF, ($l2 + 1664) & 0xFFFFFFFF);
__storeI32($l2 + 1892, 0);
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t304;
__storeI64($l2 + 1904, $l8);
if (($addr = $l2 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t305;
__storeI64($l2 + 1896, $l14);
if (($addr = $l2 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 1888, $t306);
} while (false);
do {
do {
do {
do {
$t307 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l14) === 0);
if ($t307) { break 1; }
$t308 = ($l63 === 1);
if ($t308) { break 2; }
$t309 = ($l64 === 0);
if ($t309) { break 3; }
if (($addr = $l2 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t310;
do {
$t311 = $l16;
if ($t311) { break 1; }
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t313 = (((int)((((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $t312) === 0))) === 0);
if ($t313) { break 5; }
} while (false);
do {
$t314 = ($l14 < 1);
if ($t314) { break 1; }
F64::run(($l2 + 1936) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1952, $t315);
if (($addr = $l2 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1944, $t316);
if (($addr = $l2 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1936, $t317);
continue 5;
} while (false);
$t318 = ($l8 < 1);
if ($t318) { continue 4; }
F64::run(($l2 + 1888) & 0xFFFFFFFF);
continue 4;
} while (false);
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t319;
do {
$t320 = $l16;
if ($t320) { break 1; }
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t322 = (((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $t321) !== 0);
if ($t322) { break 2; }
} while (false);
do {
$t323 = ($l14 < 1);
if ($t323) { break 1; }
F64::run(($l2 + 1688) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1704, $t324);
if (($addr = $l2 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1696, $t325);
if (($addr = $l2 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1688, $t326);
continue 3;
} while (false);
$t327 = ($l8 < 1);
if ($t327) { continue 2; }
F64::run(($l2 + 1888) & 0xFFFFFFFF);
continue 2;
} while (false);
$t328 = ($l8 < 1);
if ($t328) { continue 1; }
F64::run(($l2 + 1888) & 0xFFFFFFFF);
continue 1;
}
} while (false);
if (($addr = $l62) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1512, $t329);
if (($addr = $l62 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1520, $t330);
if (($addr = $l62 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 1528, $t331);
if (($addr = $l61) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1488, $t332);
if (($addr = $l61 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1496, $t333);
if (($addr = $l61 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 1504, $t334);
if (($addr = $l2 + 1936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t335;
if (($addr = $l2 + 1688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t336;
break 2;
} while (false);
__storeI32($l2 + 1528, 0);
__storeI64($l2 + 1520, 0);
__storeI64($l2 + 1512, 0);
__storeI64($l2 + 1488, 0);
__storeI64($l2 + 1496, 0);
__storeI32($l2 + 1504, 0);
$l7 = 1097352;
$l11 = 1097352;
} while (false);
if (($addr = $l2 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l58, $t337);
if (($addr = $l2 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l58 + 8, $t338);
if (($addr = $l2 + 1528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l58 + 16, $t339);
if (($addr = $l2 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l57, $t340);
if (($addr = $l2 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l57 + 8, $t341);
if (($addr = $l2 + 1504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l57 + 16, $t342);
__storeI32($l2 + 1576, $l11);
__storeI64($l2 + 1512, 0);
__storeI64($l2 + 1520, 0);
__storeI32($l2 + 1528, 0);
__storeI32($l2 + 1552, $l7);
__storeI64($l2 + 1488, 0);
__storeI32($l2 + 1504, 0);
__storeI64($l2 + 1496, 0);
} while (false);
do {
$l65 = $l45 & 65535;
$l8 = ((\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1))) << ((($l40 & 65535) ? 2 : 1) & 63);
$t343 = (($l31 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t343) { break 1; }
$l22 = $l32;
$t344 = __ltu64($l4, ((\is_int($v64 = $l8 + $l22) ? $v64 : __add64($l8, $l22))));
if ($t344) { break 1; }
$l66 = $l44 & 65535;
$l67 = $l29;
$l12 = __add64(($l65 << (1 & 63)), 2);
$l7 = 0;
$l8 = 0;
$l52 = $l40 & 65535;
$l17 = $l22;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l7;
$t345 = ($l12 === $l8);
if ($t345) { break 2; }
do {
do {
$t346 = $l52;
if ($t346) { break 1; }
$t347 = F256::run($l3, $l4, (\is_int($v64 = $l22 + $l8) ? $v64 : __add64($l22, $l8)));
$l7 = (($t347 & 65535) << (1 & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$t348 = F255::run($l3, $l4, $l17);
$l7 = $t348;
} while (false);
do {
$t349 = ($l7 > $l33);
if ($t349) { break 1; }
$l17 = (\is_int($v64 = $l17 + 4) ? $v64 : __add64($l17, 4));
$l11 = (int)(($l8 === 0));
$l14 = (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2));
$l8 = $l14;
$t350 = $l11;
if ($t350) { continue 2; }
$l8 = $l14;
$t351 = ($l7 >= $l16);
if ($t351) { continue 2; }
} while (false);
break;
}
do {
if (($addr = $l2 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t353 = ($t352 < 1);
if ($t353) { break 1; }
F64::run(($l2 + 1552) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t355 = ($t354 < 1);
if ($t355) { break 1; }
F64::run(($l2 + 1576) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t357 = ($t356 === 0);
if ($t357) { break 1; }
F85::run($l10);
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t359 = ($t358 === 0);
if ($t359) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 48);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1051901);
$l5 = 1;
break 3;
} while (false);
__storeI64($l2 + 1480, 0);
__storeI64($l2 + 1472, 0);
__storeI64($l2 + 1464, 0);
__storeI64($l2 + 1440, 0);
__storeI64($l2 + 1448, 0);
__storeI64($l2 + 1456, 0);
__storeI64($l2 + 1416, 0);
__storeI64($l2 + 1424, 0);
__storeI64($l2 + 1432, 0);
do {
do {
do {
do {
do {
do {
$t360 = ($l30 < 4);
if ($t360) { break 1; }
$t361 = (($l4 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t361) { break 1; }
$l22 = $l30;
$t362 = __ltu64(((\is_int($v64 = $l4 - $l13) ? $v64 : __sub64($l4, $l13))), $l22);
if ($t362) { break 1; }
$l68 = (\is_int($v64 = $l13 + 6) ? $v64 : __add64($l13, 6));
$l20 = (\is_int($v64 = $l22 + $l13) ? $v64 : __add64($l22, $l13));
$t363 = F256::run($l3, $l4, (\is_int($v64 = $l13 + 2) ? $v64 : __add64($l13, 2)));
$l18 = $t363 & 65535;
$l16 = 0;
$l69 = 0;
$l17 = 0;
$l6 = 0;
$l70 = 0;
$l71 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __add64($l68, ($l17 << (3 & 63)));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t364 = ($l18 === $l17);
if ($t364) { break 2; }
$t365 = __ltu64($l20, ((\is_int($v64 = $l8 + 6) ? $v64 : __add64($l8, 6))));
if ($t365) { break 2; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
$t366 = F256::run($l3, $l4, (\is_int($v64 = $l8 + -2) ? $v64 : __add64($l8, -2)));
$l10 = $t366;
$t367 = F256::run($l3, $l4, $l8);
$l11 = $t367;
$t368 = F255::run($l3, $l4, (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2)));
$l7 = $t368;
$l19 = $l7;
$l14 = (\is_int($v64 = $l22 - $l19) ? $v64 : __sub64($l22, $l19));
$l12 = (\is_int($v64 = $l8 + 8) ? $v64 : __add64($l8, 8));
$l8 = $l12;
$t369 = ($l7 > $l30);
if ($t369) { continue 1; }
$l8 = $l12;
$t370 = (($l14 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t370) { continue 1; }
break;
}
do {
do {
$l8 = (\is_int($v64 = $l19 + $l13) ? $v64 : __add64($l19, $l13));
$t371 = F256::run($l3, $l4, $l8);
$l7 = $t371 & 65535;
$t372 = ($l7 === 4);
if ($t372) { break 1; }
$t373 = ($l7 !== 12);
if ($t373) { break 2; }
$l7 = $l11 & 65535;
$l10 = $l10 & 65535;
$l11 = ($l10) ? 1 : ((($l7 === 4)) ? 2 : 1);
$l7 = (($l10 === 3)) ? ((($l7 === 10)) ? 3 : $l11) : $l11;
$t374 = $l7;
$l7 = (int)(($l7 > $l16));
$l16 = ($l7) ? $t374 : $l16;
$l69 = ($l7) ? $l8 : $l69;
continue 4;
} while (false);
$l7 = $l11 & 65535;
$l10 = $l10 & 65535;
$l11 = ($l10) ? 1 : ((($l7 === 3)) ? 2 : 1);
$l7 = (($l10 === 3)) ? ((($l7 === 1)) ? 3 : $l11) : $l11;
$t375 = $l7;
$l7 = (int)(($l7 > $l6));
$l6 = ($l7) ? $t375 : $l6;
$l71 = ($l7) ? $l8 : $l71;
continue 3;
} while (false);
$l70 = ($l7) ? $l70 : ((($l70 === 0)) ? $l8 : $l70);
continue 2;
} while (false);
break;
}
do {
$t376 = ($l69 === 0);
if ($t376) { break 1; }
$l8 = (\is_int($v64 = $l69 + 16) ? $v64 : __add64($l69, 16));
$t377 = (($l20 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t377) { break 1; }
$t378 = F255::run($l3, $l4, (\is_int($v64 = $l69 + 4) ? $v64 : __add64($l69, 4)));
$l7 = $t378;
$t379 = F255::run($l3, $l4, (\is_int($v64 = $l69 + 12) ? $v64 : __add64($l69, 12)));
$l10 = $t379;
$l17 = $l7;
$l13 = (($l7 < 16)) ? $l20 : ((__ltu64(((\is_int($v64 = $l20 - $l69) ? $v64 : __sub64($l20, $l69))), $l17)) ? $l20 : ((\is_int($v64 = $l69 + $l17) ? $v64 : __add64($l69, $l17))));
$l8 = (\is_int($v64 = $l13 - $l8) ? $v64 : __sub64($l13, $l8));
$t380 = (($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t380) { break 4; }
$l8 = __divu64($l8, 12);
$l17 = $l10;
$l12 = ((($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN))) ? $l8 : $l17;
$l22 = (\is_int($v64 = $l69 + 16) ? $v64 : __add64($l69, 16));
$l16 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __add64($l22, ((\is_int($v64 = $l17 * 12) ? $v64 : __mul64($l17, 12))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t381 = ($l12 === $l17);
if ($t381) { break 3; }
$l14 = (\is_int($v64 = $l8 + 12) ? $v64 : __add64($l8, 12));
$t382 = (($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t382) { break 3; }
$t383 = F255::run($l3, $l4, $l8);
$l10 = $t383;
$t384 = F255::run($l3, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : __add64($l8, 4)));
$l7 = $t384;
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
$t385 = F255::run($l3, $l4, (\is_int($v64 = $l8 + 8) ? $v64 : __add64($l8, 8)));
$l11 = $t385;
$l8 = $l14;
$t386 = ($l10 > $l7);
if ($t386) { continue 1; }
break;
}
do {
if (($addr = $l2 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t387 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t388 = ($t387 === 0);
if ($t388) { break 1; }
$t389 = ($l10 <= $l16);
if ($t389) { break 3; }
} while (false);
$t390 = F74::run(($l2 + 1440) & 0xFFFFFFFF, 12, 2144288249);
$l16 = $t390;
__storeI32($l16 + 8, $l11);
__storeI32($l16 + 4, $l7);
__storeI32($l16, $l10);
$l16 = $l7;
continue 1;
}
} while (false);
$l59 = 0;
do {
$t391 = ($l71 === 0);
if ($t391) { break 1; }
$l13 = (\is_int($v64 = $l71 + 14) ? $v64 : __add64($l71, 14));
$t392 = (($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t392) { break 1; }
$t393 = F256::run($l3, $l4, (\is_int($v64 = $l71 + 2) ? $v64 : __add64($l71, 2)));
$l7 = $t393;
$t394 = F256::run($l3, $l4, (\is_int($v64 = $l71 + 6) ? $v64 : __add64($l71, 6)));
$l10 = $t394;
$t395 = (($l10 & 65535) < 2);
if ($t395) { break 1; }
$l8 = $l10;
$t396 = (($l8 & 1) & 0xFFFFFFFF);
if ($t396) { break 1; }
$l17 = $l7 & 65535;
$l68 = ((($l7 & 65535) < 14)) ? $l20 : ((__ltu64(((\is_int($v64 = $l20 - $l71) ? $v64 : __sub64($l20, $l71))), $l17)) ? $l20 : ((\is_int($v64 = $l71 + $l17) ? $v64 : __add64($l71, $l17))));
$l17 = (\is_int($v64 = $l68 - $l71) ? $v64 : __sub64($l68, $l71));
$t397 = (($l68 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t397) { break 5; }
$l8 = $l8 & 65535;
$t398 = __ltu64($l17, (__add64(($l8 << (2 & 63)), 16)));
if ($t398) { break 1; }
$l12 = (($l8 >> 1) & 9223372036854775807);
$l22 = __add64(((\is_int($v64 = $l71 + $l8) ? $v64 : __add64($l71, $l8))), 16);
$l19 = (\is_int($v64 = $l22 + $l8) ? $v64 : __add64($l22, $l8));
$l18 = (\is_int($v64 = $l19 + $l8) ? $v64 : __add64($l19, $l8));
$l16 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l17 << (1 & 63);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l14;
$t399 = ($l12 === $l17);
if ($t399) { break 2; }
$t400 = F256::run($l3, $l4, (\is_int($v64 = $l13 + $l8) ? $v64 : __add64($l13, $l8)));
$l7 = $t400;
$l14 = (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2));
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
$t401 = F256::run($l3, $l4, (\is_int($v64 = $l22 + $l8) ? $v64 : __add64($l22, $l8)));
$l10 = $t401;
$l11 = $l7 & 65535;
$t402 = (($l10 & 65535) > $l11);
if ($t402) { continue 1; }
break;
}
do {
if (($addr = $l2 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t404 = ($t403 === 0);
if ($t404) { break 1; }
$t405 = ($l11 <= ($l16 & 65535));
if ($t405) { break 2; }
} while (false);
$t406 = F261::run($l3, $l4, (\is_int($v64 = $l8 + $l19) ? $v64 : __add64($l8, $l19)));
$l16 = $t406;
$l8 = (\is_int($v64 = $l18 + $l8) ? $v64 : __add64($l18, $l8));
$t407 = F256::run($l3, $l4, $l8);
$l6 = $t407;
$t408 = F74::run(($l2 + 1464) & 0xFFFFFFFF, 12, 2144288249);
$l11 = $t408;
__storeI3216($l11 + 10, $l6);
__storeI3216($l11 + 8, $l16);
__storeI3216($l11 + 6, $l7);
__storeI3216($l11 + 4, $l10);
__storeI6432($l11, $l8);
$l16 = $l7;
continue 2;
} while (false);
break;
}
$l59 = ($l68 & 0xFFFFFFFF);
} while (false);
$t409 = ($l70 === 0);
if ($t409) { break 2; }
$t410 = __ltu64($l20, ((\is_int($v64 = $l70 + 262) ? $v64 : __add64($l70, 262))));
if ($t410) { break 2; }
$l7 = ((($l3 + (($l70 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 6) & 0xFFFFFFFF;
$l8 = 256;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t411 = ($l8 === 0);
if ($t411) { break 3; }
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t412 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t412;
$t413 = F74::run(($l2 + 1416) & 0xFFFFFFFF, 1, 2144288249);
__storeI328($t413, $l10);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 24);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1058572);
do {
if (($addr = $l2 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t415 = ($t414 < 1);
if ($t415) { break 1; }
F64::run(($l2 + 1552) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t417 = ($t416 < 1);
if ($t417) { break 1; }
F64::run(($l2 + 1576) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t419 = ($t418 === 0);
if ($t419) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t421 = ($t420 === 0);
if ($t421) { break 7; }
F85::run($l6);
break 7;
} while (false);
F262::run(($l2 + 1396) & 0xFFFFFFFF, $l5, $l9, 1801810542);
if (($addr = $l2 + 1396) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t422 = \ord($__bloodpdfEngineM[$addr]);
$t423 = ($t422 === 1);
if ($t423) { break 3; }
__storeI64($l2 + 1384, 0);
__storeI64($l2 + 1376, 0);
__storeI64($l2 + 1368, 0);
break 4;
} while (false);
F45::run(1072144124, 239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1072144124, 369);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t424 = __loadI6432U($l2 + 1412);
$l8 = $t424;
$t425 = __loadI6432U($l2 + 1408);
$l17 = $t425;
__storeI64($l2 + 1704, 0);
__storeI64($l2 + 1696, 0);
__storeI64($l2 + 1688, 0);
do {
$t426 = (($l8 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t426) { break 1; }
$l20 = (\is_int($v64 = $l8 + $l17) ? $v64 : __add64($l8, $l17));
$t427 = (($l4 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t427) { break 1; }
do {
$t428 = F256::run($l3, $l4, $l17);
$t429 = (($t428 & 65535) === 0);
if ($t429) { break 1; }
__storeI64($l2 + 1384, 0);
__storeI64($l2 + 1376, 0);
__storeI64($l2 + 1368, 0);
break 3;
} while (false);
$l14 = (\is_int($v64 = $l17 + 4) ? $v64 : __add64($l17, 4));
$t430 = F256::run($l3, $l4, (\is_int($v64 = $l17 + 2) ? $v64 : __add64($l17, 2)));
$l70 = $t430 & 65535;
$l22 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t431 = ($l22 === $l70);
if ($t431) { break 2; }
$l8 = (\is_int($v64 = $l14 + 6) ? $v64 : __add64($l14, 6));
$t432 = (($l20 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t432) { break 2; }
$t433 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2)));
$l16 = $t433;
$l19 = $l16 & 65535;
do {
$t434 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 4) ? $v64 : __add64($l14, 4)));
$t435 = (($t434 & 65285) !== 1);
if ($t435) { break 1; }
$l18 = (\is_int($v64 = $l14 + 14) ? $v64 : __add64($l14, 14));
$t436 = (($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t436) { break 1; }
$l17 = __divu64(((\is_int($v64 = $l20 - $l18) ? $v64 : __sub64($l20, $l18))), 6);
$l13 = __divu64(((\is_int($v64 = $l4 - $l18) ? $v64 : __sub64($l4, $l18))), 6);
$l17 = ((($l17 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l17 : $l13;
$t437 = F256::run($l3, $l4, $l8);
$l8 = $t437 & 65535;
$l12 = ((($l17 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l17 : $l8;
$t438 = ($l12 === 0);
if ($t438) { break 1; }
$l17 = (\is_int($v64 = $l14 + 16) ? $v64 : __add64($l14, 16));
$l7 = 0;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l7;
do {
$t439 = ($l12 !== $l8);
if ($t439) { break 1; }
$l8 = $l12;
break 3;
} while (false);
$t440 = F256::run($l3, $l4, (\is_int($v64 = $l17 + -2) ? $v64 : __add64($l17, -2)));
$t441 = F256::run($l3, $l4, $l17);
$l7 = (($t440 << (16 & 31)) & 0xFFFFFFFF) | ($t441 & 65535);
$l17 = (\is_int($v64 = $l17 + 6) ? $v64 : __add64($l17, 6));
$l10 = (int)(($l8 === 0));
$l13 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l8 = $l13;
$t442 = $l10;
if ($t442) { continue 1; }
$l8 = $l13;
$t443 = ($l7 >= $l11);
if ($t443) { continue 1; }
break;
}
$l8 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
} while (false);
$t444 = F74::run(($l2 + 1688) & 0xFFFFFFFF, 8, 1551604579);
$l7 = $t444;
__storeI328($l7 + 6, (int)(!(($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))));
__storeI6416($l7 + 4, $l12);
__storeI6432($l7, $l18);
} while (false);
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
$l14 = (\is_int($v64 = $l14 + $l19) ? $v64 : __add64($l14, $l19));
$t445 = (($l16 & 65535) > 5);
if ($t445) { continue 1; }
break;
}
} while (false);
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1384, $t446);
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1376, $t447);
if (($addr = $l2 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1368, $t448);
break 2;
} while (false);
__storeI64($l2 + 1384, 0);
__storeI64($l2 + 1376, 0);
__storeI64($l2 + 1368, 0);
} while (false);
F262::run(($l2 + 1348) & 0xFFFFFFFF, $l5, $l9, 1196445523);
do {
do {
do {
do {
if (($addr = $l2 + 1348) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t449 = \ord($__bloodpdfEngineM[$addr]);
$t450 = ($t449 !== 1);
if ($t450) { break 1; }
if (($addr = $l2 + 1364) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l72 = $t451;
if (($addr = $l2 + 1360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l73 = $t452;
$l74 = 0;
__storeI64($l2 + 1936, 0);
__storeI64($l2 + 1944, 0);
__storeI64($l2 + 1952, 0);
F265::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l73, $l72);
do {
do {
if (($addr = $l2 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t453 = \ord($__bloodpdfEngineM[$addr]);
$t454 = ($t453 !== 1);
if ($t454) { break 1; }
if (($addr = $l2 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t455;
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t456;
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t457;
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t458;
__storeI64($l2 + 1832, 7235441220202623598);
F266::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l8, $l12, ($l2 + 1832) & 0xFFFFFFFF, 2);
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l69 = $t459;
$t460 = (((int)(($l69 === 0))) === 0);
if ($t460) { break 2; }
do {
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t462 = ($t461 === 0);
if ($t462) { break 1; }
$t463 = __loadI6432U($l2 + 1688);
F85::run($t463);
} while (false);
$l74 = 0;
} while (false);
__storeI64($l2 + 1336, $l74);
__storeI64($l2 + 1328, $l74);
__storeI64($l2 + 1320, $l74);
$l62 = 0;
break 4;
} while (false);
$l61 = 0;
$l75 = 0;
do {
$t464 = (($l45 & 65535) > 4096);
if ($t464) { break 1; }
$t465 = F267::run($l65, 8, 1921416453);
$l61 = ($t465 & 0xFFFFFFFF);
$l75 = $l65;
} while (false);
$l76 = (\is_int($v64 = $l68 + 2) ? $v64 : __add64($l68, 2));
$l52 = (int)((($l76 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)));
$l62 = ($l12 & 0xFFFFFFFF);
if (($addr = $l2 + 1688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t466;
$l19 = 0;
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
$l14 = $l19;
$t467 = ($l14 === $l69);
if ($t467) { break 19; }
$l19 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l6 = ($l14 & 0xFFFFFFFF);
$t468 = __loadI6416U((($l30 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t468;
$t469 = !(($l8 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN));
if ($t469) { continue 1; }
do {
$t470 = $l52;
if ($t470) { break 1; }
$l8 = __add64($l76, ($l8 << (1 & 63)));
$t471 = (($l8 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN));
if ($t471) { break 3; }
$t472 = F256::run($l3, $l4, $l8);
$l13 = __add64($l68, ($t472 & 65535));
$t473 = (($l13 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t473) { break 4; }
$l8 = (\is_int($v64 = $l13 + 6) ? $v64 : __add64($l13, 6));
$t474 = (($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t474) { break 5; }
$t475 = (($l12 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t475) { continue 2; }
$t476 = F256::run($l3, $l4, $l13);
$l7 = $t476;
$t477 = F256::run($l3, $l4, (\is_int($v64 = $l13 + 4) ? $v64 : __add64($l13, 4)));
$l17 = $t477 & 65535;
$l22 = __add64($l8, ($l17 << (1 & 63)));
$t478 = (($l22 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t478) { break 6; }
$t479 = (($l12 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t479) { continue 2; }
$l77 = 1 << ($l14 & 63);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t480 = ($l17 === 0);
if ($t480) { continue 3; }
$t481 = F256::run($l3, $l4, $l8);
$l14 = __add64($l13, ($t481 & 65535));
$t482 = (($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t482) { break 8; }
F268::run(($l2 + 1888) & 0xFFFFFFFF, $l3, $l4, $l12, 9, $l7, $l14);
do {
if (($addr = $l2 + 1888) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t484 = ($t483 !== 2);
if ($t484) { break 1; }
if (($addr = $l2 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t485;
$l22 = (\is_int($v64 = $l14 + 10) ? $v64 : __add64($l14, 10));
$t486 = (($l22 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t486) { break 10; }
$t487 = (($l12 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t487) { break 1; }
$t488 = F256::run($l3, $l4, $l14);
$l16 = $t488;
$t489 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2)));
$l18 = __add64($l14, ($t489 & 65535));
$t490 = (($l18 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t490) { break 11; }
$t491 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 4) ? $v64 : __add64($l14, 4)));
$l10 = $t491;
$t492 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 6) ? $v64 : __add64($l14, 6)));
$l11 = $t492;
$t493 = F269::run($l10);
$l20 = $t493;
$t494 = F269::run($l11);
$l70 = $t494;
$t495 = (($l10 & 4) === 0);
if ($t495) { break 1; }
do {
do {
do {
$t496 = (($l16 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t496 === 0) { break 1; } elseif ($t496 === 1) { break 2; } else { break 4; }
} while (false);
$t497 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 8) ? $v64 : __add64($l14, 8)));
$l51 = $t497;
$l78 = __add64($l22, (($l51 & 65535) << (1 & 63)));
$t498 = (($l78 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t498) { break 14; }
$t499 = (($l12 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN));
if ($t499) { break 3; }
F270::run(($l2 + 1800) & 0xFFFFFFFF, $l3, $l4, $l18, $l12, $l77, $l61, $l75);
$l78 = (\is_int($v64 = $l20 + 2) ? $v64 : __add64($l20, 2));
$t500 = (($l78 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t500) { break 15; }
$l22 = (\is_int($v64 = $l78 + $l70) ? $v64 : __add64($l78, $l70));
$t501 = (($l22 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN));
if ($t501) { break 16; }
if (($addr = $l2 + 1802) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l64 = $t502;
if (($addr = $l2 + 1800) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t503 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l57 = $t503;
$l58 = 0;
$l60 = 0;
$l63 = 0;
break 2;
} while (false);
$l78 = (\is_int($v64 = $l14 + 16) ? $v64 : __add64($l14, 16));
$t504 = (($l78 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t504) { break 16; }
$t505 = (($l12 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN));
if ($t505) { break 2; }
$t506 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 8) ? $v64 : __add64($l14, 8)));
$l79 = __add64($l14, ($t506 & 65535));
$t507 = (($l79 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t507) { break 17; }
$t508 = F256::run($l3, $l4, $l22);
$l80 = __add64($l14, ($t508 & 65535));
$t509 = (($l80 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t509) { break 18; }
$t510 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 12) ? $v64 : __add64($l14, 12)));
$l51 = $t510;
$t511 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 14) ? $v64 : __add64($l14, 14)));
$l63 = $t511;
$l22 = (\is_int($v64 = $l20 + $l70) ? $v64 : __add64($l20, $l70));
$t512 = (($l22 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t512) { break 19; }
$l20 = __mul64(($l63 & 65535), ($l51 & 65535));
$t513 = __ltu64(((\is_int($v64 = $l20 + -262145) ? $v64 : __add64($l20, -262145))), -262144);
if ($t513) { break 2; }
F20::run(($l2 + 176) & 0xFFFFFFFF, $l20, 0, $l22, 0);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t515 = (((int)(($t514 === 0))) === 0);
if ($t515) { break 20; }
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = (\is_int($v64 = $l78 + $t516) ? $v64 : __add64($l78, $t516));
$t517 = (($l20 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN));
if ($t517) { break 21; }
$t518 = (($l12 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t518) { break 2; }
F270::run(($l2 + 1776) & 0xFFFFFFFF, $l3, $l4, $l18, $l12, $l77, $l61, $l75);
$l60 = ($l80 & 0xFFFFFFFF);
$l58 = ($l79 & 0xFFFFFFFF);
if (($addr = $l2 + 1778) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t519 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l64 = $t519;
if (($addr = $l2 + 1776) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l57 = $t520;
} while (false);
$t521 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 36, 1921416453);
$l11 = $t521;
__storeI3216($l11 + 34, $l64);
__storeI3216($l11 + 32, $l57);
__storeI3216($l11 + 30, (((($l10 << (1 & 31)) & 0xFFFFFFFF) & 2) + ($l10 & 2)) & 0xFFFFFFFF);
__storeI6416($l11 + 28, $l22);
__storeI3216($l11 + 26, $l63);
__storeI3216($l11 + 24, $l51);
__storeI3216($l11 + 22, $l16);
__storeI3216($l11 + 20, $l6);
__storeI32($l11 + 16, $l62);
__storeI32($l11 + 12, $l60);
__storeI32($l11 + 8, $l58);
__storeI6432($l11 + 4, $l18);
__storeI6432($l11, $l14);
} while (false);
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
$l8 = (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2));
continue 1;
}
} while (false);
break;
}
F45::run(960708226, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 223);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 257);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 262);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 271);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l80 = 0;
__storeI64($l2 + 1312, 0);
__storeI64($l2 + 1304, 0);
__storeI64($l2 + 1296, 0);
__storeI64($l2 + 1320, 0);
__storeI64($l2 + 1328, 0);
__storeI64($l2 + 1336, 0);
__storeI64($l2 + 1272, 0);
__storeI64($l2 + 1280, 0);
__storeI64($l2 + 1288, 0);
$l61 = 0;
$l62 = 0;
$l74 = 0;
break 3;
} while (false);
do {
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t522 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t523 = ($t522 === 0);
if ($t523) { break 1; }
F85::run($l30);
} while (false);
$l74 = 0;
do {
do {
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t525 = ($t524 === 0);
if ($t525) { break 1; }
$l62 = $l61;
$l74 = $l75;
break 2;
} while (false);
$l62 = 0;
$t526 = ($l75 === 0);
if ($t526) { break 1; }
F85::run($l61);
} while (false);
if (($addr = $l2 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t527 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1336, $t527);
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t528 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1328, $t528);
if (($addr = $l2 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1320, $t529);
} while (false);
if (($addr = $l2 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t530 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t530;
$l80 = 0;
__storeI64($l2 + 1320, 0);
__storeI64($l2 + 1296, $l8);
if (($addr = $l2 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t531 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t531;
__storeI64($l2 + 1328, 0);
__storeI64($l2 + 1304, $l8);
if (($addr = $l2 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t532 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t532;
__storeI64($l2 + 1336, 0);
__storeI64($l2 + 1312, $l8);
__storeI64($l2 + 1936, 0);
__storeI64($l2 + 1944, 0);
__storeI64($l2 + 1952, 0);
F265::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l73, $l72);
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
if (($addr = $l2 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t533 = \ord($__bloodpdfEngineM[$addr]);
$t534 = ($t533 !== 1);
if ($t534) { break 1; }
if (($addr = $l2 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t535 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t535;
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t536 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t536;
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t537 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t537;
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t538 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t538;
__storeI64($l2 + 1896, 7092174824870671981);
__storeI64($l2 + 1888, 7884515880806216299);
F266::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l8, $l12, ($l2 + 1888) & 0xFFFFFFFF, 4);
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t539;
$l80 = 0;
$l58 = 0;
do {
$t540 = (($l45 & 65535) > 4096);
if ($t540) { break 1; }
$l80 = 0;
$l58 = 0;
$t541 = ($l18 === 0);
if ($t541) { break 1; }
$t542 = F267::run($l65, 8, 2567956003);
$l58 = ($t542 & 0xFFFFFFFF);
$l80 = $l65;
} while (false);
$l68 = (\is_int($v64 = $l20 + 2) ? $v64 : __add64($l20, 2));
$l52 = (int)((($l68 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)));
$l60 = ($l12 & 0xFFFFFFFF);
if (($addr = $l2 + 1688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t543;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t544 = ($l14 === $l18);
if ($t544) { break 17; }
$l7 = ($l14 & 0xFFFFFFFF);
$l19 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l14 = $l19;
$t545 = __loadI3216U((($l6 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t545;
$l22 = $l11 & 65535;
$t546 = !(($l22 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t546) { continue 1; }
$t547 = $l52;
if ($t547) { break 3; }
$l8 = __add64($l68, ($l22 << (1 & 63)));
$t548 = (($l8 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t548) { break 4; }
$t549 = F256::run($l3, $l4, $l8);
$l13 = __add64($l20, ($t549 & 65535));
$t550 = (($l13 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t550) { break 5; }
$l8 = (\is_int($v64 = $l13 + 6) ? $v64 : __add64($l13, 6));
$t551 = (($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t551) { break 6; }
$l14 = $l19;
$t552 = (($l12 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t552) { continue 1; }
$t553 = F256::run($l3, $l4, $l13);
$l7 = $t553;
$t554 = F256::run($l3, $l4, (\is_int($v64 = $l13 + 2) ? $v64 : __add64($l13, 2)));
$l51 = $t554;
$t555 = F256::run($l3, $l4, (\is_int($v64 = $l13 + 4) ? $v64 : __add64($l13, 4)));
$l17 = $t555 & 65535;
$l69 = __add64($l8, ($l17 << (1 & 63)));
$t556 = (($l69 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t556) { break 7; }
$l14 = $l19;
$t557 = (($l12 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN));
if ($t557) { continue 1; }
$l63 = 0;
do {
$t558 = (($l51 & 16) === 0);
if ($t558) { break 1; }
$l14 = (\is_int($v64 = $l69 + 2) ? $v64 : __add64($l69, 2));
$t559 = (($l14 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN));
if ($t559) { break 9; }
$t560 = (($l12 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t560) { break 1; }
$t561 = F256::run($l3, $l4, $l69);
$l63 = $t561;
} while (false);
$l77 = 1 << ($l22 & 63);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t562 = (((int)(($l17 === 0))) === 0);
if ($t562) { break 1; }
$l14 = $l19;
continue 3;
} while (false);
$t563 = F256::run($l3, $l4, $l8);
$l14 = __add64($l13, ($t563 & 65535));
$t564 = (($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t564) { break 10; }
F268::run(($l2 + 1832) & 0xFFFFFFFF, $l3, $l4, $l12, 9, $l7, $l14);
do {
if (($addr = $l2 + 1832) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l10 = $t565;
$t566 = (((($l10 + 4294967289) & 0xFFFFFFFF) & 65535) < 65533);
if ($t566) { break 1; }
if (($addr = $l2 + 1840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t567 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t567;
$l22 = (\is_int($v64 = $l14 + 12) ? $v64 : __add64($l14, 12));
$t568 = (($l22 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t568) { break 12; }
$t569 = (($l12 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t569) { break 1; }
$t570 = F256::run($l3, $l4, $l14);
$t571 = (($t570 & 65535) !== 1);
if ($t571) { break 1; }
$t572 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2)));
$l22 = __add64($l14, ($t572 & 65535));
$t573 = (($l22 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t573) { break 13; }
$t574 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 4) ? $v64 : __add64($l14, 4)));
$l69 = __add64($l14, ($t574 & 65535));
$t575 = (($l69 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t575) { break 14; }
$t576 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 6) ? $v64 : __add64($l14, 6)));
$l16 = $t576;
$t577 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 8) ? $v64 : __add64($l14, 8)));
$l76 = __add64($l14, ($t577 & 65535));
$t578 = (($l76 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t578) { break 15; }
$t579 = F256::run($l3, $l4, (\is_int($v64 = $l14 + 10) ? $v64 : __add64($l14, 10)));
$l78 = __add64($l14, ($t579 & 65535));
$t580 = (($l78 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t580) { break 16; }
$t581 = (($l16 & 65535) === 0);
if ($t581) { break 1; }
$l71 = (\is_int($v64 = $l22 + 4) ? $v64 : __add64($l22, 4));
$t582 = (($l71 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t582) { break 17; }
$t583 = (($l12 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN));
if ($t583) { break 1; }
$l71 = (\is_int($v64 = $l69 + 4) ? $v64 : __add64($l69, 4));
$t584 = (($l71 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN));
if ($t584) { break 18; }
$t585 = (($l12 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN));
if ($t585) { break 1; }
F270::run(($l2 + 1800) & 0xFFFFFFFF, $l3, $l4, $l22, $l12, $l77, $l58, $l80);
if (($addr = $l2 + 1800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t586 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = $t586;
F270::run(($l2 + 1776) & 0xFFFFFFFF, $l3, $l4, $l69, $l12, 0, 0, 0);
if (($addr = $l2 + 1776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t587;
$t588 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 44, 2567956003);
$l30 = $t588;
__storeI328($l30 + 40, $l10);
__storeI32($l30 + 36, $l57);
__storeI32($l30 + 32, $l64);
__storeI3216($l30 + 30, $l16);
__storeI3216($l30 + 28, $l63);
__storeI3216($l30 + 26, $l51);
__storeI3216($l30 + 24, $l11);
__storeI32($l30 + 20, $l60);
__storeI6432($l30 + 16, $l78);
__storeI6432($l30 + 12, $l76);
__storeI6432($l30 + 8, $l69);
__storeI6432($l30 + 4, $l22);
__storeI6432($l30, $l14);
} while (false);
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
$l8 = (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2));
continue 1;
}
break;
}
} while (false);
__storeI64($l2 + 1288, 0);
__storeI64($l2 + 1280, 0);
__storeI64($l2 + 1272, 0);
$l61 = 0;
break 16;
} while (false);
F45::run(1283978001, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 141);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 225);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 264);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 269);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t590 = ($t589 === 0);
if ($t590) { break 1; }
F85::run($l6);
} while (false);
do {
do {
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t591 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t592 = ($t591 === 0);
if ($t592) { break 1; }
$l61 = $l58;
break 2;
} while (false);
$l7 = (int)(($l80 === 0));
$l61 = 0;
$l80 = 0;
$t593 = $l7;
if ($t593) { break 1; }
F85::run($l58);
} while (false);
if (($addr = $l2 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1288, $t594);
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1280, $t595);
if (($addr = $l2 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1272, $t596);
} while (false);
if (($addr = $l2 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1264, $t597);
if (($addr = $l2 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1256, $t598);
if (($addr = $l2 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1248, $t599);
__storeI64($l2 + 1272, 0);
__storeI64($l2 + 1280, 0);
__storeI64($l2 + 1288, 0);
F262::run(($l2 + 1228) & 0xFFFFFFFF, $l5, $l9, 1196643650);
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
if (($addr = $l2 + 1228) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t600 = \ord($__bloodpdfEngineM[$addr]);
$t601 = ($t600 !== 1);
if ($t601) { break 1; }
if (($addr = $l2 + 1244) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t602 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t602;
if (($addr = $l2 + 1240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l60 = $t603;
__storeI64($l2 + 1936, 0);
__storeI64($l2 + 1944, 0);
__storeI64($l2 + 1952, 0);
F265::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l60, $l58);
do {
if (($addr = $l2 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t604 = \ord($__bloodpdfEngineM[$addr]);
$t605 = ($t604 !== 1);
if ($t605) { break 1; }
if (($addr = $l2 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t606 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t606;
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t607 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l81 = $t607;
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t608 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l82 = $t608;
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t609 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t609;
__storeI32($l2 + 1776, 1818847073);
F266::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l8, $l12, ($l2 + 1776) & 0xFFFFFFFF, 1);
do {
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t610 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l83 = $t610;
$t611 = (((int)(($l83 === 0))) === 0);
if ($t611) { break 1; }
do {
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t613 = ($t612 === 0);
if ($t613) { break 1; }
$t614 = __loadI6432U($l2 + 1688);
F85::run($t614);
} while (false);
__storeI64($l2 + 1192, 0);
__storeI64($l2 + 1184, 0);
__storeI64($l2 + 1176, 0);
break 19;
} while (false);
$l84 = (\is_int($v64 = $l82 + 2) ? $v64 : __add64($l82, 2));
$l57 = (int)((($l84 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)));
$l8 = 0;
if (($addr = $l2 + 1688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = $t615;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t616 = ($l8 === $l83);
if ($t616) { break 18; }
$l7 = ($l8 & 0xFFFFFFFF);
$l79 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l8 = $l79;
$t617 = __loadI6416U((($l64 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t617;
$t618 = !(($l17 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t618) { continue 1; }
$t619 = $l57;
if ($t619) { break 4; }
$l8 = __add64($l84, ($l17 << (1 & 63)));
$t620 = (($l8 ^ \PHP_INT_MIN) < ($l84 ^ \PHP_INT_MIN));
if ($t620) { break 5; }
$t621 = F256::run($l3, $l4, $l8);
$l71 = __add64($l82, ($t621 & 65535));
$t622 = (($l71 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN));
if ($t622) { break 6; }
$l77 = (\is_int($v64 = $l71 + 6) ? $v64 : __add64($l71, 6));
$t623 = (($l77 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN));
if ($t623) { break 7; }
$l8 = $l79;
$t624 = (($l12 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN));
if ($t624) { continue 1; }
$t625 = F256::run($l3, $l4, $l71);
$l52 = $t625;
$t626 = F256::run($l3, $l4, (\is_int($v64 = $l71 + 4) ? $v64 : __add64($l71, 4)));
$l75 = $t626 & 65535;
$l17 = __add64($l77, ($l75 << (1 & 63)));
$t627 = (($l17 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN));
if ($t627) { break 8; }
$l8 = $l79;
$t628 = (($l12 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t628) { continue 1; }
$l68 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t629 = ($l68 !== $l75);
if ($t629) { break 1; }
$l8 = $l79;
continue 3;
} while (false);
$t630 = F256::run($l3, $l4, __add64(($l68 << (1 & 63)), $l77));
$l8 = __add64($l71, ($t630 & 65535));
$t631 = (($l8 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN));
if ($t631) { break 10; }
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
F268::run(($l2 + 1800) & 0xFFFFFFFF, $l3, $l4, $l12, 7, $l52, $l8);
if (($addr = $l2 + 1800) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t632 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t633 = ($t632 !== 4);
if ($t633) { continue 1; }
if (($addr = $l2 + 1808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t634;
$l69 = (\is_int($v64 = $l70 + 6) ? $v64 : __add64($l70, 6));
$t635 = (($l69 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t635) { break 11; }
$t636 = (($l12 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN));
if ($t636) { continue 1; }
$t637 = F256::run($l3, $l4, $l70);
$t638 = (($t637 & 65535) !== 1);
if ($t638) { continue 1; }
$t639 = F256::run($l3, $l4, (\is_int($v64 = $l70 + 2) ? $v64 : __add64($l70, 2)));
$l14 = __add64($l70, ($t639 & 65535));
$t640 = (($l14 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t640) { break 12; }
$t641 = F256::run($l3, $l4, (\is_int($v64 = $l70 + 4) ? $v64 : __add64($l70, 4)));
$l8 = $t641 & 65535;
$l17 = __add64($l69, ($l8 << (1 & 63)));
$t642 = (($l17 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN));
if ($t642) { break 13; }
$t643 = (($l12 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t643) { continue 1; }
F271::run(($l2 + 1888) & 0xFFFFFFFF, $l3, $l4, $l14, $l12);
if (($addr = $l2 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t644;
$l78 = ((($l17 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l17 : $l8;
$l20 = 0;
if (($addr = $l2 + 1888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t645 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t645;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t646 = ($l20 === $l78);
if ($t646) { break 1; }
$t647 = __loadI3216U((($l30 + (((($l20 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t647;
$t648 = F256::run($l3, $l4, __add64(($l20 << (1 & 63)), $l69));
$l14 = __add64($l70, ($t648 & 65535));
$t649 = !(($l14 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t649) { break 2; }
F45::run(1063070921, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t650 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t651 = ($t650 === 0);
if ($t651) { continue 3; }
F85::run($l30);
continue 3;
} while (false);
$l22 = (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2));
$t652 = (($l22 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t652) { break 15; }
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l76 = $l16;
$t653 = (($l12 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t653) { continue 1; }
$t654 = F256::run($l3, $l4, $l14);
$l19 = $t654 & 65535;
$l8 = __add64($l22, ($l19 << (1 & 63)));
$t655 = (($l8 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t655) { break 16; }
$t656 = (($l12 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t656) { continue 1; }
$l51 = ($l16 << (16 & 31)) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t657 = ($l17 === $l19);
if ($t657) { continue 2; }
$t658 = F256::run($l3, $l4, __add64(($l17 << (1 & 63)), $l22));
$l8 = __add64($l14, ($t658 & 65535));
$t659 = (($l8 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t659) { break 18; }
$l13 = (\is_int($v64 = $l8 + 4) ? $v64 : __add64($l8, 4));
$t660 = (($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t660) { break 19; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
$t661 = (($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t661) { continue 1; }
$t662 = F256::run($l3, $l4, $l8);
$l10 = $t662;
$t663 = F256::run($l3, $l4, (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2)));
$t664 = (($t663 & 65535) !== 2);
if ($t664) { continue 1; }
$l18 = (\is_int($v64 = $l8 + 6) ? $v64 : __add64($l8, 6));
$t665 = (($l18 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t665) { break 20; }
$t666 = (($l12 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t666) { continue 1; }
$t667 = F256::run($l3, $l4, $l13);
$l11 = $t667;
$l7 = $l45 & 65535;
$t668 = ($l7 <= $l16);
if ($t668) { continue 1; }
$l6 = $l11 & 65535;
$t669 = ($l7 <= $l6);
if ($t669) { continue 1; }
$t670 = ($l7 <= ($l10 & 65535));
if ($t670) { continue 1; }
$t671 = F272::run($l3, $l4, $l67, $l66, $l65, $l76);
$l7 = $t671;
$t672 = F272::run($l3, $l4, $l67, $l66, $l65, $l11 & 65535);
$l11 = $t672;
$t673 = F272::run($l3, $l4, $l67, $l66, $l65, $l10 & 65535);
$l63 = (($t673 & 65535) - ((($l11 & 65535) + ($l7 & 65535)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t674 = ((($l63 + 32768) & 0xFFFFFFFF) > 65535);
if ($t674) { continue 1; }
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t675 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (\is_int($v64 = $t675 + 1) ? $v64 : __add64($t675, 1));
$l6 = $l51 | $l6;
if (($addr = $l2 + 1936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t676 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t676;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$t677 = ($l8 === 0);
if ($t677) { break 2; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t678 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t678;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t679 = ($l11 === $l6);
if ($t679) { continue 3; }
continue 1;
}
} while (false);
$t680 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 8, 2126141843);
$l7 = $t680;
__storeI3216($l7 + 6, $l63);
__storeI3216($l7 + 4, $l10);
__storeI32($l7, $l6);
continue 1;
}
break;
}
break;
}
break;
}
} while (false);
__storeI64($l2 + 1192, 0);
__storeI64($l2 + 1184, 0);
__storeI64($l2 + 1176, 0);
break 17;
} while (false);
$l60 = 0;
__fill($__bloodpdfEngineM, ($l2 + 1176) & 0xFFFFFFFF, 0, 48);
$l58 = 0;
break 17;
} while (false);
F45::run(1063070921, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 202);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 245);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 267);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t681 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t682 = ($t681 === 0);
if ($t682) { break 1; }
F85::run($l64);
} while (false);
do {
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t683 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t683;
$t684 = (($l17 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t684) { break 1; }
F78::run(($l2 + 152) & 0xFFFFFFFF, 0, 0, 0, 8, $l17, 0, 2126141843);
__storeI64($l2 + 1840, 0);
__storeI32($l2 + 1836, 0);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t685 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1848, $t685);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t686 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l2 + 1832, $t686);
$l8 = $l17;
if (($addr = $l2 + 1936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t687;
$l7 = $l16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t688 = ($l8 === 0);
if ($t688) { break 2; }
$t689 = __loadI6432U($l7);
$l14 = $t689;
$t690 = __loadI6416U((($l7 + 4) & 0xFFFFFFFF));
$l13 = $t690;
$t691 = __loadI6416U((($l7 + 6) & 0xFFFFFFFF));
$l12 = $t691;
$t692 = F74::run(($l2 + 1832) & 0xFFFFFFFF, 8, 2126141843);
__storeI64($t692, $l12 | (($l13 << (16 & 63)) | ($l14 << (32 & 63))));
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l2 + 1832) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t693 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t693;
if (($addr = $l2 + 1840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t694 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t694;
F273::run($l11, $l8);
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t695 = ($l8 === 0);
if ($t695) { break 1; }
$t696 = (((int)(($l17 === 0))) === 0);
if ($t696) { break 2; }
F48::run(1063070921, 432);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 1848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t697 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t698 = ($t697 === 0);
if ($t698) { break 3; }
F85::run($l11);
break 3;
} while (false);
$l10 = ($l16 + $l7) & 0xFFFFFFFF;
$t699 = __loadI64((($l11 + $l7) & 0xFFFFFFFF));
$l14 = $t699;
__storeI6416((($l10 + 6) & 0xFFFFFFFF), $l14);
__storeI6416((($l10 + 4) & 0xFFFFFFFF), (($l14 >> 16) & 281474976710655));
__storeI6432($l10, (($l14 >> 32) & 4294967295));
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l2 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t700 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1192, $t700);
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t701 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1184, $t701);
if (($addr = $l2 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t702 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1176, $t702);
} while (false);
__storeI64($l2 + 1936, 0);
__storeI64($l2 + 1944, 0);
__storeI64($l2 + 1952, 0);
F265::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l60, $l58);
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
if (($addr = $l2 + 1688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t703 = \ord($__bloodpdfEngineM[$addr]);
$t704 = ($t703 !== 1);
if ($t704) { break 1; }
if (($addr = $l2 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t705 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t705;
if (($addr = $l2 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t706 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l77 = $t706;
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t707 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l76 = $t707;
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t708 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t708;
__storeI32($l2 + 1776, 1818847073);
F266::run(($l2 + 1888) & 0xFFFFFFFF, $l3, $l4, $l8, $l22, ($l2 + 1776) & 0xFFFFFFFF, 1);
do {
if (($addr = $l2 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t709 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l78 = $t709;
$t710 = (((int)(($l78 === 0))) === 0);
if ($t710) { break 1; }
do {
if (($addr = $l2 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t711 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t712 = ($t711 === 0);
if ($t712) { break 1; }
$t713 = __loadI6432U($l2 + 1888);
F85::run($t713);
} while (false);
__storeI64($l2 + 1216, 0);
__storeI64($l2 + 1208, 0);
__storeI64($l2 + 1200, 0);
break 17;
} while (false);
$l75 = (\is_int($v64 = $l76 + 2) ? $v64 : __add64($l76, 2));
$l57 = (int)((($l75 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)));
$l8 = 0;
if (($addr = $l2 + 1888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t714 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = $t714;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t715 = ($l8 === $l78);
if ($t715) { break 16; }
$l7 = ($l8 & 0xFFFFFFFF);
$l71 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l8 = $l71;
$t716 = __loadI6416U((($l64 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t716;
$t717 = !(($l17 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN));
if ($t717) { continue 1; }
$t718 = $l57;
if ($t718) { break 3; }
$l8 = __add64($l75, ($l17 << (1 & 63)));
$t719 = (($l8 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN));
if ($t719) { break 4; }
$t720 = F256::run($l3, $l4, $l8);
$l68 = __add64($l76, ($t720 & 65535));
$t721 = (($l68 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN));
if ($t721) { break 5; }
$l67 = (\is_int($v64 = $l68 + 6) ? $v64 : __add64($l68, 6));
$t722 = (($l67 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t722) { break 6; }
$l8 = $l71;
$t723 = (($l22 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN));
if ($t723) { continue 1; }
$t724 = F256::run($l3, $l4, $l68);
$l63 = $t724;
$t725 = F256::run($l3, $l4, (\is_int($v64 = $l68 + 4) ? $v64 : __add64($l68, 4)));
$l69 = $t725 & 65535;
$l17 = __add64($l67, ($l69 << (1 & 63)));
$t726 = (($l17 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN));
if ($t726) { break 7; }
$l8 = $l71;
$t727 = (($l22 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t727) { continue 1; }
$l65 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t728 = ($l65 !== $l69);
if ($t728) { break 1; }
$l8 = $l71;
continue 3;
} while (false);
$t729 = F256::run($l3, $l4, __add64(($l65 << (1 & 63)), $l67));
$l8 = __add64($l68, ($t729 & 65535));
$t730 = (($l8 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t730) { break 9; }
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
F268::run(($l2 + 1800) & 0xFFFFFFFF, $l3, $l4, $l22, 7, $l63, $l8);
if (($addr = $l2 + 1800) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t731 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t732 = ($t731 !== 4);
if ($t732) { continue 1; }
if (($addr = $l2 + 1808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t733 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t733;
$l70 = (\is_int($v64 = $l18 + 6) ? $v64 : __add64($l18, 6));
$t734 = (($l70 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t734) { break 10; }
$t735 = (($l22 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t735) { continue 1; }
$t736 = F256::run($l3, $l4, $l18);
$t737 = (($t736 & 65535) !== 1);
if ($t737) { continue 1; }
$t738 = F256::run($l3, $l4, (\is_int($v64 = $l18 + 2) ? $v64 : __add64($l18, 2)));
$l14 = __add64($l18, ($t738 & 65535));
$t739 = (($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t739) { break 11; }
$t740 = F256::run($l3, $l4, (\is_int($v64 = $l18 + 4) ? $v64 : __add64($l18, 4)));
$l8 = $t740 & 65535;
$l17 = __add64($l70, ($l8 << (1 & 63)));
$t741 = (($l17 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t741) { break 12; }
$t742 = (($l22 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t742) { continue 1; }
F271::run(($l2 + 1832) & 0xFFFFFFFF, $l3, $l4, $l14, $l22);
if (($addr = $l2 + 1840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t743 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t743;
$l66 = ((($l17 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l17 : $l8;
$l20 = 0;
if (($addr = $l2 + 1832) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t744 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = $t744;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t745 = ($l20 === $l66);
if ($t745) { break 1; }
$t746 = __loadI3216U((($l51 + (((($l20 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l30 = $t746;
$t747 = F256::run($l3, $l4, __add64(($l20 << (1 & 63)), $l70));
$l14 = __add64($l18, ($t747 & 65535));
$t748 = !(($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t748) { break 2; }
F45::run(1181763650, 182);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 1848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t749 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t750 = ($t749 === 0);
if ($t750) { continue 3; }
F85::run($l51);
continue 3;
} while (false);
$l12 = (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2));
$t751 = (($l12 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t751) { break 14; }
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$t752 = (($l22 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t752) { continue 1; }
$t753 = F256::run($l3, $l4, $l14);
$l19 = $t753 & 65535;
$l8 = __add64($l12, ($l19 << (1 & 63)));
$t754 = (($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t754) { break 15; }
$t755 = (($l22 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t755) { continue 1; }
$l52 = ($l30 << (16 & 31)) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t756 = ($l17 === $l19);
if ($t756) { continue 2; }
$t757 = F256::run($l3, $l4, __add64(($l17 << (1 & 63)), $l12));
$l8 = __add64($l14, ($t757 & 65535));
$t758 = (($l8 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t758) { break 17; }
$l13 = (\is_int($v64 = $l8 + 8) ? $v64 : __add64($l8, 8));
$t759 = (($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t759) { break 18; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
$t760 = (($l22 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t760) { continue 1; }
$t761 = F256::run($l3, $l4, $l8);
$l16 = $t761;
$t762 = F256::run($l3, $l4, (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2)));
$t763 = (($t762 & 65535) !== 3);
if ($t763) { continue 1; }
$t764 = F256::run($l3, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : __add64($l8, 4)));
$l10 = $t764;
$t765 = F256::run($l3, $l4, (\is_int($v64 = $l8 + 6) ? $v64 : __add64($l8, 6)));
$l6 = $t765;
$l7 = $l45 & 65535;
$t766 = ($l7 <= ($l16 & 65535));
if ($t766) { continue 1; }
$t767 = ($l7 <= $l30);
if ($t767) { continue 1; }
$l10 = $l10 & 65535;
$t768 = ($l7 <= $l10);
if ($t768) { continue 1; }
$l11 = $l6 & 65535;
$t769 = ($l7 <= $l11);
if ($t769) { continue 1; }
$l10 = $l52 | $l10;
if (($addr = $l2 + 1936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t770 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t770;
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t771 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t771;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t772 = ($l8 === 0);
if ($t772) { break 2; }
do {
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t773 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t774 = ($t773 !== $l10);
if ($t774) { break 1; }
$t775 = __loadI3216U((($l7 + 4) & 0xFFFFFFFF));
$t776 = ($t775 === $l11);
if ($t776) { continue 4; }
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t777 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 8, 2363527301);
$l7 = $t777;
__storeI3216($l7 + 6, $l16);
__storeI3216($l7 + 4, $l6);
__storeI32($l7, $l10);
continue 1;
}
break;
}
break;
}
break;
}
} while (false);
__storeI64($l2 + 1216, 0);
__storeI64($l2 + 1208, 0);
__storeI64($l2 + 1200, 0);
break 15;
} while (false);
F45::run(1181763650, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 225);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l2 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t778 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t779 = ($t778 === 0);
if ($t779) { break 1; }
F85::run($l64);
} while (false);
if (($addr = $l2 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t780 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1216, $t780);
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t781 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1208, $t781);
if (($addr = $l2 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t782 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1200, $t782);
} while (false);
if (($addr = $l2 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t783 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1168, $t783);
if (($addr = $l2 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t784 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1160, $t784);
if (($addr = $l2 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t785 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1152, $t785);
__storeI64($l2 + 1176, 0);
__storeI64($l2 + 1184, 0);
__storeI64($l2 + 1192, 0);
if (($addr = $l2 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t786 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t786;
__storeI64($l2 + 1200, 0);
__storeI64($l2 + 1128, $l4);
if (($addr = $l2 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t787 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t787;
__storeI64($l2 + 1208, 0);
__storeI64($l2 + 1136, $l4);
if (($addr = $l2 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t788 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t788;
__storeI64($l2 + 1216, 0);
__storeI64($l2 + 1144, $l4);
F262::run(($l2 + 1108) & 0xFFFFFFFF, $l5, $l9, 1195656518);
if (($addr = $l2 + 1120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t789 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t789;
if (($addr = $l2 + 1124) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t790 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t790;
if (($addr = $l2 + 1108) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t791 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t791;
F262::run(($l2 + 292) & 0xFFFFFFFF, $l5, $l9, 1719034226);
if (($addr = $l2 + 292) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t792 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t792;
$t793 = F274::run($l54, $l35);
$l3 = $t793;
$t794 = F274::run($l53, $l35);
$l5 = $t794;
$t795 = F274::run($l41, $l35);
$l6 = $t795;
$t796 = F274::run($l42, $l35);
$l30 = $t796;
$t797 = F274::run($l43, $l35);
$l52 = $t797;
$t798 = F274::run($l50, $l35);
$l41 = $t798;
$t799 = F274::run($l49, $l35);
$l51 = $t799;
$t800 = F274::run($l36, $l35);
$l36 = $t800;
$t801 = F274::run($l37, $l35);
$l37 = $t801;
$t802 = F274::run($l38, $l35);
$l38 = $t802;
$t803 = F274::run($l39, $l35);
$l39 = $t803;
__fill($__bloodpdfEngineM, $l26, 0, 48);
__fill($__bloodpdfEngineM, $l21, 0, 264);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
if (($addr = $l2 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t804 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25, $t804);
if (($addr = $l2 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t805 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25 + 8, $t805);
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t806 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25 + 16, $t806);
if (($addr = $l2 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t807 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24, $t807);
if (($addr = $l2 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t808 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 8, $t808);
if (($addr = $l2 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t809 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 16, $t809);
if (($addr = $l2 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t810 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23, $t810);
if (($addr = $l2 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t811 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23 + 8, $t811);
if (($addr = $l2 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t812 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23 + 16, $t812);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t813 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 368, $t813);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t814 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 360, $t814);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t815 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 352, $t815);
if (($addr = $l2 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t816 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 376, $t816);
if (($addr = $l2 + 1648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t817 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 384, $t817);
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t818 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 392, $t818);
if (($addr = $l2 + 1576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t819 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 400, $t819);
if (($addr = $l2 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t820 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 408, $t820);
if (($addr = $l2 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t821 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 416, $t821);
__storeI3216($l2 + 1080, $l35);
__storeI3216($l2 + 1082, $l40);
__storeI3216($l2 + 1084, $l45);
__storeI3216($l2 + 1086, $l44);
__storeI3216($l2 + 1088, $l47);
__storeI3216($l2 + 324, 1000);
__storeI3216($l2 + 346, $l3);
__storeI3216($l2 + 348, $l5);
__storeI3216($l2 + 1090, $l3);
__storeI3216($l2 + 1092, $l5);
__storeI3216($l2 + 344, $l46);
__storeI3216($l2 + 342, $l39);
__storeI3216($l2 + 340, $l38);
__storeI3216($l2 + 338, $l37);
__storeI3216($l2 + 336, $l36);
__storeI3216($l2 + 334, $l51);
__storeI3216($l2 + 332, $l41);
__storeI3216($l2 + 330, $l52);
__storeI3216($l2 + 328, $l30);
__storeI3216($l2 + 326, $l6);
if (($addr = $l2 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t822 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 440, $t822);
if (($addr = $l2 + 1560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t823 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 432, $t823);
if (($addr = $l2 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t824 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 424, $t824);
__storeF64($l2 + 312, $l55);
$l1 = ((int)(($l48 !== 0))) | ((int)(($l55 != (0.0))));
__storeI328($l2 + 1094, $l1);
__storeI32($l2 + 320, (($l1) ? 64 : 0) | $l56);
__storeI32($l2 + 1056, $l59);
$l1 = (int)(($l11 === 1));
__storeI32($l2 + 1052, ($l1) ? $l10 : 0);
__storeI32($l2 + 1048, ($l1) ? $l7 : 0);
__storeI32($l2 + 1044, $l58);
__storeI32($l2 + 1040, $l60);
__storeI32($l2 + 1036, $l33);
__storeI32($l2 + 1032, $l34);
__storeI32($l2 + 1028, $l31);
__storeI32($l2 + 1024, $l32);
__storeI32($l2 + 1020, $l28);
__storeI32($l2 + 1016, $l29);
if (($addr = $l2 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t825 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 520, $t825);
if (($addr = $l2 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t826 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 528, $t826);
if (($addr = $l2 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t827 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 536, $t827);
if (($addr = $l2 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t828 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 544, $t828);
if (($addr = $l2 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t829 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 552, $t829);
if (($addr = $l2 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t830 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 560, $t830);
if (($addr = $l2 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t831 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 584, $t831);
if (($addr = $l2 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t832 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 576, $t832);
if (($addr = $l2 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t833 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 568, $t833);
if (($addr = $l2 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t834 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 608, $t834);
if (($addr = $l2 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t835 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 600, $t835);
if (($addr = $l2 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t836 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 592, $t836);
if (($addr = $l2 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t837 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 680, $t837);
if (($addr = $l2 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t838 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 672, $t838);
if (($addr = $l2 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t839 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 664, $t839);
__storeI32($l2 + 1060, 0);
__storeI328($l2 + 1097, 0);
__storeI3216($l2 + 1095, 0);
__storeI64($l2 + 992, $l80);
__storeI64($l2 + 984, $l80);
__storeI32($l2 + 980, 0);
__storeI32($l2 + 976, $l61);
__storeI64($l2 + 968, $l74);
__storeI64($l2 + 960, $l74);
__storeI32($l2 + 956, 0);
__storeI32($l2 + 952, $l62);
__storeI64($l2 + 1008, 0);
__storeI64($l2 + 1000, 0);
__storeI328($l2 + 1098, $l16);
do {
if (($addr = $l2 + 1084) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t840 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t840;
$t841 = ($l1 > 8192);
if ($t841) { break 1; }
$l9 = $l1;
$l3 = 0;
$l8 = 0;
do {
$t842 = ($l1 === 0);
if ($t842) { break 1; }
F78::run(($l2 + 128) & 0xFFFFFFFF, 0, 0, 0, 2, $l9, 0, 3665366707);
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t843 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t843;
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t844 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t844;
} while (false);
$l4 = 0;
$l1 = $l3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t845 = ($l9 === $l4);
if ($t845) { break 2; }
$t846 = F275::run(($l2 + 312) & 0xFFFFFFFF, ($l4 & 0xFFFFFFFF));
__storeI3216($l1, $t846);
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l2 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t847 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t848 = ($t847 === 0);
if ($t848) { break 1; }
$t849 = __loadI6432U($l2 + 784);
F85::run($t849);
} while (false);
__storeI64($l2 + 800, $l8);
__storeI64($l2 + 792, $l9);
__storeI32($l2 + 788, 0);
__storeI32($l2 + 784, $l3);
} while (false);
F78::run(($l2 + 104) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
__storeI64($l2 + 1808, 0);
__storeI32($l2 + 1804, 0);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t850 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1816, $t850);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t851 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l2 + 1800, $t851);
F78::run(($l2 + 80) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
__storeI64($l2 + 1784, 0);
__storeI32($l2 + 1780, 0);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t852 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1792, $t852);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t853 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l2 + 1776, $t853);
$l1 = 0;
$l5 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t854 = ($l1 === 128);
if ($t854) { break 2; }
$t855 = F79::run(($l2 + 312) & 0xFFFFFFFF, $l1);
$l3 = $t855;
$t856 = F74::run(($l2 + 1800) & 0xFFFFFFFF, 2, 3665366707);
__storeI3216($t856, $l3);
$t857 = F276::run(($l2 + 312) & 0xFFFFFFFF, $l3);
$l7 = $t857;
$t858 = F74::run(($l2 + 1776) & 0xFFFFFFFF, 2, 3665366707);
__storeI3216($t858, $l7);
$l5 = ((((int)(($l1 < 32))) | ((int)(($l1 === 127)))) | ((int)((($l3 & 65535) !== 0)))) & $l5;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F78::run(($l2 + 56) & 0xFFFFFFFF, 0, 0, 0, 2, 256, 0, 3665366707);
__storeI64($l2 + 1760, 0);
__storeI32($l2 + 1756, 0);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t859 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1768, $t859);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t860 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l2 + 1752, $t860);
$l1 = 1536;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t861 = ($l1 === 1792);
if ($t861) { break 2; }
$t862 = F79::run(($l2 + 312) & 0xFFFFFFFF, $l1);
$l3 = $t862;
$t863 = F74::run(($l2 + 1752) & 0xFFFFFFFF, 2, 3665366707);
__storeI3216($t863, $l3);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = ((int)((($l3 & 65535) !== 0))) | $l7;
continue 1;
}
} while (false);
do {
do {
$t864 = (($l7 & 1) === 0);
if ($t864) { break 1; }
$l1 = ($l2 + 736) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t865 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t866 = ($t865 === 0);
if ($t866) { break 1; }
$t867 = __loadI6432U($l2 + 736);
F85::run($t867);
} while (false);
if (($addr = $l2 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t868 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t868);
if (($addr = $l2 + 1760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t869 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t869);
if (($addr = $l2 + 1752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t870 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t870);
break 2;
} while (false);
if (($addr = $l2 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t871 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t872 = ($t871 === 0);
if ($t872) { break 1; }
$t873 = __loadI6432U($l2 + 1752);
F85::run($t873);
} while (false);
if (($addr = $l2 + 1808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t874 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t874;
$l14 = (((32 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : 32;
$l12 = 0;
if (($addr = $l2 + 1800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t875 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t875;
if (($addr = $l2 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t876 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t876;
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t877 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t877;
$l13 = 0;
$l4 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l11 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t878 = ($l17 === $l4);
if ($t878) { break 2; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t879 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t879;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t880 = ($l3 < 65536);
if ($t880) { continue 1; }
break;
}
$l7 = $l3 >> (16 & 31);
$l8 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l10 + (((($l8 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l8;
$t881 = ($l9 === 127);
if ($t881) { continue 4; }
$t882 = ($l14 === $l9);
if ($t882) { break 5; }
$l8 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
if (($addr = $l1) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t883 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l3 = $t883;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$t884 = ($l3 !== $l7);
if ($t884) { continue 1; }
break;
}
do {
$t885 = ((63 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t885) { break 1; }
$l12 = (1 << ($l9 & 63)) | $l12;
continue 2;
} while (false);
$l13 = (1 << (((\is_int($v64 = $l9 + -64) ? $v64 : __add64($l9, -64))) & 63)) | $l13;
continue 1;
}
} while (false);
break;
}
F78::run(($l2 + 32) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
__storeI64($l2 + 1736, 0);
__storeI32($l2 + 1732, 0);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t886 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1744, $t886);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t887 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l2 + 1728, $t887);
$l1 = 128;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t888 = ($l1 === 256);
if ($t888) { break 2; }
$t889 = F79::run(($l2 + 312) & 0xFFFFFFFF, $l1);
$l3 = $t889;
$t890 = F74::run(($l2 + 1728) & 0xFFFFFFFF, 2, 3665366707);
__storeI3216($t890, $l3);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l1 = ($l2 + 760) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t891 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t892 = ($t891 === 0);
if ($t892) { break 1; }
$t893 = __loadI6432U($l2 + 760);
F85::run($t893);
} while (false);
if (($addr = $l2 + 1744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t894 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t894);
if (($addr = $l2 + 1736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t895 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t895);
if (($addr = $l2 + 1728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t896 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t896);
do {
if (($addr = $l2 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t897 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t898 = ($t897 === 0);
if ($t898) { break 1; }
$t899 = __loadI6432U($l2 + 688);
F85::run($t899);
} while (false);
if (($addr = $l2 + 1816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t900 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t900);
if (($addr = $l2 + 1808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t901 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t901);
if (($addr = $l2 + 1800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t902 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t902);
$l1 = ($l2 + 712) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t903 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t904 = ($t903 === 0);
if ($t904) { break 1; }
$t905 = __loadI6432U($l2 + 712);
F85::run($t905);
} while (false);
if (($addr = $l2 + 1792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t906 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t906);
if (($addr = $l2 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t907 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t907);
if (($addr = $l2 + 1776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t908 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t908);
__storeI64($l2 + 1008, $l13);
__storeI64($l2 + 1000, $l12);
__storeI328($l2 + 1095, $l5 & 1);
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t909 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t910 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI328($l2 + 1096, (int)((($t909 | $t910) !== 0)));
if (($addr = $l2 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t911 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t912 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t912;
$l5 = (($l9 === 0)) ? 1298688 : $t911;
if (($addr = $l2 + 1084) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t913 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l10 = $t913;
$l17 = $l10 & 65535;
$t914 = __loadI6432U($l2 + 1048);
$l14 = $t914;
$t915 = ($l14 === 0);
if ($t915) { break 4; }
if (($addr = $l2 + 1052) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t916 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t916;
$t917 = ($l7 < 6);
if ($t917) { break 4; }
$l12 = (\is_int($v64 = $l7 + $l14) ? $v64 : __add64($l7, $l14));
$t918 = (($l9 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t918) { break 4; }
$t919 = F256::run($l5, $l9, (\is_int($v64 = $l14 + 4) ? $v64 : __add64($l14, 4)));
$l1 = $t919;
$t920 = (($l1 & 65535) === 0);
if ($t920) { break 3; }
$t921 = (($l10 & 65535) > 8192);
if ($t921) { break 3; }
$l4 = __add64(($l1 & 65535), $l14);
$l19 = (\is_int($v64 = $l4 + 4) ? $v64 : __add64($l4, 4));
$t922 = (($l12 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t922) { break 3; }
do {
do {
$t923 = $l10 & 65535;
if ($t923) { break 1; }
$l11 = 0;
break 2;
} while (false);
$t924 = F267::run($l17, 1, 3952531833);
$l11 = ($t924 & 0xFFFFFFFF);
} while (false);
do {
do {
$t925 = F256::run($l5, $l9, $l4);
$t926 = (($t925 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t926 === 0) { break 1; } elseif ($t926 === 1) { break 2; } else { break 4; }
} while (false);
$l13 = (\is_int($v64 = $l4 + 6) ? $v64 : __add64($l4, 6));
$t927 = (($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t927) { break 3; }
$t928 = F256::run($l5, $l9, (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2)));
$l1 = $t928;
$t929 = F256::run($l5, $l9, $l19);
$l4 = $t929 & 65535;
$t930 = __ltu64($l12, (__add64(($l4 << (1 & 63)), $l13)));
if ($t930) { break 3; }
$l8 = $l1 & 65535;
$l1 = ($l11 + ($l1 & 65535)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t931 = ($l4 === 0);
if ($t931) { break 4; }
do {
$t932 = !(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t932) { break 1; }
$t933 = F256::run($l5, $l9, $l13);
__storeI328($l1, $t933);
} while (false);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 2) ? $v64 : __add64($l13, 2));
continue 1;
}
} while (false);
$t934 = F256::run($l5, $l9, (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2)));
$l20 = $t934 & 65535;
$t935 = __ltu64($l12, (__add64(((\is_int($v64 = $l20 * 6) ? $v64 : __mul64($l20, 6))), $l19)));
if ($t935) { break 2; }
$l16 = $l10 & 65535;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t936 = ($l8 === $l20);
if ($t936) { break 3; }
$l13 = __add64(((\is_int($v64 = $l8 * 6) ? $v64 : __mul64($l8, 6))), $l19);
$t937 = F256::run($l5, $l9, $l13);
$l1 = $t937;
$t938 = F256::run($l5, $l9, (\is_int($v64 = $l13 + 2) ? $v64 : __add64($l13, 2)));
$l3 = $t938;
$l4 = ((($l3 & 65535) < $l16)) ? (__add64(($l3 & 65535), 1)) : $l17;
$l22 = __sub64($l4, ($l1 & 65535));
$l4 = ((($l4 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN))) ? 0 : $l22;
$l1 = ($l11 + ($l1 & 65535)) & 0xFFFFFFFF;
$t939 = F256::run($l5, $l9, (\is_int($v64 = $l13 + 4) ? $v64 : __add64($l13, 4)));
$l3 = $t939;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t940 = ($l4 === 0);
if ($t940) { break 2; }
__storeI328($l1, $l3);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
F48::run(1832683353, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l2 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t941 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t942 = ($t941 === 0);
if ($t942) { break 1; }
$t943 = __loadI6432U($l2 + 808);
F85::run($t943);
} while (false);
__storeI64($l2 + 824, $l17);
__storeI64($l2 + 816, $l17);
__storeI32($l2 + 812, 0);
__storeI32($l2 + 808, $l11);
} while (false);
$t944 = ($l7 < 14);
if ($t944) { break 1; }
$t945 = F256::run($l5, $l9, (\is_int($v64 = $l14 + 12) ? $v64 : __add64($l14, 12)));
$l1 = $t945;
$t946 = (($l1 & 65535) === 0);
if ($t946) { break 1; }
$l14 = __add64(($l1 & 65535), $l14);
$l8 = (\is_int($v64 = $l14 + 4) ? $v64 : __add64($l14, 4));
$t947 = (($l12 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t947) { break 1; }
__storeI6432($l2 + 1060, $l14);
$t948 = F256::run($l5, $l9, (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2)));
$l3 = $t948;
$t949 = (($l3 & 65535) === 0);
if ($t949) { break 1; }
$t950 = (($l10 & 65535) > 4096);
if ($t950) { break 1; }
$t951 = __ltu64($l12, (__add64((($l3 & 65535) << (2 & 63)), $l8)));
if ($t951) { break 1; }
do {
do {
$t952 = $l10 & 65535;
if ($t952) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t953 = F267::run($l17, 8, 3952531833);
$l1 = ($t953 & 0xFFFFFFFF);
} while (false);
$l3 = $l3 & 65535;
$l13 = ((($l3 < 64)) ? $l3 : 64);
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t954 = ($l13 === $l4);
if ($t954) { break 2; }
$t955 = F255::run($l5, $l9, $l8);
F270::run(($l2 + 1964) & 0xFFFFFFFF, $l5, $l9, (\is_int($v64 = $l14 + $t955) ? $v64 : __add64($l14, $t955)), $l12, 1 << ($l4 & 63), $l1, $l17);
$l8 = (\is_int($v64 = $l8 + 4) ? $v64 : __add64($l8, 4));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l2 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t956 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t957 = ($t956 === 0);
if ($t957) { break 1; }
$t958 = __loadI6432U($l2 + 832);
F85::run($t958);
} while (false);
__storeI64($l2 + 848, $l17);
__storeI64($l2 + 840, $l17);
__storeI32($l2 + 836, 0);
__storeI32($l2 + 832, $l1);
} while (false);
do {
do {
$t959 = __loadI6432U($l2 + 1040);
$l8 = $t959;
$t960 = ($l8 === 0);
if ($t960) { break 1; }
if (($addr = $l2 + 1044) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t961 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t961;
$t962 = ($l1 < 10);
if ($t962) { break 1; }
$l14 = (\is_int($v64 = $l1 + $l8) ? $v64 : __add64($l1, $l8));
$t963 = (($l9 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t963) { break 1; }
$t964 = F256::run($l5, $l9, (\is_int($v64 = $l8 + 8) ? $v64 : __add64($l8, 8)));
$l4 = __add64(($t964 & 65535), $l8);
$l13 = (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2));
$t965 = (($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t965) { break 1; }
$t966 = F256::run($l5, $l9, $l4);
$l11 = $t966;
$t967 = (($l11 & 65535) === 0);
if ($t967) { break 1; }
$l20 = $l11 & 65535;
$t968 = __ltu64($l14, (__add64(($l20 << (1 & 63)), $l13)));
if ($t968) { break 1; }
F78::run(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 4, (\is_int($v64 = $l20 * 5) ? $v64 : __mul64($l20, 5)), 0, 3952531833);
__storeI64($l2 + 1944, 0);
__storeI32($l2 + 1940, 0);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t969 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1952, $t969);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t970 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l2 + 1936, $t970);
$t971 = F267::run($l20, 4, 3952531833);
$l13 = $t971;
$l24 = 0;
do {
if (($addr = $l2 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t972 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t973 = (($t972 ^ \PHP_INT_MIN) < (33 ^ \PHP_INT_MIN));
if ($t973) { break 1; }
if (($addr = $l2 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t974 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t975 = __loadI3216U((($t974 + 64) & 0xFFFFFFFF));
$l24 = $t975;
} while (false);
$l16 = ($l13 & 0xFFFFFFFF);
$l69 = (\is_int($v64 = $l4 + 6) ? $v64 : __add64($l4, 6));
$l67 = (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2));
$l12 = 0;
$l13 = 0;
$l23 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = __add64($l67, ($l13 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t976 = ($l20 === $l13);
if ($t976) { break 3; }
do {
do {
$t977 = F256::run($l5, $l9, $l22);
$l65 = $t977 & 65535;
$l19 = (\is_int($v64 = $l4 + $l65) ? $v64 : __add64($l4, $l65));
$l18 = (\is_int($v64 = $l19 + 6) ? $v64 : __add64($l19, 6));
$t978 = (($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t978) { break 1; }
$t979 = F256::run($l5, $l9, $l19);
$l3 = $t979;
$t980 = F256::run($l5, $l9, (\is_int($v64 = $l19 + 2) ? $v64 : __add64($l19, 2)));
$l1 = $t980;
$t981 = F256::run($l5, $l9, (\is_int($v64 = $l19 + 4) ? $v64 : __add64($l19, 4)));
$l68 = $t981 & 65535;
$l18 = __add64(($l68 << (1 & 63)), $l18);
$t982 = !(($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t982) { break 2; }
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l22 = (\is_int($v64 = $l22 + 2) ? $v64 : __add64($l22, 2));
continue 2;
} while (false);
break;
}
$l25 = 0;
do {
$t983 = (($l1 & 16) === 0);
if ($t983) { break 1; }
$t984 = __ltu64($l14, ((\is_int($v64 = $l18 + 2) ? $v64 : __add64($l18, 2))));
if ($t984) { break 1; }
$t985 = F256::run($l5, $l9, $l18);
$l25 = $t985 & 65535;
} while (false);
$l76 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l31 = $l1 & 65535;
$l78 = __divu64($l12, 5);
$l71 = (\is_int($v64 = $l69 + $l65) ? $v64 : __add64($l69, $l65));
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = __add64($l71, ($l22 << (1 & 63)));
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t986 = ($l68 === $l22);
if ($t986) { break 2; }
$t987 = F256::run($l5, $l9, $l18);
F268::run(($l2 + 1920) & 0xFFFFFFFF, $l5, $l9, $l14, 7, $l3, __add64($l19, ($t987 & 65535)));
do {
do {
if (($addr = $l2 + 1920) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t988 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t988;
$t989 = ($l1 > 6);
if ($t989) { break 1; }
$t990 = ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 118) === 0);
if ($t990) { break 1; }
if (($addr = $l2 + 1928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t991 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t991;
$l70 = (\is_int($v64 = $l65 + 6) ? $v64 : __add64($l65, 6));
$t992 = (($l70 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN));
if ($t992) { break 5; }
$t993 = (($l14 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t993) { break 1; }
$t994 = F256::run($l5, $l9, $l65);
$l7 = $t994;
do {
do {
do {
do {
do {
$t995 = ($l1 !== 5);
if ($t995) { break 1; }
$t996 = (($l7 & 65535) !== 3);
if ($t996) { break 2; }
$l66 = 0;
$t997 = F256::run($l5, $l9, (\is_int($v64 = $l65 + 2) ? $v64 : __add64($l65, 2)));
$t998 = (($t997 & 65535) === 0);
if ($t998) { break 5; }
$t999 = !__ltu64($l14, ((\is_int($v64 = $l65 + 8) ? $v64 : __add64($l65, 8))));
if ($t999) { break 4; }
break 5;
} while (false);
$t1000 = ($l1 !== 6);
if ($t1000) { break 1; }
$t1001 = (($l7 & 65535) === 3);
if ($t1001) { break 2; }
} while (false);
$l70 = (\is_int($v64 = $l65 + 2) ? $v64 : __add64($l65, 2));
break 2;
} while (false);
$l66 = 0;
$t1002 = F256::run($l5, $l9, (\is_int($v64 = $l65 + 2) ? $v64 : __add64($l65, 2)));
$l70 = __add64($l65, (($t1002 & 65535) << (1 & 63)));
$t1003 = __ltu64($l14, ((\is_int($v64 = $l70 + 8) ? $v64 : __add64($l70, 8))));
if ($t1003) { break 2; }
$l70 = (\is_int($v64 = $l70 + 4) ? $v64 : __add64($l70, 4));
$t1004 = F256::run($l5, $l9, $l70);
$t1005 = (($t1004 & 65535) === 0);
if ($t1005) { break 2; }
$l70 = (\is_int($v64 = $l70 + 2) ? $v64 : __add64($l70, 2));
} while (false);
$t1006 = F256::run($l5, $l9, $l70);
$l66 = __add64($l65, ($t1006 & 65535));
} while (false);
$t1007 = ($l66 === 0);
if ($t1007) { break 1; }
$t1008 = __ltu64($l14, ((\is_int($v64 = $l66 + 4) ? $v64 : __add64($l66, 4))));
if ($t1008) { break 1; }
F270::run(($l2 + 1916) & 0xFFFFFFFF, $l5, $l9, $l66, $l14, 0, 0, 0);
if (($addr = $l2 + 1916) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1009 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1009;
if (($addr = $l2 + 1918) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1010 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l21 = $t1010;
$t1011 = ($l6 > $l21);
if ($t1011) { break 1; }
$t1012 = (($l12 ^ \PHP_INT_MIN) < (327675 ^ \PHP_INT_MIN));
if ($t1012) { break 2; }
} while (false);
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
$l18 = (\is_int($v64 = $l18 + 2) ? $v64 : __add64($l18, 2));
continue 2;
} while (false);
break;
}
$l30 = $l24 & 65535;
$t1013 = ($l23 | ((int)(($l30 === 0)))) & 1;
if ($t1013) { break 6; }
$t1014 = ($l30 < $l6);
if ($t1014) { break 4; }
$t1015 = ($l30 <= $l21);
if ($t1015) { break 3; }
break 4;
} while (false);
__storeI32((($l16 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ((((__divu64($l12, 5)) & 0xFFFFFFFF)) & 65535) | (((($l78 & 0xFFFFFFFF)) << (16 & 31)) & 0xFFFFFFFF));
$l13 = $l76;
continue 8;
} while (false);
F45::run(1976265916, 558);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1016 = F277::run($l5, $l9, $l66, $l14, $l24);
$t1017 = (((int)((($t1016 & 255) === 0))) === 0);
if ($t1017) { break 2; }
} while (false);
$l23 = 0;
$t1018 = ($l1 !== 6);
if ($t1018) { break 2; }
$t1019 = (($l7 & 65535) !== 3);
if ($t1019) { break 2; }
$l77 = (\is_int($v64 = $l65 + 2) ? $v64 : __add64($l65, 2));
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1020 = ($l18 === 3);
if ($t1020) { break 3; }
$l12 = (\is_int($v64 = $l77 + 2) ? $v64 : __add64($l77, 2));
$t1021 = (($l12 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN));
if ($t1021) { break 4; }
$t1022 = (($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t1022) { break 3; }
$t1023 = F256::run($l5, $l9, $l77);
$l70 = $t1023 & 65535;
$l77 = __add64(($l70 << (1 & 63)), $l12);
$t1024 = (($l14 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN));
if ($t1024) { break 3; }
$l30 = (int)(($l18 === 1));
$l75 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
$l18 = $l75;
$t1025 = $l30;
if ($t1025) { continue 1; }
$l18 = (\is_int($v64 = $l70 + 1) ? $v64 : __add64($l70, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l70 = (\is_int($v64 = $l12 + 2) ? $v64 : __add64($l12, 2));
do {
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1));
$t1026 = (((int)(($l18 === 0))) === 0);
if ($t1026) { break 1; }
$l18 = $l75;
continue 3;
} while (false);
$t1027 = F256::run($l5, $l9, $l12);
$l30 = $t1027;
$l12 = $l70;
$t1028 = F277::run($l5, $l9, __add64($l65, ($l30 & 65535)), $l14, $l24);
$t1029 = (($t1028 & 255) === 0);
if ($t1029) { continue 1; }
break;
}
break;
}
} while (false);
$l23 = 1;
} while (false);
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
$t1030 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833);
__storeI32($t1030, (($l7 << (16 & 31)) & 0xFFFFFFFF) | ((($l1 << (24 & 31)) & 0xFFFFFFFF) | $l31));
$t1031 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833);
__storeI32($t1031, (($l6 << (16 & 31)) & 0xFFFFFFFF) | $l21);
$t1032 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833);
__storeI6432($t1032, $l65);
$t1033 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833);
__storeI6432($t1033, $l66);
$t1034 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833);
__storeI32($t1034, $l25);
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1035 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t1035;
continue 2;
} while (false);
break;
}
break;
}
F45::run(1976265916, 730);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l2 + 1712, 1818847073);
__storeI64($l2 + 1704, 8245080910679927156);
__storeI64($l2 + 1696, 7882817126634450529);
__storeI64($l2 + 1688, 7598539507618770288);
$l22 = 0;
__storeI64($l2 + 1888, 0);
__storeI64($l2 + 1896, 0);
__storeI64($l2 + 1904, 0);
__storeI64($l2 + 1872, 0);
__storeI64($l2 + 1880, 0);
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1036 = ($l13 === 7);
if ($t1036) { break 2; }
$t1037 = __loadI32((((($l2 + 1688) & 0xFFFFFFFF) + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t1037;
do {
do {
$t1038 = ($l13 !== 5);
if ($t1038) { break 1; }
__storeI32($l2 + 1868, 1667329140);
__storeI32($l2 + 1864, $l1);
F278::run(($l2 + 1832) & 0xFFFFFFFF, $l5, $l9, $l8, $l14, 1634885986, ($l2 + 1864) & 0xFFFFFFFF, 2);
break 2;
} while (false);
__storeI32($l2 + 1860, $l1);
F278::run(($l2 + 1832) & 0xFFFFFFFF, $l5, $l9, $l8, $l14, 1634885986, ($l2 + 1860) & 0xFFFFFFFF, 1);
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
if (($addr = $l2 + 1840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1039 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1039;
if (($addr = $l2 + 1832) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1040 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1040;
$l1 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1041 = ($l4 === 0);
if ($t1041) { break 2; }
if (($addr = $l1) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1042 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1042;
$t1043 = F74::run(($l2 + 1888) & 0xFFFFFFFF, 2, 3952531833);
__storeI3216($t1043, $l3);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l1 = ($l1 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l2 + 1848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1044 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1045 = ($t1044 === 0);
if ($t1045) { break 1; }
F85::run($l7);
} while (false);
if (($addr = $l2 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1046 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t1046;
__storeI6416((((($l2 + 1872) & 0xFFFFFFFF) + (((($l13 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l22);
continue 1;
}
} while (false);
do {
if (($addr = $l2 + 1882) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1047 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1874) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1048 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t1049 = ($t1047 <= $t1048);
if ($t1049) { break 1; }
$l1 = $l10 & 65535;
$t1050 = ($l1 > 4096);
if ($t1050) { break 1; }
do {
do {
$t1051 = $l1;
if ($t1051) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t1052 = F267::run($l17, 8, 3952531833);
$l3 = ($t1052 & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 1936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1053 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t1053 + 12) & 0xFFFFFFFF;
$l19 = 0;
if (($addr = $l2 + 1888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1054 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1054;
$l10 = $l11 & 65535;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l19;
$t1055 = ($l8 === $l22);
if ($t1055) { break 2; }
$l19 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t1056 = __loadI3216U((($l7 + (((($l8 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t1056;
$t1057 = ($l10 <= $l1);
if ($t1057) { continue 1; }
$t1058 = __loadI32((($l16 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t1058;
$l1 = $l11 >> (16 & 31);
$l11 = $l11 & 65535;
$l18 = $l1;
$l4 = __sub64((((($l1 > $l11)) ? $l1 : $l11)), $l18);
$l13 = 1 << ($l8 & 63);
$l1 = ($l6 + ((($l1 * 20) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = __add64(((\is_int($v64 = $l18 * 5) ? $v64 : __mul64($l18, 5))), 3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1059 = ($l4 === 0);
if ($t1059) { continue 2; }
$t1060 = !(($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t1060) { break 6; }
$t1061 = __loadI6432U($l1);
F270::run(($l2 + 1828) & 0xFFFFFFFF, $l5, $l9, $t1061, $l14, $l13, $l3, $l17);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l8 = (\is_int($v64 = $l8 + 5) ? $v64 : __add64($l8, 5));
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
do {
if (($addr = $l2 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1062 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1063 = ($t1062 === 0);
if ($t1063) { break 1; }
$t1064 = __loadI6432U($l2 + 928);
F85::run($t1064);
} while (false);
__storeI64($l2 + 944, $l17);
__storeI64($l2 + 936, $l17);
__storeI32($l2 + 932, 0);
__storeI32($l2 + 928, $l3);
} while (false);
__storeI328($l2 + 1097, $l23 & 1);
$l1 = ($l2 + 856) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1065 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1066 = ($t1065 === 0);
if ($t1066) { break 1; }
$t1067 = __loadI6432U($l2 + 856);
F85::run($t1067);
} while (false);
if (($addr = $l2 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1068 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t1068);
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1069 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t1069);
if (($addr = $l2 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1070 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t1070);
do {
if (($addr = $l2 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1071 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1072 = ($t1071 === 0);
if ($t1072) { break 1; }
$t1073 = __loadI6432U($l2 + 880);
F85::run($t1073);
} while (false);
__storeI64($l2 + 896, $l20);
__storeI64($l2 + 888, $l20);
__storeI32($l2 + 884, 0);
__storeI32($l2 + 880, $l16);
$l1 = ($l2 + 904) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1074 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1075 = ($t1074 === 0);
if ($t1075) { break 1; }
$t1076 = __loadI6432U($l2 + 904);
F85::run($t1076);
} while (false);
if (($addr = $l2 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1077 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t1077);
if (($addr = $l2 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1078 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t1078);
if (($addr = $l2 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1079 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t1079);
if (($addr = $l2 + 1872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1080 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27, $t1080);
if (($addr = $l2 + 1880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1081 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27 + 8, $t1081);
} while (false);
F279::run(($l2 + 1688) & 0xFFFFFFFF, ($l2 + 312) & 0xFFFFFFFF, 1953396077);
do {
if (($addr = $l2 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1082 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1083 = ($t1082 === 0);
if ($t1083) { break 1; }
$t1084 = __loadI6432U($l2 + 616);
F85::run($t1084);
} while (false);
if (($addr = $l2 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1085 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t1085);
if (($addr = $l2 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1086 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t1086);
if (($addr = $l2 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1087 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t1087);
F279::run(($l2 + 1936) & 0xFFFFFFFF, ($l2 + 312) & 0xFFFFFFFF, 1718772067);
$l1 = ($l2 + 640) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1088 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1089 = ($t1088 === 0);
if ($t1089) { break 1; }
$t1090 = __loadI6432U($l2 + 640);
F85::run($t1090);
} while (false);
if (($addr = $l2 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1091 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t1091);
if (($addr = $l2 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1092 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t1092);
if (($addr = $l2 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1093 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t1093);
__copy($__bloodpdfEngineM, $l15, ($l2 + 312) & 0xFFFFFFFF, 792);
$l5 = 0;
break 3;
} while (false);
F48::run(1976265916, 1028);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l2 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1094 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1095 = ($t1094 < 1);
if ($t1095) { break 1; }
F64::run(($l2 + 1552) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1096 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1097 = ($t1096 < 1);
if ($t1097) { break 1; }
F64::run(($l2 + 1576) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1098 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1099 = ($t1098 === 0);
if ($t1099) { break 1; }
F85::run($l10);
} while (false);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1101 = ($t1100 === 0);
if ($t1101) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1058705);
$l5 = 1;
} while (false);
__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l2 + 1968) & 0xFFFFFFFF;
}
}
