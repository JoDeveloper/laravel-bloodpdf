<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1724 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l3 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = __loadI32((((($l0 + (__mul32((($l3 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF));
$t3 = ($t2 === $l2);
if ($t3) { break 2; }
} while (false);
$l0 = ($l0 + 72) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = ($l1 !== $l3);
if ($t4) { break 1; }
$s0 = $l1;
return $s0;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 === $l2);
if ($t6) { break 2; }
$l0 = ($l0 + 96) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
return $l3;
}
}
