<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F826 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if ((($l2 >= 256))) { goto B7; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64($l0 + 40));
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B7; }
$t3 = namespace\__loadI64($l1 + 264);
$l5 = ((namespace\__loadI32($l0 + 32)) + $l2) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32((($l5 + 84) & 0xFFFFFFFF)));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B18; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l1 + 256)) + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { goto B26; }
$l6 = 1;
if ((((namespace\__loadI328U((($l5 + 102) & 0xFFFFFFFF))) === 6))) { goto B6; }
if (((F826::run($l5, $l1, $l3)) & 1)) { goto B6; }
B26:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 1;
B18:
break;
}
namespace\f48(1839466551, 12);
namespace\__trap();
B7:
$l6 = 0;
B6:
return $l6;
}
}
