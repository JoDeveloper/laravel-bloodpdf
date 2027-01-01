<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1792 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
F99::run($l0, 47);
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
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
do {
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t4;
$t5 = (((($l3 + 4294967263) & 0xFFFFFFFF) & 255) > 93);
if ($t5) { break 1; }
$l4 = $l3 & 255;
$t6 = ((($l4 + 4294967256) & 0xFFFFFFFF) < 2);
if ($t6) { break 1; }
do {
$t7 = ($l4 + 4294967236) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 3; } elseif ($t7 === 2) { break 2; } else { break 1; }
} while (false);
do {
$t8 = ($l4 + 4294967205) & 0xFFFFFFFF;
if ($t8 === 0) { break 2; } elseif ($t8 === 1) { break 3; } elseif ($t8 === 2) { break 2; } else { break 1; }
} while (false);
do {
$t9 = ($l4 + 4294967173) & 0xFFFFFFFF;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 3; } elseif ($t9 === 2) { break 2; } else { break 1; }
} while (false);
$t10 = ($l4 === 35);
if ($t10) { break 1; }
$t11 = ($l4 === 47);
if ($t11) { break 1; }
$t12 = ($l4 !== 37);
if ($t12) { break 2; }
} while (false);
F99::run($l0, 35);
F1793::run($l0, $l3);
break 2;
} while (false);
F99::run($l0, $l3);
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
