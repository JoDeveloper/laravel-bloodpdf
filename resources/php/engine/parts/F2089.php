<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2089 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l3 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F65::run(($l3 + 128) & 0xFFFFFFFF, $l1);
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
__storeI64($l3 + 296, $l4);
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
__storeI64($l3 + 288, $l5);
if (($addr = $l3 + 132) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 284, $t2);
if (($addr = $l3 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
__storeI32($l3 + 280, $l1);
$l6 = (int)(($l4 < -6917529027641081856));
$l5 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$l7 = ($l0 + 16) & 0xFFFFFFFF;
$l8 = ($l6) ? (($l3 + 280) & 0xFFFFFFFF) : $l1;
$l9 = ($l8 + 1) & 0xFFFFFFFF;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l13 & 0xFFFFFFFF);
$l14 = $l10 & 255;
$l4 = $l13;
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
$t4 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t4) { break 3; }
$l15 = ($l8 + $l1) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t5;
$t6 = ($l14 === 0);
if ($t6) { break 2; }
$l16 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
do {
$t7 = ($l6 !== 92);
if ($t7) { break 1; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2));
$t8 = (($l16 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t8) { continue 2; }
} while (false);
break;
}
$l10 = (($l6 === $l14)) ? 0 : $l10;
$l13 = $l16;
continue 13;
} while (false);
$l10 = $l6;
do {
do {
do {
do {
do {
$t9 = ($l6 + 4294967262) & 0xFFFFFFFF;
if ($t9 === 0) { break 15; } elseif ($t9 === 1) { break 4; } elseif ($t9 === 2) { break 4; } elseif ($t9 === 3) { break 4; } elseif ($t9 === 4) { break 4; } elseif ($t9 === 5) { break 15; } elseif ($t9 === 6) { break 1; } elseif ($t9 === 7) { break 2; } else { break 3; }
} while (false);
$l1 = ($l12 + 1) & 0xFFFFFFFF;
$t10 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < ($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12));
if ($t10) { break 7; }
$l10 = 0;
$l12 = $l1;
break 14;
} while (false);
$t11 = (($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) < __s32(1));
if ($t11) { break 3; }
$l12 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l10 = 0;
break 13;
} while (false);
$t12 = ($l6 === 91);
if ($t12) { break 11; }
} while (false);
$t13 = ($l6 !== 93);
if ($t13) { break 1; }
$t14 = (($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) > __s32(0));
if ($t14) { break 5; }
} while (false);
$l10 = 0;
$t15 = $l12;
if ($t15) { break 10; }
$t16 = $l11;
if ($t16) { break 10; }
$t17 = ($l13 === 0);
if ($t17) { break 10; }
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = (\is_int($v64 = $l13 + 2) ? $v64 : __add64($l13, 2));
$t18 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t18) { break 10; }
$l10 = 0;
$t19 = __loadI648U((($l15 + 4294967295) & 0xFFFFFFFF));
$l16 = $t19;
$t20 = ((32 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t20) { break 8; }
$t21 = (((((__shru64(4294981120, $l16)) & 0xFFFFFFFF)) & 1) === 0);
if ($t21) { break 8; }
$l11 = 0;
$l12 = 0;
$t22 = (($l6 & 223) !== 79);
if ($t22) { break 10; }
do {
$t23 = __loadI328U((($l9 + $l1) & 0xFFFFFFFF));
$t24 = (($t23 | 32) === 102);
if ($t24) { break 1; }
$l10 = 0;
break 9;
} while (false);
$l10 = 0;
$t25 = __loadI648U((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l16 = $t25;
$t26 = ((32 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t26) { break 8; }
$l11 = 0;
$l12 = 0;
$t27 = (((((__shru64(4294981120, $l16)) & 0xFFFFFFFF)) & 1) === 0);
if ($t27) { break 10; }
F67::run(($l3 + 88) & 0xFFFFFFFF, ($l3 + 280) & 0xFFFFFFFF, 0, $l13);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t28;
__storeI64($l3 + 192, $l16);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 184, $t29);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 176, $t30);
F65::run(($l3 + 64) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t31;
__storeI64($l3 + 272, $l17);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 264, $t32);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 256, $t33);
do {
$t34 = ($l16 < 1);
if ($t34) { break 1; }
F64::run(($l3 + 176) & 0xFFFFFFFF);
} while (false);
$t35 = !(($l13 ^ \PHP_INT_MIN) < (-2 ^ \PHP_INT_MIN));
if ($t35) { break 5; }
F67::run(($l3 + 40) & 0xFFFFFFFF, ($l3 + 280) & 0xFFFFFFFF, $l4, $l5);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t36;
__storeI64($l3 + 168, $l4);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 160, $t37);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 152, $t38);
do {
if (($addr = $l3 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F64::run(($l3 + 280) & 0xFFFFFFFF);
} while (false);
F65::run(($l3 + 16) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t41;
__storeI64($l3 + 248, $l5);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 240, $t42);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 232, $t43);
do {
$t44 = ($l4 < 1);
if ($t44) { break 1; }
F64::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
F2090::run($l3, ($l3 + 256) & 0xFFFFFFFF);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t45;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t46;
do {
$t47 = ($l17 < 1);
if ($t47) { break 1; }
F64::run(($l3 + 256) & 0xFFFFFFFF);
} while (false);
do {
$t48 = (($l4 & 255) !== 1);
if ($t48) { break 1; }
F2091::run(($l3 + 200) & 0xFFFFFFFF, ($l3 + 232) & 0xFFFFFFFF, $l2);
do {
$t49 = ($l5 < 1);
if ($t49) { break 1; }
F64::run(($l3 + 232) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
$t51 = ($t50 === 0);
if ($t51) { break 7; }
__storeI32($l0 + 12, ($l16 & 0xFFFFFFFF));
__storeI32($l0 + 8, (((($l4 >> 32) & 4294967295)) & 0xFFFFFFFF));
if (($addr = $l3 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t52);
if (($addr = $l3 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t53);
if (($addr = $l3 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t54);
break 3;
} while (false);
$l1 = 0;
$t55 = ($l5 < 1);
if ($t55) { break 7; }
F64::run(($l3 + 232) & 0xFFFFFFFF);
break 7;
} while (false);
F2090::run(($l3 + 112) & 0xFFFFFFFF, ($l3 + 280) & 0xFFFFFFFF);
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t56;
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t57;
do {
if (($addr = $l3 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 < 1);
if ($t59) { break 1; }
F64::run(($l3 + 280) & 0xFFFFFFFF);
} while (false);
$t60 = (($l4 & 255) !== 1);
if ($t60) { break 5; }
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
__storeI6432($l0 + 12, $l5);
__storeI6432($l0 + 8, (($l4 >> 32) & 4294967295));
} while (false);
$l1 = 1;
break 5;
} while (false);
F45::run(497666032, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l10 = 0;
break 6;
} while (false);
F45::run(497666032, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 304) & 0xFFFFFFFF;
return;
} while (false);
$l11 = 0;
$l12 = 0;
break 2;
} while (false);
$l1 = ($l11 + 1) & 0xFFFFFFFF;
$t61 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < ($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11));
if ($t61) { break 2; }
$l10 = 0;
$l11 = $l1;
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 2;
} while (false);
break;
}
F45::run(497666032, 104);
throw new \RuntimeException('wasm trap: unreachable');
}
}
