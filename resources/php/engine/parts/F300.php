<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F300 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l2 = (int)(($l1 < -6917529027641081856));
$l1 = ($l2) ? (((($l1 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l0);
$l0 = ($l2) ? $l0 : $t2;
$l3 = -3750763034362895579;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B10; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$t4 = namespace\__loadI648U($l0);
$l3 = namespace\__mul64(($l3 ^ $t4), 1099511628211);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
B10:
return $l3;
}
}
