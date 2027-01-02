<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2782 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l2 + 4294967294) & 0xFFFFFFFF;
$l5 = ($l0 + 4294967292) & 0xFFFFFFFF;
$l6 = 320;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B22; }
$l7 = 0;
$l8 = ($l5 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l0 = $l8;
$l9 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 !== 0))) { goto B34; }
$l9 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 1))) { goto B31; }
if ((!(($l1 ^ \PHP_INT_MIN) < (41 ^ \PHP_INT_MIN)))) { goto B20; }
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l0 = (namespace\__loadI32($l8));
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
if ((($l0 === 0))) { continue 1; }
goto B30;
}
B34:
if ((!(($l1 ^ \PHP_INT_MIN) < (41 ^ \PHP_INT_MIN)))) { goto B21; }
$t7 = namespace\__loadI6432U($l0);
$l7 = ($l7 << (32 & 63)) | $t7;
$l10 = namespace\__divu64($l7, 1000000000);
namespace\__storeI6432($l0, $l10);
$l7 = namespace\__add64(((\is_int($v64 = $l10 * -1000000000) ? $v64 : namespace\__mul64($l10, -1000000000))), $l7);
$l0 = ($l0 + 4294967292) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
continue 1;
}
B31:
$l9 = 0;
if (((($l7 ^ \PHP_INT_MIN) < (100000000 ^ \PHP_INT_MIN)))) { goto B29; }
B30:
$l10 = (\is_int($v64 = $l6 + -9) ? $v64 : namespace\__add64($l6, -9));
if ((!(($l10 ^ \PHP_INT_MIN) < (352 ^ \PHP_INT_MIN)))) { goto B19; }
$l1 = namespace\__divu64($l7, 100000000);
namespace\__storeI328((($l2 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF), ((($l1 & 0xFFFFFFFF)) + 48) & 0xFFFFFFFF);
if ((!(($l6 ^ \PHP_INT_MIN) < (353 ^ \PHP_INT_MIN)))) { goto B18; }
$t11 = F2200::run(((namespace\__add64(((\is_int($v64 = $l1 * 4194967296) ? $v64 : namespace\__mul64($l1, 4194967296))), $l7)) & 0xFFFFFFFF));
namespace\__storeI64((((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF), $t11);
$l6 = $l10;
$l1 = $l9;
continue 1;
B29:
$l10 = (F2731::run($l7));
$l9 = (\is_int($v64 = $l6 - $l10) ? $v64 : namespace\__sub64($l6, $l10));
if ((((332 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B82; }
if ((((99 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B88; }
if ((((9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B91; }
namespace\__storeI328((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l7 & 0xFFFFFFFF)) | 48);
goto B16;
B91:
$t16 = namespace\__loadI3216U((((((($l7 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF) + 1277584) & 0xFFFFFFFF));
namespace\__storeI3216((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t16);
goto B16;
B88:
F2743::run($l3, ($l7 & 0xFFFFFFFF), $l10);
$t17 = namespace\__loadI64($l3);
F2785::run($l2, $l9, $t17, $l10);
goto B16;
B82:
if ((((99 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B106; }
if ((((9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B109; }
$l1 = 0;
$l6 = $l9;
if ((((351 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { continue 1; }
namespace\__storeI328((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l7 & 0xFFFFFFFF)) | 48);
$l6 = $l9;
continue 1;
B109:
$l1 = 0;
$l6 = $l9;
if ((((351 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { continue 1; }
$l0 = ($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = ((($l7 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
namespace\__storeI328($l0, (namespace\__loadI328U((($l8 + 1277584) & 0xFFFFFFFF))));
$l6 = 351;
if ((($l9 === 351))) { continue 1; }
$t24 = namespace\__loadI328U((($l8 + 1277585) & 0xFFFFFFFF));
namespace\__storeI328((($l0 + 1) & 0xFFFFFFFF), $t24);
$l6 = $l9;
continue 1;
B106:
$l1 = (\is_int($v64 = 352 - $l9) ? $v64 : namespace\__sub64(352, $l9));
$l0 = (int)(((351 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)));
if (($l0)) { goto B137; }
if (((($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B137; }
F2743::run($l3, ($l7 & 0xFFFFFFFF), $l10);
$t27 = namespace\__loadI64($l3);
F2785::run($l2, $l9, $t27, $l10);
goto B16;
B137:
if (($l0)) { goto B16; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B150; }
if ((((343 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B17; }
B150:
$l0 = ($l4 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B159; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B16; }
namespace\__storeI328((($l2 + ((((\is_int($v64 = $l10 + $l9) ? $v64 : namespace\__add64($l10, $l9))) & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l7 & 0xFFFFFFFF)) | 48);
goto B16;
B159:
$l6 = namespace\__divu64($l7, 100);
$l11 = (namespace\__add64(((\is_int($v64 = $l6 * -100) ? $v64 : namespace\__mul64($l6, -100))), $l7)) << (1 & 63);
$l12 = (\is_int($v64 = $l10 + -2) ? $v64 : namespace\__add64($l10, -2));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B170; }
namespace\__storeI328($l0, (namespace\__loadI328U((((($l11 & 0xFFFFFFFF)) + 1277584) & 0xFFFFFFFF))));
B170:
if ((!namespace\__ltu64(((\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1))), $l1))) { goto B177; }
$t36 = namespace\__loadI328U((((($l11 & 0xFFFFFFFF)) + 1277585) & 0xFFFFFFFF));
namespace\__storeI328((($l0 + 1) & 0xFFFFFFFF), $t36);
B177:
$l0 = ($l0 + 4294967294) & 0xFFFFFFFF;
$l8 = (int)(((99 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)));
$l7 = $l6;
$l10 = $l12;
if ((($l8 === 0))) { goto B16; }
continue 1;
}
B22:
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
$s0 = $l6;
return $s0;
B21:
namespace\f48(28269510, 32);
namespace\__trap();
B20:
namespace\f48(28269510, 63);
namespace\__trap();
B19:
namespace\f48(28269510, 103);
namespace\__trap();
B18:
namespace\f48(28269510, 111);
namespace\__trap();
B17:
$t38 = namespace\__loadI64(((((((((\is_int($v64 = $l10 - $l1) ? $v64 : namespace\__sub64($l10, $l1))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1267328) & 0xFFFFFFFF));
$l7 = namespace\__shru64((F2200::run(((namespace\__divu64($l7, $t38)) & 0xFFFFFFFF))), ((\is_int($v64 = $l1 * 56) ? $v64 : namespace\__mul64($l1, 56))));
if ((((349 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B211; }
F2785::run($l2, $l9, $l7, $l1);
goto B16;
B211:
$l0 = ($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l9 === 350))) { goto B218; }
namespace\__storeI648($l0, $l7);
goto B16;
B218:
namespace\__storeI6416($l0, $l7);
B16:
$l1 = 0;
$l6 = $l9;
continue 1;
}
return $s0;
}
}
