<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2967 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F786::run(($l0 + 2320) & 0xFFFFFFFF);
F787::run(($l0 + 1616) & 0xFFFFFFFF);
F2110::run(($l0 + 1304) & 0xFFFFFFFF);
F2958::run(($l0 + 2144) & 0xFFFFFFFF);
F3140::run(($l0 + 1896) & 0xFFFFFFFF);
F2969::run(($l0 + 2616) & 0xFFFFFFFF);
F3141::run(($l0 + 2640) & 0xFFFFFFFF);
F3142::run(($l0 + 2664) & 0xFFFFFFFF);
F73::run(($l0 + 2688) & 0xFFFFFFFF);
F3091::run(($l0 + 2712) & 0xFFFFFFFF);
F502::run(($l0 + 2488) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 2752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
if (($addr = $l0 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
$l3 = ($l0 + 2736) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
if (($addr = $l0 + 2736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2349::run(($l1 + 56) & 0xFFFFFFFF, $t4, $l2, $l2, 16, 8, 1);
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2752, $t7);
__storeI64($l0 + 2744, $l4);
__storeI32($l0 + 2740, 0);
__storeI6432($l0 + 2736, $l2);
} while (false);
F3024::run(($l0 + 2760) & 0xFFFFFFFF);
F2850::run(($l0 + 2784) & 0xFFFFFFFF);
F3143::run($l0);
F2309::run(($l0 + 2808) & 0xFFFFFFFF);
F3144::run(($l0 + 2832) & 0xFFFFFFFF);
F3145::run(($l0 + 2856) & 0xFFFFFFFF);
F3017::run(($l0 + 664) & 0xFFFFFFFF);
F2971::run(($l0 + 2880) & 0xFFFFFFFF);
F3068::run(($l0 + 2904) & 0xFFFFFFFF);
F2857::run(($l0 + 2928) & 0xFFFFFFFF);
F3146::run(($l0 + 2952) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 2992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 === 0);
if ($t9) { break 1; }
do {
if (($addr = $l0 + 2984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t10;
$t11 = ($l2 !== 0);
if ($t11) { break 1; }
$l3 = ($l0 + 2976) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
if (($addr = $l0 + 2976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2349::run(($l1 + 32) & 0xFFFFFFFF, $t12, $l2, $l2, 16, 8, 1);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t13;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2992, $t15);
__storeI64($l0 + 2984, $l4);
__storeI32($l0 + 2980, 0);
__storeI6432($l0 + 2976, $l2);
} while (false);
F3060::run(($l0 + 3000) & 0xFFFFFFFF);
F3147::run(($l0 + 3024) & 0xFFFFFFFF);
F500::run(($l0 + 3048) & 0xFFFFFFFF);
F3148::run(($l0 + 3072) & 0xFFFFFFFF);
F3108::run(($l0 + 3096) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 === 0);
if ($t17) { break 1; }
do {
if (($addr = $l0 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t18;
$t19 = ($l2 !== 0);
if ($t19) { break 1; }
$l0 = ($l0 + 3120) & 0xFFFFFFFF;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
if (($addr = $l0 + 3120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2349::run(($l1 + 8) & 0xFFFFFFFF, $t20, $l2, $l2, 24, 4, 1);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t21;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t22;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3136, $t23);
__storeI64($l0 + 3128, $l4);
__storeI32($l0 + 3124, 0);
__storeI6432($l0 + 3120, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 80) & 0xFFFFFFFF;
}
}
