<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2680 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if (((($l2 ^ \PHP_INT_MIN) < (33 ^ \PHP_INT_MIN)))) { goto B8; }
$l3 = ($l2 & 0xFFFFFFFF);
if ((($l3 === 0))) { goto B7; }
namespace\__copy($__bloodpdfEngineM, ($l0 & 0xFFFFFFFF), ($l1 & 0xFFFFFFFF), $l3);
return;
B8:
if (((($l2 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B17; }
$l3 = ($l0 & 0xFFFFFFFF);
$l4 = ($l1 & 0xFFFFFFFF);
namespace\__storeI64($l3, (namespace\__loadI64($l4)));
$t4 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
namespace\__storeI64((($l3 + 8) & 0xFFFFFFFF), $t4);
$l5 = ($l2 & 0xFFFFFFFF);
if ((!((24 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B27; }
$l6 = ($l5 + 4294967280) & 0xFFFFFFFF;
$t6 = namespace\__loadI64((($l4 + $l6) & 0xFFFFFFFF));
namespace\__storeI64((($l3 + $l6) & 0xFFFFFFFF), $t6);
B27:
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$t7 = namespace\__loadI64((($l4 + $l5) & 0xFFFFFFFF));
namespace\__storeI64((($l3 + $l5) & 0xFFFFFFFF), $t7);
return;
B17:
if ((((7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B39; }
if ((((3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B6; }
$l3 = ($l0 & 0xFFFFFFFF);
$l4 = ($l1 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B7; }
namespace\__storeI328($l3, (namespace\__loadI328U($l4)));
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
B39:
$l3 = ($l0 & 0xFFFFFFFF);
$l4 = ($l1 & 0xFFFFFFFF);
namespace\__storeI64($l3, (namespace\__loadI64($l4)));
$l5 = ((($l2 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$t13 = namespace\__loadI64((($l4 + $l5) & 0xFFFFFFFF));
namespace\__storeI64((($l3 + $l5) & 0xFFFFFFFF), $t13);
B7:
return;
B6:
$t14 = F2677::run($l1, 0);
F2897::run($l0, 0, $t14);
$l2 = (\is_int($v64 = $l2 + -4) ? $v64 : namespace\__add64($l2, -4));
$t15 = F2677::run($l1, $l2);
F2897::run($l0, $l2, $t15);
}
}
