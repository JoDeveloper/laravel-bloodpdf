<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1736 {
public static function run($l0, $l1, $l2) {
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
$l11 = 0;
$l12 = 0;
$l3 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l2 > 255))) { goto B16; }
$l4 = (namespace\__loadI64($l1 + 8));
if (((((int)(($l4 === 0))) === 0))) { goto B15; }
B16:
$t3 = namespace\__loadI32($l1);
$t4 = namespace\__loadI64($l1 + 8);
$t5 = namespace\__loadI64($l1 + 16);
F1731::run($t3, $t4, $t5);
goto B14;
B15:
F251::run($l3, 192, $l4, 1136573449);
namespace\__storeI64($l3 + 584, 0);
namespace\__storeI32($l3 + 580, 0);
namespace\__storeI64($l3 + 592, (namespace\__loadI64($l3 + 8)));
namespace\__storeI6432($l3 + 576, (namespace\__loadI64($l3)));
$l5 = (namespace\__loadI64($l1 + 16));
$l6 = $l4;
$l7 = (namespace\__loadI32($l1));
$l1 = $l7;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B44; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 392) & 0xFFFFFFFF, $l1, 184);
if ((($l5 !== 0))) { goto B50; }
F2587::run(($l3 + 392) & 0xFFFFFFFF);
B50:
$l9 = (F1649::run(($l3 + 576) & 0xFFFFFFFF, 192, 1136573449));
namespace\__storeI328($l9, 1);
namespace\__copy($__bloodpdfEngineM, ($l9 + 8) & 0xFFFFFFFF, ($l3 + 392) & 0xFFFFFFFF, 184);
$t13 = namespace\__loadI64($l3 + 584);
$l8 = (\is_int($v64 = $t13 + 1) ? $v64 : namespace\__add64($t13, 1));
namespace\__storeI64($l3 + 584, $l8);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = ($l1 + 184) & 0xFFFFFFFF;
continue 1;
}
B44:
$l6 = (namespace\__loadI64(0 + 1299352));
$l10 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l10 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1)))) | ($l6 & -4294967296));
F1731::run($l7, ($l7) ? ((($l5 === 0)) ? $l4 : 0) : $l4, $l5);
namespace\__storeI6432(0 + 1299352, $l6);
$l6 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ((namespace\__mul32((($l4 & 0xFFFFFFFF)), 192)) + 4294967104) & 0xFFFFFFFF;
$l11 = ($l3 + 24) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l3 + 592));
$l12 = (namespace\__loadI32($l3 + 576));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === -1))) { goto B83; }
if (((($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B82; }
namespace\f48(568286724, 39);
namespace\__trap();
B83:
F1735::run($l12, $l8, $l5);
goto B14;
B82:
if ((($l5 !== 0))) { goto B94; }
namespace\__store24($l3 + 600, 0, $l8, $l12);
F1732::run(($l3 + 600) & 0xFFFFFFFF, $l8, $l8, 1136573449);
$l5 = (namespace\__loadI64($l3 + 616));
$l8 = (namespace\__loadI64($l3 + 608));
$l12 = (namespace\__loadI32($l3 + 600));
B94:
$l9 = ($l12 + $l1) & 0xFFFFFFFF;
$l7 = (namespace\__loadI328U($l9));
namespace\__copy($__bloodpdfEngineM, ($l3 + 17) & 0xFFFFFFFF, ($l9 + 1) & 0xFFFFFFFF, 191);
namespace\__storeI328($l9, 0);
if ((($l7 === 0))) { goto B114; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 208) & 0xFFFFFFFF, $l11, 184);
F1734::run($l0, ($l3 + 208) & 0xFFFFFFFF, $l2);
B114:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = ($l1 + 4294967104) & 0xFFFFFFFF;
continue 1;
}
B14:
$__bloodpdfEngineG0 = ($l3 + 624) & 0xFFFFFFFF;
}
}
