<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F665 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l9 = 0;
$l10 = 0;
$l4 = $l4 + (0.02);
$l7 = 0;
$l8 = $l5 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== $l7))) { goto B11; }
$l7 = $l3;
goto B7;
B11:
$l9 = (namespace\__loadI64($l2));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B17; }
$l5 = ($l0 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) === 0))) { goto B22; }
if ((($l8 === 0))) { goto B27; }
$t6 = namespace\__loadI64($l6 + 264);
$l10 = (namespace\__loadI32($l5 + 92));
if ((!(($l10 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B8; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l6 + 256)) + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3084) & 0xFFFFFFFF))) !== 2))) { goto B22; }
B27:
$l5 = ($l5 + 8) & 0xFFFFFFFF;
if (((((F667::run($l5, $l6)) & 1) === 0))) { goto B22; }
if ((((F668::run($l5, $l6, 0)) > $l4))) { goto B7; }
B22:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
B17:
break;
}
namespace\f48(763408427, 4);
namespace\__trap();
B8:
namespace\f48(763408427, 15);
namespace\__trap();
B7:
return (int)((($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
}
}
