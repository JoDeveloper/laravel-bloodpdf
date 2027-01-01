<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2565 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ((int)(($l1 === 0))) | ((int)(($l3 < 1)));
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = (($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = $l8;
if ($t1) { break 1; }
$t2 = ((281474976710655 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
$t3 = !__ltu64($l5, ((\is_int($v64 = 281474976710656 - $l2) ? $v64 : __sub64(281474976710656, $l2))));
if ($t3) { break 2; }
$l9 = (\is_int($v64 = $l5 + $l2) ? $v64 : __add64($l5, $l2));
$t4 = !(($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l10 = 0;
$l11 = 0;
do {
$t5 = (($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$l12 = (\is_int($v64 = $l4 - $l1) ? $v64 : __sub64($l4, $l1));
$t6 = !__ltu64($l12, ((\is_int($v64 = $l3 + 8) ? $v64 : __add64($l3, 8))));
if ($t6) { break 1; }
$t7 = (($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
$t8 = __ltu64(((\is_int($v64 = $l2 - $l12) ? $v64 : __sub64($l2, $l12))), $l5);
if ($t8) { break 2; }
$l11 = 1;
$l10 = $l12;
} while (false);
F2566::run(($l7 + 48) & 0xFFFFFFFF, $l1, $l2, $l3, $l9, $l6);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t9;
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
do {
$t11 = ($l11 === 0);
if ($t11) { break 1; }
$l4 = (\is_int($v64 = $l1 + $l10) ? $v64 : __add64($l1, $l10));
$t12 = (($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t12) { break 4; }
} while (false);
$l2 = (\is_int($v64 = $l1 + $l2) ? $v64 : __add64($l1, $l2));
$t13 = (($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t13) { break 4; }
F2567::run($l2, $l4, $l5);
$l8 = ((int)(($l1 === 0))) & ((int)(($l12 > -6917529027641081857)));
$l6 = ($l8) ? 0 : $l12;
$l3 = ($l8) ? 0 : $l9;
do {
$t14 = ($l12 < -6917529027641081856);
if ($t14) { break 1; }
$t15 = ((int)(((2147483647 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) | ((int)(($l6 > 2147483647)));
if ($t15) { break 8; }
} while (false);
$l11 = ($l8) ? 1097342 : (($l1 & 0xFFFFFFFF));
$l13 = ($l8) ? 0 : ((((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF));
break 8;
} while (false);
do {
do {
$t16 = ($l2 !== 0);
if ($t16) { break 1; }
F969::run(($l7 + 8) & 0xFFFFFFFF, $l4, $l5, $l6);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t17;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t18;
if (($addr = $l7 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t19;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t20;
break 2;
} while (false);
$t21 = ((281474976710655 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t21) { break 5; }
$t22 = !__ltu64($l5, ((\is_int($v64 = 281474976710656 - $l2) ? $v64 : __sub64(281474976710656, $l2))));
if ($t22) { break 5; }
do {
$l3 = (\is_int($v64 = $l5 + $l2) ? $v64 : __add64($l5, $l2));
$t23 = ((23 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t23) { break 1; }
$t24 = F2568::run($l1, $l2, $l4, 0, ((($l3 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN))) ? $l3 : 8);
$l5 = $t24;
$l6 = 0;
$l12 = 0;
do {
$t25 = (($l3 ^ \PHP_INT_MIN) < (9 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
$t26 = F2568::run($l1, $l2, $l4, 8, __add64((((($l3 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN))) ? $l3 : 16), -8));
$l6 = $t26;
do {
$t27 = !(($l3 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN));
if ($t27) { break 1; }
$l12 = 0;
break 2;
} while (false);
$t28 = F2568::run($l1, $l2, $l4, 16, (\is_int($v64 = $l3 + -16) ? $v64 : __add64($l3, -16)));
$l12 = $t28;
} while (false);
$l2 = (($l3 << (56 & 63)) | $l12) | (PHP_INT_MIN);
$l13 = ((int)(($l5 === 0))) & ((int)(__ltu64(-6917529027641081857, $l2)));
$l3 = ($l13) ? 0 : $l6;
do {
$t29 = __ltu64($l2, -6917529027641081856);
if ($t29) { break 1; }
$t30 = !(($l3 ^ \PHP_INT_MIN) < (2147483648 ^ \PHP_INT_MIN));
if ($t30) { break 9; }
} while (false);
$l6 = ($l13) ? 0 : $l2;
$l11 = ($l13) ? 1097342 : (($l5 & 0xFFFFFFFF));
$l13 = ($l13) ? 0 : ((((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF));
break 2;
} while (false);
F2569::run(($l7 + 32) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t31;
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t32;
F2567::run($l12, $l1, $l2);
F2567::run((\is_int($v64 = $l12 + $l2) ? $v64 : __add64($l12, $l2)), $l4, $l5);
do {
$t33 = ($l6 < -6917529027641081856);
if ($t33) { break 1; }
$t34 = ((int)(((2147483647 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) | ((int)(($l6 > 2147483647)));
if ($t34) { break 8; }
} while (false);
$l11 = ($l12 & 0xFFFFFFFF);
$l13 = 0;
} while (false);
$t35 = $l8;
if ($t35) { break 7; }
$t36 = (((int)((($l1 & 7) === 0))) === 0);
if ($t36) { break 5; }
F16::run(($l1 & 0xFFFFFFFF));
break 7;
} while (false);
F24::run(7, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(476116580, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(476116580, 105);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(7, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(19, 0);
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l11);
__storeI32($l0 + 4, $l13);
__storeI64($l0 + 8, $l3);
__storeI64($l0 + 16, $l6);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
