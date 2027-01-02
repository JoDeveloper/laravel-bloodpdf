<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F837 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l4 = 0;
if (((((int)(($l3 > (0.0)))) === 0))) { goto B5; }
$t1 = F455::run($l0);
if (((((int)(($l3 <= (($t1 * (0.25)) + (0.01))))) === 0))) { goto B5; }
if ((($l2 === 0))) { goto B5; }
$l1 = ($l1 + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l2 === 0))) === 0))) { goto B16; }
$l4 = 1;
goto B5;
B16:
$t5 = namespace\__loadI64($l0 + 1592);
$l5 = (namespace\__loadI32($l1));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B22; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3108)) !== 2))) { goto B5; }
B22:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
}
B5:
return $l4;
}
}
