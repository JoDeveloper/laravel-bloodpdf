<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F824 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 24) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 152, $l3);
$l4 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 144, $l4);
namespace\__storeI32($l2 + 140, (namespace\__loadI32($l2 + 28)));
$l1 = (namespace\__loadI32($l2 + 24));
namespace\__storeI32($l2 + 136, $l1);
$l5 = 0;
$l6 = (int)(($l3 < -6917529027641081856));
$l4 = ($l6) ? (((($l3 >> 56) & 255)) & 31) : $l4;
if ((($l4 !== 0))) { goto B22; }
$l1 = 0;
$l6 = 1098293;
if ((($l3 < 1))) { goto B29; }
namespace\f64(($l2 + 136) & 0xFFFFFFFF);
$l5 = 0;
B29:
$l3 = 0;
goto B21;
B22:
F155::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 0);
namespace\__storeI32($l2 + 76, 0);
namespace\__storeI64($l2 + 88, (($l3 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI32($l2 + 72, ($l6) ? (($l2 + 136) & 0xFFFFFFFF) : $l1);
namespace\__storeI64($l2 + 80, $l4);
$l3 = (namespace\__loadI64($l2 + 128));
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B43; }
namespace\f574($l2, ($l2 + 72) & 0xFFFFFFFF, 0, $l3, 0, 3370878313);
$l5 = (namespace\__loadI64($l2));
namespace\__storeI64($l2 + 96, $l5);
$l3 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 112, $l3);
$l4 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l2 + 104, $l4);
namespace\__storeI64($l2 + 64, $l3);
namespace\__storeI64($l2 + 48, $l5);
namespace\__storeI64($l2 + 56, $l4);
if ((($l3 > 0))) { goto B62; }
if ((($l3 !== -5764607523034234880))) { goto B61; }
B62:
namespace\f115(($l2 + 48) & 0xFFFFFFFF);
B61:
if ((($l3 < 1))) { goto B70; }
namespace\f64(($l2 + 96) & 0xFFFFFFFF);
B70:
if ((((namespace\__loadI64($l2 + 152)) < 1))) { goto B75; }
namespace\f64(($l2 + 136) & 0xFFFFFFFF);
B75:
$l3 = (namespace\__loadI64($l2 + 64));
$l5 = (namespace\__loadI64($l2 + 56));
$l1 = (namespace\__loadI32($l2 + 52));
$l6 = (namespace\__loadI32($l2 + 48));
goto B21;
B43:
namespace\f48(1685439156, 15);
namespace\__trap();
B21:
namespace\__storeI32($l0, $l6);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
}
}
