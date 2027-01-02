<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F567 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l9 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
namespace\f73(($l9 + 8) & 0xFFFFFFFF, 0, 0, 0, 112, 1, 0, 2060612617);
namespace\__storeI64($l9 + 192, 0);
namespace\__storeI32($l9 + 188, 0);
namespace\__storeI64($l9 + 144, 0);
namespace\__storeI64($l9 + 152, 0);
namespace\__storeI64($l9 + 160, 0);
namespace\__storeI64($l9 + 168, 0);
namespace\__storeI64($l9 + 176, 0);
namespace\__storeI64($l9 + 200, (namespace\__loadI64($l9 + 24)));
namespace\__storeI6432($l9 + 184, (namespace\__loadI64($l9 + 8)));
F1301::run($l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l9 + 168) & 0xFFFFFFFF, ($l9 + 144) & 0xFFFFFFFF, ($l9 + 184) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l9 + 200));
$l6 = (namespace\__loadI32($l9 + 184));
$l11 = (namespace\__loadI64($l9 + 192));
if ((($l11 === 0))) { goto B28; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 32) & 0xFFFFFFFF, $l6, 112);
$l12 = (namespace\__loadI64(0 + 1299352));
$l13 = $l12 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1)))) | ($l12 & -4294967296));
if ((($l10 === 0))) { goto B27; }
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l7 = ($l6 + 144) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l11 === 0))) === 0))) { goto B44; }
$l11 = 0;
goto B27;
B44:
$t9 = namespace\__loadI32($l7);
$t10 = namespace\__loadI64($l7 + 8);
$t11 = namespace\__loadI64($l7 + 16);
namespace\f442($t9, $t10, $t11);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l7 = ($l7 + 112) & 0xFFFFFFFF;
continue 1;
}
B28:
$l11 = (namespace\__loadI64(0 + 1299352));
$l13 = $l11 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1)))) | ($l11 & -4294967296));
namespace\f150($l6, 0, $l10);
namespace\__storeI6432(0 + 1299352, $l11);
F703::run($l0, 0, 0);
goto B26;
B27:
namespace\f150($l6, $l11, $l10);
namespace\__storeI6432(0 + 1299352, $l13);
namespace\__copy($__bloodpdfEngineM, $l0, ($l9 + 32) & 0xFFFFFFFF, 112);
B26:
$__bloodpdfEngineG0 = ($l9 + 208) & 0xFFFFFFFF;
}
}
