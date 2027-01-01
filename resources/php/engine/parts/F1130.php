<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1130 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 6);
if ($t1) { break 1; }
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (\is_int($v64 = $t2 + 1) ? $v64 : __add64($t2, 1));
$l2 = 103;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$t3 = ($l1 === 0);
if ($t3) { break 2; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t4 + $l2) & 0xFFFFFFFF;
$l4 = 1;
$l2 = ($l2 + 104) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 === 1);
if ($t6) { break 3; }
continue 1;
}
} while (false);
$l4 = 0;
} while (false);
return $l4;
}
}
