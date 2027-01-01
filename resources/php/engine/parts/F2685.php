<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2685 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (F2614::run($l0, $l1, $l2));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B9; }
$l8 = (namespace\__loadI328U((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l8 === 34))) { goto B14; }
if ((($l8 === 91))) { goto B19; }
if ((($l8 !== 123))) { goto B9; }
$l1 = (F2686::run($l0, $l1, $l7, $l3, 0, $l4, $l5));
goto B7;
B19:
$l1 = (F2687::run($l0, $l1, $l7, $l3, $l4, $l5));
goto B7;
B14:
$l9 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l10 = (F2632::run($l0, $l1, $l9));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B9; }
if ((((namespace\__loadI328U((($l0 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 34))) { goto B9; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B8; }
F685::run($l6, ($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l10 - $l9) ? $v64 : namespace\__sub64($l10, $l9)), 2471786245);
$l1 = (namespace\__loadI64($l6));
$l7 = (namespace\__loadI64($l6 + 8));
$l2 = (namespace\__loadI64($l6 + 16));
$l0 = (namespace\f74($l4, 56, 2471786245));
namespace\__storeI64($l0 + 24, $l2);
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI64($l0 + 8, $l1);
namespace\__storeI328($l0, 3);
$l1 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
goto B7;
B9:
namespace\__storeI64($l6 + 232, $l7);
$t17 = namespace\__loadI64($l5 + 16);
F176::run(($l6 + 24) & 0xFFFFFFFF, $l0, $l1, ($l6 + 232) & 0xFFFFFFFF, $l3, $t17);
$l0 = ((($l6 + 24) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l6 + 24)))) { goto B62; }
namespace\__copy($__bloodpdfEngineM, ($l6 + 104) & 0xFFFFFFFF, $l0, 56);
$t20 = namespace\f74($l4, 56, 2471786245);
namespace\__copy($__bloodpdfEngineM, $t20, ($l6 + 104) & 0xFFFFFFFF, 56);
$l1 = (namespace\__loadI64($l6 + 232));
goto B7;
B62:
namespace\__copy($__bloodpdfEngineM, ($l6 + 160) & 0xFFFFFFFF, $l0, 72);
F182::run(($l6 + 160) & 0xFFFFFFFF);
namespace\__storeI328($l5 + 24, 8);
$l1 = 0;
namespace\__storeI64($l5 + 8, 0);
namespace\__storeI64($l5, $l2);
goto B7;
B8:
namespace\f48(1235893122, 67);
namespace\__trap();
B7:
$__bloodpdfEngineG0 = ($l6 + 240) & 0xFFFFFFFF;
return $l1;
}
}
