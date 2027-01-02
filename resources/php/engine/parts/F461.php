<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F461 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l0 + 8) & 0xFFFFFFFF;
$l7 = ($l1 + 32) & 0xFFFFFFFF;
if (((((namespace\f66($l7, 1241304)) & 1) === 0))) { goto B12; }
namespace\__storeI32($l5 + 28, 0);
$l8 = (namespace\__loadI64($l1 + 48));
namespace\__storeI64($l5 + 40, (($l8 === 0)) ? 0 : -5764607523034234880);
$t3 = namespace\__loadI32($l1 + 32);
$l9 = (int)(($l8 < -6917529027641081856));
namespace\__storeI32($l5 + 24, ($l9) ? $l7 : $t3);
$t4 = namespace\__loadI64($l1 + 40);
$l8 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $t4;
namespace\__storeI64($l5 + 32, $l8);
if ((($l8 === 0))) { goto B10; }
namespace\f574($l5, ($l5 + 24) & 0xFFFFFFFF, 1, $l8, 0, 3676685193);
$l10 = (namespace\__loadI64($l5));
namespace\__storeI64($l5 + 72, $l10);
$l8 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l5 + 88, $l8);
$l11 = (namespace\__loadI64($l5 + 8));
namespace\__storeI64($l5 + 80, $l11);
namespace\__storeI64($l5 + 64, $l8);
namespace\__storeI64($l5 + 48, $l10);
namespace\__storeI64($l5 + 56, $l11);
if ((($l8 > 0))) { goto B43; }
if ((($l8 !== -5764607523034234880))) { goto B42; }
B43:
namespace\f115(($l5 + 48) & 0xFFFFFFFF);
B42:
if ((($l8 < 1))) { goto B51; }
namespace\f64(($l5 + 72) & 0xFFFFFFFF);
B51:
$t12 = namespace\__loadI32($l2 + 80);
$t13 = namespace\__loadI64((($l2 + 88) & 0xFFFFFFFF));
$l8 = (F583::run($l2, $t12, $t13, ($l5 + 48) & 0xFFFFFFFF));
$t15 = namespace\__loadI64($l2 + 112);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B11; }
$l2 = ((namespace\__loadI32($l2 + 104)) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((($l2 === 0))) { goto B11; }
$l2 = (namespace\__loadI32($l2));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B67; }
namespace\__storeI328($l0 + 40, 1);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l6, (namespace\__loadI64($l1)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l6 + 24, (namespace\__loadI64($l1 + 24)));
namespace\__storeI32($l0 + 72, (namespace\__loadI32($l1 + 56)));
$l1 = ($l3 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l0 + 56, (namespace\__loadF64($l1)));
namespace\__storeI32($l0 + 48, (namespace\__loadI32($l1 + 8)));
if ((((namespace\__loadI64($l5 + 64)) < 1))) { goto B9; }
namespace\f64(($l5 + 48) & 0xFFFFFFFF);
goto B9;
B67:
namespace\f48(1838342596, 21);
namespace\__trap();
B12:
$l8 = (namespace\__loadI64((($l1 + 48) & 0xFFFFFFFF)));
$t31 = namespace\__loadI64((($l1 + 40) & 0xFFFFFFFF));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t31) === 0))) { goto B98; }
$l2 = ($l0 + 48) & 0xFFFFFFFF;
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l2, (namespace\__loadI64($l7)));
$l8 = (namespace\__loadI64($l0 + 64));
if ((($l8 > 0))) { goto B112; }
if ((($l8 !== -5764607523034234880))) { goto B111; }
B112:
namespace\f115($l2);
B111:
namespace\__storeI328($l0 + 40, 0);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l6, (namespace\__loadI64($l1)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l6 + 24, (namespace\__loadI64($l1 + 24)));
namespace\__storeI32($l0 + 72, (namespace\__loadI32($l1 + 56)));
goto B9;
B98:
namespace\__storeI328($l0, 0);
goto B9;
B11:
namespace\__storeI328($l0, 0);
if ((((namespace\__loadI64($l5 + 64)) < 1))) { goto B9; }
namespace\f64(($l5 + 48) & 0xFFFFFFFF);
goto B9;
B10:
namespace\f48(1838342596, 7);
namespace\__trap();
B9:
$__bloodpdfEngineG0 = ($l5 + 96) & 0xFFFFFFFF;
}
}
