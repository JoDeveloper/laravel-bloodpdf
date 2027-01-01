<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F772 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 3232) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $l0;
$t1 = !(($l7 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
do {
if (($addr = $l4 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI328U((((($t2 + ((($l0 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF));
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$l7 = ($l1 << (32 & 63)) | $l7;
break 2;
} while (false);
do {
do {
$t5 = (($l2 & 1) === 0);
if ($t5) { break 1; }
$t6 = $l3 & 1;
if ($t6) { break 2; }
} while (false);
F497::run(($l6 + 104) & 0xFFFFFFFF, $l4, $l0);
do {
$t7 = $l2 & 1;
if ($t7) { break 1; }
__storeI64($l6 + 2807, 0);
__storeI64($l6 + 2800, 0);
__storeI64($l6 + 864, 0);
__storeI64($l6 + 872, 0);
} while (false);
do {
$t8 = $l3 & 1;
if ($t8) { break 1; }
__storeI64($l6 + 2839, 0);
__storeI64($l6 + 2832, 0);
__storeI64($l6 + 880, 0);
__storeI64($l6 + 888, 0);
} while (false);
$t9 = F139::run($l4, ($l6 + 104) & 0xFFFFFFFF);
$l0 = $t9;
} while (false);
if (($addr = $l5 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = !(($l1 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN));
if ($t11) { break 3; }
__storeI64($l6 + 8, 0);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 24, 0);
__storeI64($l6 + 32, 0);
if (($addr = $l5 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t12 + ((($l1 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l6 + 96, $t13);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l6 + 80, $t14);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l6 + 64, $t15);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l6 + 48, $t16);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $l3 & 1;
__storeF64($l6 + 88, ($l1) ? $t17 : (0.0));
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $l2 & 1;
__storeF64($l6 + 72, ($l2) ? $t18 : (0.0));
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l6 + 56, ($l1) ? $t19 : (0.0));
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l6 + 40, ($l2) ? $t20 : (0.0));
$t21 = F144::run($l5, ($l6 + 8) & 0xFFFFFFFF);
$l7 = ($t21 << (32 & 63)) | $l0;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 3232) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F48::run(1605498479, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1605498479, 66);
throw new \RuntimeException('wasm trap: unreachable');
}
}
