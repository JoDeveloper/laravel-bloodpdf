<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1125 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = (namespace\__loadI64($l0 + 464));
if ((($l2 === 0))) { goto B12; }
$l3 = ($l0 + 712) & 0xFFFFFFFF;
$l4 = ($l0 + 688) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l0 + 832));
namespace\__storeI64($l0 + 464, 0);
$l6 = (namespace\__loadI32($l0 + 456));
namespace\__storeI64($l0 + 456, 0);
$l7 = (namespace\__loadI64($l0 + 472));
namespace\__storeI64($l0 + 472, 0);
$l8 = $l2;
$l0 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B30; }
namespace\__storeI64($l1 + 24, (namespace\__loadI64($l0 + 24)));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l0 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l0 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l0)));
if ((($l7 !== 0))) { goto B43; }
F284::run($l1);
B43:
$t11 = namespace\__loadI32($l1 + 24);
F2267::run($l4, $l5, $l3, $t11);
$t12 = namespace\__loadI32($l1);
$l9 = (namespace\__loadI64($l1 + 8));
F212::run($l4, (($l9 === 0)) ? 1298688 : $t12, $l9);
F721::run($l1);
namespace\f98($l4, 1094097, 8);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l0 = ($l0 + 32) & 0xFFFFFFFF;
continue 1;
}
B30:
$l8 = (namespace\__loadI64(0 + 1298456));
$l9 = $l8 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l9 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1)))) | ($l8 & -4294967296));
F723::run($l6, ($l6) ? ((($l7 === 0)) ? $l2 : 0) : $l2, $l7);
namespace\__storeI6432(0 + 1298456, $l8);
B12:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
