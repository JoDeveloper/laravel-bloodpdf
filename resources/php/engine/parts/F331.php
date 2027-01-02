<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F331 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l0 = ($l0 + 56) & 0xFFFFFFFF;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B6; }
$t1 = namespace\__loadI64((($l0 + 4294967272) & 0xFFFFFFFF));
$t2 = namespace\__loadI64((($l0 + 4294967248) & 0xFFFFFFFF));
$t3 = namespace\__loadI64($l0);
$l3 = namespace\__add64($l2, (namespace\__add64(((\is_int($v64 = $t1 + $t2) ? $v64 : namespace\__add64($t1, $t2))), $t3)));
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 96) & 0xFFFFFFFF;
$l2 = $l3;
continue 1;
}
B6:
$s0 = $l2;
return $s0;
B5:
namespace\f45(1517561771, 7);
namespace\__trap();
}
}
