<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2800 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__zero24($l6 + 56);
$l1 = ((($l1 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN))) ? $l1 : 8;
F891::run(($l6 + 56) & 0xFFFFFFFF, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B12; }
$l7 = (namespace\__loadI64($l0 + 16));
namespace\__storeI64($l6 + 48, $l7);
namespace\__storeI64($l6 + 40, (namespace\__loadI64($l0 + 8)));
namespace\__storeI64($l6 + 32, (namespace\__loadI64($l0)));
if ((($l7 > 0))) { goto B25; }
if ((($l7 !== -5764607523034234880))) { goto B24; }
B25:
namespace\f115(($l6 + 32) & 0xFFFFFFFF);
B24:
$l8 = (namespace\f69(($l6 + 56) & 0xFFFFFFFF, 24, 3084062311));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l6 + 48)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l6 + 40)));
namespace\__storeI64($l8, (namespace\__loadI64($l6 + 32)));
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
B12:
namespace\__storeI64($l6 + 24, (namespace\__loadI64($l6 + 72)));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l6 + 64)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l6 + 56)));
$l0 = (namespace\f69($l5, 56, 3084062311));
namespace\__storeI328($l0, 5);
namespace\__storeI64($l0 + 48, $l4);
namespace\__storeI64($l0 + 40, $l3);
namespace\__storeI32($l0 + 32, $l2);
namespace\__storeI64($l0 + 1, (namespace\__loadI64($l6 + 1)));
namespace\__storeI64($l0 + 9, (namespace\__loadI64($l6 + 9)));
namespace\__storeI64($l0 + 17, (namespace\__loadI64($l6 + 17)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l6 + 24)));
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
}
}
