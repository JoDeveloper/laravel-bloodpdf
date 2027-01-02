<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1679 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = (($l1 === 0)) ? 1299584 : $l0;
$l4 = (($l1 >> 4) & 1152921504606846975);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l4))) { goto B8; }
$l6 = 0;
$l7 = 16;
$l8 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B16; }
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$t2 = F857::run($l8, $l2);
$l6 = $l6 | ($t2 & 1);
$l8 = ($l8 + 24) & 0xFFFFFFFF;
continue 1;
}
B16:
$l3 = ($l3 + 384) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if (((($l6 & 255) === 0))) { continue 1; }
break;
}
$l6 = 1;
goto B7;
B8:
$l7 = namespace\__add64(($l1 & -281474976710641), 1);
$l8 = ((((namespace\__mul32((($l4 & 0xFFFFFFFF)), 384)) + $l0) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if (((((int)(($l7 === 0))) === 0))) { goto B41; }
$s0 = 0;
return $s0;
B41:
$l6 = 1;
$l8 = ($l8 + 24) & 0xFFFFFFFF;
if (((((F857::run($l8, $l2)) & 1) === 0))) { continue 1; }
break;
}
B7:
return $l6;
}
}
