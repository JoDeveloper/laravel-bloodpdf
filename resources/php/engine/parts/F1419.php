<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1419 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
do {
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1 = (((int)(($t0 <= (0.0)))) === 0);
if ($t1) { break 1; }
$l1 = 1;
$t2 = __loadI3216S($l0 + 48);
$t3 = (($t2 >= 0x80000000 ? $t2 - 0x100000000 : $t2) < __s32(1));
if ($t3) { break 2; }
} while (false);
do {
$t4 = __loadF32($l0 + 32);
$t5 = ($t4 == (0.0));
if ($t5) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t6 = __loadI3216S($l0 + 56);
$l1 = (int)((($t6 >= 0x80000000 ? $t6 - 0x100000000 : $t6) < __s32(1)));
} while (false);
do {
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t8 = (((int)(($t7 <= (0.0)))) === 0);
if ($t8) { break 1; }
$t9 = __loadI3216S($l0 + 50);
$t10 = (($t9 >= 0x80000000 ? $t9 - 0x100000000 : $t9) < __s32(1));
if ($t10) { break 2; }
} while (false);
do {
$t11 = __loadF32($l0 + 36);
$t12 = ($t11 == (0.0));
if ($t12) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t13 = __loadI3216S($l0 + 58);
$l1 = $l1 & ((int)((($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13) < __s32(1))));
} while (false);
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = (((int)(($t14 <= (0.0)))) === 0);
if ($t15) { break 1; }
$t16 = __loadI3216S($l0 + 52);
$t17 = (($t16 >= 0x80000000 ? $t16 - 0x100000000 : $t16) < __s32(1));
if ($t17) { break 2; }
} while (false);
do {
$t18 = __loadF32($l0 + 40);
$t19 = ($t18 == (0.0));
if ($t19) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t20 = __loadI3216S($l0 + 60);
$l1 = $l1 & ((int)((($t20 >= 0x80000000 ? $t20 - 0x100000000 : $t20) < __s32(1))));
} while (false);
do {
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t22 = (((int)(($t21 <= (0.0)))) === 0);
if ($t22) { break 1; }
$t23 = __loadI3216S($l0 + 54);
$t24 = (($t23 >= 0x80000000 ? $t23 - 0x100000000 : $t23) < __s32(1));
if ($t24) { break 2; }
} while (false);
do {
$t25 = __loadF32($l0 + 44);
$t26 = ($t25 == (0.0));
if ($t26) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t27 = __loadI3216S($l0 + 62);
$l1 = $l1 & ((int)((($t27 >= 0x80000000 ? $t27 - 0x100000000 : $t27) < __s32(1))));
} while (false);
return $l1;
}
}
