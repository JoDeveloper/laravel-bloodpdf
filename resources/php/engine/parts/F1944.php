<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1944 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1) === 0);
if ($t2) { break 1; }
do {
do {
do {
$l6 = ($l1 + 2176) & 0xFFFFFFFF;
$t3 = F378::run($l6, $l2);
$l5 = $t3;
$t4 = (($l5 & 255) !== 1);
if ($t4) { break 1; }
$l2 = (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 2;
} while (false);
F1382::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2, 0);
if (($addr = $l3 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 === 0);
if ($t6) { break 2; }
do {
do {
do {
if (($addr = $l3 + 40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = $t7;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 2; } else { break 1; }
} while (false);
F286::run(($l3 + 40) & 0xFFFFFFFF);
break 4;
} while (false);
$l4 = 1;
__storeI328($l0 + 8, 1);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t9);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t10);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t11);
break 4;
} while (false);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t12);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t13);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t14;
__storeI64($l3 + 24, $l5);
$l7 = ($l3 + 48) & 0xFFFFFFFF;
if (($addr = $l3 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t15;
do {
do {
$t16 = ($l5 > 0);
if ($t16) { break 1; }
$t17 = ($l5 !== -5764607523034234880);
if ($t17) { break 2; }
} while (false);
F73::run(($l3 + 8) & 0xFFFFFFFF);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
} while (false);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F381::run($l6, $t19, $t20, $t21, $l5, $l2);
F621::run(($l1 + 3128) & 0xFFFFFFFF, $l7);
} while (false);
if (($addr = $l1 + 3128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t22;
if (($addr = $l1 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t23;
$t24 = F1724::run((($l5 === 0)) ? 1298688 : $l6, $l5, $l2);
$l8 = $t24;
$t25 = !(($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t25) { break 2; }
__storeI32($l0 + 32, $l2);
__storeI328($l0 + 8, 0);
$l2 = ($l6 + (__mul32((($l8 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF;
if (($addr = $l2 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 24, (float)$t26);
if (($addr = $l2 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 16, (float)$t27);
$l4 = 1;
break 2;
} while (false);
$l4 = 0;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
}
}
