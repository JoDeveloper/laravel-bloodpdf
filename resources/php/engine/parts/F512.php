<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F512 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
namespace\f78($l10, 0, 0, 0, 104, 1, 0, 483115785);
namespace\__storeI64($l10 + 160, 0);
namespace\__storeI32($l10 + 156, 0);
namespace\__storeI64($l10 + 128, 0);
namespace\__storeI64($l10 + 136, 0);
namespace\__storeI64($l10 + 144, 0);
namespace\__storeI64($l10 + 168, (namespace\__loadI64($l10 + 16)));
namespace\__storeI6432($l10 + 152, (namespace\__loadI64($l10)));
F2072::run($l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, ($l10 + 128) & 0xFFFFFFFF, ($l10 + 152) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l10 + 168));
$l7 = (namespace\__loadI32($l10 + 152));
$l12 = (namespace\__loadI64($l10 + 160));
if ((($l12 === 0))) { goto B26; }
namespace\__copy($__bloodpdfEngineM, ($l10 + 24) & 0xFFFFFFFF, $l7, 104);
$l13 = (namespace\__loadI64(0 + 1298456));
$l14 = $l13 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l13 & -4294967296));
if ((($l11 === 0))) { goto B25; }
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l9 = ($l7 + 136) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l12 === 0))) === 0))) { goto B42; }
$l12 = 0;
goto B25;
B42:
$t9 = namespace\__loadI32($l9);
$t10 = namespace\__loadI64($l9 + 8);
$t11 = namespace\__loadI64($l9 + 16);
namespace\f473($t9, $t10, $t11);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l9 = ($l9 + 104) & 0xFFFFFFFF;
continue 1;
}
B26:
$l12 = (namespace\__loadI64(0 + 1298456));
$l14 = $l12 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l12 & -4294967296));
namespace\f153($l7, 0, $l11);
namespace\__storeI6432(0 + 1298456, $l12);
F632::run($l0, 0, 0);
goto B24;
B25:
namespace\f153($l7, $l12, $l11);
namespace\__storeI6432(0 + 1298456, $l14);
namespace\__copy($__bloodpdfEngineM, $l0, ($l10 + 24) & 0xFFFFFFFF, 104);
B24:
$__bloodpdfEngineG0 = ($l10 + 176) & 0xFFFFFFFF;
}
}
