<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1933 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
if ((($l2 > 15))) { goto B5; }
if (((namespace\__loadI328U($l0 + 102)))) { goto B5; }
if ((((namespace\__loadF64($l0 + 24)) > (0.001)))) { goto B5; }
if (((namespace\__loadI3216U($l0 + 100)))) { goto B5; }
$t7 = namespace\__loadI64($l1 + 264);
$l3 = (namespace\__loadI32($l0 + 84));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B4; }
$l3 = ((namespace\__loadI32($l1 + 256)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l3 + 3036)) & 6) === 2))) { goto B5; }
if (((namespace\__loadI328U($l3 + 3087)))) { goto B5; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$t15 = namespace\__loadI64($l0 + 40);
$l4 = (\is_int($v64 = $t15 + 1) ? $v64 : namespace\__add64($t15, 1));
$l2 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if (((((int)(($l4 === 0))) === 0))) { goto B36; }
$s0 = 1;
return $s0;
B36:
$t17 = namespace\__loadI32($l0 + 32);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
if (((F1933::run(($t17 + $l2) & 0xFFFFFFFF, $l1, $l3)) & 1)) { continue 1; }
break;
}
B5:
$s0 = 0;
return $s0;
B4:
namespace\f48(1701328913, 25);
namespace\__trap();
}
}
