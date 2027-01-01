<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2065 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((($l1 === 0))) { goto B8; }
$l3 = (namespace\__loadI64($l0 + 8));
$l1 = (\is_int($v64 = $l3 + $l1) ? $v64 : namespace\__add64($l3, $l1));
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B7; }
$l1 = ((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l3;
if ((($l1 === 0))) { goto B8; }
$l4 = (namespace\__loadI64($l0 + 16));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B19; }
$t6 = namespace\__loadI32($l0);
$l5 = $l4 << (1 & 63);
namespace\f78(($l2 + 8) & 0xFFFFFFFF, $t6, $l3, $l4, $l3, (($l4 < 1)) ? $l1 : (((($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l5), 1, 4035389749);
$l1 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI6432($l0, $l1);
B19:
namespace\__storeI64($l0 + 8, $l3);
B8:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
B7:
namespace\f45(2017694874, 10);
namespace\__trap();
}
}
