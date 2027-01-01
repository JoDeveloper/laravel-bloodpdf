<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1813 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l0 + 32) & 0xFFFFFFFF;
if (($addr = $l1 + 3109) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\ord($__bloodpdfEngineM[$addr]));
if (((((($l9 + 4294967295) & 0xFFFFFFFF) & 255) > 1))) { goto B11; }
if (((($l9 & 255) !== 2))) { goto B18; }
F1550::run(($l7 + 64) & 0xFFFFFFFF, $l3, ($l2 + 32) & 0xFFFFFFFF);
goto B17;
B18:
namespace\__storeI64($l7 + 88, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l7 + 80, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l7 + 72, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l7 + 64, (namespace\__loadI64($l3)));
B17:
F1547::run(($l7 + 192) & 0xFFFFFFFF, ($l7 + 64) & 0xFFFFFFFF);
F1402::run(($l7 + 128) & 0xFFFFFFFF, $l5, ($l2 + 64) & 0xFFFFFFFF);
if (((($l9 & 255) !== 2))) { goto B36; }
F1402::run($l7, ($l7 + 128) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
goto B35;
B36:
namespace\__copy($__bloodpdfEngineM, $l7, ($l7 + 128) & 0xFFFFFFFF, 64);
B35:
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l7 + 216)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 208)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l7 + 200)));
namespace\__storeI64($l0, (namespace\__loadI64($l7 + 192)));
namespace\__copy($__bloodpdfEngineM, $l8, $l7, 64);
goto B10;
B11:
$l3 = (F1419::run($l5));
if (($l6 & 1)) { goto B58; }
if (((($l3 & 1) === 0))) { goto B57; }
B58:
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 24, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__copy($__bloodpdfEngineM, $l8, $l5, 64);
goto B10;
B57:
$l3 = (int)(((namespace\__loadI328U($l1 + 3027)) !== 255));
$l10 = (F1814::run(($l1 + 2696) & 0xFFFFFFFF, $l3));
$l11 = (F1814::run(($l1 + 2728) & 0xFFFFFFFF, $l3));
$l12 = (F1814::run(($l1 + 2744) & 0xFFFFFFFF, $l3));
$l13 = (F1814::run(($l1 + 2712) & 0xFFFFFFFF, $l3));
namespace\__storeF64($l7 + 120, $l12);
namespace\__storeF64($l7 + 112, $l11);
namespace\__storeF64($l7 + 104, $l13);
namespace\__storeF64($l7 + 96, $l10);
F1550::run($l0, $l4, ($l7 + 96) & 0xFFFFFFFF);
F1402::run($l8, $l5, ($l7 + 96) & 0xFFFFFFFF);
B10:
$__bloodpdfEngineG0 = ($l7 + 224) & 0xFFFFFFFF;
}
}
