<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1495 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
do {
do {
do {
$t0 = ($l1 !== 0);
if ($t0) { break 1; }
$l8 = 0;
$l9 = 0;
$t1 = $l2 & 1;
if ($t1) { break 2; }
break 3;
} while (false);
$t2 = F267::run($l1, 1, 1341242635);
$l8 = ($t2 & 0xFFFFFFFF);
$t3 = (($l2 & 1) === 0);
if ($t3) { break 2; }
$t4 = F267::run($l1, 1, 1341242635);
$l9 = ($t4 & 0xFFFFFFFF);
} while (false);
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t5 = ($l10 !== $l6);
if ($t5) { break 1; }
$l10 = $l1;
$l2 = $l9;
$l5 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t6 = ($l10 === 0);
if ($t6) { break 1; }
$t7 = (((int)(($l4 === 0))) === 0);
if ($t7) { break 2; }
F48::run(670621317, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = ($l1 === 0);
if ($t8) { break 5; }
F85::run($l9);
break 5;
} while (false);
do {
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = $t11;
if ($t12) { break 1; }
__storeI328($l5, 1);
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l2 = ($l5 + (__mul32((($l10 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t13;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t14 = ($l12 !== $l10);
if ($t14) { break 1; }
$l10 = $l11;
continue 3;
} while (false);
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t15;
$l14 = (\is_int($v64 = $l13 + $l10) ? $v64 : __add64($l13, $l10));
$t16 = (($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
do {
$t17 = !(($l14 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
__storeI328((($l9 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1);
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 2;
} while (false);
break;
}
break;
}
F45::run(670621317, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = 0;
$l10 = $l1;
$l2 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l10 === 0);
if ($t18) { break 2; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$t19 = __loadI648U($l2);
$l14 = __add64($l14, ($t19 ^ 1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 24, $l14);
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l8);
__storeF64($l0 + 32, (((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? ($l7 * (__u64tof(((\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1)))))) : (0.0));
}
}
