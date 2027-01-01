<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2388 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
do {
if (($addr = $l0 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t0;
if (($addr = $l1 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t1;
$t2 = ($l2 === $l3);
if ($t2) { break 1; }
$s0 = (int)(($l2 > $l3));
return $s0;
} while (false);
do {
if (($addr = $l0 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t3;
if (($addr = $l1 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
$t5 = ($l2 === $l3);
if ($t5) { break 1; }
$s0 = (int)(($l2 > $l3));
return $s0;
} while (false);
do {
if (($addr = $l0 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t6;
if (($addr = $l1 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t7;
$t8 = ($l2 === $l3);
if ($t8) { break 1; }
$s0 = (int)(($l2 > $l3));
return $s0;
} while (false);
do {
if (($addr = $l0 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t9;
if (($addr = $l1 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t10;
$t11 = ($l2 === $l3);
if ($t11) { break 1; }
$s0 = (int)(($l2 > $l3));
return $s0;
} while (false);
do {
if (($addr = $l0 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t12;
if (($addr = $l1 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t13;
$t14 = ($l2 === $l3);
if ($t14) { break 1; }
$s0 = (int)(($l2 > $l3));
return $s0;
} while (false);
do {
if (($addr = $l0 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t15;
if (($addr = $l1 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
$t17 = ($l2 === $l3);
if ($t17) { break 1; }
$s0 = (int)(($l2 > $l3));
return $s0;
} while (false);
if (($addr = $l0 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
return (int)(($t18 > $t19));
}
}
