<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2090 {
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
$l2 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 120) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 160, $l3);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 152, $t1);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 144, $t2);
F670::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
if (($addr = $l2 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
if (($addr = $l2 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
do {
$t7 = ($l3 < 1);
if ($t7) { break 1; }
F64::run(($l2 + 144) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 268, $l6);
__storeI64($l2 + 280, $l4);
__storeI64($l2 + 272, $l5);
__storeI32($l2 + 264, $l1);
$l6 = (int)(($l4 < -6917529027641081856));
$l1 = ($l6) ? (($l2 + 264) & 0xFFFFFFFF) : $l1;
do {
do {
$l5 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$l3 = (\is_int($v64 = $l5 + -3) ? $v64 : __add64($l5, -3));
$t8 = ((1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
do {
do {
$t9 = ($l3 & 0xFFFFFFFF);
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 2; } else { break 1; }
} while (false);
$t10 = F21::run($l1, 1059846, 3);
$t11 = $t10;
if ($t11) { break 2; }
$l7 = 1;
$l3 = 8589934593;
$t12 = ($l4 < 1);
if ($t12) { break 3; }
F64::run(($l2 + 264) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 !== 1852143205);
if ($t14) { break 1; }
$l7 = 0;
$l3 = 8589934593;
$t15 = ($l4 < 1);
if ($t15) { break 2; }
F64::run(($l2 + 264) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 256, 0);
__storeI64($l2 + 248, 0);
__storeI64($l2 + 240, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l5 === 0);
if ($t16) { break 2; }
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t17;
$t18 = ($l6 > 32);
if ($t18) { break 1; }
$t19 = (((__shru64(4294981120, $l6)) & 0xFFFFFFFF)) & 1;
if ($t19) { break 2; }
} while (false);
F99::run(($l2 + 240) & 0xFFFFFFFF, $l6);
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t20 = ($l4 < 1);
if ($t20) { break 1; }
F64::run(($l2 + 264) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t21;
if (($addr = $l2 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t22;
F639::run(($l2 + 72) & 0xFFFFFFFF, (($l5 === 0)) ? 1298688 : $l8, $l5);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t23;
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t24;
if (($addr = $l2 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t25;
if (($addr = $l2 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t26;
do {
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 === 0);
if ($t28) { break 1; }
F85::run($l8);
} while (false);
__storeI32($l2 + 220, $l1);
__storeI32($l2 + 216, $l6);
__storeI64($l2 + 232, $l5);
__storeI64($l2 + 224, $l4);
$l3 = 0;
do {
do {
$t29 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l4) !== 0);
if ($t29) { break 1; }
$l7 = 0;
$t30 = ($l5 < 1);
if ($t30) { break 3; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
break 2;
} while (false);
F1075::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 1229120);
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
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t33;
F67::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 0, $l3);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t34;
__storeI64($l2 + 208, $l5);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t35;
__storeI64($l2 + 200, $l4);
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 196, $t36);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t37;
__storeI32($l2 + 192, $l1);
$l4 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l4;
$t38 = ((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t38) { break 4; }
$t39 = ($l4 & 0xFFFFFFFF);
if ($t39 === 0) { break 3; } elseif ($t39 === 1) { break 2; } else { break 3; }
} while (false);
$t40 = F1027::run(($l2 + 216) & 0xFFFFFFFF);
$l5 = $t40;
do {
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
$l7 = 0;
$t43 = (($l5 & 255) !== 1);
if ($t43) { break 11; }
$l7 = (($l5 >> 32) & 4294967295);
$l3 = 1;
break 11;
} while (false);
$t44 = __loadI328U(((($l5 < -6917529027641081856)) ? (($l2 + 192) & 0xFFFFFFFF) : $l1));
$t45 = ($t44 + 4294967253) & 0xFFFFFFFF;
if ($t45 === 0) { break 1; } elseif ($t45 === 1) { break 2; } elseif ($t45 === 2) { break 3; } else { break 2; }
} while (false);
$l9 = 4294967297;
$t46 = ($l5 < 1);
if ($t46) { break 3; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
break 3;
} while (false);
$t47 = F1027::run(($l2 + 192) & 0xFFFFFFFF);
$l4 = $t47;
do {
$t48 = ($l5 < 1);
if ($t48) { break 1; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
} while (false);
$t49 = (($l4 & 255) !== 1);
if ($t49) { break 3; }
$l9 = $l4 & -4294967295;
break 2;
} while (false);
$l9 = -4294967295;
$t50 = ($l5 < 1);
if ($t50) { break 1; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
} while (false);
$l5 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t51 = ($l5 === 0);
if ($t51) { break 4; }
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t52;
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F67::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, $l5, (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t53);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t54;
__storeI64($l2 + 184, $l5);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t55;
__storeI64($l2 + 176, $l4);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 168, $t56);
do {
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
} while (false);
$t59 = (((int)((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l4) === 0))) === 0);
if ($t59) { break 2; }
$l7 = 0;
$t60 = ($l5 < 1);
if ($t60) { break 3; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
break 3;
} while (false);
$l3 = 0;
$l7 = 0;
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 < 1);
if ($t62) { break 5; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
break 4;
} while (false);
$t63 = F1027::run(($l2 + 168) & 0xFFFFFFFF);
$l4 = $t63;
do {
$t64 = ($l5 < 1);
if ($t64) { break 1; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
$l7 = 0;
$t65 = (($l4 & 255) !== 1);
if ($t65) { break 4; }
$l7 = (($l4 >> 32) & 4294967295);
} while (false);
$l3 = $l9;
break 3;
} while (false);
F45::run(2112773142, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
$l7 = 0;
} while (false);
__storeI64($l0, $l3);
__storeI64($l0 + 8, $l7);
$__bloodpdfEngineG0 = ($l2 + 288) & 0xFFFFFFFF;
}
}
