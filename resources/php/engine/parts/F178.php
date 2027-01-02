<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F178 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((((99 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B13; }
$l3 = (int)((($l1 ^ \PHP_INT_MIN) < (10 ^ \PHP_INT_MIN)));
F505::run($l0, ((((($l1 << (1 & 63)) | $l3) & 0xFFFFFFFF)) + 1088239) & 0xFFFFFFFF, ($l3) ? 1 : 2, 2286894327);
goto B12;
B13:
if (((($l1 ^ \PHP_INT_MIN) < (10000000000000000 ^ \PHP_INT_MIN)))) { goto B21; }
namespace\__storeI64($l2 + 116, 3472328296227680304);
namespace\__storeI32($l2 + 124, 808464432);
$l4 = namespace\__divu64($l1, 100000000);
$l5 = ((namespace\__add64(((\is_int($v64 = $l4 * 4194967296) ? $v64 : namespace\__mul64($l4, 4194967296))), $l1)) & 0xFFFFFFFF);
$l3 = namespace\__divu($l5, 10000);
$l6 = ((namespace\__mul32((((($l3 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l3 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI32($l2 + 108, ((((($l6 << (8 & 31)) & 0xFFFFFFFF) + (namespace\__mul32(((((($l6 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l1 = namespace\__divu64($l1, 10000000000000000);
$l7 = ((namespace\__add64(((\is_int($v64 = $l1 * 4194967296) ? $v64 : namespace\__mul64($l1, 4194967296))), $l4)) & 0xFFFFFFFF);
$l6 = namespace\__divu($l7, 10000);
$l8 = ((namespace\__mul32((((($l6 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l6 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI32($l2 + 100, ((((($l8 << (8 & 31)) & 0xFFFFFFFF) + (namespace\__mul32(((((($l8 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l3 = ((namespace\__mul32($l3, 4294957296)) + $l5) & 0xFFFFFFFF;
$l3 = ((namespace\__mul32((((($l3 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l3 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI32($l2 + 112, ((((($l3 << (8 & 31)) & 0xFFFFFFFF) + (namespace\__mul32(((((($l3 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l3 = ((namespace\__mul32($l6, 4294957296)) + $l7) & 0xFFFFFFFF;
$l3 = ((namespace\__mul32((((($l3 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l3 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI32($l2 + 104, ((((($l3 << (8 & 31)) & 0xFFFFFFFF) + (namespace\__mul32(((((($l3 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l3 = ($l1 & 0xFFFFFFFF);
$l3 = ((namespace\__mul32((((($l3 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l3 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ((((($l3 << (8 & 31)) & 0xFFFFFFFF) + (namespace\__mul32(((((($l3 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF;
namespace\__storeI32($l2 + 96, $l3);
$l3 = (namespace\__ctz32((($l3 & 4278190079) ^ 825241648))) >> (3 & 31);
F710::run(($l2 + 8) & 0xFFFFFFFF, ((($l2 + 96) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, ((20 - $l3) & 0xFFFFFFFF), 2911014497);
$l1 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 88, $l1);
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 80, $l4);
$l6 = (namespace\__loadI32($l2 + 12));
namespace\__storeI32($l2 + 76, $l6);
$l3 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l2 + 72, $l3);
$l9 = (namespace\__loadI64($l0 + 16));
$t7 = namespace\__loadI64($l0 + 8);
if ((((int)(($l9 !== (PHP_INT_MIN)))) & ((int)((($l9 | $t7) !== 0))))) { goto B20; }
if ((!namespace\__ltu64($l1, -6917529027641081856))) { goto B20; }
namespace\__storeI64($l0 + 16, $l1);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI32($l0, $l3);
goto B12;
B21:
namespace\__storeI64($l2 + 80, 0);
$l4 = (F2731::run($l1));
if (((($l1 ^ \PHP_INT_MIN) < (100000000 ^ \PHP_INT_MIN)))) { goto B77; }
F2732::run(($l2 + 56) & 0xFFFFFFFF, $l1, $l4);
namespace\__storeI64($l2 + 80, (namespace\__loadI64($l2 + 64)));
$l1 = (namespace\__loadI64($l2 + 56));
goto B76;
B77:
$l1 = namespace\__shru64((F2200::run(($l1 & 0xFFFFFFFF))), ((\is_int($v64 = $l4 * 56) ? $v64 : namespace\__mul64($l4, 56))));
B76:
namespace\__storeI64($l2 + 72, $l1);
if ((!(($l4 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN)))) { goto B11; }
F710::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, $l4, 2911014497);
$l1 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 112, $l1);
$l4 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 104, $l4);
$l6 = (namespace\__loadI32($l2 + 36));
namespace\__storeI32($l2 + 100, $l6);
$l3 = (namespace\__loadI32($l2 + 32));
namespace\__storeI32($l2 + 96, $l3);
$l9 = (namespace\__loadI64($l0 + 16));
$t21 = namespace\__loadI64($l0 + 8);
if ((((int)(($l9 !== (PHP_INT_MIN)))) & ((int)((($l9 | $t21) !== 0))))) { goto B106; }
if ((namespace\__ltu64(-6917529027641081857, $l1))) { goto B106; }
namespace\__storeI64($l0 + 16, $l1);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI32($l0, $l3);
goto B12;
B106:
$l6 = (int)(($l1 < -6917529027641081856));
F505::run($l0, ($l6) ? (($l2 + 96) & 0xFFFFFFFF) : $l3, ($l6) ? (((($l1 >> 56) & 255)) & 31) : $l4, 2911014497);
if ((($l1 < 1))) { goto B12; }
if ((((namespace\__loadI64($l2 + 112)) < 1))) { goto B12; }
namespace\f64(($l2 + 96) & 0xFFFFFFFF);
goto B12;
B20:
$l6 = (int)(($l1 < -6917529027641081856));
F505::run($l0, ($l6) ? (($l2 + 72) & 0xFFFFFFFF) : $l3, ($l6) ? (((($l1 >> 56) & 255)) & 31) : $l4, 2911014497);
if ((($l1 < 1))) { goto B12; }
if ((((namespace\__loadI64($l2 + 88)) < 1))) { goto B12; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
B12:
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
return;
B11:
namespace\f48(1455507248, 72);
namespace\__trap();
}
}
