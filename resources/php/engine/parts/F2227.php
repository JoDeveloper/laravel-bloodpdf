<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2227 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = !(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 2; }
$l4 = (($l2 >> 13) & 2251799813685247);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = !(($l4 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t2) { break 3; }
$l5 = $l2 & 8191;
$l6 = (\is_int($v64 = 8192 - $l5) ? $v64 : __sub64(8192, $l5));
$l7 = (\is_int($v64 = $l3 - $l2) ? $v64 : __sub64($l3, $l2));
$l6 = ((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l6 : $l7;
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t3 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
$t5 = __ltu64($l4, ((\is_int($v64 = $l6 + $l5) ? $v64 : __add64($l6, $l5))));
if ($t5) { break 4; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1626::run($l0, (($l4 === 0)) ? 1298688 : (($t6 + (((($l5 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
$l2 = (\is_int($v64 = $l6 + $l2) ? $v64 : __add64($l6, $l2));
continue 1;
}
} while (false);
return;
} while (false);
F48::run(131740957, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(131740957, 22);
throw new \RuntimeException('wasm trap: unreachable');
}
}
