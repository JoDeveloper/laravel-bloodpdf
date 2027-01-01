<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1495 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l2 = (int)(($l1 < -6917529027641081856));
$l3 = ($l2) ? (((($l1 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l0);
$l0 = ($l2) ? $l0 : $t2;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== $l1))) { goto B14; }
$l1 = $l3;
goto B13;
B14:
$l2 = ((namespace\__loadI328U($l0)) + 4294967287) & 0xFFFFFFFF;
if ((($l2 > 23))) { goto B13; }
if ((((1 << ($l2 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B12; }
B13:
$s0 = (int)(!(($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
return $s0;
B12:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
continue 1;
}
return $s0;
}
}
