<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1473 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
do {
do {
$t0 = ($l1 <= (0.1));
if ($t0) { break 1; }
$t1 = ($l1 > (1.2));
if ($t1) { break 1; }
do {
$l2 = __sat_s64((\ceil(($l1 * (3.0)))));
$t2 = !__ltu64(((\is_int($v64 = $l2 + -9) ? $v64 : __add64($l2, -9))), -8);
if ($t2) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
return;
} while (false);
$l3 = 0;
$l4 = (\is_int($v64 = 0 - $l2) ? $v64 : __sub64(0, $l2));
$l5 = __fdiv((-0.5), ($l1 * $l1));
$l1 = 0.0;
$l6 = $l2 << (1 & 63);
$l7 = $l6 | 1;
$t3 = F267::run($l7, 8, 2235021993);
$l8 = ($t3 & 0xFFFFFFFF);
$l9 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = (\is_int($v64 = $l4 + $l3) ? $v64 : __add64($l4, $l3));
$t4 = ($l10 > $l2);
if ($t4) { break 2; }
$t5 = (($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t5) { break 4; }
$l11 = (float)$l10;
$t6 = F1755::run($l5 * ($l11 * $l11));
$l11 = $t6;
__storeF64($l9, $l11);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l1 = $l1 + $l11;
continue 1;
}
} while (false);
do {
$t7 = (((int)(($l1 > (0.0)))) === 0);
if ($t7) { break 1; }
$l3 = $l7;
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l3 === 0);
if ($t8) { break 2; }
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9, __fdiv($t9, $l1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 24, $l2);
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l8);
return;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
return;
} while (false);
F48::run(1117510996, 73);
throw new \RuntimeException('wasm trap: unreachable');
}
}
