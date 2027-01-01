<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2655 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
$l5 = 0;
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B8; }
if ((namespace\__ltu64(((\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2))), $l4))) { goto B8; }
if ((((3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B13; }
if ((($l4 === 2))) { goto B3; }
$l5 = 0;
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = namespace\__loadI328U($l0);
$t5 = namespace\__loadI328U($l3);
if ((($t4 !== $t5))) { goto B4; }
$t7 = namespace\__loadI328U((($l0 + 1) & 0xFFFFFFFF));
$t8 = namespace\__loadI328U((($l3 + 1) & 0xFFFFFFFF));
if ((($t7 !== $t8))) { goto B4; }
$t10 = namespace\__loadI328U((($l0 + 2) & 0xFFFFFFFF));
$t11 = namespace\__loadI328U((($l3 + 2) & 0xFFFFFFFF));
$s0 = (int)(($t10 === $t11));
return $s0;
B13:
if (((($l4 ^ \PHP_INT_MIN) < (9 ^ \PHP_INT_MIN)))) { goto B7; }
if ((!(($l4 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN)))) { goto B35; }
$t14 = namespace\__loadI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t15 = namespace\__loadI64($l3);
if ((($t14 !== $t15))) { goto B6; }
$t17 = namespace\__loadI64((((($l0 + ((((\is_int($v64 = $l4 + $l2) ? $v64 : namespace\__add64($l4, $l2))) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t18 = namespace\__loadI64((((($l3 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$s0 = (int)(($t17 === $t18));
return $s0;
B35:
$t19 = namespace\__loadI64((((($l0 + ((((\is_int($v64 = $l4 + $l2) ? $v64 : namespace\__add64($l4, $l2))) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t20 = namespace\__loadI64((((($l3 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l5 = (int)(($t19 === $t20));
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l5 & 1) === 0))) { goto B6; }
if (((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B3; }
$l2 = (\is_int($v64 = $l2 + 8) ? $v64 : namespace\__add64($l2, 8));
$t23 = namespace\__loadI64($l0);
$t24 = namespace\__loadI64($l3);
$l5 = (int)(($t23 === $t24));
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
B8:
F49::run(1392129244);
namespace\__trap();
B7:
$t25 = namespace\__loadI32((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t26 = namespace\__loadI32($l3);
if ((($t25 === $t26))) { goto B5; }
B6:
$s0 = 0;
return $s0;
B5:
$t28 = namespace\__loadI32((((($l0 + ((((\is_int($v64 = $l4 + $l2) ? $v64 : namespace\__add64($l4, $l2))) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$t29 = namespace\__loadI32((((($l3 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l5 = (int)(($t28 === $t29));
B4:
$s0 = $l5;
return $s0;
B3:
return 1;
}
}
