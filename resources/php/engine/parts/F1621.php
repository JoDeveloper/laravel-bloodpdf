<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1621 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F666::run(($l4 + 368) & 0xFFFFFFFF, $l1, $l2, $l3);
$l5 = 0;
do {
do {
if (($addr = $l4 + 368) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l4 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 360, $t2);
if (($addr = $l4 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 352, $t3);
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 344, $t4);
F65::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
if (($addr = $l4 + 156) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t7;
if (($addr = $l4 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t8;
do {
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F64::run(($l4 + 344) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 324, $l2);
__storeI32($l4 + 320, $l3);
__storeI64($l4 + 336, $l6);
__storeI64($l4 + 328, $l7);
do {
do {
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l7;
$t11 = ($l7 === 0);
if ($t11) { break 1; }
$t12 = F887::run(($l4 + 320) & 0xFFFFFFFF, 1246584);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 2; }
} while (false);
$t14 = ($l6 < 1);
if ($t14) { break 2; }
F64::run(($l4 + 320) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
$t15 = F887::run(($l4 + 320) & 0xFFFFFFFF, 1229936);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 1; }
__storeI32($l4 + 204, 0);
__storeI64($l4 + 216, (($l6 === 0)) ? 0 : -5764607523034234880);
__storeI32($l4 + 200, (($l6 < -6917529027641081856)) ? (($l4 + 320) & 0xFFFFFFFF) : $l3);
__storeI64($l4 + 208, $l7);
$l6 = (\is_int($v64 = $l7 + -2) ? $v64 : __add64($l7, -2));
$t17 = (($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t17) { break 3; }
F521::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF, 0, $l6, 1, 2783598063);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 264, $t18);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 256, $t19);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 248, $t20);
F65::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 248) & 0xFFFFFFFF);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t21;
__storeI64($l4 + 312, $l6);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 304, $t22);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 296, $t23);
do {
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F64::run(($l4 + 320) & 0xFFFFFFFF);
} while (false);
F889::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 296) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t26;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t27;
do {
$t28 = ($l6 < 1);
if ($t28) { break 1; }
F64::run(($l4 + 296) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
$l6 = 0;
$t29 = ($l7 !== 1);
if ($t29) { break 6; }
$l6 = \unpack('q', \pack('e', ((\unpack('e', \pack('q', $l8))[1]) * (0.75))))[1];
break 2;
} while (false);
do {
$t30 = F887::run(($l4 + 320) & 0xFFFFFFFF, 1229888);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 1; }
__storeI32($l4 + 180, 0);
__storeI64($l4 + 192, (($l6 === 0)) ? 0 : -5764607523034234880);
__storeI32($l4 + 176, (($l6 < -6917529027641081856)) ? (($l4 + 320) & 0xFFFFFFFF) : $l3);
__storeI64($l4 + 184, $l7);
$l6 = (\is_int($v64 = $l7 + -2) ? $v64 : __add64($l7, -2));
$t32 = (($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t32) { break 4; }
F521::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 0, $l6, 1, 2783598063);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 240, $t33);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 232, $t34);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 224, $t35);
F65::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t36;
__storeI64($l4 + 288, $l7);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 280, $t37);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 272, $t38);
do {
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F64::run(($l4 + 320) & 0xFFFFFFFF);
} while (false);
F889::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t41;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t42;
$t43 = ($l7 < 1);
if ($t43) { break 6; }
F64::run(($l4 + 272) & 0xFFFFFFFF);
break 6;
} while (false);
F889::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 320) & 0xFFFFFFFF);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t44;
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t45;
do {
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 < 1);
if ($t47) { break 1; }
F64::run(($l4 + 320) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
$t48 = ($l7 !== 1);
if ($t48) { break 5; }
$l6 = \unpack('q', \pack('e', ((\unpack('e', \pack('q', $l8))[1]) * (0.75))))[1];
} while (false);
$l5 = 1;
break 4;
} while (false);
F45::run(1391799031, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1391799031, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
} while (false);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 400) & 0xFFFFFFFF;
}
}
