<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1024 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l2 + 32) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64($l1 + 88));
$l5 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B17; }
$t2 = namespace\__loadI32($l1 + 80);
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($t2 + $l5) & 0xFFFFFFFF, 56);
F1026::run(($l2 + 8) & 0xFFFFFFFF);
$l7 = 0;
$l8 = (namespace\__loadI328U($l2 + 56));
$l9 = (namespace\__loadI328U($l1 + 136));
$l10 = ($l9) ? (($l8) ? 6 : 0) : (($l8) ? 4 : 2);
if (($l9)) { goto B31; }
$l7 = (namespace\__loadI32($l1 + 132));
if (($l8)) { goto B36; }
$l7 = ($l7) ? $l7 : 4294967295;
goto B31;
B36:
$l7 = ($l7) ? ($l7 ^ 4294967295) : 0;
B31:
$l11 = (namespace\__loadI64($l1 + 64));
$l9 = (namespace\__loadI32($l1 + 72));
$l12 = (namespace\__loadI32($l1 + 128));
$l8 = (namespace\f249($l0, 80, 3650444213));
namespace\__storeI328($l8 + 72, $l10);
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l8, (namespace\__loadI64($l2 + 8)));
$l13 = (namespace\__loadI64($l3));
namespace\__storeI64($l3, 0);
namespace\__storeI64($l8 + 24, $l13);
$l13 = (namespace\__loadI64($l3 + 8));
namespace\__storeI64($l3 + 8, 0);
namespace\__storeI64($l8 + 32, $l13);
$l13 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 16, 0);
namespace\__storeI64($l8 + 40, $l13);
namespace\__storeI64($l2 + 8, 0);
namespace\__storeI64($l2 + 16, 0);
namespace\__storeI64($l2 + 24, 0);
namespace\__storeI32($l8 + 68, $l6);
namespace\__storeI32($l8 + 64, $l12);
namespace\__storeI32($l8 + 60, $l9);
namespace\__storeI64($l8 + 52, $l11);
namespace\__storeI32($l8 + 48, $l7);
$t18 = namespace\__loadI64($l0 + 8);
namespace\__storeI64($l0 + 8, (\is_int($v64 = $t18 + 1) ? $v64 : namespace\__add64($t18, 1)));
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l5 = ($l5 + 56) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
B17:
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
