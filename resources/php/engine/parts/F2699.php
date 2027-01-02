<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2699 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B6; }
if ((($l3 !== 1))) { goto B9; }
$l2 = (namespace\__loadI328U($l2));
if ((((15 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B14; }
$s0 = (F2706::run($l0, $l1, 0, $l1, $l2));
return $s0;
B14:
$s0 = (F2761::run($l0, $l1, $l2));
return $s0;
B9:
$l4 = (\is_int($v64 = $l1 - $l3) ? $v64 : namespace\__sub64($l1, $l3));
$l5 = (\is_int($v64 = $l3 + -4) ? $v64 : namespace\__add64($l3, -4));
if ((((4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B26; }
if ((((30 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B30; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = namespace\__loadI32((($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$s0 = (F2762::run($l0, $l1, 0, $l5, $t8, $t9));
return $s0;
B30:
$s0 = (F2763::run($l0, $l1, $l2, $l3));
return $s0;
B26:
if (((($l4 ^ \PHP_INT_MIN) < (31 ^ \PHP_INT_MIN)))) { goto B44; }
$s0 = (F2764::run($l0, $l1, $l2, $l3));
return $s0;
B44:
if ((((3 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B51; }
$l6 = (namespace\__loadI328U((($l2 + 1) & 0xFFFFFFFF)));
$l7 = (namespace\__loadI328U($l2));
if ((($l3 !== 2))) { goto B58; }
$l3 = 0;
$l2 = $l7 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B6; }
if ((((namespace\__loadI328U($l0)) !== $l2))) { goto B67; }
if ((((namespace\__loadI328U((($l0 + 1) & 0xFFFFFFFF))) !== ($l6 & 255)))) { goto B67; }
$s0 = $l3;
return $s0;
B67:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B58:
$l3 = 0;
$l7 = $l7 & 255;
$l2 = (namespace\__loadI328U((($l2 + 2) & 0xFFFFFFFF))) & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B6; }
if ((((namespace\__loadI328U($l0)) !== $l7))) { goto B90; }
if ((((namespace\__loadI328U((($l0 + 1) & 0xFFFFFFFF))) !== ($l6 & 255)))) { goto B90; }
if ((((namespace\__loadI328U((($l0 + 2) & 0xFFFFFFFF))) !== $l2))) { goto B90; }
$s0 = $l3;
return $s0;
B90:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B51:
if ((($l1 !== $l3))) { goto B108; }
$s0 = ((F2765::run($l0, $l1, $l2, $l1)) & 1) ? 0 : $l1;
return $s0;
B108:
$l1 = (F2766::run($l0, $l1, $l2, $l3));
B6:
return $l1;
}
}
