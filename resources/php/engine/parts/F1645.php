<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1645 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = F378::run($l2, $l3);
$l5 = $t0;
$t1 = (($l5 & 255) !== 1);
if ($t1) { break 1; }
$l6 = (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 2;
} while (false);
$l6 = 0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$t3 = ((65534 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t4;
__storeI64($l4 + 40, $l8);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 32, $t5);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 24, $t6);
do {
do {
$t7 = ($l8 > 0);
if ($t7) { break 1; }
$t8 = ($l8 !== -5764607523034234880);
if ($t8) { break 2; }
} while (false);
F73::run(($l4 + 24) & 0xFFFFFFFF);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t9;
} while (false);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t10;
$l10 = 0;
do {
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t11;
$l3 = (int)(($l8 < -6917529027641081856));
$l5 = ($l3) ? (((($l8 >> 56) & 255)) & 31) : $l11;
$t12 = ($l5 === 0);
if ($t12) { break 1; }
$l12 = ($l3) ? (($l4 + 24) & 0xFFFFFFFF) : $l9;
$t13 = __loadI648U($l12);
$t14 = __loadI648U((($l12 + ((((($l5 >> 1) & 9223372036854775807)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t15 = __loadI648U((((($l12 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l13 = __add64((__add64((__add64(((\is_int($v64 = $l5 * 67) ? $v64 : __mul64($l5, 67))), $t13)), ((\is_int($v64 = $t14 * 31) ? $v64 : __mul64($t14, 31))))), ((\is_int($v64 = $t15 * 7) ? $v64 : __mul64($t15, 7))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l13 & 255;
$l3 = ($l13 & 0xFFFFFFFF);
$t16 = __loadI3216U((((($l3 << (1 & 31)) & 0xFFFFFFFF) + 1222728) & 0xFFFFFFFF));
$l6 = $t16;
$t17 = ($l6 === 0);
if ($t17) { break 2; }
do {
$t18 = __loadI648U((($l3 + 1223240) & 0xFFFFFFFF));
$t19 = ($l5 !== $t18);
if ($t19) { break 1; }
do {
$t20 = !__ltu64(((\is_int($v64 = $l5 + $l6) ? $v64 : __add64($l5, $l6))), 421);
if ($t20) { break 1; }
$t21 = F867::run(($l6 + 1075328) & 0xFFFFFFFF, $l5, $l12, $l5);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 2; }
$t23 = __loadI32((((($l3 << (2 & 31)) & 0xFFFFFFFF) + 1221704) & 0xFFFFFFFF));
$l10 = $t23;
break 4;
} while (false);
F48::run(1121493290, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 1;
}
} while (false);
$l6 = ($l7 & 0xFFFFFFFF);
$t24 = F74::run($l1, 4, 2425056533);
__storeI32($t24, $l10);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t25;
__storeI64($l4 + 16, $l5);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t26);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t27);
do {
do {
$t28 = ($l5 > 0);
if ($t28) { break 1; }
$t29 = ($l5 !== -5764607523034234880);
if ($t29) { break 2; }
} while (false);
F73::run($l4);
} while (false);
$t30 = F74::run($l0, 24, 2425056533);
$l3 = $t30;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t31);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t32);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t33);
if (($addr = $l4 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F381::run($l2, $l9, $t34, $l11, $l8, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l6;
}
}
