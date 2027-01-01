<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1370 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
$t0 = !(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
$l1 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t1 = ($l1 === 0);
if ($t1) { break 1; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l5 < -6917529027641081856));
$t4 = !__ltu64($l1, (($l6) ? (((($l5 >> 56) & 255)) & 31) : $t3));
if ($t4) { break 2; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l6) ? $l0 : $t5;
$l7 = ($l6 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 !== 45);
if ($t7) { break 2; }
do {
$t8 = __loadI328S((($l6 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t8;
$l8 = ($l6 + 4294967287) & 0xFFFFFFFF;
$t9 = (($l8 & 255) >= 37);
if ($t9) { break 1; }
$l4 = (((__shru64(68727865347, ($l8 & 255))) & 0xFFFFFFFF)) ^ 1;
break 3;
} while (false);
do {
$t10 = (((($l6 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t10) { break 1; }
do {
$t11 = __loadI328S((($l7 + 4294967295) & 0xFFFFFFFF));
$l0 = $t11;
$t12 = (((($l0 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t12) { break 1; }
$t13 = (((($l0 + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t13) { break 1; }
$t14 = ($l0 === 45);
if ($t14) { break 1; }
$t15 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < __s32(0));
if ($t15) { break 1; }
$t16 = (((($l0 + 4294967199) & 0xFFFFFFFF) & 255) > 25);
if ($t16) { break 4; }
} while (false);
$l4 = 1;
break 3;
} while (false);
$l4 = 1;
$t17 = (($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) > __s32(4294967295));
if ($t17) { break 2; }
F158::run($l3, $l0, $l1);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($t18 !== 8288));
break 2;
} while (false);
F45::run(1067791399, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}
}
