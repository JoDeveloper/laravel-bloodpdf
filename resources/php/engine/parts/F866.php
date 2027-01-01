<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F866 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 0;
$l3 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
if ((!((15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B9; }
$l6 = $l5 ^ -6884282663029611473;
$t3 = namespace\__loadI32($l0);
$l4 = ($l4) ? $l0 : $t3;
$t4 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$t5 = namespace\__loadI64($l4);
namespace\f20(($l1 + 32) & 0xFFFFFFFF, $l6 ^ $t4, 0, $t5 ^ -6884282663029611473, 0);
$l0 = ($l4 + 16) & 0xFFFFFFFF;
$l3 = 16;
$l2 = (namespace\__loadI64($l1 + 40));
$l7 = (namespace\__loadI64($l1 + 32));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = $l2 ^ $l7;
$l8 = (\is_int($v64 = $l3 + 8) ? $v64 : namespace\__add64($l3, 8));
if (((($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B29; }
$t9 = namespace\__loadI64($l0);
namespace\f20(($l1 + 16) & 0xFFFFFFFF, ($t9 ^ $l2) ^ -6884282663029611473, 0, $l3 ^ $l6, 0);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l2 = (namespace\__loadI64($l1 + 24));
$l7 = (namespace\__loadI64($l1 + 16));
$l3 = $l8;
continue 1;
}
B29:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B9; }
$t13 = namespace\__loadI64((((($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
namespace\f20($l1, ($t13 ^ $l2) ^ -6884282663029611473, 0, ($l5 ^ $l3) ^ -6884282663029611473, 0);
$t14 = namespace\__loadI64($l1 + 8);
$t15 = namespace\__loadI64($l1);
$l2 = $t14 ^ $t15;
B9:
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l2;
}
}
