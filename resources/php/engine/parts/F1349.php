<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1349 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
do {
do {
$t0 = ($l1 === $l2);
if ($t0) { break 1; }
do {
$t1 = (($l1 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l2 = (\is_int($v64 = $l1 + -3) ? $v64 : __add64($l1, -3));
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l5 < -6917529027641081856));
$t4 = !__ltu64($l2, (($l6) ? (((($l5 >> 56) & 255)) & 31) : $t3));
if ($t4) { break 3; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI328U((((($l6) ? $l0 : $t5) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = ($t6 !== 226);
if ($t7) { break 1; }
F158::run(($l3 + 16) & 0xFFFFFFFF, $l0, $l2);
if (($addr = $l3 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
$t9 = ($l6 === 8212);
if ($t9) { break 2; }
$t10 = ($l6 === 8288);
if ($t10) { break 2; }
} while (false);
$l2 = (\is_int($v64 = $l1 + 3) ? $v64 : __add64($l1, 3));
$t11 = (($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t11) { break 3; }
$l4 = 1;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t12;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = !__ltu64($l2, ((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t13));
if ($t14) { break 1; }
F158::run($l3, $l0, $l2);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($t15 !== 8288));
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F48::run(589654777, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(589654777, 41);
throw new \RuntimeException('wasm trap: unreachable');
}
}
