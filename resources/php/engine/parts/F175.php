<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F175 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2245::run(($l2 + 24) & 0xFFFFFFFF);
$t0 = namespace\__loadI64($l2 + 24);
$t1 = namespace\__loadI64($l2 + 32);
F2272::run(($l2 + 8) & 0xFFFFFFFF, $l1, 1, $t0, $t1);
$l1 = (namespace\__loadI64($l2 + 8));
if ((!(($l1 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B13; }
namespace\__storeI328($l0, 0);
goto B12;
B13:
$l3 = (\is_int($v64 = $l1 + 32) ? $v64 : namespace\__add64($l1, 32));
if (((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B11; }
$l1 = (namespace\__loadI64($l2 + 16));
$l4 = ($l3 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l2 + 40) & 0xFFFFFFFF, $l4, 312);
namespace\__fill($__bloodpdfEngineM, $l4, 0, 312);
$l3 = (\is_int($v64 = $l1 + 40) ? $v64 : namespace\__add64($l1, 40));
if (((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B10; }
$l4 = ($l1 & 0xFFFFFFFF);
$l1 = (namespace\__loadI64($l4));
$t8 = F2249::run();
namespace\__storeI64((($l3 & 0xFFFFFFFF)), $t8);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l4, ($l1 & -65536) | 2);
namespace\__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF, 312);
B12:
$__bloodpdfEngineG0 = ($l2 + 352) & 0xFFFFFFFF;
return;
B11:
namespace\f45(729878857, 28);
namespace\__trap();
B10:
namespace\f45(24062195, 2);
namespace\__trap();
}
}
