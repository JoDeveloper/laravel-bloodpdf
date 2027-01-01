<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2423 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B8; }
$t1 = namespace\f74($l2, 1, 2848388151);
$l4 = (\is_int($v64 = $l1 - $l3) ? $v64 : namespace\__sub64($l1, $l3));
$l4 = ((($l4 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l4 : 65535;
$l5 = (\is_int($v64 = $l4 + $l3) ? $v64 : namespace\__add64($l4, $l3));
namespace\__storeI328($t1, (int)(!(($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))));
namespace\__storeI648((namespace\f74($l2, 1, 2848388151)), $l4);
namespace\__storeI648((namespace\f74($l2, 1, 2848388151)), (($l4 >> 8) & 72057594037927935));
$t4 = namespace\f74($l2, 1, 2848388151);
$l6 = (($l4 & 0xFFFFFFFF)) ^ 65535;
namespace\__storeI328($t4, $l6);
$l7 = $l6 >> (8 & 31);
$l6 = ($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI328((namespace\f74($l2, 1, 2848388151)), $l7);
if (((((int)(($l4 === 0))) === 0))) { goto B31; }
$l3 = $l5;
continue 2;
B31:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l7 = (namespace\__loadI328U($l6));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
B8:
}
}
