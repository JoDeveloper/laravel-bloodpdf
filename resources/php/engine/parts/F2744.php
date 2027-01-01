<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2744 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((((int)(($l2 === 0))) === 0))) { goto B10; }
$l2 = 0;
goto B9;
B10:
$l5 = $l0;
$l6 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l6))) { goto B21; }
if ((($l6 === 44))) { goto B20; }
$t3 = namespace\__loadI64($l1);
namespace\f20($l4, $t3, 0, $l3, 0);
$t4 = namespace\__loadI64($l4);
$l8 = (\is_int($v64 = $l7 + $t4) ? $v64 : namespace\__add64($l7, $t4));
namespace\__storeI64($l5, $l8);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$t5 = namespace\__loadI64($l4 + 8);
$l7 = namespace\__add64((((int)((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))))), $t5);
continue 1;
}
B21:
if ((($l7 === 0))) { goto B9; }
if ((!(($l2 ^ \PHP_INT_MIN) < (44 ^ \PHP_INT_MIN)))) { goto B19; }
namespace\__storeI64((($l0 + (((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
goto B9;
B20:
namespace\f48(1198225815, 19);
namespace\__trap();
B19:
namespace\f48(1198225815, 61);
namespace\__trap();
B9:
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l2;
}
}
