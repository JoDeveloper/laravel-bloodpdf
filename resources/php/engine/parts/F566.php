<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F566 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
namespace\f73(($l10 + 8) & 0xFFFFFFFF, 0, 0, 0, 112, 1, 0, 483115785);
namespace\__storeI64($l10 + 176, 0);
namespace\__storeI32($l10 + 172, 0);
namespace\__storeI64($l10 + 144, 0);
namespace\__storeI64($l10 + 152, 0);
namespace\__storeI64($l10 + 160, 0);
namespace\__storeI64($l10 + 184, (namespace\__loadI64($l10 + 24)));
namespace\__storeI6432($l10 + 168, (namespace\__loadI64($l10 + 8)));
F2113::run($l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, ($l10 + 144) & 0xFFFFFFFF, ($l10 + 168) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l10 + 184));
$l7 = (namespace\__loadI32($l10 + 168));
$l12 = (namespace\__loadI64($l10 + 176));
if ((($l12 === 0))) { goto B26; }
namespace\__copy($__bloodpdfEngineM, ($l10 + 32) & 0xFFFFFFFF, $l7, 112);
$l13 = (namespace\__loadI64(0 + 1299352));
$l14 = $l13 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l13 & -4294967296));
if ((($l11 === 0))) { goto B25; }
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l9 = ($l7 + 144) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l12 === 0))) === 0))) { goto B42; }
$l12 = 0;
goto B25;
B42:
$t9 = namespace\__loadI32($l9);
$t10 = namespace\__loadI64($l9 + 8);
$t11 = namespace\__loadI64($l9 + 16);
namespace\f442($t9, $t10, $t11);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l9 = ($l9 + 112) & 0xFFFFFFFF;
continue 1;
}
B26:
$l12 = (namespace\__loadI64(0 + 1299352));
$l14 = $l12 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l12 & -4294967296));
namespace\f150($l7, 0, $l11);
namespace\__storeI6432(0 + 1299352, $l12);
F703::run($l0, 0, 0);
goto B24;
B25:
namespace\f150($l7, $l12, $l11);
namespace\__storeI6432(0 + 1299352, $l14);
namespace\__copy($__bloodpdfEngineM, $l0, ($l10 + 32) & 0xFFFFFFFF, 112);
B24:
$__bloodpdfEngineG0 = ($l10 + 192) & 0xFFFFFFFF;
}
}
