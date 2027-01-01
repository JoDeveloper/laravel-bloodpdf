<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F835 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l2 = ((($l4 ^ \PHP_INT_MIN) < (32 ^ \PHP_INT_MIN))) ? $l4 : 32;
$l4 = $l4 ^ $l0;
$t2 = namespace\__loadI32($l1);
$l1 = ($l3) ? $l1 : $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = (\is_int($v64 = $l4 * 1099511628211) ? $v64 : namespace\__mul64($l4, 1099511628211));
if ((($l2 === 0))) { goto B11; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$t4 = namespace\__loadI648U($l1);
$l4 = $l4 ^ $t4;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B11:
return $l4;
}
}
