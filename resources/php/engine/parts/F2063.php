<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2063 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l1 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if ((((namespace\__loadI328U($l0 + 5012)) === 1))) { goto B17; }
namespace\__storeI328($l0 + 5012, 1);
$l2 = ($l0 + 3736) & 0xFFFFFFFF;
$l3 = ($l0 + 2496) & 0xFFFFFFFF;
$l4 = ($l1 + 64) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l0 + 2648));
$l6 = 0;
$l7 = 0;
$l8 = 26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l6))) { goto B17; }
$t4 = namespace\__loadI64($l0 + 2648);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B16; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 2640)) + $l8) & 0xFFFFFFFF))) !== 1))) { goto B37; }
F285::run(($l1 + 56) & 0xFFFFFFFF, $l3, $l7, 1235160);
if ((((namespace\__loadI328U($l1 + 56)) === 0))) { goto B37; }
namespace\__storeI64($l1 + 104, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l1 + 96, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l1 + 88, (namespace\__loadI64($l4)));
namespace\f65(($l1 + 8) & 0xFFFFFFFF, ($l1 + 88) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l1 + 24));
$l10 = (namespace\__loadI64($l1 + 16));
$l11 = (namespace\__loadI32($l1 + 12));
$l12 = (namespace\__loadI32($l1 + 8));
if ((((namespace\__loadI64($l1 + 104)) < 1))) { goto B61; }
namespace\f64(($l1 + 88) & 0xFFFFFFFF);
B61:
namespace\__storeI32($l1 + 36, $l11);
namespace\__storeI32($l1 + 32, $l12);
namespace\__storeI64($l1 + 48, $l9);
namespace\__storeI64($l1 + 40, $l10);
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10) === 0))) { goto B72; }
if (((F832::run($l2, ($l1 + 32) & 0xFFFFFFFF)) & 1)) { goto B71; }
F338::run($l2, $l12, $l11, $l10, $l9, $l7);
goto B37;
B72:
if ((($l9 < 1))) { goto B37; }
namespace\f64(($l1 + 32) & 0xFFFFFFFF);
goto B37;
B71:
if ((($l9 < 1))) { goto B37; }
namespace\f64(($l1 + 32) & 0xFFFFFFFF);
B37:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l8 = ($l8 + 28) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B17:
$__bloodpdfEngineG0 = ($l1 + 112) & 0xFFFFFFFF;
return;
B16:
namespace\f48(565689463, 23);
namespace\__trap();
}
}
