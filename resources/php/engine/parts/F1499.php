<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1499 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
namespace\__zero24($l3 + 8);
$l5 = ($l1 + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l4))) { goto B18; }
if (((((namespace\__loadI64($l5)) ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B23; }
F813::run(($l3 + 8) & 0xFFFFFFFF, $l4);
B23:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l5 = ($l5 + 56) & 0xFFFFFFFF;
continue 1;
}
B18:
$l4 = (namespace\__loadI64($l3 + 16));
$l6 = (((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : 1;
$l7 = (namespace\__loadI32($l3 + 8));
$l8 = $l7;
$l4 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l6))) { goto B46; }
$l9 = (namespace\__loadI64((($l7 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B45; }
$l10 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l11 = (namespace\__loadI64((((($l1 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF)));
$l5 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l4 === 0))) === 0))) { goto B59; }
$l4 = 0;
goto B43;
B59:
$l12 = (namespace\__loadI64($l5));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B44; }
$t12 = namespace\__loadI64((((($l1 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B43; }
namespace\__storeI64((($l5 + 8) & 0xFFFFFFFF), $l12);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
B46:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 8)));
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
B45:
namespace\f48(648502060, 27);
namespace\__trap();
B44:
namespace\f48(648502060, 41);
namespace\__trap();
B43:
namespace\__storeI64((($l7 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l4 = $l10;
continue 1;
}
}
}
