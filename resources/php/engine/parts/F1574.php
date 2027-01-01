<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1574 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$t0 = F70::run($l9);
__storeI32($l1 + 656, $t0);
__storeI3216($l2 + 272, 0);
__storeI32($l2 + 264, $l3);
__storeI64($l2 + 8, 0);
__storeI64($l2, 4607182418800017408);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 32, 0);
__storeI64($l2 + 24, 4607182418800017408);
__storeI64($l2 + 40, 0);
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t1;
if (($addr = $l2 + 864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t2;
do {
if (($addr = $l2 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 === 0);
if ($t4) { break 1; }
__storeI64($l2 + 248, 0);
} while (false);
$l11 = $l9 | $l3;
$l12 = ($l1 + 568) & 0xFFFFFFFF;
F721::run($l12);
__fill($__bloodpdfEngineM, $l12, 0, 59);
do {
if (($addr = $l1 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 === 0);
if ($t6) { break 1; }
__storeI64($l1 + 640, 0);
} while (false);
$l9 = ($l1 + 632) & 0xFFFFFFFF;
$l3 = $l11 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l8 === 0);
if ($t7) { break 2; }
$t8 = __loadF64((($l7 + 16) & 0xFFFFFFFF));
$l13 = $t8;
$t9 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$l14 = $t9;
$t10 = __loadI6432U($l7);
$l15 = $t10;
do {
$t11 = ($l3 === 0);
if ($t11) { break 1; }
F98::run($l9, 1094917, 14);
} while (false);
F98::run($l9, 1094001, 2);
do {
do {
$t12 = ($l14 != (0.0));
if ($t12) { break 1; }
$t13 = ($l13 == (0.0));
if ($t13) { break 2; }
} while (false);
F98::run($l9, 1093623, 8);
F1444::run($l9, $l14, -$l13, 1221160);
} while (false);
F1422::run($l9, 1221376, $l15);
F98::run($l9, 1094834, 6);
do {
$t14 = ($l3 === 0);
if ($t14) { break 1; }
F98::run($l9, 1094912, 4);
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t15;
$t16 = ($l8 === 0);
if ($t16) { break 1; }
do {
do {
$t17 = (($l11 & 1) === 0);
if ($t17) { break 1; }
F98::run($l9, 1094917, 14);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1117::run(($l2 + 280) & 0xFFFFFFFF, $l2, $l9, $l12, $t18, $l8, 0, $l8, $l4, $l5, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, $l10, 0, $t19);
F1118::run(0, 0, 0);
F1119::run($l12, $l9);
F98::run($l9, 1094912, 4);
break 2;
} while (false);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1117::run(($l2 + 280) & 0xFFFFFFFF, $l2, $l9, $l12, $t20, $l8, 0, $l8, $l4, $l5, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, $l10, 0, $t21);
F1118::run(0, 0, 0);
F1119::run($l12, $l9);
} while (false);
F452::run($l6, 0);
} while (false);
F1125::run($l2);
if (($addr = $l1 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t23;
$l9 = (($l8 === 0)) ? 1298688 : $t22;
do {
$t24 = (($l10 & 1) === 0);
if ($t24) { break 1; }
F1575::run($l0, $l9, $l8, ($l2 + 280) & 0xFFFFFFFF);
return;
} while (false);
F1576::run($l0, $l9, $l8);
}
}
