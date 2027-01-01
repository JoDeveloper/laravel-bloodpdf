<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1789 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l1 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
F729::run($l0, (($l2 < (0.01))) ? (0.0) : $l2);
F98::run($l0, 1093922, 3);
if (($addr = $l1 + 611) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = __loadI32((($t1 << (2 & 31)) & 0xFFFFFFFF) + 1225200);
F98::run($l0, $t2, 4);
if (($addr = $l1 + 612) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = __loadI32((($t3 << (2 & 31)) & 0xFFFFFFFF) + 1244432);
F98::run($l0, $t4, 4);
do {
$t5 = __loadI64((($l1 + 552) & 0xFFFFFFFF));
$l3 = $t5;
$t6 = ($l3 === 0);
if ($t6) { break 1; }
F99::run($l0, 91);
$l4 = 0;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l3 === $l4);
if ($t7) { break 2; }
do {
$t8 = ($l4 === 0);
if ($t8) { break 1; }
F99::run($l0, 32);
} while (false);
if (($addr = $l1 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = __loadF64((($t9 + $l5) & 0xFFFFFFFF));
F729::run($l0, $t10);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F98::run($l0, 1093093, 2);
if (($addr = $l1 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F729::run($l0, $t11);
F98::run($l0, 1094801, 3);
} while (false);
}
}
