<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F303 {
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
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 60, 0);
__storeI32($l2 + 56, 309776);
__storeI64($l2 + 68, 0);
__storeI32($l2 + 76, 0);
$l3 = \unpack('q', \pack('e', $l1))[1];
$l4 = $l3 & 4503599627370495;
do {
do {
$l5 = (__shru64($l3, 52)) & 2047;
$t0 = ($l5 !== 2047);
if ($t0) { break 1; }
F1343::run(($l2 + 56) & 0xFFFFFFFF, ((__shru64($l3, 63)) & 0xFFFFFFFF), $l4);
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
F1344::run(($l2 + 56) & 0xFFFFFFFF, ((__shru64($l3, 63)) & 0xFFFFFFFF), $l7, $l4);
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
__storeI64($l2 + 84, 0);
__storeI32($l2 + 80, 309776);
__storeI64($l2 + 92, 0);
__storeI32($l2 + 100, 0);
F301::run(($l2 + 8) & 0xFFFFFFFF, (($l2 + 80) & 0xFFFFFFFF), 301373, 2, 1921421463);
$t9 = __loadI64($l2 + 24);
__storeI64($l2 + 72, $t9);
$t10 = __loadI64($l2 + 16);
__storeI64($l2 + 64, $t10);
$t11 = __loadI64($l2 + 8);
__storeI64($l2 + 56, $t11);
break 3;
} while (false);
__storeI64($l2 + 108, 0);
__storeI32($l2 + 104, 309776);
__storeI64($l2 + 116, 0);
__storeI32($l2 + 124, 0);
F301::run(($l2 + 32) & 0xFFFFFFFF, (($l2 + 104) & 0xFFFFFFFF), 301448, 1, 1921421463);
$t12 = __loadI64($l2 + 48);
__storeI64($l2 + 72, $t12);
$t13 = __loadI64($l2 + 40);
__storeI64($l2 + 64, $t13);
$t14 = __loadI64($l2 + 32);
__storeI64($l2 + 56, $t14);
break 2;
} while (false);
do {
$t15 = __ltu64($l4, 10000000000000000);
if ($t15) { break 1; }
$l8 = __divu64($l4, 100000000);
$l6 = ((__add64((__mul64($l8, 4194967296)), $l4)) & 0xFFFFFFFF);
$t16 = F1345::run($l6);
$l5 = $t16;
$l4 = __divu64($l4, 10000000000000000);
$t17 = F1345::run(((__add64((__mul64($l4, 4194967296)), $l8)) & 0xFFFFFFFF));
$l8 = $t17 | 3472328296227680304;
$l9 = ($l4 & 0xFFFFFFFF);
$l9 = ((__mul32(((__mul32($l9, 5243)) >> (19 & 31)), 4288413697)) + (($l9 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = ((__mul32((((__mul32($l9, 103)) >> (10 & 31)) & 983055), 4294964737)) + (($l9 << (8 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = ((__ctz32($l9)) & 24);
$l7 = __sub64(32, $l4);
$l10 = $l4 | 32;
$t18 = ($l8 << ($l7 & 63)) | (__shru64((($l9 | 808464432)), $l4));
$t19 = __shru64($l8, $l10);
$l8 = $l5 | 3472328296227680304;
$t20 = __shru64($l4, 3);
$l4 = __shru64((__clz64($l5)), 3);
$l4 = ($l6) ? ((__ltu64($l4, 4)) ? $l4 : 4) : 4;
F1346::run(($l2 + 128) & 0xFFFFFFFF, $t18, __add64($t19, ($l8 << ($l7 & 63))), __shru64($l8, $l10), __sub64(20, (__add64($t20, $l4))), __sub64(4, $l4));
$t21 = __loadI64($l2 + 128);
$l4 = $t21;
$l6 = (int)(($l3 < 0));
$t22 = __loadI64($l2 + 136);
$l5 = $t22;
$t23 = __loadI64($l2 + 144);
$t24 = ($l6) ? (($l4 << (8 & 63)) | 45) : $l4;
$t25 = ($l6) ? (($l5 << (8 & 63)) | (__shru64($l4, 56))) : $l5;
$l4 = $t23;
$t26 = __loadI64($l2 + 152);
F1347::run(($l2 + 56) & 0xFFFFFFFF, $t24, $t25, ($l6) ? (($l4 << (8 & 63)) | (__shru64($l5, 56))) : $l4, __add64($t26, (__shru64($l3, 63))));
break 2;
} while (false);
do {
do {
$t27 = __ltu64(99999999, $l4);
if ($t27) { break 1; }
$t28 = F1345::run(($l4 & 0xFFFFFFFF));
$l5 = $t28;
$l8 = (__ctz64($l5)) & 56;
$l4 = __shru64(($l5 | 3472328296227680304), $l8);
$l5 = __shru64((__clz64($l5)), 3);
$l5 = (__ltu64($l5, 4)) ? $l5 : 4;
$l8 = __sub64(8, (__add64((__shru64($l8, 3)), $l5)));
$l7 = 0;
break 2;
} while (false);
$l5 = __divu64($l4, 100000000);
$t29 = F1345::run(($l5 & 0xFFFFFFFF));
$l8 = $t29;
$l6 = ((__add64((__mul64($l5, 4194967296)), $l4)) & 0xFFFFFFFF);
$t30 = F1345::run($l6);
$l10 = $t30;
$l7 = $l10 | 3472328296227680304;
$l5 = (__ctz64($l8)) & 56;
$l4 = (($l7 << (8 & 63)) << (($l5 ^ 56) & 63)) | (__shru64(($l8 | 3472328296227680304), $l5));
$l7 = __shru64($l7, $l5);
$t31 = __shru64($l5, 3);
$l5 = __shru64((__clz64($l10)), 3);
$l5 = ($l6) ? ((__ltu64($l5, 4)) ? $l5 : 4) : 4;
$l8 = __sub64(16, (__add64($t31, $l5)));
} while (false);
F1346::run(($l2 + 128) & 0xFFFFFFFF, $l4, $l7, 0, $l8, __sub64(4, $l5));
$t32 = __loadI64($l2 + 128);
$l4 = $t32;
$l6 = (int)(($l3 < 0));
$t33 = __loadI64($l2 + 136);
$l5 = $t33;
$t34 = __loadI64($l2 + 144);
$t35 = ($l6) ? (($l4 << (8 & 63)) | 45) : $l4;
$t36 = ($l6) ? (($l5 << (8 & 63)) | (__shru64($l4, 56))) : $l5;
$l4 = $t34;
$t37 = __loadI64($l2 + 152);
F1347::run(($l2 + 56) & 0xFFFFFFFF, $t35, $t36, ($l6) ? (($l4 << (8 & 63)) | (__shru64($l5, 56))) : $l4, __add64($t37, (__shru64($l3, 63))));
} while (false);
$t38 = __loadI64($l2 + 72);
__storeI64($l0 + 16, $t38);
$t39 = __loadI64($l2 + 64);
__storeI64($l0 + 8, $t39);
$t40 = __loadI64($l2 + 56);
__storeI64($l0, $t40);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
}
}
