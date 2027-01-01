<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1778 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = ($l2 >= 49);
if ($t0) { break 1; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (\is_int($v64 = $t1 + 1) ? $v64 : __add64($t1, 1));
$l2 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t2 = (((int)(($l4 === 0))) === 0);
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
$t5 = __loadI32((($l5 + $l2) & 0xFFFFFFFF));
$l6 = $t5;
$t6 = !(($l6 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t8 = __loadI328U((((($t7 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3044) & 0xFFFFFFFF));
$t9 = $t8;
if ($t9) { break 3; }
} while (false);
$l6 = 1;
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$t10 = F1778::run(((($l5 + $l2) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF, $l1, $l3);
$t11 = $t10 & 1;
if ($t11) { break 3; }
continue 1;
}
} while (false);
$l6 = 1;
} while (false);
return $l6;
}
}
