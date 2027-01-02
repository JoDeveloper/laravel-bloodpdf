<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F375 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = (namespace\__loadI64($l1 + 88));
if ((($l6 === 0))) { goto B11; }
F251::run(($l2 + 8) & 0xFFFFFFFF, 32, $l6, 3209860323);
$l5 = (namespace\__loadI32($l2 + 8));
$l4 = (namespace\__loadI64($l2 + 16));
B11:
namespace\__store24($l2 + 56, $l4, 0, $l5);
$l7 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l4))) { goto B29; }
$t5 = namespace\__loadI64($l1 + 112);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B28; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l1 + 104)) + $l7) & 0xFFFFFFFF)));
$l5 = ((namespace\__loadI32($l1 + 80)) + $l3) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l2 + 40, $l9);
namespace\__storeI64($l2 + 32, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l5)));
if ((($l9 > 0))) { goto B50; }
if ((($l9 !== -5764607523034234880))) { goto B49; }
B50:
namespace\f115(($l2 + 24) & 0xFFFFFFFF);
B49:
namespace\__storeI32($l2 + 48, $l8);
$l5 = (F247::run(($l2 + 56) & 0xFFFFFFFF, 32, 2263002861));
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l2 + 48)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l5, (namespace\__loadI64($l2 + 24)));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
B29:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 72)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 56)));
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return;
B28:
namespace\f48(1690315253, 20);
namespace\__trap();
}
}
