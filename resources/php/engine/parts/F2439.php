<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2439 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI32($l1 + 96));
$l7 = (namespace\__loadI3216U($l1 + 100));
if ((($l7 === 0))) { goto B16; }
$l8 = $l7;
$l9 = $l6;
$l10 = (namespace\__loadI64($l2 + 216));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B25; }
$t5 = F1157::run($l2, $l9);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B25:
$l6 = ($l10 & 0xFFFFFFFF);
B16:
$l11 = 4294967295;
$l12 = (namespace\__loadI32($l1 + 92));
if ((($l12 === 4294967295))) { goto B39; }
$l8 = (namespace\__loadI64($l3 + 8));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B39; }
$t10 = namespace\__loadI32($l3);
namespace\__copy($__bloodpdfEngineM, ($l5 + 128) & 0xFFFFFFFF, ($t10 + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF, 696);
F595::run(($l5 + 128) & 0xFFFFFFFF);
$t11 = namespace\f74($l3, 696, 3836362177);
namespace\__copy($__bloodpdfEngineM, $t11, ($l5 + 128) & 0xFFFFFFFF, 696);
$l11 = ($l8 & 0xFFFFFFFF);
B39:
$l12 = 0;
$l9 = 0;
if ((($l4 <= 255))) { goto B58; }
$l10 = 0;
$l13 = 0;
goto B57;
B58:
$l12 = 0;
$l10 = 0;
$l13 = 0;
$l8 = (namespace\__loadI64((($l1 + 40) & 0xFFFFFFFF)));
if ((($l8 === 0))) { goto B57; }
namespace\f78($l5, 0, 0, 0, 104, $l8, 0, 3836362177);
namespace\__storeI64($l5 + 832, 0);
namespace\__storeI32($l5 + 828, 0);
namespace\__storeI64($l5 + 840, (namespace\__loadI64($l5 + 16)));
namespace\__storeI6432($l5 + 824, (namespace\__loadI64($l5)));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32($l1 + 32));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B82; }
F2439::run(($l5 + 24) & 0xFFFFFFFF, $l12, $l2, $l3, $l4);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
namespace\f113(($l5 + 824) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
continue 1;
}
B82:
$l9 = (namespace\__loadI64($l5 + 840));
$l10 = (namespace\__loadI64($l5 + 832));
$l12 = (namespace\__loadI32($l5 + 828));
$l13 = (namespace\__loadI32($l5 + 824));
B57:
namespace\__storeI32($l0 + 92, $l11);
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l1 + 24)));
namespace\__storeI3216($l0 + 102, (namespace\__loadI3216U($l1 + 102)));
namespace\__storeI32($l0 + 88, (namespace\__loadI32($l1 + 88)));
namespace\__storeI64($l0 + 80, (namespace\__loadI64($l1 + 80)));
$l14 = (namespace\__loadF64($l1 + 72));
$l15 = (namespace\__loadF64($l1 + 64));
$l16 = (namespace\__loadF64($l1 + 56));
namespace\__storeI3216($l0 + 100, $l7);
namespace\__storeI32($l0 + 96, $l6);
namespace\__storeF64($l0 + 56, $l16);
namespace\__storeF64($l0 + 64, $l15);
namespace\__storeF64($l0 + 72, $l14);
namespace\__storeI32($l0 + 32, $l13);
namespace\__storeI32($l0 + 36, $l12);
namespace\__storeI64($l0 + 40, $l10);
namespace\__storeI64($l0 + 48, $l9);
$__bloodpdfEngineG0 = ($l5 + 848) & 0xFFFFFFFF;
}
}
