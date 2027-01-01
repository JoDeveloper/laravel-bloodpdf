<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1776 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
F99::run($l0, 40);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l3) ? $l1 : $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t3 = ($l2 === 0);
if ($t3) { break 1; }
do {
do {
do {
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t4;
$t5 = ($l3 + 4294967287) & 0xFFFFFFFF;
if ($t5 === 0) { break 4; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 5; } elseif ($t5 === 3) { break 5; } elseif ($t5 === 4) { break 3; } else { break 1; }
} while (false);
do {
$t6 = ((($l3 + 4294967256) & 0xFFFFFFFF) < 2);
if ($t6) { break 1; }
$t7 = ($l3 !== 92);
if ($t7) { break 5; }
} while (false);
F99::run($l0, 92);
break 6;
} while (false);
F98::run($l0, 1055009, 2);
break 6;
} while (false);
F98::run($l0, 1054020, 2);
break 5;
} while (false);
F98::run($l0, 1052225, 2);
break 4;
} while (false);
$t8 = (((($l3 + 4294967264) & 0xFFFFFFFF) & 255) < 95);
if ($t8) { break 2; }
F99::run($l0, 63);
break 3;
} while (false);
F99::run($l0, 41);
return;
} while (false);
F99::run($l0, $l3);
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
}
}
