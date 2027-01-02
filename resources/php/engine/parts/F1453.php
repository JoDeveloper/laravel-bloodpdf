<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1453 {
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
if ((($l5 === $l4))) { goto B9; }
$l6 = 0;
$l7 = 16;
$l8 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B17; }
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$t2 = namespace\__loadI32($l8);
$l6 = $l6 | ((int)(($t2 === $l2)));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
B17:
$l3 = ($l3 + 64) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if (((($l6 & 255) === 0))) { continue 1; }
goto B8;
}
B9:
$l7 = namespace\__add64(($l1 & -281474976710641), 1);
$l8 = ($l0 + (((($l4 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if (((((int)(($l7 === 0))) === 0))) { goto B40; }
$s0 = 0;
return $s0;
B40:
$l6 = (namespace\__loadI32($l8));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
if ((($l6 !== $l2))) { continue 1; }
break;
}
B8:
return 1;
}
}
