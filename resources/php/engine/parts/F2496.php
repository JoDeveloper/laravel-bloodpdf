<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2496 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
if (((((int)(($l1 === 0))) === 0))) { goto B8; }
$s0 = 0;
return $s0;
B8:
$l3 = (namespace\__loadI32($l0));
$l4 = ($l0 + 64) & 0xFFFFFFFF;
$l0 = $l4;
if ((($l3 !== $l2))) { continue 1; }
break;
}
return ((namespace\__loadI648U((($l4 + 4294967208) & 0xFFFFFFFF) + 56)) << (8 & 63)) | 1;
}
}
