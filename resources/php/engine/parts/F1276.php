<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1276 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B12; }
F159::run($l2, $l1, $l3);
$l5 = (namespace\__loadI64($l2 + 8));
$t4 = namespace\__loadI32($l2);
namespace\f134($l0, $t4);
$l5 = (\is_int($v64 = $l3 + $l5) ? $v64 : namespace\__add64($l3, $l5));
if (((($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B11; }
$l3 = $l5;
continue 1;
}
B12:
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
B11:
namespace\f45(221915780, 20);
namespace\__trap();
}
}
