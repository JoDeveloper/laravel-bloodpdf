<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F861 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = 0;
if ((($l1 !== $l3))) { goto B9; }
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
if (((((int)(($l1 === 0))) === 0))) { goto B15; }
$l4 = 1;
goto B9;
B15:
$l5 = ($l2 + 8) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32($l2));
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$l8 = (namespace\__loadI32($l0));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l7));
$l9 = (namespace\__loadI64($l5));
if (((F855::run((($l3 === 0)) ? 1298688 : $l8, $l3, (($l9 === 0)) ? 1298688 : $l6, $l9)) & 1)) { continue 1; }
break;
}
B9:
return $l4;
}
}
