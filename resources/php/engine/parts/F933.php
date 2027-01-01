<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F933 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__storeI64($l4 + 140, 0);
namespace\__storeI32($l4 + 136, 1098060);
namespace\__storeI64($l4 + 148, 0);
namespace\__storeI32($l4 + 156, 0);
namespace\f192($l1, ($l4 + 136) & 0xFFFFFFFF);
namespace\f187(($l4 + 136) & 0xFFFFFFFF, 1054413, 3, 493310323);
namespace\__storeI64($l4 + 116, 0);
namespace\__storeI32($l4 + 112, 1098060);
namespace\__storeI64($l4 + 124, 0);
namespace\__storeI32($l4 + 132, 0);
namespace\f192($l1, ($l4 + 112) & 0xFFFFFFFF);
namespace\f187(($l4 + 112) & 0xFFFFFFFF, 1051772, 5, 493310323);
namespace\__storeI64($l4 + 92, 0);
namespace\__storeI32($l4 + 88, 1098060);
namespace\__storeI64($l4 + 100, 0);
namespace\__storeI32($l4 + 108, 0);
namespace\f192($l1, ($l4 + 88) & 0xFFFFFFFF);
namespace\f187(($l4 + 88) & 0xFFFFFFFF, 1055378, 6, 493310323);
namespace\__storeI64($l4 + 68, 0);
namespace\__storeI32($l4 + 64, 1098060);
namespace\__storeI64($l4 + 76, 0);
namespace\__storeI32($l4 + 84, 0);
namespace\f192($l1, ($l4 + 64) & 0xFFFFFFFF);
namespace\f187(($l4 + 64) & 0xFFFFFFFF, 1051941, 4, 493310323);
F928::run($l0, ($l4 + 136) & 0xFFFFFFFF);
F928::run($l0, ($l4 + 112) & 0xFFFFFFFF);
F928::run($l0, ($l4 + 88) & 0xFFFFFFFF);
F928::run($l0, ($l4 + 64) & 0xFFFFFFFF);
namespace\f934(($l4 + 8) & 0xFFFFFFFF, $l2);
$l5 = (namespace\__loadI64($l4 + 24));
$l1 = (namespace\__loadI32($l4 + 8));
$l6 = (namespace\__loadI64($l4 + 16));
if ((namespace\__ltu64(-5, ((\is_int($v64 = $l6 + -5) ? $v64 : namespace\__add64($l6, -5)))))) { goto B45; }
namespace\f325($l1, $l6, $l5);
if ((((namespace\__loadI64($l4 + 80)) < 1))) { goto B51; }
namespace\f64(($l4 + 64) & 0xFFFFFFFF);
B51:
if ((((namespace\__loadI64($l4 + 104)) < 1))) { goto B57; }
namespace\f64(($l4 + 88) & 0xFFFFFFFF);
B57:
if ((((namespace\__loadI64($l4 + 128)) < 1))) { goto B63; }
namespace\f64(($l4 + 112) & 0xFFFFFFFF);
B63:
if ((((namespace\__loadI64($l4 + 152)) < 1))) { goto B43; }
$l0 = ($l4 + 136) & 0xFFFFFFFF;
goto B44;
B45:
F935::run(($l4 + 32) & 0xFFFFFFFF, $l6);
$l7 = (namespace\__loadI64($l4 + 32));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B79; }
$l8 = (namespace\__loadI64($l4 + 56));
$l9 = (namespace\__loadI64($l4 + 48));
$l10 = (namespace\__loadI64($l4 + 40));
F932::run($l0, ($l4 + 136) & 0xFFFFFFFF, ($l1 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l4 + 152)) < 1))) { goto B91; }
namespace\f64(($l4 + 136) & 0xFFFFFFFF);
B91:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B78; }
F932::run($l0, ($l4 + 112) & 0xFFFFFFFF, ($l1 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l4 + 128)) < 1))) { goto B100; }
namespace\f64(($l4 + 112) & 0xFFFFFFFF);
B100:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B77; }
F932::run($l0, ($l4 + 88) & 0xFFFFFFFF, ($l1 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l4 + 104)) < 1))) { goto B109; }
namespace\f64(($l4 + 88) & 0xFFFFFFFF);
B109:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B76; }
F932::run($l0, ($l4 + 64) & 0xFFFFFFFF, ($l1 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l3);
namespace\f325($l1, $l6, $l5);
if ((((namespace\__loadI64($l4 + 80)) < 1))) { goto B43; }
$l0 = ($l4 + 64) & 0xFFFFFFFF;
goto B44;
B79:
namespace\f48(246655161, 82);
namespace\__trap();
B78:
namespace\f48(246655161, 89);
namespace\__trap();
B77:
namespace\f48(246655161, 96);
namespace\__trap();
B76:
namespace\f48(246655161, 103);
namespace\__trap();
B44:
namespace\f64($l0);
B43:
$__bloodpdfEngineG0 = ($l4 + 160) & 0xFFFFFFFF;
}
}
