<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2224 {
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
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
F1158::run(($l8 + 96) & 0xFFFFFFFF, $l4, $l5);
if (($addr = $l8 + 126) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F141::run(($l8 + 76) & 0xFFFFFFFF, $l4, $t0);
do {
do {
if (($addr = $l8 + 93) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t1;
$t2 = ($l9 === 0);
if ($t2) { break 1; }
if (($addr = $l8 + 124) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
$l11 = 0;
$l12 = 0;
$l13 = 0;
do {
if (($addr = $l8 + 84) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l14 = $t4;
$t5 = ($l14 > 13);
if ($t5) { break 1; }
$l15 = 0;
$t6 = $l10 & 65535;
if ($t6) { break 3; }
if (($addr = $l4 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
F1160::run(($l8 + 64) & 0xFFFFFFFF, (($l11 === 0)) ? 1298688 : $t7, $l11, ($l5 & 0xFFFFFFFF));
if (($addr = $l8 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 !== 1);
if ($t10) { break 3; }
$t11 = __loadI6416U($l8 + 72);
$l11 = $t11;
$t12 = ($l11 === 0);
if ($t12) { break 3; }
$t13 = __loadI6432U($l8 + 68);
$l13 = $t13;
$l11 = (\is_int($v64 = $l13 + $l11) ? $v64 : __add64($l13, $l11));
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = (($t14 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t15) { break 3; }
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t16;
$l12 = 0;
$l17 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l16 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l11 === $l17);
if ($t17) { break 3; }
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t18;
$t19 = (((($l18 + 4294967169) & 0xFFFFFFFF) & 255) < 161);
if ($t19) { break 4; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
do {
$t20 = ((($l18 + 4294967256) & 0xFFFFFFFF) < 2);
if ($t20) { break 1; }
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$t21 = ($l18 !== 92);
if ($t21) { continue 2; }
} while (false);
break;
}
$l12 = 1;
continue 1;
}
} while (false);
$t22 = ($l9 !== 255);
if ($t22) { break 1; }
if (($addr = $l8 + 88) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l15 = $t23;
$l9 = $l15 & 8;
do {
do {
$t24 = ($l14 < 14);
if ($t24) { break 1; }
$t25 = (($l10 & 65535) === 0);
if ($t25) { break 3; }
$t26 = ($l3 <= $l14);
if ($t26) { break 3; }
break 2;
} while (false);
$t27 = $l9;
if ($t27) { break 2; }
} while (false);
$t28 = $l15 & 18;
if ($t28) { break 1; }
$t29 = (($l15 & 12) === 4);
if ($t29) { break 1; }
$t30 = __loadF32($l8 + 80);
$t31 = ($t30 != (0.0));
if ($t31) { break 1; }
$l15 = 0;
if (($addr = $l8 + 86) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t33 = $t32 & 65535;
if ($t33) { break 2; }
$l15 = ($l8 + 90) & 0xFFFFFFFF;
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 !== 0);
if ($t35) { break 1; }
F98::run($l1, 1093816, 32);
F2106::run($l1, $l6 * (4.166666667249075E-8));
F98::run($l1, 1094045, 4);
} while (false);
$l17 = $l10;
F1471::run($l2, $l1, $l15);
$t36 = __loadF32($l8 + 76);
F2225::run($l2, $l1, $l14, $t36);
do {
if (($addr = $l0 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 273) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t37 & ($t38 ^ 1);
$t39 = (($l3 & 1) === 0);
if ($t39) { break 1; }
if (($addr = $l8 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1415::run($l0, $l1, $t40);
} while (false);
$l19 = $l17 & 65535;
$t41 = __loadF32($l8 + 104);
$l20 = $t41;
$l7 = $l6 - $l7;
F2226::run($l2, $l1, $l20, $l7);
$t42 = __loadI6432U($l8 + 112);
$l21 = $t42;
do {
do {
do {
do {
do {
$t43 = ($l14 < 14);
if ($t43) { break 1; }
if (($addr = $l8 + 116) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t44;
$t45 = ($l15 === 4294967295);
if ($t45) { break 1; }
$l22 = (\is_int($v64 = $l19 + -1) ? $v64 : __add64($l19, -1));
$t46 = (($l19 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t46) { break 3; }
$l17 = $l22;
$l23 = $l15;
$l24 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l17 === 0);
if ($t47) { break 2; }
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
$t48 = F1326::run($l4, $l24);
$l25 = $t48;
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
$t49 = (((int)((((\abs($l25))) > (0.001)))) === 0);
if ($t49) { continue 1; }
break;
}
F98::run($l1, 1068337, 2);
$l24 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$l13 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l17;
$t50 = ($l22 === $l11);
if ($t50) { break 3; }
$l17 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$t51 = F1326::run($l4, (\is_int($v64 = $l23 + $l11) ? $v64 : __add64($l23, $l11)));
$l6 = $t51;
$t52 = (((int)(((\abs($l6)) > (0.001)))) === 0);
if ($t52) { continue 1; }
F2227::run($l1, $l4, (\is_int($v64 = $l13 + $l21) ? $v64 : __add64($l13, $l21)), (\is_int($v64 = $l24 + $l11) ? $v64 : __add64($l24, $l11)));
F98::run($l1, 1093514, 2);
F729::run($l1, -$l6);
F98::run($l1, 1068468, 2);
$l13 = $l17;
continue 1;
}
} while (false);
do {
$t53 = ($l14 > 13);
if ($t53) { break 1; }
do {
$t54 = (($l12 & 1) === 0);
if ($t54) { break 1; }
F2228::run($l8, $l4, $l5);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t55;
__storeI64($l8 + 40, $l11);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 32, $t56);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 24, $t57);
F1631::run($l1, ($l8 + 24) & 0xFFFFFFFF);
do {
$t58 = ($l11 < 1);
if ($t58) { break 1; }
F64::run(($l8 + 24) & 0xFFFFFFFF);
} while (false);
F98::run($l1, 1094120, 4);
break 6;
} while (false);
F99::run($l1, 40);
do {
$t59 = (($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t59) { break 1; }
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t60;
$t61 = !(($l17 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t61) { break 5; }
} while (false);
F48::run(741830988, 313);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F99::run($l1, 60);
F2227::run($l1, $l4, $l21, (\is_int($v64 = $l21 + $l19) ? $v64 : __add64($l21, $l19)));
F98::run($l1, 1094119, 5);
break 4;
} while (false);
F2227::run($l1, $l4, (\is_int($v64 = $l13 + $l21) ? $v64 : __add64($l13, $l21)), (\is_int($v64 = $l21 + $l19) ? $v64 : __add64($l21, $l19)));
F98::run($l1, 1094870, 6);
break 3;
} while (false);
F45::run(741830988, 273);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F212::run($l1, (((($l17 === 0)) ? 1298688 : $t62) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l11 - $l13) ? $v64 : __sub64($l11, $l13)));
F99::run($l1, 41);
F716::run($l1, 174740512);
} while (false);
do {
$t63 = ($l9 === 0);
if ($t63) { break 1; }
F2229::run(($l8 + 52) & 0xFFFFFFFF, $l4, ($l5 & 0xFFFFFFFF));
if (($addr = $l8 + 52) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
$t65 = ($t64 !== 1);
if ($t65) { break 1; }
$t66 = __loadI6416U($l8 + 60);
$l5 = $t66;
if (($addr = $l8 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t67;
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t68;
$t69 = __ltu64($l11, ((\is_int($v64 = $l5 + $l15) ? $v64 : __add64($l5, $l15))));
if ($t69) { break 1; }
if (($addr = $l4 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1478::run($l2, $l1, (((($l11 === 0)) ? 1298688 : $t70) + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l5, $l20, $l7);
} while (false);
$l15 = 1;
$t71 = (($l3 & 1) === 0);
if ($t71) { break 2; }
F98::run($l1, 1094912, 4);
break 2;
} while (false);
$l15 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l8 + 128) & 0xFFFFFFFF;
return $l15;
}
}
