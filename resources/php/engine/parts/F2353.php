<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2353 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
$l6 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l6 = 0;
$l7 = (namespace\__loadF64($l2 + 8));
$l8 = $l7 + (0.01);
if ((($l8 >= $l5))) { goto B7; }
if ((((4096 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B13; }
$l9 = (\is_int($v64 = $l4 - $l3) ? $v64 : namespace\__sub64($l4, $l3));
$l4 = ((($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? 0 : $l9;
$l9 = (\is_int($v64 = $l1 - $l3) ? $v64 : namespace\__sub64($l1, $l3));
$l1 = namespace\__add64((((($l1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? 0 : $l9), 1);
$l5 = (namespace\__loadF64($l2));
$l10 = $l5 + (0.01);
$l0 = ($l0 + (((($l3 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = namespace\__loadF64($l2 + 24);
$l11 = ($l7 + $t4) + (-0.01);
$t5 = namespace\__loadF64($l2 + 16);
$l7 = ($l5 + $t5) + (-0.01);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = $l0;
if ((($l4 === 0))) { goto B7; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
if ((($l1 === 0))) { goto B33; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l0 = ($l2 + 32) & 0xFFFFFFFF;
$l5 = (namespace\__loadF64($l2));
$t9 = namespace\__loadF64((($l2 + 16) & 0xFFFFFFFF));
if (((((int)(($l10 < ($l5 + $t9)))) === 0))) { continue 1; }
if (((((int)(($l5 < $l7))) === 0))) { continue 1; }
$l5 = (namespace\__loadF64((($l2 + 8) & 0xFFFFFFFF)));
$t13 = namespace\__loadF64((($l2 + 24) & 0xFFFFFFFF));
if (((((int)(($l8 < ($l5 + $t13)))) === 0))) { continue 1; }
if ((($l5 < $l11))) { goto B13; }
continue 1;
B33:
break;
}
namespace\f48(1535256983, 47);
namespace\__trap();
B13:
$l6 = 1;
B7:
return $l6;
}
}
