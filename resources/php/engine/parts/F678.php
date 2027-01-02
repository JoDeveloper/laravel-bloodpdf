<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F678 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l3 > 15))) { goto B14; }
if (((((namespace\__loadI328U($l0 + 106)) & 255) === 6))) { goto B14; }
$l5 = (namespace\__loadI32($l0 + 32));
namespace\__storeI64($l0 + 32, 0);
$l6 = (namespace\__loadI64($l0 + 40));
namespace\__storeI64($l0 + 40, 0);
$l7 = (namespace\__loadI64($l0 + 48));
namespace\__storeI64($l0 + 48, 0);
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l9 = $l1 + (-0.05);
$l10 = ($l0 + 32) & 0xFFFFFFFF;
$l11 = $l6;
$l0 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B34; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 112) & 0xFFFFFFFF, $l0, 112);
if ((($l7 !== 0))) { goto B40; }
F424::run(($l4 + 112) & 0xFFFFFFFF);
B40:
namespace\__copy($__bloodpdfEngineM, $l4, ($l4 + 112) & 0xFFFFFFFF, 112);
$t8 = namespace\__loadI64($l2 + 264);
$l3 = (namespace\__loadI32($l4 + 84));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B13; }
if (((((namespace\__loadI328U((((namespace\__loadI32($l2 + 256)) + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3060)) & 6) === 2))) { goto B52; }
if (((((int)(((namespace\__loadF64($l4 + 8)) >= $l9))) === 0))) { goto B57; }
$t16 = namespace\__loadI32($l4 + 32);
$t17 = namespace\__loadI64($l4 + 40);
$t18 = namespace\__loadI64($l4 + 48);
namespace\f442($t16, $t17, $t18);
goto B51;
B57:
F678::run($l4, $l1, $l2, $l8);
B52:
namespace\f439($l10, $l4);
B51:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l0 = ($l0 + 112) & 0xFFFFFFFF;
continue 1;
}
B34:
$l11 = (namespace\__loadI64(0 + 1299352));
$l12 = $l11 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1)))) | ($l11 & -4294967296));
namespace\f150($l5, ($l5) ? ((($l7 === 0)) ? $l6 : 0) : $l6, $l7);
namespace\__storeI6432(0 + 1299352, $l11);
B14:
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
return;
B13:
namespace\f48(1203700135, 22);
namespace\__trap();
}
}
