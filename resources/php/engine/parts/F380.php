<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F380 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== $l1))) { goto B11; }
$s0 = 0;
return $s0;
B11:
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l4 = ($l0 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64((($l4 + 2152) & 0xFFFFFFFF)));
$l6 = 56;
$l7 = ($l4 + 2144) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l5 === 0))) === 0))) { goto B25; }
$l2 = $l3;
continue 2;
B25:
$l4 = ((namespace\__loadI32($l7)) + $l6) & 0xFFFFFFFF;
$t5 = ((namespace\__loadI328U((($l4 + 4294967240) & 0xFFFFFFFF))) + 4294967284) & 0xFFFFFFFF;
if ($t5 === 0) { goto B33; } elseif ($t5 === 1) { goto B33; } elseif ($t5 === 2) { goto B31; } else { goto B32; }
B33:
if (((F440::run($l4, 1228592)) & 1)) { goto B31; }
B32:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l6 = ($l6 + 112) & 0xFFFFFFFF;
continue 1;
B31:
break;
}
break;
}
return (int)((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)));
}
}
