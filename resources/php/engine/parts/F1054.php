<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1054 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__fill($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, 0, 72);
$l4 = (namespace\__loadI64($l1 + 4456));
$t1 = namespace\__loadI64($l2 + 144);
$l5 = (\is_int($v64 = $l4 - $t1) ? $v64 : namespace\__sub64($l4, $t1));
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B11; }
$l4 = (namespace\__loadI64($l1 + 4480));
$t4 = namespace\__loadI64($l2 + 152);
$l6 = (\is_int($v64 = $l4 - $t4) ? $v64 : namespace\__sub64($l4, $t4));
if (((($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B10; }
$l4 = (namespace\__loadI64($l1 + 4432));
$t7 = namespace\__loadI64($l2 + 160);
$l7 = (\is_int($v64 = $l4 - $t7) ? $v64 : namespace\__sub64($l4, $t7));
if (((($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B9; }
F1051::run(($l1 + 4448) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l5);
F1051::run(($l1 + 4472) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, $l6);
F1050::run(($l1 + 4424) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF, $l7);
namespace\__copy($__bloodpdfEngineM, $l0, ($l3 + 8) & 0xFFFFFFFF, 72);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
B11:
namespace\f45(585999172, 7);
namespace\__trap();
B10:
namespace\f45(585999172, 13);
namespace\__trap();
B9:
namespace\f45(585999172, 19);
namespace\__trap();
}
}
