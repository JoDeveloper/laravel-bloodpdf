<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2143 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 56) & 0xFFFFFFFF, $l0);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 120, $l3);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l2 + 112, $l4);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 104, $t2);
do {
do {
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$t3 = ($l4 !== 0);
if ($t3) { break 1; }
$t4 = ($l3 < 1);
if ($t4) { break 2; }
F64::run(($l2 + 104) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
$t5 = F887::run(($l2 + 104) & 0xFFFFFFFF, 1229936);
$t6 = $t5 & 1;
if ($t6) { break 1; }
F889::run(($l2 + 40) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t8;
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 >= 1);
if ($t10) { break 2; }
break 3;
} while (false);
do {
$l3 = (\is_int($v64 = $l4 + -2) ? $v64 : __add64($l4, -2));
$t11 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
F67::run(($l2 + 16) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, 0, $l3);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t12;
__storeI64($l2 + 96, $l3);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 88, $t13);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 80, $t14);
do {
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F64::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
F889::run($l2, ($l2 + 80) & 0xFFFFFFFF);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t17;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
do {
$t19 = ($l3 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 80) & 0xFFFFFFFF);
} while (false);
$l1 = (($l5 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l4))[1]);
break 4;
} while (false);
F45::run(61489255, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
$l1 = (($l3 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l4))[1]);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
return $l1;
}
}
