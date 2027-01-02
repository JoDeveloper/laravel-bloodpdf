<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F285 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B15; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B15; }
if (($addr = $l2 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($l5)) { goto B14; }
B15:
namespace\__storeI328($l0, 0);
goto B13;
B14:
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t8;
$l9 = ($l8 & 0xFFFFFFFF);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l7) ? $l3 : $t9;
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l2 = (($l3 * 12) & 0xFFFFFFFF);
$l6 = $l5;
$l11 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B55; }
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l11 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B55; }
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l2) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN)))) { goto B64; }
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l12 < -6917529027641081856));
if ((((($l7) ? (((($l12 >> 56) & 255)) & 31) : $t20) !== $l8))) { goto B64; }
if ((($l8 === 0))) { goto B86; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (((namespace\f21(($l7) ? $l3 : $t23, $l10, $l9)))) { goto B64; }
B86:
$l2 = (namespace\__loadI32($l5 + 8));
if (($l2)) { goto B95; }
namespace\__storeI64($l0 + 12, 0);
namespace\__storeI32($l0 + 8, 1098293);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 20, 0);
namespace\__storeI32($l0 + 28, 0);
goto B13;
B95:
$l12 = $l2;
$l2 = (namespace\__loadI32($l5 + 4));
$l11 = (\is_int($v64 = $l12 + $l2) ? $v64 : namespace\__add64($l12, $l2));
$l6 = (namespace\__loadI64($l1 + 208));
$t30 = namespace\__loadI64($l1 + 200);
$l3 = (int)(($l6 < -6917529027641081856));
$l6 = ($l3) ? (((($l6 >> 56) & 255)) & 31) : $t30;
if (((($l6 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B107; }
$t32 = namespace\__loadI32($l1 + 192);
$l3 = ($l3) ? (($l1 + 192) & 0xFFFFFFFF) : $t32;
$l1 = ($l3 + $l2) & 0xFFFFFFFF;
$t33 = namespace\__loadI328S($l1);
if (((($t33 >= 0x80000000 ? $t33 - 0x100000000 : $t33) <= namespace\__s32(4294967231)))) { goto B54; }
if ((($l11 === $l6))) { goto B125; }
$t36 = namespace\__loadI328S((($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t36 >= 0x80000000 ? $t36 - 0x100000000 : $t36) <= namespace\__s32(4294967231)))) { goto B53; }
B125:
F710::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l12, 3033430771);
$l1 = (namespace\__loadI32($l4 + 8));
$l2 = (namespace\__loadI32($l4 + 12));
$l6 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l0 + 16, $l6);
namespace\__storeI32($l0 + 12, $l2);
namespace\__storeI32($l0 + 8, $l1);
namespace\__storeI328($l0, 1);
goto B13;
B107:
namespace\__storeI64($l0 + 12, 0);
namespace\__storeI32($l0 + 8, 1098293);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 20, 0);
namespace\__storeI32($l0 + 28, 0);
goto B13;
B64:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l2 = ($l2 + 12) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B55:
namespace\__storeI328($l0, 0);
goto B13;
B54:
namespace\f52(1516715385, 110);
namespace\__trap();
B53:
namespace\f52(1516715385, 110);
namespace\__trap();
B13:
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
