<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F246 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = 0;
if ((((namespace\__loadI328U($l0)) !== 5))) { goto B11; }
$l3 = (namespace\__loadI64($l1 + 16));
$t3 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t3;
$l6 = ($l5 & 0xFFFFFFFF);
$t4 = namespace\__loadI32($l1);
$l7 = ($l4) ? $l1 : $t4;
$l3 = (namespace\__loadI64($l0 + 40));
$l8 = (namespace\__loadI64($l0 + 16));
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l3 : $l8;
$l1 = ($l3 & 0xFFFFFFFF);
$l4 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t7 = namespace\__loadI32($l0 + 8);
$l1 = (((((($l1 * 24) & 0xFFFFFFFF)) + $t7) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B11; }
$l8 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$t10 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $t10) !== $l5))) { goto B37; }
if ((($l5 === 0))) { goto B36; }
$t13 = namespace\__loadI32($l1);
if ((((namespace\f21(($l9) ? $l1 : $t13, $l7, $l6)) === 0))) { goto B36; }
B37:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l1 = ($l1 + 4294967272) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
continue 1;
B36:
break;
}
$l2 = ((namespace\__loadI32($l0 + 32)) + ((($l4 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
B11:
return $l2;
}
}
