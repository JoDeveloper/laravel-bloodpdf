<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2451 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l3 = (($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t1;
if ((($l3 === 0))) { goto B10; }
$l4 = 0;
$l5 = (namespace\__loadI64($l0 + 16));
$t4 = namespace\__loadI64($l0 + 8);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t4;
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B9; }
$t6 = namespace\__loadI32($l1);
$l7 = (($l2 < -6917529027641081856)) ? $l1 : $t6;
$t7 = namespace\__loadI32($l0);
$l8 = (($l5 < -6917529027641081856)) ? $l0 : $t7;
$l6 = (\is_int($v64 = $l6 - $l3) ? $v64 : namespace\__sub64($l6, $l3));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B9; }
$l2 = $l3;
$l1 = $l8;
$l0 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B10; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l9 = (namespace\__loadI328U($l0));
$l10 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
if ((($l10 === $l9))) { continue 1; }
break;
}
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B10:
$l4 = 1;
B9:
return $l4;
}
}
