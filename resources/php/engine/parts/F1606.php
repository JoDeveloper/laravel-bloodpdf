<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1606 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__zero24($l5 + 24);
$l6 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((($l6 === 0))) { goto B12; }
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l4))) { goto B17; }
$l7 = (\is_int($v64 = $l3 + $l4) ? $v64 : namespace\__add64($l3, $l4));
if (((($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B11; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B26; }
$l8 = ($l1 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l5, (namespace\__loadI64($l8)));
F1034::run($l5);
$l8 = (namespace\f69(($l5 + 24) & 0xFFFFFFFF, 24, 1297762489));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l5)));
goto B25;
B26:
$l8 = (namespace\f69(($l5 + 24) & 0xFFFFFFFF, 24, 1297762489));
namespace\__zero24($l8);
B25:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B17:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 40)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 32)));
namespace\__storeI64($l0, (namespace\__loadI64($l5 + 24)));
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
return;
B12:
namespace\f45(648881244, 5);
namespace\__trap();
B11:
namespace\f45(648881244, 9);
namespace\__trap();
}
}
