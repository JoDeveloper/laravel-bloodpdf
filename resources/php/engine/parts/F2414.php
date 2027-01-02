<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2414 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l10 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
if (((($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10; }
$l12 = 0;
$l13 = 0;
if ((($l11 === 0))) { goto B16; }
namespace\f73($l10, 0, 0, 0, 112, $l11, 0, 1065221737);
$l12 = (namespace\__loadI32($l10));
$l13 = (namespace\__loadI64($l10 + 16));
B16:
namespace\__store24($l10 + 248, $l13, 0, $l12);
$l3 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$l12 = namespace\__mul32((($l2 & 0xFFFFFFFF)), 112);
$l14 = (namespace\__loadI32($l1));
$l13 = (namespace\__loadI64($l1 + 16));
$l11 = (namespace\__loadI64($l1 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l2))) { goto B37; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B9; }
F703::run(($l10 + 136) & 0xFFFFFFFF, 0, 0);
if ((($l13 !== 0))) { goto B45; }
namespace\__store24($l10 + 24, 0, $l11, $l14);
namespace\f528(($l10 + 24) & 0xFFFFFFFF, $l11, $l11, 1065221737);
$l14 = (namespace\__loadI32($l10 + 24));
$l11 = (namespace\__loadI64($l10 + 32));
$l13 = (namespace\__loadI64($l10 + 40));
namespace\__store24($l1, $l13, $l11, $l14);
B45:
$l15 = ($l14 + $l12) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l10 + 24) & 0xFFFFFFFF, $l15, 112);
namespace\__copy($__bloodpdfEngineM, $l15, ($l10 + 136) & 0xFFFFFFFF, 112);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l12 = ($l12 + 112) & 0xFFFFFFFF;
namespace\f439(($l10 + 248) & 0xFFFFFFFF, ($l10 + 24) & 0xFFFFFFFF);
continue 1;
}
B37:
F518::run(($l0 + 3032) & 0xFFFFFFFF, ($l10 + 248) & 0xFFFFFFFF, ($l0 + 1328) & 0xFFFFFFFF, ($l0 + 2192) & 0xFFFFFFFF, ($l0 + 1944) & 0xFFFFFFFF, ($l0 + 2840) & 0xFFFFFFFF, $l6, $l7, $l8, $l9);
if (((((namespace\__loadI64($l0 + 3040)) ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN)))) { goto B74; }
F2404::run($l0, $l4, $l5);
B74:
$__bloodpdfEngineG0 = ($l10 + 272) & 0xFFFFFFFF;
return;
B10:
namespace\f45(532610868, 2);
namespace\__trap();
B9:
namespace\f48(532610868, 14);
namespace\__trap();
}
}
