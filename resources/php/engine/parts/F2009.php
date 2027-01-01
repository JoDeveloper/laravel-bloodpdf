<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2009 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 1;
do {
$t0 = F2013::run($l0);
$t1 = $t0 & 1;
if ($t1) { break 1; }
if (($addr = $l0 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
if (($addr = $l0 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4;
if ($t5) { break 1; }
if (($addr = $l0 + 1016) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 1; }
if (($addr = $l0 + 680) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = $t8;
if ($t9) { break 1; }
if (($addr = $l0 + 3109) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 === 3);
if ($t11) { break 1; }
do {
$t12 = F1419::run(($l0 + 760) & 0xFFFFFFFF);
$t13 = $t12 & 1;
if ($t13) { break 1; }
if (($addr = $l0 + 3027) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = (((($t14 + 4294967295) & 0xFFFFFFFF) & 255) > 253);
if ($t15) { break 1; }
if (($addr = $l0 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t17 = (((int)(($t16 > (0.0)))) === 0);
if ($t17) { break 1; }
if (($addr = $l0 + 2707) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = (((($t18 + 4294967295) & 0xFFFFFFFF) & 255) >= 254);
if ($t19) { break 1; }
$s0 = 1;
return $s0;
} while (false);
if (($addr = $l0 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (\is_int($v64 = $t20 + 1) ? $v64 : __add64($t20, 1));
$l3 = 240;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t21 = (((int)(($l2 === 0))) === 0);
if ($t21) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l1 = 1;
if (($addr = $l0 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t22 + $l3) & 0xFFFFFFFF;
$t23 = __loadI328U((($l4 + 4294967216) & 0xFFFFFFFF));
$t24 = $t23;
if ($t24) { break 2; }
$t25 = __loadI328U((($l4 + 4294967056) & 0xFFFFFFFF));
$t26 = $t25;
if ($t26) { break 2; }
$l3 = ($l3 + 440) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = ($t27 === 0);
if ($t28) { continue 1; }
break;
}
} while (false);
return $l1;
}
}
