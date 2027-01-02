<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1681 {
public static function run($l0, $l1, $l2) {
$l3 = ($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2);
$l4 = $l0;
if (($l1)) { goto B2; }
$s0 = (int)(($l4 === $l3));
return $s0;
B2:
$l3 = (\is_int($v64 = $l4 - $l3) ? $v64 : namespace\__sub64($l4, $l3));
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < namespace\__s32(1)))) { goto B11; }
if ((($l3 > -1))) { goto B10; }
goto B9;
B11:
if ((($l3 >= 1))) { goto B9; }
$s0 = (int)(((namespace\__remu(((0 - (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), ((0 - $l1) & 0xFFFFFFFF))) === 0));
return $s0;
B10:
$s0 = (int)(((namespace\__remu64($l3, (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1)))) === 0));
return $s0;
B9:
return 0;
}
}
