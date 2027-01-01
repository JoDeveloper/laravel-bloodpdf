<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2536 {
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
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l0 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l6 = ($l5 - $l3) & 0xFFFFFFFF;
if ((($l6 > $l5))) { goto B18; }
if (($addr = $l0 + 572) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l6 = (F2538::run($l0, 1, $t2, 0, $l6, $l3));
if (($addr = $l0 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\unpack('V', $__bloodpdfEngineM, $addr)[1]))) { goto B16; }
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((((127 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B16; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l7 < -6917529027641081856));
$l8 = ($l3) ? (((($l7 >> 56) & 255)) & 31) : $t9;
$l9 = ((($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l2;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ((($l3) ? $l1 : $t10) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 !== $l7))) { goto B51; }
$l7 = $l9;
goto B17;
B51:
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l5 === 38))) { goto B17; }
if ((($l5 === 60))) { goto B17; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B18:
namespace\f45(664811337, 1);
namespace\__trap();
B17:
$l9 = (\is_int($v64 = $l7 + 5) ? $v64 : namespace\__add64($l7, 5));
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B14; }
if (((($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B16; }
if (((((F2286::run($l1, $l7, 1248096)) & 1) === 0))) { goto B16; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B80; }
if (($addr = $l0 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l7 = (\is_int($v64 = $l7 - $l2) ? $v64 : namespace\__sub64($l7, $l2));
F2550::run($l0, $l7);
F2553::run(($l0 + 368) & 0xFFFFFFFF, $l1, $l2, $l7);
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l8 = $l6;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B13; }
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l3 = ($l2 & 0xFFFFFFFF);
if (($addr = $l0 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B99; }
namespace\__store24($l4 + 8, 0, $l2, $l5);
F665::run(($l4 + 8) & 0xFFFFFFFF, $l2, $l2, 1329622675);
$l5 = (namespace\__loadI32($l4 + 8));
$l2 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0 + 272, (namespace\__loadI64($l4 + 24)), $l2, $l5);
B99:
namespace\__storeI32((((($l5 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), $l3);
if (($addr = $l0 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B12; }
$l1 = ($l0 + 272) & 0xFFFFFFFF;
$l11 = ($l0 + 296) & 0xFFFFFFFF;
if (($addr = $l0 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B130; }
namespace\__store24($l4 + 8, 0, $l2, $l5);
F527::run(($l4 + 8) & 0xFFFFFFFF, $l2, $l2, 1329622675);
$l5 = (namespace\__loadI32($l4 + 8));
$l2 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0 + 296, (namespace\__loadI64($l4 + 24)), $l2, $l5);
B130:
namespace\__storeI32((($l5 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
$l3 = (namespace\f74($l1, 28, 1329622675));
namespace\__storeI64($l3 + 20, 562949953421312);
namespace\__storeI6432($l3 + 16, $l7);
namespace\__storeI32($l3 + 12, $l10);
namespace\__storeI64($l3 + 4, -1);
namespace\__storeI32($l3, $l6);
namespace\__storeI32((namespace\f74($l11, 4, 1329622675)), 4294967295);
namespace\__storeI32((namespace\f74(($l0 + 320) & 0xFFFFFFFF, 4, 1329622675)), 4294967295);
B80:
$l2 = $l9;
goto B15;
B16:
$t40 = namespace\__loadI3216U($l0 + 572);
$t41 = F2539::run($l0, $l6, $t40, 0);
B15:
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
B14:
namespace\f45(664811337, 61);
namespace\__trap();
B13:
namespace\f48(664811337, 100);
namespace\__trap();
B12:
namespace\f48(664811337, 108);
namespace\__trap();
}
}
