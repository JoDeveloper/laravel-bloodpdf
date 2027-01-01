<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2297 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($l3 & 0xFFFFFFFF);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l7 === 0);
if ($t2) { break 2; }
do {
$t3 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l8 = $t3;
$t4 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
$t5 = ((($l9) ? (((($l8 >> 56) & 255)) & 31) : $t4) !== $l3);
if ($t5) { break 1; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = F21::run(($l9) ? $l6 : $t6, $l1, $l5);
$t8 = ($t7 === 0);
if ($t8) { break 4; }
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F343::run($l0, $l1, 0, $l3, 0);
} while (false);
}
}
