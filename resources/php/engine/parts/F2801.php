<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2801 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l11 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
namespace\__zero24($l11 + 24);
$l5 = ((($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN))) ? $l5 : 8;
$l12 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l13 = (namespace\__loadI328U($l4 + 328));
$l14 = ((($l13 < 8)) ? $l13 : 8);
F891::run(($l11 + 24) & 0xFFFFFFFF, ((($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l14);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B17; }
$l12 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l11 + 16, $l12);
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l11, (namespace\__loadI64($l4)));
if ((($l12 > 0))) { goto B30; }
if ((($l12 !== -5764607523034234880))) { goto B29; }
B30:
namespace\f115($l11);
B29:
$l13 = (namespace\f69(($l11 + 24) & 0xFFFFFFFF, 24, 3165060921));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l13, (namespace\__loadI64($l11)));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B17:
$t11 = namespace\__loadI32($l11 + 24);
$t12 = namespace\__loadI64($l11 + 32);
$t13 = namespace\__loadI64($l11 + 40);
$l5 = (F2794::run($l0, $l1, $l2, $l3, $t11, $t12, $t13, $l6, $l7, $l8, $l9, $l10));
$__bloodpdfEngineG0 = ($l11 + 48) & 0xFFFFFFFF;
return $l5;
}
}
