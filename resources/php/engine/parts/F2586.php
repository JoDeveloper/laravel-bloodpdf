<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2586 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l5 = 0;
$l6 = 0;
$l3 = 0;
$l4 = (namespace\__loadI64($l1));
if ((($l4 === 0))) { goto B6; }
$l5 = (namespace\__loadI64($l0));
$l6 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B5; }
if (((($l6 & $l4) !== 0))) { goto B6; }
$t5 = namespace\__loadI64($l1 + 8);
$t6 = namespace\__loadI64($l0 + 8);
if ((($t5 !== $t6))) { goto B6; }
$t8 = namespace\__loadI64($l1 + 40);
$t9 = namespace\__loadI64($l0 + 16);
if ((($t8 !== $t9))) { goto B6; }
$t11 = namespace\__loadI64($l1 + 16);
$t12 = namespace\__loadI64($l0 + 24);
if ((($t11 !== $t12))) { goto B6; }
$t14 = namespace\__loadI64($l1 + 24);
$t15 = namespace\__loadI64($l0 + 32);
$l3 = $l2 & ((int)(($t14 === $t15)));
B6:
$s0 = $l3;
return $s0;
B5:
namespace\f45(702580921, 14);
namespace\__trap();
}
}
