<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1131 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = ($l1 >= 32);
if ($t0) { break 1; }
$l2 = 1;
$t1 = F1130::run($l0);
$t2 = $t1 & 1;
if ($t2) { break 2; }
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = $t3;
if ($t4) { break 1; }
$l3 = ($l1 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (\is_int($v64 = $t5 + 1) ? $v64 : __add64($t5, 1));
$l1 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t6 = ($l4 === 0);
if ($t6) { break 2; }
$l2 = 1;
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$t8 = F1131::run(($t7 + $l1) & 0xFFFFFFFF, $l3);
$t9 = $t8 & 1;
if ($t9) { break 3; }
continue 1;
}
} while (false);
$l2 = 0;
} while (false);
return $l2;
}
}
