<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F493 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = __loadI328U((($l0 + 3027) & 0xFFFFFFFF));
$t1 = $t0;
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
$t8 = __loadI64((($l0 + 2520) & 0xFFFFFFFF));
$l1 = $t8;
$t9 = __loadI64((($l0 + 2512) & 0xFFFFFFFF));
$t10 = (((int)((((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t9) === 0))) === 0);
if ($t10) { break 1; }
if (($addr = $l0 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (\is_int($v64 = $t11 + 1) ? $v64 : __add64($t11, 1));
$l2 = 240;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$t12 = (((int)(($l1 === 0))) === 0);
if ($t12) { break 1; }
$s0 = 0;
return $s0;
} while (false);
if (($addr = $l0 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t13 + $l2) & 0xFFFFFFFF;
$t14 = __loadI64((($l3 + 184) & 0xFFFFFFFF));
$l4 = $t14;
$t15 = __loadI64((($l3 + 176) & 0xFFFFFFFF));
$t16 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t15) !== 0);
if ($t16) { break 2; }
$t17 = __loadI328U((($l3 + 4294967216) & 0xFFFFFFFF));
$t18 = $t17;
if ($t18) { break 2; }
$t19 = __loadI328U((($l3 + 4294967056) & 0xFFFFFFFF));
$t20 = $t19;
if ($t20) { break 2; }
$l2 = ($l2 + 440) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = ($t21 === 0);
if ($t22) { continue 1; }
break;
}
} while (false);
return 1;
}
}
