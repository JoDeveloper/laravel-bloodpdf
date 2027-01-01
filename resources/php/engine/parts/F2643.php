<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2643 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
if ((((24 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3; }
if (((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3; }
if ((namespace\__ltu64(((\is_int($v64 = 24 - $l5) ? $v64 : namespace\__sub64(24, $l5))), $l1))) { goto B3; }
if ((namespace\__ltu64(((\is_int($v64 = $l3 - $l5) ? $v64 : namespace\__sub64($l3, $l5))), $l4))) { goto B3; }
if ((!namespace\__ltu64(((\is_int($v64 = $l3 - $l4) ? $v64 : namespace\__sub64($l3, $l4))), $l5))) { goto B13; }
$l0 = ($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B12; }
namespace\__storeI328($l0, (namespace\__loadI328U($l2)));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B13:
if ((($l5 === 0))) { goto B12; }
$l6 = ($l5 & 0xFFFFFFFF);
if ((($l6 === 0))) { goto B12; }
namespace\__copy($__bloodpdfEngineM, ($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l6);
B12:
return;
B3:
F49::run(2040314605);
namespace\__trap();
}
}
