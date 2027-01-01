<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1711 {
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
$l3 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l2 > 255))) { goto B15; }
$l4 = (namespace\__loadI64($l1 + 8));
if (((((int)(($l4 === 0))) === 0))) { goto B14; }
B15:
$t3 = namespace\__loadI32($l1);
$t4 = namespace\__loadI64($l1 + 8);
$t5 = namespace\__loadI64($l1 + 16);
F1706::run($t3, $t4, $t5);
goto B13;
B14:
namespace\f78(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, 184, $l4, 0, 1136573449);
namespace\__storeI64($l3 + 392, 0);
namespace\__storeI32($l3 + 388, 0);
namespace\__storeI64($l3 + 400, (namespace\__loadI64($l3 + 24)));
namespace\__storeI6432($l3 + 384, (namespace\__loadI64($l3 + 8)));
$l5 = (namespace\__loadI64($l1 + 16));
$l6 = $l4;
$l7 = (namespace\__loadI32($l1));
$l1 = $l7;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B43; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 208) & 0xFFFFFFFF, $l1, 176);
if ((($l5 !== 0))) { goto B49; }
F2483::run(($l3 + 208) & 0xFFFFFFFF);
B49:
$l9 = (namespace\f255(($l3 + 384) & 0xFFFFFFFF, 184, 1136573449));
namespace\__storeI328($l9, 1);
namespace\__copy($__bloodpdfEngineM, ($l9 + 8) & 0xFFFFFFFF, ($l3 + 208) & 0xFFFFFFFF, 176);
$t13 = namespace\__loadI64($l3 + 392);
$l8 = (\is_int($v64 = $t13 + 1) ? $v64 : namespace\__add64($t13, 1));
namespace\__storeI64($l3 + 392, $l8);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = ($l1 + 176) & 0xFFFFFFFF;
continue 1;
}
B43:
$l6 = (namespace\__loadI64(0 + 1299160));
$l10 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l10 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1)))) | ($l6 & -4294967296));
F1706::run($l7, ($l7) ? ((($l5 === 0)) ? $l4 : 0) : $l4, $l5);
namespace\__storeI6432(0 + 1299160, $l6);
$l6 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ((namespace\__mul32((($l4 & 0xFFFFFFFF)), 184)) + 4294967112) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l3 + 400));
$l11 = (namespace\__loadI32($l3 + 384));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === -1))) { goto B81; }
if (((($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B80; }
namespace\f48(568286724, 39);
namespace\__trap();
B81:
F1710::run($l11, $l8, $l5);
goto B13;
B80:
if ((($l5 !== 0))) { goto B92; }
namespace\__store24($l3 + 408, 0, $l8, $l11);
F1707::run(($l3 + 408) & 0xFFFFFFFF, $l8, $l8, 1136573449);
$l5 = (namespace\__loadI64($l3 + 424));
$l8 = (namespace\__loadI64($l3 + 416));
$l11 = (namespace\__loadI32($l3 + 408));
B92:
$l9 = ($l11 + $l1) & 0xFFFFFFFF;
$l7 = (namespace\__loadI328U($l9));
namespace\__storeI328($l9, 0);
if ((($l7 === 0))) { goto B111; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF, 176);
F1709::run($l0, ($l3 + 32) & 0xFFFFFFFF, $l2);
B111:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = ($l1 + 4294967112) & 0xFFFFFFFF;
continue 1;
}
B13:
$__bloodpdfEngineG0 = ($l3 + 432) & 0xFFFFFFFF;
}
}
