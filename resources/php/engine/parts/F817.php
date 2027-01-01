<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F817 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l3 = 0;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$l0 = ($l0 + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = (((int)(($l1 === 0))) === 0);
if ($t1) { break 1; }
$l3 = 1;
break 3;
} while (false);
do {
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
$t4 = !(($l4 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI328U((((($t5 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3084) & 0xFFFFFFFF));
$t7 = ($t6 !== 2);
if ($t7) { break 3; }
} while (false);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l3;
}
}
