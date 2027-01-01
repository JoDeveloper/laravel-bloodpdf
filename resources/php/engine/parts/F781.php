<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F781 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l4 = ((__mul32((($l2 & 0xFFFFFFFF)), 104)) + 4294967276) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = ($l3 !== 1);
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI32((($t3 + $l4) & 0xFFFFFFFF));
$l5 = $t4;
$t5 = !(($l5 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
$l4 = ($l4 + 4294967192) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = __loadI328U((((($t6 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t8 = ($t7 === 2);
if ($t8) { continue 1; }
break;
}
$s0 = $l3;
return $s0;
} while (false);
F48::run(1600813224, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
