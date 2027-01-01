<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1346 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? $l0 : $t0;
do {
do {
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t2;
$l3 = (\is_int($v64 = $l6 + -6) ? $v64 : __add64($l6, -6));
$t3 = ((6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
do {
do {
do {
$t4 = ($l3 & 0xFFFFFFFF);
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 4; } elseif ($t4 === 2) { break 4; } elseif ($t4 === 3) { break 3; } elseif ($t4 === 4) { break 4; } elseif ($t4 === 5) { break 4; } elseif ($t4 === 6) { break 2; } else { break 1; }
} while (false);
$t5 = F21::run($l5, 1055564, 6);
$t6 = $t5;
if ($t6) { break 3; }
$s0 = 12;
return $s0;
} while (false);
$t7 = F21::run($l5, 1052484, 12);
$t8 = $t7;
if ($t8) { break 2; }
$s0 = 13;
return $s0;
} while (false);
$t9 = F21::run($l5, 1059156, 9);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
} while (false);
$t11 = F289::run($l0);
$t12 = $t11 & 1;
if ($t12) { break 1; }
do {
do {
$t13 = ($l6 !== 5);
if ($t13) { break 1; }
$t14 = F21::run($l5, 1057026, 5);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$t16 = F290::run($l0);
$t17 = $t16 & 1;
if ($t17) { break 1; }
$l0 = 0;
break 3;
} while (false);
$l0 = 4;
break 2;
} while (false);
$l0 = 8;
} while (false);
return ((($l2 & 255) ? 2 : 0) | ((int)((($l1 & 65535) > 599)))) | $l0;
}
}
