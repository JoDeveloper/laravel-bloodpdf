<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2731 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$l9 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t1 = ($l8 === $l3);
if ($t1) { break 1; }
$t2 = ($l2 === $l3);
if ($t2) { break 2; }
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t3;
$t4 = ($l12 !== 48);
if ($t4) { break 1; }
$l12 = $l11 & 1;
$l11 = 0;
$t5 = ($l12 === 0);
if ($t5) { break 7; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
__storeI64($l5, $l10);
break 6;
} while (false);
$t6 = ((($l11 | ((int)(($l12 !== 46)))) & 1) === 0);
if ($t6) { break 5; }
$l8 = $l3;
} while (false);
$l3 = 0;
$l13 = 0;
$t7 = ($l8 === $l4);
if ($t7) { break 3; }
$t8 = $l11 & 1;
if ($t8) { break 2; }
$l3 = 0;
$l13 = (\is_int($v64 = $l2 - $l8) ? $v64 : __sub64($l2, $l8));
$l14 = ((($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? 0 : $l13;
$l13 = (\is_int($v64 = $l4 - $l8) ? $v64 : __sub64($l4, $l8));
$l13 = ((($l4 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? 0 : $l13;
$l9 = ($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t9 = ($l13 === $l3);
if ($t9) { break 1; }
$t10 = ($l14 === $l3);
if ($t10) { break 2; }
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 !== 46);
if ($t12) { break 3; }
$l13 = $l3;
} while (false);
__storeI64($l5, (\is_int($v64 = $l10 + $l13) ? $v64 : __add64($l10, $l13)));
break 5;
} while (false);
F48::run(112356019, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
F48::run(112356019, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l7 + 8, 0);
$t13 = F2733::run($l0, 0, 0, $l1, $l2, $l8, $l4, $l5, ($l7 + 8) & 0xFFFFFFFF);
$l13 = $t13;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t14;
} while (false);
__storeI64($l6, $l3);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
$s0 = $l13;
return $s0;
} while (false);
$l11 = 1;
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
return $s0;
}
}
