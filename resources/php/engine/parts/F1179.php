<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1179 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l3 = (($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = (int)(!(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
if (($l4)) { goto B13; }
F158::run($l1, $l0, $l2);
if (((((F82::run((namespace\__loadI32($l1)))) & 1) === 0))) { goto B13; }
$t6 = namespace\__loadI64($l1 + 8);
$l5 = (\is_int($v64 = $l2 + $t6) ? $v64 : namespace\__add64($l2, $t6));
if (((($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B12; }
$l2 = $l5;
continue 1;
}
B13:
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
B12:
namespace\f45(1981295387, 25);
namespace\__trap();
}
}
