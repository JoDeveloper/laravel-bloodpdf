<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F794 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 232);
$l4 = (namespace\__loadI64($l1 + 8));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B16; }
$l5 = namespace\__mul32((($l2 & 0xFFFFFFFF)), 112);
$l6 = (namespace\__loadI32($l1));
$l7 = (namespace\__loadI64($l1 + 16));
$l8 = $l4;
$l9 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l9))) { goto B28; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B15; }
F703::run(($l3 + 120) & 0xFFFFFFFF, 0, 0);
if ((($l7 !== 0))) { goto B36; }
namespace\__store24($l3 + 8, 0, $l8, $l6);
namespace\f528(($l3 + 8) & 0xFFFFFFFF, $l8, $l8, 3296440923);
$l6 = (namespace\__loadI32($l3 + 8));
$l8 = (namespace\__loadI64($l3 + 16));
$l7 = (namespace\__loadI64($l3 + 24));
namespace\__store24($l1, $l7, $l8, $l6);
B36:
$l10 = ($l6 + $l5) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, $l10, 112);
namespace\__copy($__bloodpdfEngineM, $l10, ($l3 + 120) & 0xFFFFFFFF, 112);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
namespace\f439(($l3 + 232) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
continue 1;
}
B28:
F527::run($l1, $l2);
B16:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 248)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 240)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 232)));
$__bloodpdfEngineG0 = ($l3 + 256) & 0xFFFFFFFF;
return;
B15:
namespace\f48(1648220461, 18);
namespace\__trap();
}
}
