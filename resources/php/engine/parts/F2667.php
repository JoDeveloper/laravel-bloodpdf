<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2667 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l2 + 4294967294) & 0xFFFFFFFF;
$l5 = ($l0 + 4294967292) & 0xFFFFFFFF;
$l6 = ($l2 + 1) & 0xFFFFFFFF;
$l7 = 320;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B23; }
$l8 = 0;
$l9 = ($l5 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l0 = $l9;
$l10 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 !== 0))) { goto B35; }
$l10 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 1))) { goto B32; }
if ((!(($l1 ^ \PHP_INT_MIN) < (41 ^ \PHP_INT_MIN)))) { goto B21; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l0 = (namespace\__loadI32($l9));
$l9 = ($l9 + 4294967292) & 0xFFFFFFFF;
if ((($l0 === 0))) { continue 1; }
goto B31;
}
B35:
if ((!(($l1 ^ \PHP_INT_MIN) < (41 ^ \PHP_INT_MIN)))) { goto B22; }
$t7 = namespace\__loadI6432U($l0);
$l8 = ($l8 << (32 & 63)) | $t7;
$l11 = namespace\__divu64($l8, 1000000000);
namespace\__storeI6432($l0, $l11);
$l8 = namespace\__add64(((\is_int($v64 = $l11 * -1000000000) ? $v64 : namespace\__mul64($l11, -1000000000))), $l8);
$l0 = ($l0 + 4294967292) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
continue 1;
}
B32:
$l10 = 0;
if (((($l8 ^ \PHP_INT_MIN) < (100000000 ^ \PHP_INT_MIN)))) { goto B30; }
B31:
$l11 = (\is_int($v64 = $l7 + -9) ? $v64 : namespace\__add64($l7, -9));
if ((!(($l11 ^ \PHP_INT_MIN) < (352 ^ \PHP_INT_MIN)))) { goto B20; }
$l1 = namespace\__divu64($l8, 100000000);
namespace\__storeI328((($l2 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF), ((($l1 & 0xFFFFFFFF)) + 48) & 0xFFFFFFFF);
if ((($l7 >= 353))) { goto B19; }
$t11 = F2151::run(((namespace\__add64(((\is_int($v64 = $l1 * 4194967296) ? $v64 : namespace\__mul64($l1, 4194967296))), $l8)) & 0xFFFFFFFF));
namespace\__storeI64((((($l2 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF), $t11);
$l7 = $l11;
$l1 = $l10;
continue 1;
B30:
$l11 = (F2616::run($l8));
$l10 = (\is_int($v64 = $l7 - $l11) ? $v64 : namespace\__sub64($l7, $l11));
if ((((332 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B83; }
if ((((99 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B89; }
if ((((9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B92; }
namespace\__storeI328((($l2 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l8 & 0xFFFFFFFF)) | 48);
goto B17;
B92:
$t16 = namespace\__loadI3216U((((((($l8 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF) + 1276688) & 0xFFFFFFFF));
namespace\__storeI3216((($l2 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t16);
goto B17;
B89:
F2628::run($l3, ($l8 & 0xFFFFFFFF), $l11);
$t17 = namespace\__loadI64($l3);
F2670::run($l2, $l10, $t17, $l11);
goto B17;
B83:
if ((((99 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B107; }
if ((((9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B110; }
$l1 = 0;
$l7 = $l10;
if ((((351 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { continue 1; }
namespace\__storeI328((($l2 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l8 & 0xFFFFFFFF)) | 48);
$l7 = $l10;
continue 1;
B110:
$l1 = 0;
$l7 = $l10;
if ((((351 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { continue 1; }
$l0 = ($l10 & 0xFFFFFFFF);
$l9 = ((($l8 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$t22 = namespace\__loadI328U((($l9 + 1276688) & 0xFFFFFFFF));
namespace\__storeI328((($l2 + $l0) & 0xFFFFFFFF), $t22);
$l7 = 351;
if ((($l10 === 351))) { continue 1; }
$t24 = namespace\__loadI328U((($l9 + 1276689) & 0xFFFFFFFF));
namespace\__storeI328((($l6 + $l0) & 0xFFFFFFFF), $t24);
$l7 = $l10;
continue 1;
B107:
$l1 = (\is_int($v64 = 352 - $l10) ? $v64 : namespace\__sub64(352, $l10));
$l0 = (int)(((351 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)));
if (($l0)) { goto B138; }
if (((($l1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B138; }
F2628::run($l3, ($l8 & 0xFFFFFFFF), $l11);
$t27 = namespace\__loadI64($l3);
F2670::run($l2, $l10, $t27, $l11);
goto B17;
B138:
if (($l0)) { goto B17; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B151; }
if ((((343 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B18; }
B151:
$l0 = ($l4 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B160; }
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B17; }
namespace\__storeI328((($l2 + ((((\is_int($v64 = $l11 + $l10) ? $v64 : namespace\__add64($l11, $l10))) & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l8 & 0xFFFFFFFF)) | 48);
goto B17;
B160:
$l7 = namespace\__divu64($l8, 100);
$l12 = (namespace\__add64(((\is_int($v64 = $l7 * -100) ? $v64 : namespace\__mul64($l7, -100))), $l8)) << (1 & 63);
$l13 = (\is_int($v64 = $l11 + -2) ? $v64 : namespace\__add64($l11, -2));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B171; }
namespace\__storeI328($l0, (namespace\__loadI328U((((($l12 & 0xFFFFFFFF)) + 1276688) & 0xFFFFFFFF))));
B171:
if ((!namespace\__ltu64(((\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1))), $l1))) { goto B178; }
$t36 = namespace\__loadI328U((((($l12 & 0xFFFFFFFF)) + 1276689) & 0xFFFFFFFF));
namespace\__storeI328((($l0 + 1) & 0xFFFFFFFF), $t36);
B178:
$l0 = ($l0 + 4294967294) & 0xFFFFFFFF;
$l9 = (int)(((99 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)));
$l8 = $l7;
$l11 = $l13;
if ((($l9 === 0))) { goto B17; }
continue 1;
}
B23:
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
B22:
namespace\f48(28269510, 32);
namespace\__trap();
B21:
namespace\f48(28269510, 63);
namespace\__trap();
B20:
namespace\f48(28269510, 103);
namespace\__trap();
B19:
namespace\f48(28269510, 111);
namespace\__trap();
B18:
$t38 = namespace\__loadI64(((((((((\is_int($v64 = $l11 - $l1) ? $v64 : namespace\__sub64($l11, $l1))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1266432) & 0xFFFFFFFF));
$l8 = namespace\__shru64((F2151::run(((namespace\__divu64($l8, $t38)) & 0xFFFFFFFF))), ((\is_int($v64 = $l1 * 56) ? $v64 : namespace\__mul64($l1, 56))));
if ((((349 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B212; }
F2670::run($l2, $l10, $l8, $l1);
goto B17;
B212:
if ((($l10 === 350))) { goto B218; }
namespace\__storeI648($l2 + 351, $l8);
goto B17;
B218:
namespace\__storeI6416($l2 + 350, $l8);
B17:
$l1 = 0;
$l7 = $l10;
continue 1;
}
return $s0;
}
}
