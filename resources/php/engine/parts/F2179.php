<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2179 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l5 === 352);
if ($t0) { break 2; }
__storeI64((((($l4 + 352) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF), 0);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === 352);
if ($t1) { break 2; }
__storeI64((($l4 + $l5) & 0xFFFFFFFF), 0);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l6 = 1;
__storeI64($l4 + 352, 1);
do {
do {
$t2 = ($l2 <= 0);
if ($t2) { break 1; }
$t3 = __loadI32($l0);
$t4 = __loadI64($l0 + 8);
$t5 = F2173::run($t3, $t4, $l1, $l2);
$l1 = $t5;
break 2;
} while (false);
$t6 = ($l2 > -1);
if ($t6) { break 1; }
$t7 = F2173::run(($l4 + 352) & 0xFFFFFFFF, 44, 1, __sub64(0, $l2));
$l6 = $t7;
} while (false);
$l7 = (($l3 == (INF))) ? 9218868437227405311 : (\unpack('q', \pack('e', $l3))[1]);
$t8 = __loadI64($l0 + 8);
$l8 = $t8;
$t9 = __loadI32($l0);
$l0 = $t9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l7 & 4503599627370495;
$t10 = $l9;
$t11 = $l9 | 4503599627370496;
$l9 = __shru64($l7, 52);
$l5 = (int)(($l9 === 0));
$l10 = ($l5) ? $t10 : $t11;
$l11 = $l10 << (1 & 63);
$t12 = F2177::run($l4, ($l4 + 352) & 0xFFFFFFFF, $l6, $l11 | 1);
$l9 = ($l5) ? -1074 : (__add64($l9, -1075));
$l12 = __add64($l9, -1);
$t13 = F2174::run($l0, $l8, $l1, $l2, $l4, 44, $t12, $l12);
$l5 = __s8_32($t13 & 255);
do {
do {
do {
do {
do {
do {
$t14 = ($l7 === 0);
if ($t14) { break 1; }
$t15 = (__s32($l5) > __s32(4294967295));
if ($t15) { break 1; }
do {
$t16 = ($l10 !== 4503599627370496);
if ($t16) { break 1; }
$t17 = ($l9 > -1074);
if ($t17) { break 3; }
} while (false);
$t18 = F2177::run($l4, ($l4 + 352) & 0xFFFFFFFF, $l6, __add64($l11, -1));
$t19 = F2174::run($l0, $l8, $l1, $l2, $l4, 44, $t18, $l12);
$l5 = $t19;
break 3;
} while (false);
do {
$t20 = (__s32($l5) < __s32(1));
if ($t20) { break 1; }
$t21 = ($l7 === 9218868437227405311);
if ($t21) { break 4; }
$l9 = 1;
break 6;
} while (false);
$t22 = $l5;
if ($t22) { break 4; }
$l7 = __add64(($l7 & 1), $l7);
break 4;
} while (false);
$t23 = F2177::run($l4, ($l4 + 352) & 0xFFFFFFFF, $l6, 18014398509481983);
$t24 = F2174::run($l0, $l8, $l1, $l2, $l4, 44, $t23, __add64($l9, -2));
$l5 = $t24;
} while (false);
do {
$t25 = (__s32((__s8_32($l5 & 255))) >= __s32(0));
if ($t25) { break 1; }
$l9 = -1;
break 4;
} while (false);
$l7 = ($l5 & 255) ? $l7 : ($l7 & -2);
break 2;
} while (false);
$l7 = 9218868437227405312;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 704) & 0xFFFFFFFF;
$s0 = \unpack('e', \pack('q', $l7))[1];
return $s0;
} while (false);
$l7 = __add64($l7, $l9);
continue 1;
}
return $s0;
}
}
