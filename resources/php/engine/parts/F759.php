<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F759 {
public static function run($l0, $l1) {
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
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI32($l0 + 92));
if ((($l3 === 4294967295))) { goto B14; }
$l4 = (namespace\__loadI64($l1 + 8));
$l5 = $l3;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B14; }
$l6 = (namespace\__loadI32($l1));
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B27; }
$l7 = 0;
goto B26;
B27:
namespace\__store24($l2 + 120, 0, $l4, $l6);
namespace\f149(($l2 + 120) & 0xFFFFFFFF, $l4, $l4, 1108228567);
$l6 = (namespace\__loadI32($l2 + 120));
$l4 = (namespace\__loadI64($l2 + 128));
$l8 = (namespace\__loadI64($l2 + 136));
namespace\__store24($l1, $l8, $l4, $l6);
$l7 = (int)(($l8 === 0));
B26:
$l9 = ($l6 + ((($l3 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI328U($l9));
namespace\__storeI328($l9, 0);
if ((($l10 === 0))) { goto B14; }
$l10 = (namespace\__loadI32($l9 + 108));
namespace\__copy($__bloodpdfEngineM, ($l2 + 21) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF, 99);
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B13; }
if (($l7)) { goto B63; }
$l3 = ($l6 + ((($l3 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
goto B62;
B63:
namespace\__store24($l2 + 120, 0, $l4, $l6);
namespace\f149(($l2 + 120) & 0xFFFFFFFF, $l4, $l4, 1108228567);
$l9 = (namespace\__loadI32($l2 + 120));
$l4 = (namespace\__loadI64($l2 + 128));
namespace\__store24($l1, (namespace\__loadI64($l2 + 136)), $l4, $l9);
$l3 = ($l9 + ((($l3 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3)) !== 1))) { goto B62; }
F761::run($l3);
B62:
namespace\__storeI328($l3, 1);
namespace\__copy($__bloodpdfEngineM, ($l3 + 1) & 0xFFFFFFFF, ($l2 + 14) & 0xFFFFFFFF, 106);
namespace\__storeI32($l3 + 108, $l10);
namespace\__storeI328($l3 + 107, 1);
B14:
$l9 = (namespace\__loadI32($l0 + 32));
$l3 = 0;
$l5 = (namespace\__loadI64($l0 + 40));
$l8 = $l5;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l4))) { goto B101; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B12; }
if ((((namespace\__loadI64($l0 + 48)) !== 0))) { goto B108; }
namespace\__store24($l2 + 120, 0, $l8, $l9);
namespace\f539(($l2 + 120) & 0xFFFFFFFF, $l8, $l8, 1108228567);
$l9 = (namespace\__loadI32($l2 + 120));
$l8 = (namespace\__loadI64($l2 + 128));
namespace\__store24($l0 + 32, (namespace\__loadI64($l2 + 136)), $l8, $l9);
B108:
F759::run(($l9 + $l3) & 0xFFFFFFFF, $l1);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
B101:
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
return;
B13:
namespace\f48(554114283, 29);
namespace\__trap();
B12:
namespace\f48(554114283, 47);
namespace\__trap();
}
}
