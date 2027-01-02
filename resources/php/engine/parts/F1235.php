<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1235 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l0 + (((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 !== $l2))) { goto B13; }
$s0 = 0;
return $s0;
B13:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l5 = (namespace\__loadI32($l4));
if ((((($l5 + 4294959002) & 0xFFFFFFFF) > 2))) { goto B20; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
if (($l3)) { continue 2; }
namespace\f45(1063191947, 25);
namespace\__trap();
B20:
if ((($l5 !== 8297))) { goto B31; }
$l3 = ($l3 - ((int)(($l3 !== 0)))) & 0xFFFFFFFF;
continue 2;
B31:
$l4 = ($l4 + 4) & 0xFFFFFFFF;
if (($l3)) { continue 1; }
break;
}
$l3 = 0;
$l4 = (F1058::run($l5)) & 255;
if ((((($l4 + 4294967295) & 0xFFFFFFFF) > 2))) { continue 1; }
break;
}
return (int)(($l4 !== 1));
}
}
