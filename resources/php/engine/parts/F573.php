<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F573 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$l4 = 0;
$l5 = 4294967192;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = ($l3 !== $l4);
if ($t1) { break 1; }
$l4 = $l3;
break 3;
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$t3 = F779::run(($t2 + $l5) & 0xFFFFFFFF, $l1, $l2, 0);
$t4 = (($t3 & 1) === 0);
if ($t4) { continue 1; }
break;
}
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
} while (false);
return (int)((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
}
}
