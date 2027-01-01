<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2339 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l10 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
if (((($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10; }
$l12 = 0;
$l13 = 0;
if ((($l11 === 0))) { goto B16; }
namespace\f78($l10, 0, 0, 0, 104, $l11, 0, 1065221737);
$l12 = (namespace\__loadI32($l10));
$l13 = (namespace\__loadI64($l10 + 16));
B16:
namespace\__store24($l10 + 232, $l13, 0, $l12);
$l3 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$l12 = namespace\__mul32((($l2 & 0xFFFFFFFF)), 104);
$l14 = (namespace\__loadI32($l1));
$l13 = (namespace\__loadI64($l1 + 16));
$l11 = (namespace\__loadI64($l1 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l2))) { goto B37; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B9; }
F691::run(($l10 + 128) & 0xFFFFFFFF, 0, 0);
if ((($l13 !== 0))) { goto B45; }
namespace\__store24($l10 + 24, 0, $l11, $l14);
namespace\f539(($l10 + 24) & 0xFFFFFFFF, $l11, $l11, 1065221737);
$l14 = (namespace\__loadI32($l10 + 24));
$l11 = (namespace\__loadI64($l10 + 32));
$l13 = (namespace\__loadI64($l10 + 40));
namespace\__store24($l1, $l13, $l11, $l14);
B45:
$l15 = ($l14 + $l12) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l10 + 24) & 0xFFFFFFFF, $l15, 104);
namespace\__copy($__bloodpdfEngineM, $l15, ($l10 + 128) & 0xFFFFFFFF, 104);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
namespace\f474(($l10 + 232) & 0xFFFFFFFF, ($l10 + 24) & 0xFFFFFFFF);
continue 1;
}
B37:
F332::run(($l0 + 2808) & 0xFFFFFFFF, ($l10 + 232) & 0xFFFFFFFF, ($l0 + 1304) & 0xFFFFFFFF, ($l0 + 2144) & 0xFFFFFFFF, ($l0 + 1896) & 0xFFFFFFFF, ($l0 + 2616) & 0xFFFFFFFF, $l6, $l7, $l8, $l9);
if (((((namespace\__loadI64($l0 + 2816)) ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN)))) { goto B74; }
F2329::run($l0, $l4, $l5);
B74:
$__bloodpdfEngineG0 = ($l10 + 256) & 0xFFFFFFFF;
return;
B10:
namespace\f45(532610868, 2);
namespace\__trap();
B9:
namespace\f48(532610868, 14);
namespace\__trap();
}
}
