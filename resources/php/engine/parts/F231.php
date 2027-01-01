<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F231 {
public static function run($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$l6 = ($l1 & 0xFFFFFFFF);
$t0 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l7 = $t0;
$t1 = ($l7 > -6917529027641081857);
if ($t1) { break 1; }
$l8 = ((($l7 >> 56) & 255)) & 31;
$l9 = $l1;
break 2;
} while (false);
$t2 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l8 = $t2;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
} while (false);
do {
do {
do {
$t4 = ($l7 > -6917529027641081857);
if ($t4) { break 1; }
$t5 = ((23 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$t6 = __ltu64(((\is_int($v64 = 23 - $l8) ? $v64 : __sub64(23, $l8))), $l3);
if ($t6) { break 1; }
F2567::run((\is_int($v64 = $l8 + $l1) ? $v64 : __add64($l8, $l1)), $l2, $l3);
$t7 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l8 = (((\is_int($v64 = $l8 + $l3) ? $v64 : __add64($l8, $l3))) << (56 & 63)) | (PHP_INT_MIN);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t8;
$l10 = ((int)(__ltu64(-6917529027641081857, $l8))) & ((int)(($l3 === 0)));
$l1 = ($l10) ? 0 : $t7;
do {
$t9 = __ltu64($l8, -6917529027641081856);
if ($t9) { break 1; }
$t10 = !(($l1 ^ \PHP_INT_MIN) < (2147483648 ^ \PHP_INT_MIN));
if ($t10) { break 3; }
} while (false);
$l11 = ($l10) ? 1097342 : (($l3 & 0xFFFFFFFF));
$l12 = ($l10) ? 0 : ((((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF));
$t11 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l8 = ($l10) ? 0 : (($t11 & 72057594037927935) | $l8);
break 3;
} while (false);
F2565::run(($l5 + 8) & 0xFFFFFFFF, $l9, $l8, $l7, $l2, $l3, $l4);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t12;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t13;
if (($addr = $l5 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t14;
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t15;
break 2;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l11);
__storeI32($l0 + 4, $l12);
__storeI64($l0 + 8, $l1);
__storeI64($l0 + 16, $l8);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
