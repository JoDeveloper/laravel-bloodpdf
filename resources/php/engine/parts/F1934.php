<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1934 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
$l9 = ((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : $l9;
$l8 = ((((namespace\__mul32((($l10 & 0xFFFFFFFF)), 28)) + $l8) & 0xFFFFFFFF) + 22) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 !== $l10))) { goto B8; }
$l9 = 0;
$l10 = 0;
goto B7;
B8:
$t1 = namespace\__loadI3216U((($l8 + 4294967294) & 0xFFFFFFFF));
$t2 = namespace\__loadI328U($l8);
if (((F1930::run($l1, $l2, $l3, $l4, $l5, $l6, $l7, $t1, $t2)) & 1)) { goto B6; }
$l9 = 1;
B7:
namespace\__storeI64($l0 + 8, $l10);
namespace\__storeI64($l0, $l9);
return;
B6:
$l8 = ($l8 + 28) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
}
}
