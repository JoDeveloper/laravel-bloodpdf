<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F605 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = (namespace\__loadI64($l1 + 264));
$l4 = (namespace\__loadI32($l0 + 84));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B6; }
$l5 = (namespace\__loadI32($l1 + 256));
$l6 = (namespace\__loadI328U((((($l5 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF)));
if ((($l2 > 31))) { goto B17; }
$l7 = (namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF)));
if ((($l7 === 0))) { goto B17; }
$l4 = (namespace\__loadI328U($l0 + 102));
if (((F622::run($l4)) & 1)) { goto B17; }
if (((((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 3))) { goto B17; }
$t12 = namespace\__loadI32($l0 + 32);
$l0 = ((((namespace\__mul32((($l7 & 0xFFFFFFFF)), 104)) + $t12) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B17; }
$l4 = (namespace\__loadI32((($l0 + 84) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B5; }
$l4 = ($l5 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l4 + 3036)) & 6) === 2))) { goto B42; }
if ((((namespace\__loadI328U($l4 + 3087)) === 0))) { goto B41; }
B42:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l0 = ($l0 + 4294967192) & 0xFFFFFFFF;
continue 1;
B41:
break;
}
$t21 = ((namespace\__loadI328U($l0 + 102)) + 4294967295) & 0xFFFFFFFF;
if ($t21 === 0) { goto B17; } elseif ($t21 === 1) { goto B57; } elseif ($t21 === 2) { goto B17; } else { goto B57; }
B57:
$t22 = F605::run($l0, $l1, ($l2 + 1) & 0xFFFFFFFF);
$l6 = (F803::run($l6, $t22 & 255)) & 255;
B17:
$s0 = $l6;
return $s0;
B6:
namespace\f48(135911643, 1);
namespace\__trap();
B5:
namespace\f48(135911643, 60);
namespace\__trap();
}
}
