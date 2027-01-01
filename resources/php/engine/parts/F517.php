<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F517 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
if (($addr = $l1 + 824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t0;
$t1 = $l4;
if ($t1) { break 1; }
if (($addr = $l1 + 888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
if (($addr = $l1 + 952) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4;
if ($t5) { break 1; }
if (($addr = $l1 + 1904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
F1601::run($l0, (($l5 === 0)) ? 1298688 : $t6, $l5, $l2, ($l1 + 1184) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l1 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
F78::run(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, 56, (\is_int($v64 = $l6 + 3) ? $v64 : __add64($l6, 3)), 0, 3864769737);
__storeI64($l3 + 96, 0);
__storeI32($l3 + 92, 0);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 104, $t9);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l3 + 88, $t10);
do {
$t11 = ($l4 === 0);
if ($t11) { break 1; }
$t12 = F74::run(($l3 + 88) & 0xFFFFFFFF, 56, 3864769737);
__copy($__bloodpdfEngineM, $t12, ($l1 + 832) & 0xFFFFFFFF, 56);
} while (false);
do {
if (($addr = $l1 + 888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = F74::run(($l3 + 88) & 0xFFFFFFFF, 56, 3864769737);
__copy($__bloodpdfEngineM, $t15, ($l1 + 896) & 0xFFFFFFFF, 56);
} while (false);
do {
do {
do {
if (($addr = $l1 + 952) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = $t16;
if ($t17) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l7 = ($l1 + 960) & 0xFFFFFFFF;
$l5 = 0;
$l4 = 0;
break 2;
} while (false);
$l4 = 1;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t18 = $l4;
if ($t18 === 0) { break 1; } elseif ($t18 === 1) { break 2; } else { break 2; }
} while (false);
$t19 = F74::run(($l3 + 88) & 0xFFFFFFFF, 56, 3864769737);
__copy($__bloodpdfEngineM, $t19, $l7, 56);
$l4 = 1;
continue 2;
} while (false);
do {
do {
$t20 = ($l5 === $l6);
if ($t20) { break 1; }
if (($addr = $l1 + 1904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, ($t21 + (__mul32((($l5 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, 56);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l7 = ($l3 + 32) & 0xFFFFFFFF;
break 2;
} while (false);
if (($addr = $l3 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t22;
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t23;
F1601::run($l0, (($l5 === 0)) ? 1298688 : $l4, $l5, $l2, ($l1 + 1184) & 0xFFFFFFFF);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 === 0);
if ($t25) { break 3; }
F85::run($l4);
break 3;
} while (false);
$l4 = 0;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
