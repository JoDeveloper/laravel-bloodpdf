<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1599 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l14 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
do {
do {
$t0 = (($l11 & 1) === 0);
if ($t0) { break 1; }
$l15 = $l4;
break 2;
} while (false);
$l16 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$l15 = ((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l4;
$l11 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t1 = ($l15 === $l4);
if ($t1) { break 1; }
$t2 = ($l16 === $l4);
if ($t2) { break 2; }
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 === 32);
if ($t4) { break 3; }
$l15 = $l4;
} while (false);
$l4 = ((($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l15 : $l5;
$l11 = ((((((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t5 = (($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$l5 = $l4;
break 7;
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t6 = !(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t6) { break 5; }
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t7;
$l11 = ($l11 + 4294967292) & 0xFFFFFFFF;
$t8 = ($l17 === 32);
if ($t8) { continue 1; }
break;
}
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
break 5;
} while (false);
F48::run(1786211179, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
F48::run(1786211179, 36);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = 0.0;
if (($addr = $l8 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t9;
if (($addr = $l8 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l20 = ((int)(($l19 == (0.0)))) & ((int)(($t10 !== 1)));
$l21 = ((($l3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l3;
$l16 = ((($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l15;
if (($addr = $l8 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t11;
if (($addr = $l8 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t12;
$l24 = 0;
$l4 = $l15;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l16 === $l4);
if ($t13) { break 2; }
$t14 = ($l21 === $l4);
if ($t14) { break 4; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t15;
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$t16 = F82::run($l17);
$t17 = $t16 & 1;
if ($t17) { continue 1; }
break;
}
do {
$t18 = ($l24 === 0);
if ($t18) { break 1; }
$t19 = F95::run($l0, $l1, $l24, $l17, $l6, $l20, $l22);
$l18 = $l18 + $t19;
} while (false);
$t20 = F1305::run($l0, $l1, $l17, $l6, $l20, $l22);
$l18 = $l18 + ($l19 + $t20);
$l18 = (($l17 === 32)) ? ($l23 + $l18) : $l18;
$l24 = $l17;
continue 2;
} while (false);
break;
}
do {
$t21 = (($l12 & 1) === 0);
if ($t21) { break 1; }
$t22 = F1305::run($l0, $l1, 45, $l6, $l20, $l22);
$l18 = $l18 + ($l19 + $t22);
} while (false);
do {
$t23 = (((int)(($l7 > (0.0)))) === 0);
if ($t23) { break 1; }
if (($addr = $l8 + 3052) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$t25 = (($t24 & 255) !== 3);
if ($t25) { break 1; }
$t26 = $l9 & 1;
if ($t26) { break 1; }
$t27 = $l10 & 1;
if ($t27) { break 1; }
$l4 = (\is_int($v64 = $l16 - $l15) ? $v64 : __sub64($l16, $l15));
$l3 = (\is_int($v64 = $l21 - $l15) ? $v64 : __sub64($l21, $l15));
$l11 = ($l2 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l25 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l4 === 0);
if ($t28) { break 2; }
$t29 = ($l3 === 0);
if ($t29) { break 5; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = __add64($l25, (((int)(($t30 === 32)))));
$l11 = ($l11 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t31 = (((int)(($l7 > $l18))) === 0);
if ($t31) { break 1; }
$t32 = ($l25 === 0);
if ($t32) { break 1; }
$l6 = $l6 * (3.0);
$t33 = $l7 - $l18;
$l7 = __u64tof($l25);
$l19 = __fdiv($t33, $l7);
$l6 = (($l19 > $l6)) ? $l6 : $l19;
$l23 = $l23 + $l6;
$l18 = $l18 + ($l6 * $l7);
} while (false);
$l4 = (\is_int($v64 = $l5 - $l15) ? $v64 : __sub64($l5, $l15));
$t34 = (($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t34) { break 3; }
$t35 = ($l4 <= -1);
if ($t35) { break 4; }
F97::run(($l14 + 24) & 0xFFFFFFFF, ($l4 << (1 & 63)) | 1);
$l4 = (\is_int($v64 = $l16 - $l15) ? $v64 : __sub64($l16, $l15));
$l3 = (\is_int($v64 = $l21 - $l15) ? $v64 : __sub64($l21, $l15));
$l11 = ($l2 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l4 === 0);
if ($t36) { break 2; }
$t37 = ($l3 === 0);
if ($t37) { break 7; }
do {
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t38;
$t39 = ($l17 === 173);
if ($t39) { break 1; }
$t40 = ($l17 === 8203);
if ($t40) { break 1; }
$t41 = ($l17 === 8288);
if ($t41) { break 1; }
F1030::run(($l14 + 24) & 0xFFFFFFFF, (($l17 < 1114112)) ? ((((($l17 + 4294909952) & 0xFFFFFFFF) < 4294965248)) ? $l17 : 65533) : 65533);
} while (false);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l11 = ($l11 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t42 = (($l12 & 1) === 0);
if ($t42) { break 1; }
F99::run(($l14 + 24) & 0xFFFFFFFF, 45);
} while (false);
F264::run($l14, ($l14 + 24) & 0xFFFFFFFF);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t43;
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t44;
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t45;
$t46 = F74::run($l13, 48, 3572422359);
$l11 = $t46;
__storeI328($l11 + 41, $l10 & 1);
__storeI328($l11 + 40, $l9 & 1);
__storeF64($l11 + 32, $l23);
__storeF64($l11 + 24, $l18);
__storeI64($l11 + 16, $l3);
__storeI64($l11 + 8, $l4);
__storeI32($l11 + 4, 0);
__storeI32($l11, $l17);
$__bloodpdfEngineG0 = ($l14 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1296537348, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1713374520, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(271339688, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(271339688, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(271339688, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
