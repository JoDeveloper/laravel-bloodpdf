<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2898 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
if (((($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B2; }
$s0 = (namespace\__loadI64((((($l0 & 0xFFFFFFFF)) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
return $s0;
B2:
if (((((int)(($l2 === 0))) === 0))) { goto B9; }
$s0 = 0;
return $s0;
B9:
if (((($l2 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B15; }
$t4 = F2677::run($l0, $l1);
$t5 = F2677::run($l0, namespace\__add64(((\is_int($v64 = $l1 + $l2) ? $v64 : namespace\__add64($l1, $l2))), -4));
$s0 = $t4 | ($t5 << ((namespace\__add64(($l2 << (3 & 63)), -32)) & 63));
return $s0;
B15:
$l3 = ((($l0 & 0xFFFFFFFF)) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = (namespace\__loadI648U($l3));
$l2 = (\is_int($v64 = $l2 + -2) ? $v64 : namespace\__add64($l2, -2));
if ((((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B26; }
$t8 = ($l2 & 0xFFFFFFFF);
if ($t8 === 0) { goto B30; } elseif ($t8 === 1) { goto B31; } else { goto B30; }
B31:
$t9 = namespace\__loadI648U((($l3 + 1) & 0xFFFFFFFF));
$t10 = namespace\__loadI648U((($l3 + 2) & 0xFFFFFFFF));
$s0 = (($t9 << (8 & 63)) | ($t10 << (16 & 63))) | $l1;
return $s0;
B30:
$l1 = ((namespace\__loadI648U((($l3 + 1) & 0xFFFFFFFF))) << (8 & 63)) | $l1;
B26:
return $l1;
}
}
