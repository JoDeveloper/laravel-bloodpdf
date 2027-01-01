<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F180 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2245::run(($l2 + 16) & 0xFFFFFFFF);
$t0 = namespace\__loadI64($l2 + 16);
$t1 = namespace\__loadI64($l2 + 24);
F2272::run($l2, $l0, 2, $t0, $t1);
$l0 = (namespace\__loadI64($l2 + 8));
$l3 = (namespace\__loadI64($l2));
F2273::run((int)(((1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))));
$l4 = (\is_int($v64 = $l3 + 32) ? $v64 : namespace\__add64($l3, 32));
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B16; }
namespace\__copy($__bloodpdfEngineM, ($l4 & 0xFFFFFFFF), $l1, 312);
$l3 = (\is_int($v64 = $l0 + 56) ? $v64 : namespace\__add64($l0, 56));
if (((($l3 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN)))) { goto B15; }
$l1 = ($l0 & 0xFFFFFFFF);
$l0 = (namespace\__loadI64($l1));
if ((((namespace\__loadI64((($l3 & 0xFFFFFFFF)))) !== 4777280506600573010))) { goto B27; }
namespace\__storeI64((($l1 + 40) & 0xFFFFFFFF), 0);
B27:
namespace\__storeI64($l1, ($l0 & -65536) | 1);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
B16:
namespace\f45(1423494907, 24);
namespace\__trap();
B15:
namespace\f45(1363945515, 4);
namespace\__trap();
}
}
