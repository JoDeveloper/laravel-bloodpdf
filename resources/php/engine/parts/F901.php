<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F901 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$l5 = (int)(($l4 < -6917529027641081856));
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F98::run($l0, ($l5) ? $l1 : $t0, ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t2);
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === $l4);
if ($t3) { break 2; }
do {
$t4 = ($l4 === 0);
if ($t4) { break 1; }
F99::run($l0, 32);
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1813::run($l0, $t5);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F99::run($l0, 93);
}
}
