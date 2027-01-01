<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1774 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l2 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l1);
$l3 = ($l3) ? $l1 : $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B10; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l4 = (namespace\__loadI328S($l3));
$l3 = ($l3 + 1) & 0xFFFFFFFF;
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) >= namespace\__s32(0)))) { continue 1; }
break;
}
F1775::run($l0, $l1);
return;
B10:
F1776::run($l0, $l1);
}
}
