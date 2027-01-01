<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F210 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 12, 0);
__storeI32($l2 + 8, 1097374);
__storeI64($l2 + 20, 0);
__storeI32($l2 + 28, 0);
$l3 = \unpack('q', \pack('e', $l1))[1];
$l4 = $l3 & 4503599627370495;
do {
do {
$l5 = (__shru64($l3, 52)) & 2047;
$t0 = ($l5 !== 2047);
if ($t0) { break 1; }
F2109::run(($l2 + 8) & 0xFFFFFFFF, ((__shru64($l3, 63)) & 0xFFFFFFFF), $l4);
break 2;
} while (false);
$l6 = (int)(($l5 === 0));
$l7 = ($l6) ? $l4 : ($l4 | 4503599627370496);
$l8 = __mul64($l7, 625);
do {
do {
do {
do {
$l4 = ($l6) ? -1074 : (__add64($l5, -1075));
$t1 = ($l4 > -5);
if ($t1) { break 1; }
$t2 = __ltu64($l4, -67);
if ($t2) { break 3; }
$l4 = __add64((__shru64($l8, (__sub64(-4, $l4)))), ((__shru64($l8, (__sub64(-5, $l4)))) & 1));
break 2;
} while (false);
do {
do {
do {
$t3 = ($l4 < 60);
if ($t3) { break 1; }
$t4 = ($l7 === 0);
if ($t4) { break 5; }
break 2;
} while (false);
$l5 = __add64($l4, 4);
$t5 = ($l5 === 0);
if ($t5) { break 2; }
$t6 = ((__shru64($l8, (__sub64(60, $l4)))) === 0);
if ($t6) { break 2; }
} while (false);
F2355::run(($l2 + 8) & 0xFFFFFFFF, ((__shru64($l3, 63)) & 0xFFFFFFFF), $l7, $l4);
break 5;
} while (false);
$l4 = $l8 << ($l5 & 63);
} while (false);
$t7 = ($l4 !== 0);
if ($t7) { break 2; }
} while (false);
do {
$t8 = ($l3 > -1);
if ($t8) { break 1; }
F2352::run(($l2 + 8) & 0xFFFFFFFF, 1088501, 2, 1921421463);
break 3;
} while (false);
F2352::run(($l2 + 8) & 0xFFFFFFFF, 1088570, 1, 1921421463);
break 2;
} while (false);
do {
$t9 = __ltu64($l4, 10000000000000000);
if ($t9) { break 1; }
$l5 = __divu64($l4, 10000000000000000);
$t10 = F2356::run(($l5 & 0xFFFFFFFF));
$l6 = $t10;
$l8 = __divu64($l4, 100000000);
$t11 = F2114::run(((__add64((__mul64($l5, 4194967296)), $l8)) & 0xFFFFFFFF));
$l7 = $t11 | 3472328296227680304;
$l5 = ((__ctz32($l6)) & 24);
$l9 = __sub64(32, $l5);
$l10 = $l5 | 32;
$t12 = ($l7 << ($l9 & 63)) | (__shru64((($l6 | 808464432)), $l5));
$l6 = ((__add64((__mul64($l8, 4194967296)), $l4)) & 0xFFFFFFFF);
$t13 = F2114::run($l6);
$l4 = $t13;
$l8 = $l4 | 3472328296227680304;
$l4 = __shru64((__clz64($l4)), 3);
$l4 = ($l6) ? ((__ltu64($l4, 4)) ? $l4 : 4) : 4;
F2357::run(($l2 + 32) & 0xFFFFFFFF, $t12, __add64((__shru64($l7, $l10)), ($l8 << ($l9 & 63))), __shru64($l8, $l10), __sub64(20, (__add64((__shru64($l5, 3)), $l4))), __sub64(4, $l4));
$t14 = __loadI64($l2 + 32);
$l4 = $t14;
$l6 = (int)(($l3 < 0));
$t15 = __loadI64($l2 + 40);
$l5 = $t15;
$t16 = __loadI64($l2 + 48);
$t17 = ($l6) ? (($l4 << (8 & 63)) | 45) : $l4;
$t18 = ($l6) ? (($l5 << (8 & 63)) | (__shru64($l4, 56))) : $l5;
$l4 = $t16;
$t19 = __loadI64($l2 + 56);
F2119::run(($l2 + 8) & 0xFFFFFFFF, $t17, $t18, ($l6) ? (($l4 << (8 & 63)) | (__shru64($l5, 56))) : $l4, __add64($t19, (__shru64($l3, 63))));
break 2;
} while (false);
do {
do {
$t20 = __ltu64(99999999, $l4);
if ($t20) { break 1; }
$t21 = F2114::run(($l4 & 0xFFFFFFFF));
$l5 = $t21;
$l4 = (__ctz64($l5)) & 56;
$l8 = __shru64(($l5 | 3472328296227680304), $l4);
$l5 = __shru64((__clz64($l5)), 3);
$l7 = 0;
$l9 = 8;
break 2;
} while (false);
$l8 = __divu64($l4, 100000000);
$t22 = F2114::run(($l8 & 0xFFFFFFFF));
$l5 = $t22;
$l6 = ((__add64((__mul64($l8, 4194967296)), $l4)) & 0xFFFFFFFF);
$t23 = F2114::run($l6);
$l9 = $t23;
$l7 = $l9 | 3472328296227680304;
$l4 = (__ctz64($l5)) & 56;
$l8 = (($l7 << (8 & 63)) << (($l4 ^ 56) & 63)) | (__shru64(($l5 | 3472328296227680304), $l4));
$l7 = __shru64($l7, $l4);
do {
do {
$t24 = ($l6 === 0);
if ($t24) { break 1; }
$l5 = __shru64((__clz64($l9)), 3);
break 2;
} while (false);
$l5 = __add64((__shru64((__clz64($l5)), 3)), 8);
} while (false);
$l9 = 16;
} while (false);
$t25 = __shru64($l4, 3);
$l4 = (__ltu64($l5, 4)) ? $l5 : 4;
F2357::run(($l2 + 32) & 0xFFFFFFFF, $l8, $l7, 0, __sub64($l9, (__add64($t25, $l4))), __sub64(4, $l4));
$t26 = __loadI64($l2 + 32);
$l4 = $t26;
$l6 = (int)(($l3 < 0));
$t27 = __loadI64($l2 + 40);
$l5 = $t27;
$t28 = __loadI64($l2 + 48);
$t29 = ($l6) ? (($l4 << (8 & 63)) | 45) : $l4;
$t30 = ($l6) ? (($l5 << (8 & 63)) | (__shru64($l4, 56))) : $l5;
$l4 = $t28;
$t31 = __loadI64($l2 + 56);
F2119::run(($l2 + 8) & 0xFFFFFFFF, $t29, $t30, ($l6) ? (($l4 << (8 & 63)) | (__shru64($l5, 56))) : $l4, __add64($t31, (__shru64($l3, 63))));
} while (false);
$t32 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t32);
$t33 = __loadI64($l2 + 16);
__storeI64($l0 + 8, $t33);
$t34 = __loadI64($l2 + 8);
__storeI64($l0, $t34);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
