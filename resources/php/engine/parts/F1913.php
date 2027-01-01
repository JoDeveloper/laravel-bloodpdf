<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1913 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
$l12 = 0;
$l13 = 0;
$l11 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l8 = ((((namespace\__mul32((($l10 & 0xFFFFFFFF)), 28)) + $l8) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l10 === 0))) === 0))) { goto B10; }
$l9 = 0;
$l10 = 0;
goto B7;
B10:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B6; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l12 = ($l8 + 2) & 0xFFFFFFFF;
$l13 = (namespace\__loadI3216U($l8));
$l8 = ($l8 + 4294967268) & 0xFFFFFFFF;
$t3 = namespace\__loadI328U($l12);
if (((F1907::run($l1, $l2, $l3, $l4, $l5, $l6, $l7, $l13, $t3)) & 1)) { continue 1; }
break;
}
$l9 = 1;
B7:
namespace\__storeI64($l0 + 8, $l10);
namespace\__storeI64($l0, $l9);
return;
B6:
namespace\f48(1166406561, 25);
namespace\__trap();
}
}
