<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2010 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l1 !== $l2);
if ($t0) { break 1; }
$l2 = $l1;
break 3;
} while (false);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$l0 = ($l0 + 40) & 0xFFFFFFFF;
$t2 = (((int)(($l3 > (0.25)))) === 0);
if ($t2) { continue 1; }
break;
}
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
} while (false);
return (int)((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)));
}
}
