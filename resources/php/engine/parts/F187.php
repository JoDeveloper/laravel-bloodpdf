<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F187 {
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
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
$t0 = __ltu64($l1, 100);
if ($t0) { break 1; }
do {
do {
$t1 = __ltu64($l1, 10000000000000000);
if ($t1) { break 1; }
__storeI64($l2 + 116, 3472328296227680304);
__storeI32($l2 + 124, 808464432);
$l3 = __divu64($l1, 100000000);
$l4 = ((__add64((__mul64($l3, 4194967296)), $l1)) & 0xFFFFFFFF);
$l5 = __divu($l4, 10000);
$l6 = ((__mul32(((__mul32($l5, 5243)) >> (19 & 31)), 4288413697)) + (($l5 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l2 + 108, ((((($l6 << (8 & 31)) & 0xFFFFFFFF) + (__mul32((((__mul32($l6, 103)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l1 = __divu64($l1, 10000000000000000);
$l7 = ((__add64((__mul64($l1, 4194967296)), $l3)) & 0xFFFFFFFF);
$l6 = __divu($l7, 10000);
$l8 = ((__mul32(((__mul32($l6, 5243)) >> (19 & 31)), 4288413697)) + (($l6 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l2 + 100, ((((($l8 << (8 & 31)) & 0xFFFFFFFF) + (__mul32((((__mul32($l8, 103)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l5 = ((__mul32($l5, 4294957296)) + $l4) & 0xFFFFFFFF;
$l5 = ((__mul32(((__mul32($l5, 5243)) >> (19 & 31)), 4288413697)) + (($l5 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l2 + 112, ((((($l5 << (8 & 31)) & 0xFFFFFFFF) + (__mul32((((__mul32($l5, 103)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l5 = ((__mul32($l6, 4294957296)) + $l7) & 0xFFFFFFFF;
$l5 = ((__mul32(((__mul32($l5, 5243)) >> (19 & 31)), 4288413697)) + (($l5 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l2 + 104, ((((($l5 << (8 & 31)) & 0xFFFFFFFF) + (__mul32((((__mul32($l5, 103)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l5 = ($l1 & 0xFFFFFFFF);
$l5 = ((__mul32(((__mul32($l5, 5243)) >> (19 & 31)), 4288413697)) + (($l5 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ((((($l5 << (8 & 31)) & 0xFFFFFFFF) + (__mul32((((__mul32($l5, 103)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF;
__storeI32($l2 + 96, $l5);
$l5 = (__ctz32((($l5 & 4278190079) ^ 825241648))) >> (3 & 31);
F645::run(($l2 + 8) & 0xFFFFFFFF, ((($l2 + 96) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF, ((20 - $l5) & 0xFFFFFFFF), 2911014497);
$t2 = __loadI64($l2 + 24);
$l1 = $t2;
__storeI64($l2 + 88, $l1);
$t3 = __loadI64($l2 + 16);
$l3 = $t3;
__storeI64($l2 + 80, $l3);
$t4 = __loadI32($l2 + 12);
$l6 = $t4;
__storeI32($l2 + 76, $l6);
$t5 = __loadI32($l2 + 8);
$l5 = $t5;
__storeI32($l2 + 72, $l5);
$t6 = __loadI64($l0 + 16);
$l9 = $t6;
$t7 = __loadI64($l0 + 8);
$t8 = ((int)(($l9 !== (PHP_INT_MIN)))) & ((int)((($l9 | $t7) !== 0)));
if ($t8) { break 2; }
$t9 = !__ltu64($l1, -6917529027641081856);
if ($t9) { break 2; }
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l5);
break 4;
} while (false);
__storeI64($l2 + 80, 0);
$t10 = F2613::run($l1);
$l3 = $t10;
do {
do {
$t11 = __ltu64($l1, 100000000);
if ($t11) { break 1; }
F2614::run(($l2 + 56) & 0xFFFFFFFF, $l1, $l3);
$t12 = __loadI64($l2 + 64);
__storeI64($l2 + 80, $t12);
$t13 = __loadI64($l2 + 56);
$l1 = $t13;
break 2;
} while (false);
$t14 = F2117::run(($l1 & 0xFFFFFFFF));
$l1 = __shru64($t14, (__mul64($l3, 56)));
} while (false);
__storeI64($l2 + 72, $l1);
$t15 = !__ltu64($l3, 17);
if ($t15) { break 4; }
F645::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, $l3, 2911014497);
$t16 = __loadI64($l2 + 48);
$l1 = $t16;
__storeI64($l2 + 112, $l1);
$t17 = __loadI64($l2 + 40);
$l3 = $t17;
__storeI64($l2 + 104, $l3);
$t18 = __loadI32($l2 + 36);
$l6 = $t18;
__storeI32($l2 + 100, $l6);
$t19 = __loadI32($l2 + 32);
$l5 = $t19;
__storeI32($l2 + 96, $l5);
do {
$t20 = __loadI64($l0 + 16);
$l9 = $t20;
$t21 = __loadI64($l0 + 8);
$t22 = ((int)(($l9 !== (PHP_INT_MIN)))) & ((int)((($l9 | $t21) !== 0)));
if ($t22) { break 1; }
$t23 = __ltu64(-6917529027641081857, $l1);
if ($t23) { break 1; }
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l5);
break 4;
} while (false);
$l6 = (int)(($l1 < -6917529027641081856));
F472::run($l0, ($l6) ? (($l2 + 96) & 0xFFFFFFFF) : $l5, ($l6) ? ((__shru64($l1, 56)) & 31) : $l3, 2911014497);
$t24 = ($l1 < 1);
if ($t24) { break 3; }
$t25 = __loadI64($l2 + 112);
$t26 = ($t25 < 1);
if ($t26) { break 3; }
F64::run(($l2 + 96) & 0xFFFFFFFF);
break 3;
} while (false);
$l6 = (int)(($l1 < -6917529027641081856));
F472::run($l0, ($l6) ? (($l2 + 72) & 0xFFFFFFFF) : $l5, ($l6) ? ((__shru64($l1, 56)) & 31) : $l3, 2911014497);
$t27 = ($l1 < 1);
if ($t27) { break 2; }
$t28 = __loadI64($l2 + 88);
$t29 = ($t28 < 1);
if ($t29) { break 2; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
$l5 = (int)(__ltu64($l1, 10));
F472::run($l0, ((((($l1 << (1 & 63)) | $l5) & 0xFFFFFFFF)) + 1087395) & 0xFFFFFFFF, ($l5) ? 1 : 2, 2286894327);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1455507248, 72);
throw new \RuntimeException('wasm trap: unreachable');
}
}
