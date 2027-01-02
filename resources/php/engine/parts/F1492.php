<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1492 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l0 = ($l0 + 184) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = 0;
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
if ((($l1 === 0))) { goto B7; }
$l4 = (namespace\__loadI32($l0));
$l5 = ($l0 + 192) & 0xFFFFFFFF;
$l0 = $l5;
if ((($l4 !== $l2))) { continue 1; }
break;
}
$l0 = ($l5 + 4294966920) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 188)) !== 1))) { goto B7; }
$l3 = (int)(((namespace\__loadI64((($l0 + 96) & 0xFFFFFFFF))) !== 0));
B7:
return $l3;
}
}
