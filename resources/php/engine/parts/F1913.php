<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1913 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l11 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l8 = ((((__mul32((($l10 & 0xFFFFFFFF)), 28)) + $l8) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = (((int)(($l10 === 0))) === 0);
if ($t0) { break 1; }
$l9 = 0;
$l10 = 0;
break 3;
} while (false);
$t1 = !(($l11 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t1) { break 3; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l12 = ($l8 + 2) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l13 = $t2;
$l8 = ($l8 + 4294967268) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = F1907::run($l1, $l2, $l3, $l4, $l5, $l6, $l7, $l13, $t3);
$t5 = $t4 & 1;
if ($t5) { continue 1; }
break;
}
$l9 = 1;
} while (false);
__storeI64($l0 + 8, $l10);
__storeI64($l0, $l9);
return;
} while (false);
F48::run(1166406561, 25);
throw new \RuntimeException('wasm trap: unreachable');
}
}
