<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F186 {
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
if (((($l1 ^ \PHP_INT_MIN) < (100 ^ \PHP_INT_MIN)))) { goto B13; }
if (((($l1 ^ \PHP_INT_MIN) < (10000000000000000 ^ \PHP_INT_MIN)))) { goto B17; }
namespace\__storeI64($l2 + 116, 3472328296227680304);
namespace\__storeI32($l2 + 124, 808464432);
$l3 = namespace\__divu64($l1, 100000000);
$l4 = ((namespace\__add64(((\is_int($v64 = $l3 * 4194967296) ? $v64 : namespace\__mul64($l3, 4194967296))), $l1)) & 0xFFFFFFFF);
$l5 = namespace\__divu($l4, 10000);
$l6 = ((namespace\__mul32((((($l5 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l5 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI32($l2 + 108, ((((($l6 << (8 & 31)) & 0xFFFFFFFF) + (namespace\__mul32(((((($l6 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l1 = namespace\__divu64($l1, 10000000000000000);
$l7 = ((namespace\__add64(((\is_int($v64 = $l1 * 4194967296) ? $v64 : namespace\__mul64($l1, 4194967296))), $l3)) & 0xFFFFFFFF);
$l6 = namespace\__divu($l7, 10000);
$l8 = ((namespace\__mul32((((($l6 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l6 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI32($l2 + 100, ((((($l8 << (8 & 31)) & 0xFFFFFFFF) + (namespace\__mul32(((((($l8 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l5 = ((namespace\__mul32($l5, 4294957296)) + $l4) & 0xFFFFFFFF;
$l5 = ((namespace\__mul32((((($l5 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l5 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI32($l2 + 112, ((((($l5 << (8 & 31)) & 0xFFFFFFFF) + (namespace\__mul32(((((($l5 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l5 = ((namespace\__mul32($l6, 4294957296)) + $l7) & 0xFFFFFFFF;
$l5 = ((namespace\__mul32((((($l5 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l5 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI32($l2 + 104, ((((($l5 << (8 & 31)) & 0xFFFFFFFF) + (namespace\__mul32(((((($l5 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l5 = ($l1 & 0xFFFFFFFF);
$l5 = ((namespace\__mul32((((($l5 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l5 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ((((($l5 << (8 & 31)) & 0xFFFFFFFF) + (namespace\__mul32(((((($l5 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF;
namespace\__storeI32($l2 + 96, $l5);
$l5 = (namespace\__ctz32((($l5 & 4278190079) ^ 825241648))) >> (3 & 31);
F685::run(($l2 + 8) & 0xFFFFFFFF, ((($l2 + 96) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF, ((20 - $l5) & 0xFFFFFFFF), 2911014497);
$l1 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 88, $l1);
$l3 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 80, $l3);
$l6 = (namespace\__loadI32($l2 + 12));
namespace\__storeI32($l2 + 76, $l6);
$l5 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l2 + 72, $l5);
$l9 = (namespace\__loadI64($l0 + 16));
$t7 = namespace\__loadI64($l0 + 8);
if ((((int)(($l9 !== (PHP_INT_MIN)))) & ((int)((($l9 | $t7) !== 0))))) { goto B16; }
if ((!namespace\__ltu64($l1, -6917529027641081856))) { goto B16; }
namespace\__storeI64($l0 + 16, $l1);
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI32($l0, $l5);
goto B12;
B17:
namespace\__storeI64($l2 + 80, 0);
$l3 = (F2625::run($l1));
if (((($l1 ^ \PHP_INT_MIN) < (100000000 ^ \PHP_INT_MIN)))) { goto B73; }
F2626::run(($l2 + 56) & 0xFFFFFFFF, $l1, $l3);
namespace\__storeI64($l2 + 80, (namespace\__loadI64($l2 + 64)));
$l1 = (namespace\__loadI64($l2 + 56));
goto B72;
B73:
$l1 = namespace\__shru64((F2157::run(($l1 & 0xFFFFFFFF))), ((\is_int($v64 = $l3 * 56) ? $v64 : namespace\__mul64($l3, 56))));
B72:
namespace\__storeI64($l2 + 72, $l1);
if ((!(($l3 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN)))) { goto B11; }
F685::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, $l3, 2911014497);
$l1 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 112, $l1);
$l3 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 104, $l3);
$l6 = (namespace\__loadI32($l2 + 36));
namespace\__storeI32($l2 + 100, $l6);
$l5 = (namespace\__loadI32($l2 + 32));
namespace\__storeI32($l2 + 96, $l5);
$l9 = (namespace\__loadI64($l0 + 16));
$t21 = namespace\__loadI64($l0 + 8);
if ((((int)(($l9 !== (PHP_INT_MIN)))) & ((int)((($l9 | $t21) !== 0))))) { goto B102; }
if ((namespace\__ltu64(-6917529027641081857, $l1))) { goto B102; }
namespace\__storeI64($l0 + 16, $l1);
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI32($l0, $l5);
goto B12;
B102:
$l6 = (int)(($l1 < -6917529027641081856));
F515::run($l0, ($l6) ? (($l2 + 96) & 0xFFFFFFFF) : $l5, ($l6) ? (((($l1 >> 56) & 255)) & 31) : $l3, 2911014497);
if ((($l1 < 1))) { goto B12; }
if ((((namespace\__loadI64($l2 + 112)) < 1))) { goto B12; }
namespace\f64(($l2 + 96) & 0xFFFFFFFF);
goto B12;
B16:
$l6 = (int)(($l1 < -6917529027641081856));
F515::run($l0, ($l6) ? (($l2 + 72) & 0xFFFFFFFF) : $l5, ($l6) ? (((($l1 >> 56) & 255)) & 31) : $l3, 2911014497);
if ((($l1 < 1))) { goto B12; }
if ((((namespace\__loadI64($l2 + 88)) < 1))) { goto B12; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
goto B12;
B13:
$l5 = (int)((($l1 ^ \PHP_INT_MIN) < (10 ^ \PHP_INT_MIN)));
F515::run($l0, ((((($l1 << (1 & 63)) | $l5) & 0xFFFFFFFF)) + 1088009) & 0xFFFFFFFF, ($l5) ? 1 : 2, 2286894327);
B12:
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
return;
B11:
namespace\f48(1455507248, 72);
namespace\__trap();
}
}
