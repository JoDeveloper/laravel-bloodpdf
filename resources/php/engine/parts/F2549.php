<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2549 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l12 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
namespace\__storeI64($l12 + 88, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l12 + 80, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l12 + 72, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l12 + 64, (namespace\__loadI64($l4)));
namespace\__storeI64($l12 + 96, (namespace\__loadI64($l5)));
namespace\__storeI64($l12 + 104, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l12 + 112, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l12 + 120, (namespace\__loadI64($l5 + 24)));
namespace\__storeI64($l12 + 128, (namespace\__loadI64($l6)));
namespace\__storeI64($l12 + 136, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l12 + 144, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l12 + 152, (namespace\__loadI64($l6 + 24)));
$l4 = (F140::run(($l1 + 3024) & 0xFFFFFFFF, ($l12 + 64) & 0xFFFFFFFF));
namespace\__storeI64($l12 + 40, 0);
namespace\__storeI64($l12 + 32, 0);
namespace\__storeF64($l12 + 56, $l8);
namespace\__storeF64($l12 + 48, $l7);
namespace\__storeI64($l12 + 8, 0);
namespace\__storeI64($l12 + 16, 0);
namespace\__storeI64($l12 + 24, 0);
F141::run(($l12 + 160) & 0xFFFFFFFF, 2, ($l12 + 32) & 0xFFFFFFFF, $l3, $l4, $l9, $l10, ($l12 + 8) & 0xFFFFFFFF);
$t13 = namespace\__loadI64($l1 + 2648);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B41; }
$l6 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2640)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20));
if ((($l6 === 0))) { goto B45; }
$l3 = ($l1 + 2776) & 0xFFFFFFFF;
$l13 = $l10 & 65535;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B45; }
$l5 = ($l9 + $l4) & 0xFFFFFFFF;
if ((($l5 < $l9))) { goto B40; }
F102::run($l3, $l5, $l6);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
B45:
F905::run($l1, ($l12 + 160) & 0xFFFFFFFF, $l2, $l11);
namespace\__copy($__bloodpdfEngineM, $l0, ($l12 + 160) & 0xFFFFFFFF, 112);
$__bloodpdfEngineG0 = ($l12 + 272) & 0xFFFFFFFF;
return;
B41:
namespace\f48(1400640070, 22);
namespace\__trap();
B40:
namespace\f45(1400640070, 41);
namespace\__trap();
}
}
