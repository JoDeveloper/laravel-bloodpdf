<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F158 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$t2 = !(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l4) ? $l1 : $t3;
$l7 = ($l6 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = __loadI328S($l7);
$l1 = $t4;
$t5 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) <= __s32(4294967295));
if ($t5) { break 1; }
$l3 = 1;
$l4 = $l1;
break 2;
} while (false);
do {
$t6 = (($l1 & 4294967264) !== 4294967232);
if ($t6) { break 1; }
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t7 = !(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$t8 = __loadI328U((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = ((($l1 & 31) << (6 & 31)) & 0xFFFFFFFF) | ($t8 & 63);
$l3 = 2;
break 2;
} while (false);
do {
$t9 = (($l1 & 4294967280) !== 4294967264);
if ($t9) { break 1; }
$l3 = (\is_int($v64 = $l2 + 2) ? $v64 : __add64($l2, 2));
$t10 = !(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$t11 = __loadI328U((($l7 + 1) & 0xFFFFFFFF));
$t12 = __loadI328U((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = (((($t11 & 63) << (6 & 31)) & 0xFFFFFFFF) | ((($l1 & 15) << (12 & 31)) & 0xFFFFFFFF)) | ($t12 & 63);
$l3 = 3;
break 2;
} while (false);
$l3 = 1;
$l4 = 65533;
$t13 = (($l1 & 4294967288) !== 4294967280);
if ($t13) { break 1; }
$l2 = (\is_int($v64 = $l2 + 3) ? $v64 : __add64($l2, 3));
$t14 = !(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$t15 = __loadI328U((($l7 + 1) & 0xFFFFFFFF));
$t16 = __loadI328U((($l7 + 2) & 0xFFFFFFFF));
$t17 = __loadI328U((($l6 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = ((((($t15 & 63) << (12 & 31)) & 0xFFFFFFFF) | ((($l1 & 7) << (18 & 31)) & 0xFFFFFFFF)) | ((($t16 & 63) << (6 & 31)) & 0xFFFFFFFF)) | ($t17 & 63);
$l3 = 4;
} while (false);
__storeI64($l0 + 8, $l3);
__storeI32($l0, $l4);
return;
} while (false);
F48::run(1740201006, 4);
throw new \RuntimeException('wasm trap: unreachable');
}
}
