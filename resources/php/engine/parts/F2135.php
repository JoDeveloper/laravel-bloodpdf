<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2135 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l6 = 0;
$l4 = (namespace\__loadI32($l0 + 84));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
$l5 = 1;
if ((((namespace\__loadI328U((((($l1 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF))) === 1))) { goto B11; }
if ((($l3 > 15))) { goto B4; }
if (((namespace\__loadI328U($l0 + 102)))) { goto B4; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t7 = namespace\__loadI64($l0 + 40);
$l6 = (\is_int($v64 = $t7 + 1) ? $v64 : namespace\__add64($t7, 1));
$l4 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if ((($l6 === 0))) { goto B4; }
$l5 = 1;
$t9 = namespace\__loadI32($l0 + 32);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
if (((((F2135::run(($t9 + $l4) & 0xFFFFFFFF, $l1, $l2, $l3)) & 1) === 0))) { continue 1; }
break;
}
B11:
$s0 = $l5;
return $s0;
B5:
namespace\f48(461467819, 2);
namespace\__trap();
B4:
return 0;
}
}
