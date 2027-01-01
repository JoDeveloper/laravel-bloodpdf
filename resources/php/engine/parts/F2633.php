<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2633 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
$t0 = (($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = __ltu64(((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t2), $l3);
if ($t3) { break 1; }
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t5;
$t6 = (((int)(($l7 === 0))) === 0);
if ($t6) { break 1; }
$l3 = 1;
break 4;
} while (false);
$l3 = (\is_int($v64 = $l3 - $l2) ? $v64 : __sub64($l3, $l2));
$t7 = !(($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
$l3 = 0;
$l2 = 0;
break 3;
} while (false);
F49::run(394670053);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = F2584::run((((($l5 < -6917529027641081856)) ? $l1 : $t8) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3, (($l6 < -6917529027641081856)) ? $l4 : $t9, $l7);
$l5 = $t10;
$l1 = (int)((($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
$l2 = ($l1) ? ((\is_int($v64 = $l5 + $l2) ? $v64 : __add64($l5, $l2))) : 0;
$l3 = $l1;
} while (false);
__storeI64($l0 + 8, $l2);
__storeI64($l0, $l3);
}
}
